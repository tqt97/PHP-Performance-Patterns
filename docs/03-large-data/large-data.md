# Dữ liệu lớn và giới hạn bộ nhớ

Kích thước file trên đĩa không bằng peak memory trong PHP. Mảng có overhead theo phần tử; decode JSON/CSV còn tạo string, zval và cấu trúc lồng nhau. Đo `memory_get_peak_usage(true)` trên dữ liệu đại diện.

## Đọc theo luồng

`fopen` cùng `fgets`/`fgetcsv` xử lý từng record, thay vì giữ cả file. Generator có thể nối nguồn dữ liệu với consumer theo nhu cầu, nhưng output tích lũy vào mảng vẫn làm RAM tăng theo output.

Các ví dụ `stream_large_file.php` và `stream_jsonl.php` giới hạn một dòng 1 MiB. Ví dụ CSV dùng `fgetcsv` để giữ quy tắc quoted field; CSV record có thể nhiều dòng vật lý và record dài nhất vẫn cần RAM. Tính thêm giới hạn record nếu định dạng và hợp đồng dữ liệu cho phép.

## Chunking

`chunk_iterable.php` giữ tối đa một batch cỡ `b`. Batch nhỏ làm tăng số lần gọi downstream; batch lớn tăng peak memory, latency và rủi ro timeout. Chọn size dựa trên giới hạn thực tế; nếu có retry, xử lý batch nên idempotent hoặc có checkpoint tiến độ.

## Giới hạn đầu vào

- Kiểm tra file tồn tại/đọc được, schema, type, key bắt buộc và số cột.
- Giới hạn record/dòng khi định dạng có ranh giới phù hợp.
- Xác định cách phản ứng với record lỗi: dừng và báo vị trí, cách ly record, hay bỏ qua theo chính sách tường minh.
- Đặt `memory_limit`, timeout và giới hạn tổng input theo cách triển khai; giới hạn dòng riêng không thay thế giới hạn tổng file.
- Đảm bảo file handle được đóng khi parse lỗi, ví dụ dùng `finally`.

## Tránh bản sao

`array_map`, `array_filter`, `array_values` và `array_merge` có thể tạo mảng trung gian. Một vòng lặp có thể giảm số cấu trúc sống cùng lúc, nhưng generator cũng có chi phí và không phải lúc nào cũng nhanh hơn. Đo cả thời gian lẫn peak memory.

## Database và I/O

Nếu dữ liệu ở MySQL/PostgreSQL, ưu tiên `WHERE`, index, `ORDER BY`, `LIMIT` và aggregate tại nguồn. Với offset rất sâu, cân nhắc keyset/cursor pagination và tính nhất quán khi dữ liệu đổi trong lúc đọc. Tách thời gian CPU khỏi chờ filesystem/database/network.

## Đọc tiếp

- [Catalog các bài tập dữ liệu lớn](../02-examples/pattern-catalog.md)
- [Benchmark](../04-measurement/benchmarking.md)
