<?php

declare(strict_types=1);

namespace Kumwe\Extension\Tests\Case;

use InvalidArgumentException;
use Kumwe\Extension\Manifest\ExtensionIdentifier;
use Kumwe\Extension\Manifest\ExtensionManifest;
use Kumwe\Extension\Spi\Contribution\StudioAuthoringTarget;
use Kumwe\Extension\Tests\TestCase;
use Kumwe\Producer\Canonical\CanonicalJson;
use stdClass;

/** Signed schema-seven target ownership and host authority boundaries. @since 0.4.0 */
final class StudioAuthoringTargetTest extends TestCase
{
    /** @since 0.4.0 */
    public function testTargetPreservesSignedStateAndAddsNoExecutableAuthority(): void
    {
        $fixture = $this->fixture();
        $declaration = $fixture->contributions->composition->authoring_targets[0];
        $document = CanonicalJson::decode($declaration->canonical);
        $document->requiredCapabilities = [(object) ['id' => 'core/author', 'versions' => '^1.0.0']];
        $declaration->canonical = CanonicalJson::stringify($document);
        $manifest = ExtensionManifest::fromJson(self::encoder(), CanonicalJson::stringify($fixture));
        $graph = $manifest->contributions();
        $this->assertSame(5, $graph->spiVersion(), 'Schema seven has its own contribution SPI.');
        $this->assertSame([], $manifest->permissions(), 'Studio requirements must not grant host access.');
        $this->assertSame([], $graph->capabilityIdentifiers(), 'No capability declaration is synthesized.');
        $this->assertSame(
            ['studio_preview_renderer' => ['kumwe.contract-manifest-seven/grid-preview']],
            $graph->executableBindingRequirements()->toArray(),
            'The existing block preview is the only executable binding.'
        );
        $target = $graph->studioAuthoringTarget($document->id);
        $this->assertSame([$target], $graph->studioAuthoringTargets(), 'Exact lookup and enumeration agree.');
        $this->assertSame(null, $graph->studioAuthoringTarget('core/editor'), 'Unknown targets never fall back.');
        $this->assertSame(['canonical' => $declaration->canonical], $target->toArray(), 'Signed bytes are retained.');
        $copy = $target->document();
        $copy->owner->id = 'core/content';
        $this->assertSame($declaration->canonical, CanonicalJson::stringify($target->document()), 'Views are isolated.');
        $this->assertSame($document->id, $target->identifier(), 'The identifier remains owner-bound.');
    }

    /** @since 0.4.4 */
    public function testProductionBlocksAndExtensionChildrenUseSeparateDeclarations(): void
    {
        $fixture = $this->fixture();
        $declaration = $fixture->contributions->composition->authoring_targets[0];
        $target = CanonicalJson::decode($declaration->canonical);
        $grid = 'kumwe.contract-manifest-seven/grid';
        $target->contributionDependencies = [(object) [
            'kind' => 'block-definition',
            'id' => $grid,
            'versions' => '1.0.0',
            'required' => true,
        ]];
        $target->coreLayout = (object) [
            'acceptedChildTypes' => [$grid],
            'includeProductionContent' => true,
            'includeProductionPresentation' => true,
        ];
        $declaration->canonical = CanonicalJson::stringify($target);
        $manifest = ExtensionManifest::fromJson(self::encoder(), CanonicalJson::stringify($fixture));
        $signed = $manifest->contributions()->studioAuthoringTarget($target->id);
        $this->assertSame($declaration->canonical, $signed->canonical, 'Both layout options are signed.');
        $this->assertSame([], $manifest->permissions(), 'Opting in grants no host permissions.');

        $target->coreLayout->acceptedChildTypes[] = 'studio.core/heading';
        $declaration->canonical = CanonicalJson::stringify($target);
        $this->assertThrows(
            static fn () => ExtensionManifest::fromJson(self::encoder(), CanonicalJson::stringify($fixture)),
            InvalidArgumentException::class,
            'Extensions cannot add reserved Studio blocks to their own list of layout children.'
        );
    }

