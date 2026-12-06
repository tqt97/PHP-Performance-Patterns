<?php

declare(strict_types=1);

// Bài toán: duyệt graph theo chiều rộng (BFS) bằng queue.
// array_shift dời/reindex phần tử còn lại; lặp n lần có thể tốn O(n^2).
// Cursor tăng dần đọc queue append-only trong O(V+E), thêm O(V) bộ nhớ.
// Trade-off: queue giữ các node đã enqueue đến hết lượt; visited ngăn lặp vòng.
$graph = [
    'A' => ['B', 'C'],
    'B' => ['D', 'E'],
    'C' => ['F'],
    'D' => [],
    'E' => [],
    'F' => [],
];
$start = 'A';
// array_key_exists kiểm tra một node trong map kỳ vọng O(1).
if (!is_array($graph) || !is_string($start) || !array_key_exists($start, $graph)) {
    throw new InvalidArgumentException('Node bắt đầu không tồn tại trong graph.');
}
foreach ($graph as $node => $neighbors) {
    // array_is_list kiểm tra từng adjacency list; tổng chi phí trên graph là O(E),
    // thay vì O(V*E), vì mỗi danh sách chỉ được kiểm tra đúng một lần.
    if (!is_string($node) || $node === '' || !is_array($neighbors) || !array_is_list($neighbors)) {
        throw new InvalidArgumentException('Graph cần node string và danh sách neighbors.');
    }
    foreach ($neighbors as $neighbor) {
        // array_key_exists là hash lookup O(1) kỳ vọng cho mỗi cạnh.
        if (!is_string($neighbor) || !array_key_exists($neighbor, $graph)) {
            throw new InvalidArgumentException("Neighbor không hợp lệ tại node {$node}.");
        }
    }
}

$queue = [$start];
$head = 0;
$tail = 1;
$visited = [$start => true];
$order = [];
while ($head < $tail) {
    // Đọc theo cursor; không xóa đầu mảng nên các node còn lại không bị dời.
    $node = $queue[$head++];
    $order[] = $node;
    foreach ($graph[$node] as $neighbor) {
        // isset trên visited hash là O(1) kỳ vọng; mỗi cạnh chỉ được xét một lần.
        if (isset($visited[$neighbor])) {
            // Node đã được xếp hàng trước đó; tránh enqueue lặp và vòng graph.
            continue;
        }
        $visited[$neighbor] = true;
        $queue[] = $neighbor;
        ++$tail;
    }
}

echo implode(', ', $order) . PHP_EOL;
// Kết quả mong đợi: A, B, C, D, E, F.
