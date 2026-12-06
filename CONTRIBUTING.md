# Đóng góp

1. Mô tả input, kích thước, mục tiêu hiệu năng và hành vi cần giữ.
2. Mỗi bài mới là một file độc lập dưới đúng nhóm `examples/`; nêu problem, input/output, validation, complexity và trade-off.
3. Kiểm tra type, key thiếu, null/rỗng, range, tiền điều kiện, giới hạn file và overflow khi liên quan.
4. Comment ngay tại mỗi nhánh `continue`/`break` nói rõ record bị bỏ qua hoặc điều kiện đã hoàn tất.
5. Dùng PHP 8.1+, PHP chuẩn; giữ input không bị sửa ngoài ý muốn.
6. Tách thay đổi thuật toán khỏi trình bày để dễ đo; không tuyên bố nhanh hơn nếu chưa đo workload cụ thể.
7. Chạy `php -l` cho PHP files mới/sửa và `php tests/run.php` khi PHP có sẵn; ghi rõ kiểm tra nào chưa chạy được.
8. Nếu thêm benchmark, đo nhiều lần, ghi máy/PHP, warm-up khi phù hợp, median và giới hạn kết luận.
9. Cập nhật [examples index](examples/README.md), catalog, [docs index](docs/README.md), đường dẫn liên quan trong README và `CHANGELOG.md`.

Trước khi commit, đối chiếu từng file với [quality checklist](docs/02-examples/quality-checklist.md), xem toàn bộ `git diff` và ghi rõ các kiểm tra không chạy được.
