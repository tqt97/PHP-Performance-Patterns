<?php

declare(strict_types=1);

// Bài toán: lấy K số lớn nhất khi không cần sắp xếp toàn bộ danh sách.
// Sort toàn bộ tốn O(n log n); heap cỡ K tốn O(n log K), RAM O(K).
// K phải từ 1 đến số phần tử; input chỉ gồm số nguyên. Output tăng dần.
// Trade-off: nếu K gần n, sort toàn bộ thường đơn giản hơn và cần được đo.
$values = [18, 4, 31, 12, 27, 9, 44, 16];
$k = 3;
// array_is_list chạy một lần trước loop; list packed thường có fast path.
if (!array_is_list($values)) {
    throw new InvalidArgumentException('Input phải là danh sách liên tiếp.');
}
foreach ($values as $value) {
    // is_int là O(1); validation pass vẫn O(n), không làm đổi bậc heap pass.
    if (!is_int($value)) {
        throw new InvalidArgumentException('Mọi giá trị phải là số nguyên.');
    }
}
// count(values) O(1) cho array; kiểm tra giới hạn K chỉ làm một lần.
if (!is_int($k) || $k < 1 || $k > count($values)) {
    throw new InvalidArgumentException('K phải từ 1 đến số phần tử đầu vào.');
}

$heap = new SplMinHeap();
foreach ($values as $value) {
    $heap->insert($value);
    // SplMinHeap giữ sẵn số item; count() O(1), không quét heap ở mỗi lượt.
    if ($heap->count() > $k) {
        // Có K+1 ứng viên; loại giá trị nhỏ nhất để chỉ giữ K giá trị lớn nhất.
        $heap->extract();
    }
}

$largest = [];
while (!$heap->isEmpty()) {
    $largest[] = $heap->extract();
}
sort($largest, SORT_NUMERIC);
echo implode(', ', $largest) . PHP_EOL;
// Kết quả mong đợi: 27, 31, 44.
