<?php

declare(strict_types=1);

// Bài toán: tạo danh sách tên của tài khoản đang hoạt động.
// Input: list record có name không rỗng và active là bool.
// filter rồi map tạo mảng trung gian; một lượt giữ thời gian O(n), output O(r).
// Trade-off: vẫn cần RAM cho kết quả; record sai schema bị từ chối.
$accounts = [
    ['name' => 'An', 'active' => true],
    ['name' => 'Bình', 'active' => false],
    ['name' => 'Chi', 'active' => true],
];
// Xác thực list chạy trước vòng xử lý: fast path với list packed, worst-case O(n).
if (!array_is_list($accounts)) {
    throw new InvalidArgumentException('Accounts phải là danh sách liên tiếp.');
}

$activeNames = [];
foreach ($accounts as $index => $account) {
    // is_array/is_string/is_bool là type check O(1); array_key_exists là lookup O(1) kỳ vọng.
    // Chúng kiểm tra record hiện tại, không duyệt lại toàn bộ accounts.
    if (!is_array($account)
        || !array_key_exists('name', $account)
        || !is_string($account['name'])
        || $account['name'] === ''
        || !array_key_exists('active', $account)
        || !is_bool($account['active'])) {
        throw new InvalidArgumentException("Account ở vị trí {$index} sai định dạng.");
    }
    if (!$account['active']) {
        // Tài khoản không hoạt động không thuộc output; bỏ qua record này.
        continue;
    }
    $activeNames[] = $account['name'];
}

echo implode(', ', $activeNames) . PHP_EOL;
// Kết quả mong đợi: An, Chi.
