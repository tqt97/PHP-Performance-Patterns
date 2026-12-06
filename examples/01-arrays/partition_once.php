<?php

declare(strict_types=1);

// Bài toán: chia đơn hàng thành hai nhóm: đã thanh toán và đang chờ.
// Input: list record có id int và paid bool; output giữ nguyên thứ tự mỗi nhóm.
// Lọc input hai lần cần O(2n); phân nhánh trong một lượt là O(n), O(n) output.
// Trade-off: hai bucket cùng giữ toàn bộ record; input không bị thay đổi.
$orders = [
    ['id' => 501, 'paid' => true],
    ['id' => 502, 'paid' => false],
    ['id' => 503, 'paid' => true],
];
// array_is_list chỉ chạy một lần; worst-case O(n), ngoài hai bucket loop.
if (!array_is_list($orders)) {
    throw new InvalidArgumentException('Orders phải là danh sách liên tiếp.');
}

$paid = [];
$pending = [];
foreach ($orders as $index => $order) {
    // Các type/key guard kiểm tra record hiện tại O(1) kỳ vọng; tổng xử lý O(n).
    if (!is_array($order)
        || !array_key_exists('id', $order)
        || !is_int($order['id'])
        || !array_key_exists('paid', $order)
        || !is_bool($order['paid'])) {
        throw new InvalidArgumentException("Order ở vị trí {$index} sai định dạng.");
    }
    if ($order['paid']) {
        $paid[] = $order;
    } else {
        // Nhánh false là nhóm đang chờ; không cần quét lại input lần thứ hai.
        $pending[] = $order;
    }
}

printf("Đã thanh toán: %d; đang chờ: %d\n", count($paid), count($pending));
// Kết quả mong đợi: Đã thanh toán: 2; đang chờ: 1.
