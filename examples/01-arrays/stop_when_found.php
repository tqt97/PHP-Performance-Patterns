<?php

declare(strict_types=1);

// Bài toán: chỉ cần biết có bản ghi nào vượt ngưỡng hay không.
// Input: list số nguyên và threshold nguyên; chỉ prefix được thăm mới được xác thực.
// Cách lãng phí: đếm/tạo danh sách mọi kết quả dù chỉ cần true/false.
// Cách cải thiện: dừng ngay khi gặp kết quả đầu tiên; O(n) worst case, O(1) thêm.
// Trade-off: nếu cần toàn bộ kết quả thì phải duyệt hết, không dùng cách này.
// Chỉ prefix đã duyệt được xác thực; suffix không được đọc sau khi có câu trả lời.
$measurements = [12, 18, 21, 14, 30, 9];
$threshold = 20;
// array_is_list kiểm tra cấu trúc một lần; phần duyệt dưới đây có thể dừng sớm.
if (!array_is_list($measurements) || !is_int($threshold)) {
    throw new InvalidArgumentException('Input phải là list và threshold phải là số nguyên.');
}
$found = false;
foreach ($measurements as $measurement) {
    // is_int là O(1); chỉ xác thực phần tử đang cần đọc để giữ lợi ích early stop.
    if (!is_int($measurement)) {
        throw new InvalidArgumentException('Measurement được kiểm tra phải là số nguyên.');
    }
    if ($measurement > $threshold) {
        $found = true;
        // Đã có câu trả lời; dừng, phần tử phía sau không cần đọc hoặc xác thực.
        break;
    }
}

printf("Có giá trị lớn hơn %d: %s\n", $threshold, $found ? 'có' : 'không');
// Kết quả mong đợi: có. Duyệt dừng tại giá trị 21.
