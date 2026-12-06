# Hướng dẫn cho Codex

- Trước khi sửa, xác định bài toán, giới hạn dữ liệu, mục tiêu đo (thời gian, peak memory, throughput) và hành vi cần giữ nguyên.
- Không biến benchmark tổng hợp thành kết luận phổ quát. Ghi PHP version, quy mô, số lần chạy và giới hạn so sánh.
- Ưu tiên thay đổi thuật toán/cấu trúc dữ liệu trước tối ưu cú pháp.
- Với dữ liệu lớn, kiểm tra cả bộ nhớ và thời gian; tránh tạo nhiều bản sao mảng vô tình.
- Mỗi pattern cần có: vấn đề, dấu hiệu, cách ngây thơ, cách cải thiện, giải thích, độ phức tạp, trường hợp không nên dùng, ví dụ và cách đo.
- Mỗi ví dụ cần xác thực input theo hợp đồng; comment ngay trước `continue`/`break` nêu rõ lý do bỏ record hoặc điều kiện dừng. Ghi chú nếu early stop cố ý không xác thực suffix.
- Chỉ dùng tính năng tương thích PHP 8.1+; ghi chú khác biệt phiên bản khi cần.
- Không tuyên bố ví dụ đã chạy nếu chưa thực thi trên PHP.
