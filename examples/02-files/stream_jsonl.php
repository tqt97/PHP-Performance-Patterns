<?php

declare(strict_types=1);

// Bài toán: cộng amount trong file JSONL lớn, mỗi dòng là một JSON record.
// Input: record có id không rỗng và amount là số hữu hạn; dòng tối đa 1 MiB.
// Đọc tuần tự cần O(N) thời gian và tối đa O(1 MiB) cho một dòng/record.
// Trade-off: record lỗi làm dừng chương trình và báo vị trí; tổng cộng dồn phải hữu hạn.
$path = $argv[1] ?? __DIR__ . '/payments.jsonl';
if (!is_file($path) || !is_readable($path)) {
    throw new RuntimeException("JSONL không tồn tại hoặc không đọc được: {$path}");
}
$handle = fopen($path, 'rb');
if ($handle === false) {
    throw new RuntimeException("Không thể mở JSONL: {$path}");
}

$maxLineBytes = 1_048_576;
$recordCount = 0;
$total = 0.0;
try {
    while (($line = fgets($handle, $maxLineBytes + 2)) !== false) {
        ++$recordCount;
        if (strlen($line) > $maxLineBytes) {
            throw new RuntimeException("Record {$recordCount} vượt {$maxLineBytes} byte.");
        }
        try {
            $record = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException("JSON không hợp lệ ở record {$recordCount}.", 0, $exception);
        }
        // is_array/is_string/array_key_exists/is_finite là O(1) cho field hiện tại;
        // json_decode và đọc line tốn theo độ dài record, tổng vẫn theo byte input O(N).
        if (!is_array($record)
            || !isset($record['id'])
            || !is_string($record['id'])
            || $record['id'] === ''
            || !array_key_exists('amount', $record)
            || (!is_int($record['amount']) && !is_float($record['amount']))
            || !is_finite((float) $record['amount'])) {
            throw new RuntimeException("Schema không hợp lệ ở record {$recordCount}.");
        }
        $total += $record['amount'];
        // is_finite kiểm tra scalar O(1); JSON decode/đọc byte là phần theo kích thước record.
        if (!is_finite($total)) {
            throw new RuntimeException('Tổng amount vượt miền số hữu hạn.');
        }
    }
    if (!feof($handle)) {
        throw new RuntimeException("Lỗi khi đọc JSONL: {$path}");
    }
} finally {
    // Giải phóng handle trên cả đường chạy thành công và khi record lỗi.
    fclose($handle);
}

printf("Số record: %d; tổng amount: %.2f\n", $recordCount, $total);
// Với payments.jsonl đi kèm: 3 record, tổng 39.75.
