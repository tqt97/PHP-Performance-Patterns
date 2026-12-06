<?php

declare(strict_types=1);

// Bài toán: gom nhân viên theo phòng ban trong một lượt xử lý.
// Input: list record array; department thiếu, rỗng hoặc sai kiểu sẽ bị bỏ qua.
// Cách lọc toàn danh sách cho từng phòng ban có thể tốn O(n*k).
// Map nhóm xử lý O(n) kỳ vọng, giữ các record kết quả nên cần O(n) bộ nhớ.
// Trade-off: output cần giữ toàn bộ record đã gom nên không giảm RAM theo n.
// Record thiếu department, sai kiểu hoặc rỗng bị bỏ qua; input gốc không bị sửa.
$employees = [
    ['name' => 'An', 'department' => 'engineering'],
    ['name' => 'Bình', 'department' => 'sales'],
    ['name' => 'Chi', 'department' => 'engineering'],
    ['name' => 'Dũng'],
    ['name' => 'Em', 'department' => ''],
];
// Kiểm tra list một lần ngoài vòng lặp; worst-case O(n), thường có fast path cho list packed.
if (!array_is_list($employees)) {
    throw new InvalidArgumentException('Employees phải là danh sách liên tiếp.');
}
$groups = [];
foreach ($employees as $employee) {
    // is_array và array_key_exists chỉ kiểm tra record/key hiện tại, O(1) kỳ vọng mỗi lượt.
    if (!is_array($employee)) {
        throw new InvalidArgumentException('Mỗi employee phải là một mảng.');
    }
    if (!array_key_exists('department', $employee) || !is_string($employee['department']) || $employee['department'] === '') {
        // Không có tên nhóm hợp lệ thì không thể xếp record vào nhóm nào.
        continue;
    }
    $groups[$employee['department']][] = $employee;
}

print_r($groups);
// Kết quả mong đợi: engineering có An, Chi; sales có Bình.
