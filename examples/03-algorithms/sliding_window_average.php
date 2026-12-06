<?php

declare(strict_types=1);

// Bài toán: tính trung bình trượt cho các cửa sổ liên tiếp.
// Tính lại tổng từng cửa sổ tốn O(n*w); rolling sum giảm còn O(n), O(w) RAM.
// Input phải là list số hữu hạn; window từ 1 đến số phần tử.
// Kết quả được in ngay, tránh giữ thêm mảng output O(n).
$values = [2, 4, 6, 8, 10, 12];
$window = 3;
// array_is_list chạy một lần ngoài loop; list packed thường có fast path.
if (!array_is_list($values)) {
    throw new InvalidArgumentException('Input phải là list liên tiếp.');
}
// count(values) O(1) cho array; window được kiểm tra đúng một lần.
if (!is_int($window) || $window < 1 || $window > count($values)) {
    throw new InvalidArgumentException('window phải từ 1 đến số phần tử.');
}
foreach ($values as $value) {
    // is_int/is_float/is_finite là O(1) mỗi giá trị; validation pass tổng O(n).
    if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value)) {
        throw new InvalidArgumentException('Mỗi giá trị phải là số hữu hạn.');
    }
}

$windowValues = [];
$sum = 0.0;
foreach ($values as $index => $value) {
    if ($index >= $window) {
        // Bỏ giá trị sắp rời khỏi cửa sổ bằng cách trừ khỏi tổng hiện tại.
        $slot = $index % $window;
        $sum -= $windowValues[$slot];
        $windowValues[$slot] = (float) $value;
    } else {
        $windowValues[] = (float) $value;
    }
    $sum += (float) $value;
    // is_finite kiểm tra một scalar O(1), không scan lại windowValues.
    if (!is_finite($sum)) {
        throw new OverflowException('Tổng cửa sổ vượt miền float hữu hạn.');
    }

    if ($index >= $window - 1) {
        if ($index > $window - 1) {
            echo ', ';
        }
        printf('%.2f', $sum / $window);
    }
}
echo PHP_EOL;
// Kết quả mong đợi: 4.00, 6.00, 8.00, 10.00.
