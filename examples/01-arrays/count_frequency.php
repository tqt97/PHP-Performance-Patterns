<?php

declare(strict_types=1);

// Bài toán: đếm số lần xuất hiện của từng loại sự kiện.
// Input: list record có type là string không rỗng; thiếu trường thì bỏ qua.
// Lọc lại danh sách cho từng loại có thể tốn O(n*k); một lượt map là O(n).
// Bộ nhớ O(k), k là số loại khác nhau. Trade-off: chỉ nhận nhãn loại dạng string.
$events = [
    ['type' => 'view'], ['type' => 'purchase'], ['type' => 'view'],
    ['type' => 'click'], ['type' => 'view'], ['type' => 'purchase'],
];
// array_is_list: list packed thường có fast path; kiểm tra worst-case O(n), chỉ chạy một lần.
if (!array_is_list($events)) {
    throw new InvalidArgumentException('Events phải là danh sách liên tiếp.');
}

$counts = [];
foreach ($events as $event) {
    // is_array, array_key_exists và is_string kiểm tra một record/key, O(1) mỗi lượt.
    // Vì vậy các guard này vẫn giữ tổng lượt đếm ở O(n), không quét lại cả events.
    if (!is_array($event)) {
        throw new InvalidArgumentException('Mỗi event phải là một mảng.');
    }
    if (!array_key_exists('type', $event)) {
        // Không có trường để phân nhóm thì bỏ qua record này.
        continue;
    }
    if (!is_string($event['type']) || $event['type'] === '') {
        throw new InvalidArgumentException('Trường type phải là string không rỗng.');
    }
    $type = $event['type'];
    $counts[$type] = ($counts[$type] ?? 0) + 1;
}

print_r($counts);
// Kết quả mong đợi: view => 3, purchase => 2, click => 1.
