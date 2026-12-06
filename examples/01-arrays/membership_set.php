<?php

declare(strict_types=1);

// Bài toán: kiểm tra nhiều mã có nằm trong danh sách cho phép hay không.
// Input mẫu gồm mã int/string; output giữ thứ tự các câu hỏi membership.
// Quét danh sách cho mỗi mã cần kiểm tra là O(n*q); set giúp O(n+q) kỳ vọng.
// RAM thêm O(n+q) gồm set và output. Prefix kiểu giữ int 7 khác string "7".
// Chỉ nhận int hoặc string không rỗng.
$allowedCodes = [101, 'A-2', 303, '7'];
$requestedCodes = ['A-2', 7, 101, 'missing'];
// Kiểm tra list một lần trước xử lý; array_is_list có fast path cho list packed,
// nhưng worst-case phải kiểm tra keys nên không nên gọi lặp cho cả list bên trong loop.
if (!array_is_list($allowedCodes) || !array_is_list($requestedCodes)) {
    throw new InvalidArgumentException('Mã nguồn và mã tra cứu phải là danh sách liên tiếp.');
}
$set = [];
$keyOf = static function (int|string $value): string {
    return (is_int($value) ? 'i:' : 's:') . $value;
};

foreach ($allowedCodes as $code) {
    // Type check O(1) mỗi mã; pass dựng set vẫn O(n).
    if ((!is_int($code) && !is_string($code)) || $code === '') {
        throw new InvalidArgumentException('Mã phải là int hoặc string không rỗng.');
    }
    $set[$keyOf($code)] = true;
}

$results = [];
foreach ($requestedCodes as $code) {
    // isset trên set hash là O(1) kỳ vọng, không quét lại allowedCodes.
    if ((!is_int($code) && !is_string($code)) || $code === '') {
        throw new InvalidArgumentException('Mã tra cứu phải là int hoặc string không rỗng.');
    }
    $results[] = isset($set[$keyOf($code)]);
}

var_export($results);
echo PHP_EOL;
// Kết quả mong đợi: [true, false, true, false].