    /** @since 0.4.0 */
    public function testFixturePatternLocksItsOwnGrid(): void
    {
        $manifest = ExtensionManifest::fromJson(self::encoder(), CanonicalJson::stringify($this->fixture()));
        $graph = $manifest->contributions();
        $namespace = 'kumwe.contract-manifest-seven/';
        $grid = $graph->canonicalCompositionDocument('block-definition ' . $namespace . 'grid')->document();
        $pattern = $graph->canonicalCompositionDocument('pattern ' . $namespace . 'two-columns')->document();
        $lock = $pattern->blockDependencies[0];
        $this->assertSame(
            [$grid->type, $grid->version, $grid->revision],
            [$lock->type, $lock->version, $lock->revision],
            'The pattern uses the exact grid declared by this package.'
        );
        $this->assertSame($grid->type, $pattern->roots[0]->type, 'The root resolves against its own package.');
        $this->assertSame([], $pattern->roots[0]->slots->items, 'The declared items slot starts empty.');
        $this->assertSame(2, $pattern->roots[0]->properties->columns, 'The pattern starts with two columns.');
    }

    /** @since 0.4.0 */
    public function testRefusesForeignAndReservedNamespaces(): void
    {
        $fixture = $this->fixture();
        $canonical = $fixture->contributions->composition->authoring_targets[0]->canonical;
        $extension = ExtensionIdentifier::fromString($fixture->name);
        foreach (['id', 'owner', 'surface', 'resourceTypes'] as $field) {
            $target = CanonicalJson::decode($canonical);
            $target->{$field} = match ($field) {
                'resourceTypes' => [...$target->resourceTypes, 'core/content'],
                'owner' => (object) ['id' => 'kumwe.app/content', 'version' => '1.0.0'],
                default => 'other.vendor/editor',
            };
            $this->assertThrows(
                static fn () => new StudioAuthoringTarget($extension, CanonicalJson::stringify($target)),
                InvalidArgumentException::class,
                'A target cannot take over another owner through ' . $field . '.'
            );
        }
        foreach (['kumwe/app', 'studio/core', 'studio/plugin', 'core/content'] as $package) {
            $owner = ExtensionIdentifier::fromString($package);
            $bytes = str_replace('kumwe.contract-manifest-seven/', str_replace('/', '.', $package) . '/', $canonical);
            $this->assertThrows(
                static fn () => new StudioAuthoringTarget($owner, $bytes),
                InvalidArgumentException::class,
                'A reserved package name cannot legitimize an impersonated target.'
            );
        }
    }

    /** @since 0.4.0 */
    public function testManifestRefusesAmbiguousAndMalformedTargets(): void
    {
        $cases = [
            'schema six' => static function (stdClass $fixture): void {
                $fixture->schema = 6;
                $fixture->contributions->version = 4;
            },
            'wrong SPI' => static function (stdClass $fixture): void {
                $fixture->contributions->version = 4;
            },
            'version mismatch' => static function (stdClass $fixture): void {
                $fixture->version = '2.0.0';
            },
            'duplicate id' => static function (stdClass $fixture): void {
                $targets = $fixture->contributions->composition->authoring_targets;
                $fixture->contributions->composition->authoring_targets[] = $targets[0];
            },
            'null target list' => static function (stdClass $fixture): void {
                $fixture->contributions->composition->authoring_targets = null;
            },
            'extra executable' => static function (stdClass $fixture): void {
                $fixture->contributions->composition->authoring_targets[0]->renderer = 'core/content';
            },
        ];
        foreach ($cases as $label => $mutate) {
            $fixture = $this->fixture();
            $mutate($fixture);
            $this->assertThrows(
                static fn () => ExtensionManifest::fromJson(self::encoder(), CanonicalJson::stringify($fixture)),
                InvalidArgumentException::class,
                'Refuse ' . $label . ' before the host sees a target.'
            );
        }
    }

    /** @since 0.4.0 */
    public function testRequiresBoundedCanonicalProducerDeclaration(): void
    {
        $fixture = $this->fixture();
        $canonical = $fixture->contributions->composition->authoring_targets[0]->canonical;
        $extension = ExtensionIdentifier::fromString($fixture->name);
        $valid = new StudioAuthoringTarget($extension, $canonical);
        $this->assertSame(['save-item'], $valid->document()->saveOutcomes, 'The fixture permits only item saves.');
        $target = $valid->document();
        unset($target->eligibility);
        foreach (['{}', '[]', '{', ' ' . $canonical, str_repeat('x', 262145), CanonicalJson::stringify($target)] as $bad) {
            $this->assertThrows(
                static fn () => new StudioAuthoringTarget($extension, $bad),
                InvalidArgumentException::class,
                'An invalid, noncanonical or over-budget declaration must fail.'
            );
        }
    }

    /** @return stdClass Fresh unsigned test input for the signed package format. @since 0.4.0 */
    private function fixture(): stdClass
    {
        $path = dirname(__DIR__, 2) . '/resources/fixtures/generations/manifest-7/kumwe.json';
        return CanonicalJson::decode((string) file_get_contents($path));
    }
}
