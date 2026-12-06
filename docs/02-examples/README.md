# Đọc và viết examples

Mọi bài tập nằm trong `examples/`, được chia theo nhóm và chạy riêng bằng PHP 8.1+ CLI. Danh sách đầy đủ có input/output và lệnh chạy tại [examples/README.md](../../examples/README.md); độ phức tạp và trade-off ở [catalog](pattern-catalog.md).

Notes theo từng file: [mảng/tập hợp](arrays-notes.md), [file/dữ liệu lớn](files-notes.md), [thuật toán](algorithms-notes.md). Nếu đang thắc mắc `count`, `array_is_list` hoặc `array_key_exists` trong vòng lặp, đọc [chi phí hàm trong loop](function-costs-in-loops.md).

Checklist thêm và review bài trước commit: [quality checklist](quality-checklist.md).

## Cách đọc một bài

1. Đọc comment đầu file: tên bài toán, vấn đề, input, kết quả mong đợi, độ phức tạp và trade-off.
2. Tìm chỗ xác thực dữ liệu trước vòng xử lý.
3. Theo luồng vòng lặp: nhánh nào xử lý record, nhánh nào `continue`, điều kiện nào `break`.
4. Chạy đúng câu lệnh ở catalog, sau đó thay input hợp lệ và không hợp lệ để hiểu hành vi.
5. Đối chiếu output với kết quả mong đợi trước khi bàn đến hiệu năng.

## Hợp đồng cho mỗi bài mới

- Một bài toán cụ thể trong một file nhỏ, chạy độc lập.
- Mô tả input, output, cách chậm/dấu hiệu, cách xử lý, độ phức tạp và trade-off.
- Xác thực cấu trúc, kiểu, key thiếu, giá trị rỗng, giới hạn và tiền điều kiện thuật toán.
- Không sửa input gốc ngoài ý muốn; nêu rõ duplicate, thứ tự và hành vi lỗi.
- Đặt comment ngay trước nhánh `continue` hoặc `break` để nói rõ record nào bị bỏ qua hoặc vì sao đã đủ điều kiện dừng.
- Không tuyên bố nhanh hơn nếu chưa đo workload cụ thể.

Chi tiết về kiểm tra input và điểm dừng nằm ở [validation và control flow](validation-and-control-flow.md). Quy trình đo nằm ở [benchmark](../04-measurement/benchmarking.md).
