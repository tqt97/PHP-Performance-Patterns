# AGENTS.md

## Mục tiêu

Phát triển tài liệu và ví dụ thực hành về tối ưu hiệu năng PHP thuần, ưu tiên tính đúng đắn, đo đạc và khả năng giải thích.

## Quy tắc bắt buộc

- Hỗ trợ PHP 8.1+; không thêm dependency nếu ví dụ có thể dùng PHP chuẩn.
- Không khẳng định một cách viết nhanh hơn nếu chưa đo trên workload cụ thể.
- Mọi ví dụ phải nêu đầu vào, kết quả mong đợi, trade-off và độ phức tạp thời gian/bộ nhớ.
- Không sửa đổi dữ liệu đầu vào ngoài ý muốn; xử lý key, kiểu dữ liệu và giá trị rỗng rõ ràng.
- Với dữ liệu lớn, xem xét peak memory, streaming, chunking và giới hạn đầu vào.
- Không đưa thông tin nhạy cảm, secret hay dữ liệu người dùng vào benchmark.
- Giữ tài liệu tiếng Việt, thuật ngữ tiếng Anh có giải nghĩa lần đầu.

## Quy trình thay đổi

1. Đọc `CODEX.md`, `CONTRIBUTING.md` và tài liệu liên quan.
2. Thêm ví dụ tối thiểu có thể chạy độc lập.
3. Cập nhật catalog, README và CHANGELOG khi thêm/chỉnh nội dung.
4. Chạy `php -l` trên PHP files và `php tests/run.php` khi môi trường có PHP.
5. Ghi rõ nếu chưa thể chạy kiểm tra do thiếu PHP; không tuyên bố đã kiểm chứng runtime.
