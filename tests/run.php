<?php

declare(strict_types=1);
require dirname(__DIR__) . '/src/PerformancePatterns.php';

use TuanTQ\PerformancePatterns\PerformancePatterns;

function same(mixed $expected, mixed $actual, string $label): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($label . ': expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

same([2 => ['id' => 2, 'name' => 'B']], PerformancePatterns::indexById([
    ['id' => 2, 'name' => 'B'], ['name' => 'missing id'],
]), 'indexById');
same(['x' => 2, 'y' => 1], PerformancePatterns::countBy([
    ['kind' => 'x'], ['kind' => 'y'], ['kind' => 'x'], ['missing' => true],
], 'kind'), 'countBy');
same([1, '1', 2], PerformancePatterns::uniqueValues([1, '1', 1, 2]), 'uniqueValues preserves scalar type');
same([[1, 2], [3]], iterator_to_array(PerformancePatterns::chunks([1, 2, 3], 2)), 'chunks');
try {
    iterator_to_array(PerformancePatterns::chunks([1], 0));
    throw new RuntimeException('chunks should reject zero size');
} catch (InvalidArgumentException) {
}

$tmp = tempnam(sys_get_temp_dir(), 'php-performance-');
file_put_contents($tmp, "a\nb\n");
same(["a\n", "b\n"], iterator_to_array(PerformancePatterns::lines($tmp)), 'lines');
unlink($tmp);
echo "All checks passed.\n";
