# Benchmark và đo đạc

Benchmark là phép đo có chủ đích trên workload cụ thể. Không dùng một lần chạy tổng hợp để kết luận rằng một cú pháp hoặc thuật toán luôn nhanh hơn.

## Benchmark hiện có

```bash
php bin/benchmark.php --size=100000 --runs=5
```

Script tạo các row và ID tổng hợp, rồi so nested scan với lập index và lookup. Nó tính thời gian lập index vào nhánh index, in median đơn giản và peak memory của tiến trình. Nested scan tăng rất nhanh; bắt đầu size nhỏ và không tăng quá lớn.

## Quy trình đo

1. Ghi PHP version, OS/máy, ini quan trọng, workload, kích thước và tỷ lệ hit/miss.
2. So sánh cùng kết quả đúng, cùng input và cùng điều kiện máy.
3. Chạy nhiều lần, có warm-up nếu runtime/caching làm lần đầu khác; dùng median và xem độ dao động.
4. Đo riêng phần CPU, I/O, xây index/cache và peak memory.
5. Chạy nhiều kích thước để thấy xu hướng. Đo cả dữ liệu nhỏ vì setup cost có thể lấn lợi ích.
6. Lặp lại trên môi trường gần production trước khi quyết định.

## Công cụ PHP

- `hrtime(true)` cho elapsed time độ phân giải cao.
- `memory_get_usage(true)` và `memory_get_peak_usage(true)` cho bộ nhớ cấp phát.
- Profiler phù hợp (ví dụ Xdebug) để tìm function/stack nóng; đừng tối ưu dựa vào đoán.

## Giới hạn và an toàn

Benchmark repo dùng input giả, không chứa dữ liệu người dùng. Không chạy workload nặng trên production. Giữ benchmark ngắn, lặp có giới hạn và ghi rõ nếu chỉ là microbenchmark. Thời gian phụ thuộc CPU, PHP, OPcache/JIT, tải nền, allocator và phân bố input.

Các script trong `examples/` là bài giải thích, không phải harness benchmark. Nếu so hai cách, tạo workload riêng, xác nhận output hai phía trước, rồi mới đo.
