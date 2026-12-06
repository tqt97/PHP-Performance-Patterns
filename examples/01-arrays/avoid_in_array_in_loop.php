<?php

declare(strict_types=1);

// Bài toán: kiểm tra nhiều mã yêu cầu có nằm trong allowed list không.
// Input chỉ gồm string; so sánh in_array dùng strict=true để không đổi kiểu.
// in_array quét O(n) mỗi query nên tổng O(n*q); set dựng một lần cho O(n+q).
// Trade-off: set dùng O(n+q) bộ nhớ gồm index và output; đo nếu tập rất nhỏ.
$allowed = ['001', 'A-2', '7', 'item-10'];
$queries = ['A-2', '7', '001', 'missing'];
// Kiểm tra cấu trúc một lần; worst-case O(n+q), không lặp check trên cả list mỗi query.
if (!array_is_list($allowed) || !array_is_list($queries)) {
    throw new InvalidArgumentException('Allowed và queries phải là list liên tiếp.');
}
foreach ([$allowed, $queries] as $list) {
    // is_string là type check O(1); tổng lượt xác thực vẫn O(n+q).
    foreach ($list as $value) {
        if (!is_string($value) || $value === '') {
            throw new InvalidArgumentException('Mỗi mã phải là string không rỗng.');
        }
    }
}

// Cách lặp lại: mỗi query gọi in_array, hàm sẽ duyệt allowed từ đầu đến khi match.
$naive = [];
foreach ($queries as $query) {
    // in_array quét tối đa n allowed code cho mỗi query: q lần tạo O(n*q).
    $naive[] = in_array($query, $allowed, true);
}

// array_fill_keys quét allowed O(n) một lần và tạo index cần O(n) RAM.
$allowedSet = array_fill_keys($allowed, true);
$indexed = [];
foreach ($queries as $query) {
    // isset trên hash set là O(1) kỳ vọng, nên toàn bộ query pass là O(q).
    $indexed[] = isset($allowedSet[$query]);
}
if ($naive !== $indexed) {
    throw new RuntimeException('Hai cách trả kết quả khác nhau.');
}

var_export($indexed);
echo PHP_EOL;
// Kết quả mong đợi: [true, true, true, false].
