# Validation và luồng điều khiển

Validation là kiểm tra đầu vào trước khi thuật toán dựa vào giả định. Nó giúp ví dụ giải thích được hành vi sai định dạng và tránh kết quả sai âm thầm.

## Checklist đầu vào

1. **Cấu trúc:** list liên tiếp hay map; record có phải array không; query có đúng số trường không.
2. **Kiểu:** ID, amount, cờ boolean, key nhóm và target đúng kiểu chưa. Không ép kiểu ngầm nếu làm thay đổi ngữ nghĩa.
3. **Thiếu và rỗng:** key không tồn tại khác với `null`, `0`, `false` hoặc chuỗi rỗng. Chọn rõ: bỏ qua, coi là hợp lệ hay báo lỗi.
4. **Miền giá trị:** batch/window/K dương và trong giới hạn; số float hữu hạn; phép cộng/trừ không tràn kiểu số.
5. **Tiền điều kiện:** binary search và merge cần input đã sort; xác thực trước khi áp dụng thuật toán.
6. **File/record:** kiểm tra đường dẫn và quyền đọc, header, số cột, parse lỗi, kích thước record và kết thúc đọc.
7. **Hành vi:** giữ thứ tự, duplicate, type và input gốc; lỗi phải đủ rõ để tìm record hỏng.

Validation cũng tốn thời gian. Khi nó quét input trước thuật toán, hãy ghi chi phí ấy riêng. Ví dụ binary search kiểm tra list đã sort trong `O(n)`, còn bước tìm sau đó là `O(log n)`.

## Chọn `continue` hay báo lỗi

Dùng `continue` khi record không thuộc kết quả theo quy tắc đã nêu, ví dụ record không có key tùy chọn để đếm hoặc user thiếu ID để lập index. Đặt comment ngay trên lệnh để giải thích vì sao bỏ record.

Báo lỗi khi record vi phạm hợp đồng bắt buộc, như amount không phải số, query sai chỉ số hoặc danh sách tìm kiếm chưa sort. Không bỏ qua lỗi schema âm thầm vì tổng hoặc kết quả sẽ sai mà khó nhận ra.

## Chọn `break` hay tiếp tục

Dùng `break` khi yêu cầu đã được trả lời hoặc dữ liệu còn lại không thể thay đổi kết quả. `stop_when_found.php` dừng khi đã biết có phần tử vượt ngưỡng; `two_sum.php` dừng khi gặp cặp hợp lệ. Comment trước `break` nêu điều kiện hoàn tất.

Early stop có nghĩa là suffix không được xử lý hoặc validate. Nếu toàn bộ input phải được xác thực trước vì yêu cầu nghiệp vụ, hãy validate tại ranh giới nhận dữ liệu trước khi chạy thuật toán và tính chi phí lượt đó vào phép đo.

Không dừng sớm nếu cần tất cả kết quả, cần tổng hợp toàn bộ input, hoặc thứ tự/ưu tiên yêu cầu xem xét record phía sau.

## Luồng file

Đặt `fclose` trong `finally` để handle được đóng cả khi parse lỗi. Với JSON, dùng `JSON_THROW_ON_ERROR`; với CSV, xác thực header và số trường. Đặt giới hạn record khi định dạng cho phép. `fgetcsv` có thể đọc quoted field nhiều dòng, nên giới hạn theo từng physical line cần cân nhắc ngữ nghĩa CSV.
