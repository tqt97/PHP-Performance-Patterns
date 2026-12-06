<?php

declare(strict_types=1);

// Bài toán: loại phần tử trùng nhưng giữ thứ tự xuất hiện và phân biệt 1 với "1".
// Input mẫu: list int/string (chuỗi rỗng nếu có cũng là giá trị hợp lệ); output giữ lần đầu.
// Cách ngây thơ: so từng phần tử với các phần tử đã giữ, tối đa O(n^2).
// Cách cải thiện: dùng set khóa có tiền tố kiểu, O(n) kỳ vọng, O(k) bộ nhớ.
// Trade-off: chỉ hỗ trợ int|string; key set cần RAM theo số giá trị khác nhau.
$values = [3, '3', 2, 3, 'x', '3', 2];
// Kiểm tra keys một lần: fast path cho list packed, worst-case O(n).
if (!array_is_list($values)) {
    throw new InvalidArgumentException('Input phải là danh sách liên tiếp.');
}
$seen = [];
$unique = [];

foreach ($values as $value) {
    // is_int/is_string là O(1); map $seen mới là phần tạo O(n) expected pass.
    if (!is_int($value) && !is_string($value)) {
        throw new InvalidArgumentException('Ví dụ chỉ nhận int hoặc string.');
    }
    $key = (is_int($value) ? 'i:' : 's:') . $value;
    if (isset($seen[$key])) {
        // Đã gặp đúng giá trị và kiểu trước đó: bỏ phần tử trùng, giữ lần đầu.
        continue;
    }
    $seen[$key] = true;
    $unique[] = $value;
}

var_export($unique);
echo PHP_EOL;
// Kết quả mong đợi: [3, '3', 2, 'x'].

