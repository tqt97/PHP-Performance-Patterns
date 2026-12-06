<?php

declare(strict_types=1);

// Bài toán: tìm một ID trong danh sách đã được sắp xếp tăng dần.
// Input mẫu: list số nguyên tăng dần và target 35.
// Quét tuần tự tốn O(n); binary search giảm còn O(log n), dùng O(1) bộ nhớ.
// Điều kiện bắt buộc: input đã sort đúng; nếu chưa sort, việc sort tốn O(n log n).
// Với tìm ít lần hoặc dữ liệu nhỏ, quét tuần tự có thể đơn giản và đủ nhanh.
$sortedIds = [4, 9, 13, 21, 28, 35, 42, 57, 63];
$target = 35;
// array_is_list chạy một lần; pass dưới xác thực kiểu/thứ tự trong O(n).
if (!array_is_list($sortedIds) || !is_int($target)) {
    throw new InvalidArgumentException('IDs phải là list và target phải là số nguyên.');
}
foreach ($sortedIds as $index => $id) {
    // is_int và so với phần tử kề đều O(1); toàn bộ validation pass là O(n).
    if (!is_int($id)) {
        throw new InvalidArgumentException('Mọi ID phải là số nguyên.');
    }
    if ($index > 0 && $sortedIds[$index - 1] > $id) {
        throw new InvalidArgumentException('Input phải được sắp xếp tăng dần.');
    }
}
// Kiểm tra precondition tốn O(n); vòng binary search bên dưới vẫn O(log n).
$left = 0;
$right = count($sortedIds) - 1;
$foundAt = null;

while ($left <= $right) {
    $middle = $left + intdiv($right - $left, 2);
    if ($sortedIds[$middle] === $target) {
        $foundAt = $middle;
        // Đã tìm thấy mục tiêu; dừng tìm kiếm tại đây.
        break;
    }
    if ($sortedIds[$middle] < $target) {
        $left = $middle + 1;
    } else {
        $right = $middle - 1;
    }
}

printf("ID %d: %s\n", $target, $foundAt === null ? 'không tìm thấy' : "vị trí {$foundAt}");
// Kết quả mong đợi: vị trí 5 (đếm từ 0).
