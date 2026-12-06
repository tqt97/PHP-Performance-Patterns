<?php

declare(strict_types=1);

// Bài toán: tính tổng cột amount của CSV lớn mà không giữ mọi dòng trong RAM.
// Input: CSV có header id,amount; ID không rỗng, amount hữu hạn; record lỗi bị báo.
// Cách nạp toàn bộ: O(N) bộ nhớ; đọc từng record: O(N) thời gian, O(L) bộ nhớ.
// Trade-off: tổng cộng dồn O(1) RAM; một CSV record dài vẫn phải nằm trọn trong RAM.
$path = $argv[1] ?? __DIR__ . '/orders.csv';
if (!is_file($path) || !is_readable($path)) {
    throw new RuntimeException("CSV không tồn tại hoặc không đọc được: {$path}");
}
$handle = fopen($path, 'rb');
if ($handle === false) {
    throw new RuntimeException("Không thể mở CSV: {$path}");
}

$total = 0.0;
try {
    // Header có h cột; in_array/array_unique/array_search quét header O(h) một lần,
    // không chạy lại trên toàn header cho từng record CSV.
    $header = fgetcsv($handle, null, ',', '"', '');
    if ($header === false || !in_array('id', $header, true) || !in_array('amount', $header, true)) {
        throw new RuntimeException('CSV cần header id,amount.');
    }
    foreach ($header as $column) {
        if (!is_string($column) || $column === '') {
            throw new RuntimeException('Tên cột CSV phải là chuỗi không rỗng.');
        }
    }
    if (count($header) !== count(array_unique($header))) {
        throw new RuntimeException('CSV không được có tên cột trùng.');
    }
    $idIndex = array_search('id', $header, true);
    $amountIndex = array_search('amount', $header, true);
    if ($idIndex === false || $amountIndex === false) {
        throw new RuntimeException('Không xác định được vị trí cột id/amount.');
    }
    $recordNumber = 1;
    while (($row = fgetcsv($handle, null, ',', '"', '')) !== false) {
        ++$recordNumber;
        // count(array) O(1); các type/finite checks kiểm tra field hiện tại, O(1) mỗi record.
        if (count($row) !== count($header)) {
            throw new RuntimeException("Số cột không khớp ở record {$recordNumber}.");
        }
        if (!is_string($row[$idIndex]) || $row[$idIndex] === '' || !is_numeric($row[$amountIndex]) || !is_finite((float) $row[$amountIndex])) {
            throw new RuntimeException("ID hoặc amount không hợp lệ ở record {$recordNumber}.");
        }
        $total += (float) $row[$amountIndex];
        if (!is_finite($total)) {
            throw new RuntimeException('Tổng amount vượt miền số hữu hạn.');
        }
    }
    if (!feof($handle)) {
        throw new RuntimeException('Gặp lỗi khi đọc CSV trước khi tới cuối file.');
    }
} finally {
    // Đóng file cả khi cấu trúc record hoặc dữ liệu amount không hợp lệ.
    fclose($handle);
}

printf("Tổng amount: %.2f\n", $total);
// Chạy: php examples/02-files/stream_csv.php [duong-dan-csv]
// Với orders.csv đi kèm, kết quả mong đợi là 39.75.
