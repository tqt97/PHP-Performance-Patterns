# Lộ trình học và mở rộng

## Đã có trong repo

1. **Mảng và tập hợp:** index, frequency map, loại trùng giữ thứ tự, membership, null semantics, group-by, filter-map, partition, dừng sớm, chunk và precompute set.
2. **File:** streaming log, CSV và JSONL; xác thực schema và giới hạn một số loại record.
3. **Thuật toán:** binary search, top-K heap, rolling average, merge sorted lists, two-sum, prefix-sum queries và BFS queue bằng cursor.
4. **Đo đạc:** quy trình tối ưu, benchmark scan/index, thời gian và peak memory.

Danh sách chạy được nằm ở [examples](../../examples/README.md), tài liệu theo thứ tự ở [docs index](../README.md).

## Chủ đề có thể bổ sung tiếp

- Bounded cache với TTL/invalidation; queue/deque không cần `array_shift` lặp lại.
- Cursor pagination và backpressure khi đọc nguồn chậm.
- Benchmark focused cho memory copies, generators và nhiều phân bố hit/miss.
- Ví dụ có test input lỗi tự động, khi repo có runner phù hợp.
- Profiling OPcache/JIT/PHP-FPM trên môi trường mô phỏng triển khai.

Mỗi chủ đề mới cần một câu hỏi thực tế, ví dụ chạy độc lập, input/output rõ, validation, độ phức tạp và trade-off. Chỉ đưa kết luận hiệu năng khi đã đo workload cụ thể.
