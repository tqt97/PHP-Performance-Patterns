# Quy trình tối ưu

Tối ưu hiệu năng (performance optimization) là giảm chi phí cần thiết trong khi vẫn giữ kết quả và hành vi đúng. Bắt đầu bằng câu hỏi người dùng/hệ thống đang chờ điều gì, không bắt đầu bằng đổi cú pháp.

## 1. Ghi rõ mục tiêu

- **Latency:** thời gian một request hoặc thao tác hoàn tất.
- **Throughput:** số request hoặc record xử lý mỗi giây.
- **Peak memory:** bộ nhớ cao nhất trong lần chạy.
- **I/O:** thời gian đọc file, database hoặc network.

Đặt giới hạn mong muốn và điều kiện đúng: output, thứ tự, duplicate, lỗi, side effect và dữ liệu được phép thay đổi.

## 2. Mô tả workload

Ghi kích thước, phân bố, tỷ lệ trùng, key thiếu, giá trị rỗng, record xấu và tỷ lệ kết quả cần giữ. Dùng dữ liệu tổng hợp không nhạy cảm hoặc dữ liệu đã được ẩn danh.

## 3. Tìm nút thắt

Tách CPU, memory allocation, file I/O, database và network. Dùng profiler để tìm đoạn nóng; một vòng lặp nhìn có vẻ phức tạp chưa chắc là phần tốn thời gian nhất.

## 4. Chọn thay đổi có lý do

Ưu tiên bỏ truy vấn/công việc lặp, cải thiện thuật toán, đổi cấu trúc dữ liệu, giới hạn dữ liệu sống bằng streaming/chunking, rồi mới giảm bản sao hoặc tối ưu cú pháp. Xem [catalog bài toán](../02-examples/pattern-catalog.md) để tìm ví dụ liên quan.

## 5. Xác thực và giữ hành vi

Kiểm tra key, kiểu, null/rỗng, range và tiền điều kiện. So sánh output trước/sau, bao gồm trường hợp lỗi và input rỗng. Theo dõi các nhánh `continue` và `break` để chắc rằng không bỏ mất record cần thiết hoặc dừng quá sớm. Xem [validation và control flow](../02-examples/validation-and-control-flow.md).

## 6. Đo lại

Đo trên cùng máy, PHP, cấu hình và workload; chạy nhiều lượt, xem median và độ dao động; đo cả thời gian và peak memory. Tính phí dựng index/cache nếu production cũng phải trả phí đó. Hướng dẫn chi tiết: [Benchmark](../04-measurement/benchmarking.md).

## Checklist

- Có vòng lặp lồng nhau hoặc tìm kiếm lặp trên cùng dữ liệu không?
- Có cần toàn bộ kết quả, hay có thể dừng sớm?
- Có đọc hết file/response vào một biến không?
- Có mảng trung gian không cần thiết không?
- Có thể lọc/tổng hợp tại database thay vì tải về PHP không?
- So sánh có giữ nguyên type, key, order và duplicate không?
- Đã đo cả memory và chi phí khởi tạo cấu trúc mới chưa?
