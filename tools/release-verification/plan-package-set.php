<?php

/** Select verification jobs from reviewed coordinates, before downloading any archives. */

declare(strict_types=1);

require_once dirname(__DIR__) . '/verify-package-set-consumer.php';

/**
 * A selection only schedules checks. Independent verification and both lock replays still have to run.
 *
 * @return array{releases: list<array>, missing: list<string>, native_version: string}
 */
function packageSetPlan(mixed $portable, mixed $native, mixed $pair): array
{
    if (!is_array($portable) || !array_is_list($portable)
        || !is_array($native) || !array_is_list($native) || count($native) !== 1
        || ($native[0]['name'] ?? null) !== 'kumwe/computation'
        || ($native[0]['version'] ?? null) !== '0.3.3'
        || ($pair['engine']['name'] ?? null) !== 'kumwe/engine'
        || ($pair['extension']['name'] ?? null) !== 'kumwe/kumwe-engine'
        || ($pair['engine']['version'] ?? null) !== '1.0.3'
        || ($pair['extension']['version'] ?? null) !== '1.0.3') {
        throw new RuntimeException('Historical replay requires Computation 0.3.3 and the native 1.0.3 pair.');
    }
    $required = packageSetRequiredPackages();
    $selected = [];
    foreach ([...$portable, ...$native] as $index => $coordinate) {
        $name = $coordinate['name'] ?? null;
        if (!in_array($name, $required, true)
            || !packageSetStable($coordinate['version'] ?? null)
            || !is_string($coordinate['source_commit'] ?? null)
            || preg_match('/^[a-f0-9]{40}$/D', $coordinate['source_commit']) !== 1
            || count($coordinate) !== 3) {
            throw new RuntimeException('Expected an extraction owner, exact stable version and full source commit.');
        }
        if ($index < count($portable)) {
            if (isset($selected[$name])) {
                throw new RuntimeException('Duplicate portable release coordinate for ' . $name);
            }
            $selected[$name] = $coordinate['version'];
        }
    }
    if (($selected['kumwe/computation'] ?? null) === $native[0]['version']) {
        throw new RuntimeException('Portable and native Computation selections must be distinct.');
    }
    return [
        'releases' => [...$portable, ...$native],
        'missing' => array_values(array_diff($required, array_keys($selected))),
        'native_version' => $native[0]['version'],
    ];
}

if (realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    $read = static fn (string $file): mixed => json_decode(
        (string) file_get_contents(__DIR__ . '/' . $file), true, 64, JSON_THROW_ON_ERROR,
    );
    $plan = packageSetPlan($read('releases.json'), $read('native-php-releases.json'), $read('native-releases.json'));
    $total = count(packageSetRequiredPackages());
    $count = $total - count($plan['missing']);
    $summary = "Historical replay selects Computation {$plan['native_version']} and native 1.0.3.\n\n"
        . "Portable selection contains $count of $total required owners. "
        . ($plan['missing'] === [] ? 'Both consumers require successful archive verification.'
            : 'Both complete consumers will be skipped. Missing owners include ' . implode(', ', $plan['missing']) . '.')
        . "\n\nThis plan provides no App integration or release attestation.\n";
    echo $summary;
    if ($file = getenv('GITHUB_STEP_SUMMARY')) {
        if (file_put_contents($file, $summary, FILE_APPEND) !== strlen($summary)) {
            throw new RuntimeException('Cannot record graph selection coverage.');
        }
    }
    if ($file = getenv('GITHUB_OUTPUT')) {
        $outputs = 'releases=' . json_encode($plan['releases'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)
            . "\nnative_version=" . $plan['native_version']
            . "\ncomplete=" . ($plan['missing'] === [] ? 'true' : 'false') . "\n";
        if (file_put_contents($file, $outputs, FILE_APPEND) !== strlen($outputs)) {
            throw new RuntimeException('Cannot schedule independent release verification.');
        }
    }
}
