<?php

declare(strict_types=1);

// Bài toán: xử lý iterable lớn theo batch để giới hạn dữ liệu giữ trong RAM.
// Input: 11 ID; batch size là tham số CLI tùy chọn, mặc định là 4.
// Cách gom tất cả vào mảng dùng O(n) RAM.
// Cách cải thiện: tạo batch lần lượt, O(n) thời gian và O(b) RAM.
// Trade-off: batch nhỏ tăng số lần gọi; chọn b theo giới hạn dịch vụ nhận dữ liệu.
$ids = (static function (): Generator {
    for ($i = 1; $i <= 11; ++$i) {
        yield $i;
    }
})();

$rawSize = $argv[1] ?? '4';
$size = filter_var($rawSize, FILTER_VALIDATE_INT);
if ($size === false || $size < 1) {
    throw new InvalidArgumentException('Kích thước batch phải ít nhất là 1.');
}

$chunk = [];
foreach ($ids as $id) {
    $chunk[] = $id;
    // count(array) đọc số phần tử đã lưu sẵn nên O(1); gọi mỗi lượt không làm vòng lặp thành O(n^2).
    if (count($chunk) === $size) {
        echo implode(', ', $chunk) . PHP_EOL;
        // Batch đã được xử lý; bỏ mảng cũ để chỉ giữ batch tiếp theo.
        $chunk = [];
    }
}
if ($chunk !== []) {
    echo implode(', ', $chunk) . PHP_EOL;
}
// Với batch size mặc định 4: 1..4, 5..8, 9..11; mỗi dòng là một batch.
