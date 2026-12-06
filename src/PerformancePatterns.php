<?php

declare(strict_types=1);

namespace TuanTQ\PerformancePatterns;

final class PerformancePatterns
{
    /** @param list<array{id:int|string, ...}> $rows @return array<int|string, array{id:int|string, ...}> */
    public static function indexById(array $rows, string $idKey = 'id'): array
    {
        $index = [];
        foreach ($rows as $row) {
            if (!array_key_exists($idKey, $row)) {
                continue;
            }
            $index[$row[$idKey]] = $row;
        }
        return $index;
    }

    /** @param iterable<array<string, mixed>> $rows @return array<string, int> */
    public static function countBy(iterable $rows, string $key): array
    {
        $counts = [];
        foreach ($rows as $row) {
            if (!array_key_exists($key, $row)) {
                continue;
            }
            $value = (string) $row[$key];
            $counts[$value] = ($counts[$value] ?? 0) + 1;
        }
        return $counts;
    }

    /** @param iterable<int|string> $values @return list<int|string> */
    public static function uniqueValues(iterable $values): array
    {
        $seen = [];
        $result = [];
        foreach ($values as $value) {
            $lookupKey = get_debug_type($value) . ':' . (string) $value;
            if (isset($seen[$lookupKey])) {
                continue;
            }
            $seen[$lookupKey] = true;
            $result[] = $value;
        }
        return $result;
    }

    /** @return iterable<string> */
    public static function lines(string $path): iterable
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException("Cannot open file: {$path}");
        }
        try {
            while (($line = fgets($handle)) !== false) {
                yield $line;
            }
            if (!feof($handle)) {
                throw new \RuntimeException("Failed while reading file: {$path}");
            }
        } finally {
            fclose($handle);
        }
    }

    /** @template T @param iterable<T> $items @param positive-int $size @return iterable<list<T>> */
    public static function chunks(iterable $items, int $size): iterable
    {
        if ($size < 1) {
            throw new \InvalidArgumentException('Chunk size must be at least 1.');
        }
        $chunk = [];
        foreach ($items as $item) {
            $chunk[] = $item;
            if (count($chunk) === $size) {
                yield $chunk;
                $chunk = [];
            }
        }
        if ($chunk !== []) {
            yield $chunk;
        }
    }
}
