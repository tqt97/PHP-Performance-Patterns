# Mẹo và bẫy: file và dữ liệu lớn

Lệnh chạy và file mẫu: [examples](../../examples/README.md#2-file-và-dữ-liệu-lớn). Luồng đọc: [dữ liệu lớn](../03-large-data/large-data.md).

## `stream_large_file.php`

- `fgets` giữ một dòng; code từ chối dòng trên 1 MiB. Đây là giới hạn record, không phải giới hạn tổng dung lượng file.
- Tìm substring `ERROR` không phân tích severity/token; thay predicate theo định dạng log thực tế.
- `finally` đóng handle cả khi đọc thất bại hoặc record vượt giới hạn.

## `stream_csv.php`

- Header phải có `id` và `amount`, không trùng tên; mỗi record có đúng số cột.
- `fgetcsv` hỗ trợ quoted field có delimiter và newline. Một record nhiều dòng có thể lớn hơn một dòng vật lý và cần nằm trong RAM.
- Các phép `in_array`, `array_unique`, `array_search` chỉ chạy trên header h cột một lần (`O(h)`), không chạy lại trong từng record loop.
- Amount được kiểm tra numeric/hữu hạn rồi cộng bằng float. Tiền tệ cần integer cents hoặc decimal strategy nếu sai số nhị phân không chấp nhận được.
- Chỉ record count được báo trong lỗi; quoted newline khiến record index khác physical line number.

## `stream_jsonl.php`

- JSONL nghĩa là một JSON value/object trên mỗi dòng; file thường kết thúc newline nhưng script vẫn đọc record cuối không có newline.
- `JSON_THROW_ON_ERROR` phân biệt JSON hỏng với JSON `null`; schema bắt buộc id string và amount number hữu hạn.
- Giới hạn 1 MiB tính theo byte, không phải ký tự Unicode. Tổng vẫn có thể mất độ chính xác float hoặc overflow; code báo tổng không hữu hạn.
