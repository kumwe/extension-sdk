<?php

declare(strict_types=1);

namespace Kumwe\Extension\Spi\Contribution;

use InvalidArgumentException;
use JsonException;
use Kumwe\Contribution\ContributionDefinition;
use Kumwe\Contribution\ContributionOwner;
use Kumwe\Extension\Manifest\ExtensionIdentifier;
use Kumwe\Extension\Manifest\ManifestIdentifierPolicies;
use Kumwe\Producer\Canonical\CanonicalEncodingException;
use Kumwe\Producer\Canonical\CanonicalJson;
use Kumwe\Producer\Schema\StudioDocumentSchemaRegistry;
use LogicException;
use stdClass;

/**
 * Signed Studio target declaration for a resource owned by an extension.
 *
 * The host resolves capabilities, dependencies, activation, site and resource authority at launch.
 * Neither a declaration nor its optional layout options create grants or executable bindings.
 *
 * @since 0.4.0
 */
final readonly class StudioAuthoringTarget implements ContributionDefinition
{
    /** Exact, owner-qualified target identifier. @since 0.4.0 */
    private string $id;

    /**
     * @param ExtensionIdentifier $extension Package declaring the target.
     * @param string $canonical Signed canonical JSON of the Studio authoring-target declaration.
     *
     * @throws InvalidArgumentException When the schema, canonical bytes or owner identity is invalid.
     *
     * @since 0.4.0
     */
    public function __construct(ExtensionIdentifier $extension, public string $canonical)
    {
        if ($canonical === '' || strlen($canonical) > CanonicalCompositionDocument::MAXIMUM_CANONICAL_BYTES) {
            throw new InvalidArgumentException('A Studio target must fit the canonical document byte limit.');
        }
        try {
            $target = CanonicalJson::decode($canonical);
            $expected = CanonicalJson::stringify($target);
        } catch (JsonException|CanonicalEncodingException $exception) {
            throw new InvalidArgumentException('A Studio target requires valid canonical JSON.', 0, $exception);
        }
        if (!$target instanceof stdClass || !hash_equals($expected, $canonical)) {
            throw new InvalidArgumentException('A Studio target must be a canonical JSON object.');
        }
        $validation = StudioDocumentSchemaRegistry::fromVendoredCorpus()->validateDefinition(
            'authoring-target',
            'declaration',
            $target,
        );
        if (!$validation->valid()) {
            $first = $validation->diagnostics()[0] ?? null;
            throw new InvalidArgumentException($first === null
                ? 'The Studio target fails its pinned declaration schema.'
                : sprintf('The Studio target fails %s at "%s".', $first->keyword, $first->instancePath));
        }

        $owner = ContributionOwner::extension($extension->value());
        $namespace = $owner->namespace();
        if ($namespace === 'kumwe.app' || str_starts_with($namespace, 'studio.') || str_starts_with($namespace, 'core.')) {
            throw new InvalidArgumentException('A Studio target cannot claim a reserved host namespace.');
        }
        $policy = ManifestIdentifierPolicies::forKind('studio_authoring_target');
        if (!$target->owner instanceof stdClass || !is_array($target->resourceTypes) || !is_string($target->id)) {
            throw new InvalidArgumentException('A Studio target requires a qualified owner, id and resources.');
        }
        foreach ([$target->id, $target->owner->id, $target->surface, ...$target->resourceTypes] as $identity) {
            if (!is_string($identity)) {
                throw new InvalidArgumentException('A Studio target identity must be a qualified name.');
            }
            $owner->assertOwns($identity, $policy);
        }
        $this->id = $target->id;
    }

    /** Owner-qualified Studio target identity. @since 0.4.0 */
    public function identifier(): string
    {
        return $this->id;
    }

    /**
     * Return a separate object graph for each reader of the signed target.
     *
     * @return stdClass Canonical Studio declaration.
     * @throws LogicException If previously validated target bytes cannot be decoded.
     * @since 0.4.0
     */
    public function document(): stdClass
    {
        try {
            $document = CanonicalJson::decode($this->canonical);
        } catch (JsonException $exception) {
            throw new LogicException('Validated target bytes cannot be decoded.', 0, $exception);
        }
        if (!$document instanceof stdClass) {
            throw new LogicException('Validated target bytes no longer represent an object.');
        }
        return $document;
    }

    /**
     * @return array{canonical: string} Exact entry signed by the contributing package.
     * @since 0.4.0
     */
    public function toArray(): array
    {
        return ['canonical' => $this->canonical];
    }
}
