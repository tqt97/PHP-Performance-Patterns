<?php

declare(strict_types=1);

// Bài toán: trả lời nhiều truy vấn tổng trên đoạn [start, end] của list số nguyên.
// Input mẫu gồm values và các cặp chỉ số inclusive; output một tổng cho mỗi query.
// Quét đoạn cho mỗi query có thể tốn O(n*q); prefix sum cần O(n+q) thời gian.
// Prefix và output cần O(n+q) bộ nhớ; queries là input có sẵn.
// Chỉ số bắt đầu từ 0; mọi tổng trung gian phải nằm trong miền int của PHP.
$values = [5, -2, 7, 4, 1, 6];
$queries = [[0, 2], [1, 4], [3, 5]];
// array_is_list kiểm tra key một lần cho mỗi input; không lồng check values vào query loop.
if (!array_is_list($values) || !array_is_list($queries)) {
    throw new InvalidArgumentException('Values và queries phải là list liên tiếp.');
}
foreach ($values as $value) {
    if (!is_int($value)) {
        throw new InvalidArgumentException('Values chỉ nhận số nguyên.');
    }
}

$safeAdd = static function (int $a, int $b): int {
    if (($b > 0 && $a > PHP_INT_MAX - $b) || ($b < 0 && $a < PHP_INT_MIN - $b)) {
        throw new OverflowException('Tổng vượt miền số nguyên của PHP.');
    }
    return $a + $b;
};
$safeSubtract = static function (int $a, int $b): int {
    if (($b > 0 && $a < PHP_INT_MIN + $b) || ($b < 0 && $a > PHP_INT_MAX + $b)) {
        throw new OverflowException('Hiệu vượt miền số nguyên của PHP.');
    }
    return $a - $b;
};

$prefix = [0];
foreach ($values as $value) {
    // count(array) O(1): số phần tử đã được lưu; một lời gọi mỗi lượt vẫn cho O(n) tổng.
    $prefix[] = $safeAdd($prefix[count($prefix) - 1], $value);
}
$answers = [];
foreach ($queries as $queryIndex => $query) {
    // count(query) O(1); nếu đúng hai phần tử, array_is_list chỉ xét hai key nên O(1).
    if (!is_array($query) || count($query) !== 2 || !array_is_list($query)) {
        throw new InvalidArgumentException("Query {$queryIndex} phải có đúng hai chỉ số.");
    }
    [$start, $end] = $query;
    // count(values) O(1) cho PHP array; q lần kiểm tra vẫn là O(q), không phải O(n*q).
    if (!is_int($start) || !is_int($end) || $start < 0 || $end < $start || $end >= count($values)) {
        throw new InvalidArgumentException("Khoảng chỉ số của query {$queryIndex} không hợp lệ.");
    }
    $answers[] = $safeSubtract($prefix[$end + 1], $prefix[$start]);
}

echo implode(', ', $answers) . PHP_EOL;
// Kết quả mong đợi: 10, 10, 11.
