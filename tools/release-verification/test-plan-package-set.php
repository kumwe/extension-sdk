<?php

/** Synthetic scheduling checks only. These coordinates never reach the archive verifier. */

declare(strict_types=1);

require __DIR__ . '/plan-package-set.php';

$coordinate = static fn (string $name): array => [
    'name' => $name, 'version' => '0.1.0', 'source_commit' => str_repeat('f', 40),
];
$portable = array_map($coordinate, packageSetRequiredPackages());
$native = [['version' => '0.3.3'] + $coordinate('kumwe/computation')];
$pair = [
    'engine' => ['name' => 'kumwe/engine', 'version' => '1.0.3'],
    'extension' => ['name' => 'kumwe/kumwe-engine', 'version' => '1.0.3'],
];
$empty = packageSetPlan([], $native, $pair);
$full = packageSetPlan($portable, $native, $pair);
if ($empty['missing'] !== packageSetRequiredPackages() || $empty['releases'] !== $native
    || $full['missing'] !== [] || $full['releases'] !== [...$portable, ...$native]
    || packageSetPlan(array_slice($portable, 1), $native, $pair)['missing'] !== [$portable[0]['name']]) {
    throw new RuntimeException('Unexpected portable selection or lost historical replay.');
}
$duplicate = $portable;
$duplicate[0] = $portable[1];
foreach ([
    [$duplicate, $native, $pair],
    [[$coordinate('kumwe/unrelated')], $native, $pair],
    [[['version' => 'dev-main'] + $portable[0]], $native, $pair],
    [[['source_commit' => 'main'] + $portable[0]], $native, $pair],
    [$native, $native, $pair],
    [$portable, [], $pair],
    [$portable, [['version' => '0.3.4'] + $native[0]], $pair],
    [$portable, $native, null],
    [$portable, $native, ['engine' => ['name' => 'kumwe/engine', 'version' => '1.0.4']] + $pair],
] as $case) {
    try {
        packageSetPlan(...$case);
    } catch (RuntimeException) {
        continue;
    }
    throw new RuntimeException('Invalid package selection accepted.');
}
echo "Package selection preserves the historical replay and requires every distinct graph owner.\n";
