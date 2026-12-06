<?php

declare(strict_types=1);
require dirname(__DIR__) . '/src/PerformancePatterns.php';

use TuanTQ\PerformancePatterns\PerformancePatterns;

$options = getopt('', ['size::', 'runs::']);
$size = filter_var($options['size'] ?? '3000', FILTER_VALIDATE_INT);
$runs = max(1, min(20, (int) ($options['runs'] ?? 5)));
if ($size === false || $size < 1000 || $size > 5000) {
    throw new InvalidArgumentException('Size phải trong khoảng 1000..5000 vì nested scan có chi phí O(n²).');
}
$rows = [];
for ($i = 0; $i < $size; ++$i) {
    $rows[] = ['id' => $i, 'group' => 'g' . ($i % 100)];
}
$ids = range(0, $size - 1);
shuffle($ids);

$timings = ['nested_scan' => [], 'index_then_lookup' => []];
for ($run = 0; $run < $runs; ++$run) {
    $start = hrtime(true);
    $nestedFound = 0;
    foreach ($ids as $id) {
        foreach ($rows as $row) {
            if ($row['id'] === $id) {
                ++$nestedFound;
                break;
            }
        }
    }
    $timings['nested_scan'][] = (hrtime(true) - $start) / 1e6;

    $start = hrtime(true);
    $index = PerformancePatterns::indexById($rows);
    $indexedFound = 0;
    foreach ($ids as $id) {
        if (isset($index[$id])) {
            ++$indexedFound;
        }
    }
    if ($nestedFound !== $size || $indexedFound !== $nestedFound) {
        throw new RuntimeException('Hai cách benchmark không trả cùng số kết quả như mong đợi.');
    }
    $timings['index_then_lookup'][] = (hrtime(true) - $start) / 1e6;
}
foreach ($timings as $name => $samples) {
    sort($samples);
    printf("%s median: %.2f ms (runs=%d, size=%d)\n", $name, $samples[intdiv(count($samples), 2)], $runs, $size);
}
printf("Peak memory: %.2f MiB\n", memory_get_peak_usage(true) / 1048576);
fwrite(STDERR, "Synthetic benchmark only; nested scan grows quadratically. Keep sizes modest.\n");
