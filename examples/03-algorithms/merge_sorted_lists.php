<?php

declare(strict_types=1);

// Bài toán: gộp hai list số nguyên đã tăng dần thành một list tăng dần.
// Input mẫu có thể chứa giá trị trùng; output cũng giữ các giá trị trùng đó.
// Nối rồi sort tốn O((n+m) log(n+m)); merge hai con trỏ tốn O(n+m).
// Output cần O(n+m) RAM; nếu input chưa sort, phải tính thêm chi phí sort.
$left = [1, 4, 9, 15];
$right = [2, 4, 10, 20];
$validateSorted = static function (array $values, string $name): void {
    // Validation tuyến tính một lần mỗi input; array_is_list có fast path cho list packed.
    if (!array_is_list($values)) {
        throw new InvalidArgumentException("{$name} phải là list liên tiếp.");
    }
    foreach ($values as $index => $value) {
        if (!is_int($value)) {
            throw new InvalidArgumentException("{$name} chỉ nhận số nguyên.");
        }
        if ($index > 0 && $values[$index - 1] > $value) {
            throw new InvalidArgumentException("{$name} phải được sắp xếp tăng dần.");
        }
    }
};
$validateSorted($left, 'left');
$validateSorted($right, 'right');

$merged = [];
$i = 0;
$j = 0;
// count(array) là O(1); cache size để tránh gọi lặp, dù gọi ở điều kiện cũng không đổi O(n+m).
$leftCount = count($left);
$rightCount = count($right);
while ($i < $leftCount && $j < $rightCount) {
    if ($left[$i] <= $right[$j]) {
        // Khi bằng nhau lấy từ left trước; thứ tự tương đối trong mỗi input được giữ.
        $merged[] = $left[$i++];
    } else {
        $merged[] = $right[$j++];
    }
}
while ($i < $leftCount) {
    $merged[] = $left[$i++];
}
while ($j < $rightCount) {
    $merged[] = $right[$j++];
}

echo implode(', ', $merged) . PHP_EOL;
// Kết quả mong đợi: 1, 2, 4, 4, 9, 10, 15, 20.
