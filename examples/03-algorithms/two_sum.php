<?php

declare(strict_types=1);

// Bài toán: tìm hai vị trí có giá trị cộng lại bằng target.
// Input mẫu là list int và target int; output là hai chỉ số hoặc thông báo không có cặp.
// Thử mọi cặp tốn O(n^2); tra complement trong map tốn O(n) kỳ vọng, O(n) RAM.
// Input là list int; nếu không có cặp thì output là "Không tìm thấy".
// Guard overflow trước khi trừ để không biến complement thành float ngoài miền int.
$values = [8, 3, 11, 5, 2];
$target = 13;
// array_is_list chạy một lần trước các pass xử lý; worst-case O(n).
if (!array_is_list($values) || !is_int($target)) {
    throw new InvalidArgumentException('Input phải là list và target phải là int.');
}
foreach ($values as $value) {
    // is_int O(1) mỗi phần tử; pass xác thực vẫn O(n).
    if (!is_int($value)) {
        throw new InvalidArgumentException('Mọi phần tử phải là số nguyên.');
    }
}

$firstIndexByValue = [];
$pair = null;
foreach ($values as $index => $value) {
    $complementIsInRange = !(
        ($value > 0 && $target < PHP_INT_MIN + $value)
        || ($value < 0 && $target > PHP_INT_MAX + $value)
    );
    if ($complementIsInRange) {
        $complement = $target - $value;
        // array_key_exists trên map hash là O(1) kỳ vọng; n lượt tra cứu là O(n) kỳ vọng.
        if (array_key_exists($complement, $firstIndexByValue)) {
            $pair = [$firstIndexByValue[$complement], $index];
            // Đã tìm thấy cặp hợp lệ đầu tiên theo thứ tự duyệt; dừng ngay.
            break;
        }
    }
    // Chỉ thêm phần tử hiện tại sau lookup để không dùng cùng một vị trí hai lần.
    $firstIndexByValue[$value] ??= $index;
}

echo $pair === null ? "Không tìm thấy\n" : "Chỉ số: {$pair[0]}, {$pair[1]}\n";
// Kết quả mong đợi: chỉ số 0, 3 (8 + 5 = 13).
