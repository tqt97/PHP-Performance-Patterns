<?php

declare(strict_types=1);

// Bài toán: kiểm tra key cache có tồn tại khi null cũng là một kết quả hợp lệ.
// Input là map cache có thể chứa null; output phân biệt cache miss với null hit.
// isset và array_key_exists đều O(1) kỳ vọng mỗi query; đây là bẫy đúng đắn.
// Trade-off: array_key_exists cần phân biệt key/null rõ ràng; không dùng isset thay thế.
$cache = [
    'profile:1' => null,
    'limit:1' => 0,
    'enabled:1' => false,
];
$queries = ['profile:1', 'missing:1', 'limit:1', 'enabled:1'];
// array_is_list xác thực query keys một lần trước loop, không phải mỗi query.
if (!is_array($cache) || !array_is_list($queries)) {
    throw new InvalidArgumentException('Cache phải là map và queries phải là list.');
}
foreach ($queries as $key) {
    // is_string kiểm tra một key O(1); q lượt validation là O(q).
    if (!is_string($key) || $key === '') {
        throw new InvalidArgumentException('Mỗi key truy vấn phải là string không rỗng.');
    }
}

$results = [];
foreach ($queries as $key) {
    // array_key_exists tra một key O(1) kỳ vọng, không quét cache; khác isset ở value null.
    $results[$key] = array_key_exists($key, $cache)
        ? ['hit' => true, 'value' => $cache[$key]]
        : ['hit' => false, 'value' => null];
}

print_r($results);
// Kết quả mong đợi: profile:1 là hit có null; missing:1 là miss.
