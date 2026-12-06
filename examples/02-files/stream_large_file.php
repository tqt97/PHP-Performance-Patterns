<?php

declare(strict_types=1);

// Bài toán: đếm dòng ERROR trong log lớn mà không nạp toàn file vào RAM.
// Input: đường dẫn file CLI; mặc định dùng sample.log. File phải đọc được.
// Cách nạp cả file tốn O(N) bộ nhớ; fgets đọc O(N) thời gian, giữ tối đa một dòng.
// Giới hạn dòng 1 MiB; trade-off là dòng dài hơn bị từ chối để chặn record bất thường.
$path = $argv[1] ?? __DIR__ . '/sample.log';
if (!is_file($path) || !is_readable($path)) {
    throw new RuntimeException("File không tồn tại hoặc không đọc được: {$path}");
}

$handle = fopen($path, 'rb');
if ($handle === false) {
    throw new RuntimeException("Không thể mở file: {$path}");
}

$errors = 0;
$maxLineBytes = 1_048_576;
try {
    while (($line = fgets($handle, $maxLineBytes + 2)) !== false) {
        // strlen đọc độ dài đã lưu O(1); str_contains scan dòng hiện tại, tổng O(N) byte.
        if (strlen($line) > $maxLineBytes) {
            throw new RuntimeException("Dòng log vượt giới hạn {$maxLineBytes} byte.");
        }
        if (str_contains($line, 'ERROR')) {
            ++$errors;
        }
    }
    if (!feof($handle)) {
        throw new RuntimeException("Lỗi khi đọc file: {$path}");
    }
} finally {
    // Luôn đóng file, kể cả khi đọc lỗi hoặc record vượt giới hạn.
    fclose($handle);
}

printf("Số dòng ERROR: %d; peak memory: %.2f MiB\n", $errors, memory_get_peak_usage(true) / 1048576);
// Với examples/02-files/sample.log, kết quả mong đợi là 1.
