<?php

declare(strict_types=1);

// Bài toán: tìm nhiều user theo ID nhưng vẫn giữ thứ tự ID được yêu cầu.
// Input: danh sách user và ID cần tìm; ID không tồn tại bị bỏ qua.
// Quét lặp: O(q*n) thời gian. Lập map: O(n+q) kỳ vọng, O(n+r) bộ nhớ.
// Trade-off: map tốn RAM; ID trùng thì bản ghi cuối cùng được giữ.
$users = [
    ['id' => 10, 'name' => 'An'],
    ['id' => 20, 'name' => 'Bình'],
    ['id' => 30, 'name' => 'Chi'],
];
$requestedIds = [30, 10, 999];
// array_is_list kiểm tra cấu trúc keys; gọi một lần ở boundary, không lồng vào loop.
if (!array_is_list($users) || !array_is_list($requestedIds)) {
    throw new InvalidArgumentException('Users và requestedIds phải là danh sách liên tiếp.');
}

// Cách cải thiện: lập index theo ID một lượt, sau đó tra cứu.
$byId = [];
$keyOf = static function (int|string $id): string {
    return (is_int($id) ? 'i:' : 's:') . $id;
};
foreach ($users as $user) {
    // is_array/array_key_exists là kiểm tra O(1) cho record hiện tại; cả pass vẫn O(n).
    if (!is_array($user)) {
        throw new InvalidArgumentException('Mỗi user phải là một mảng.');
    }
    if (!array_key_exists('id', $user)) {
        // User thiếu ID không thể tra cứu nên không đưa vào index.
        continue;
    }
    if ((!is_int($user['id']) && !is_string($user['id'])) || $user['id'] === '') {
        throw new InvalidArgumentException('ID user phải là int hoặc string không rỗng.');
    }
    $byId[$keyOf($user['id'])] = $user;
}
$result = [];
foreach ($requestedIds as $id) {
    // array_key_exists trên index hash là O(1) kỳ vọng; q lần tra cứu tổng O(q).
    if ((!is_int($id) && !is_string($id)) || $id === '') {
        throw new InvalidArgumentException('ID tra cứu phải là int hoặc string không rỗng.');
    }
    $key = $keyOf($id);
    if (array_key_exists($key, $byId)) {
        $result[] = $byId[$key];
    } else {
        // ID không tồn tại thì bỏ qua, giữ nguyên thứ tự các kết quả tìm được.
        continue;
    }
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
// Kết quả mong đợi: Chi, An theo đúng thứ tự yêu cầu; ID 999 bị bỏ qua.
