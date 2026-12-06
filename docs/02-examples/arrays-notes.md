# Mẹo và bẫy: mảng và tập hợp

Mỗi mục bổ sung lưu ý ngoài comment trong code. Danh sách chạy: [examples](../../examples/README.md#1-mảng-và-tập-hợp). Chi phí các hàm trong loop: [function costs](function-costs-in-loops.md).

## `lookup_index.php`

- Prefix `i:`/`s:` ngăn ID integer `10` đụng ID string `"10"`; PHP array có quy tắc ép một số string key số thành int.
- ID trùng ghi đè bản ghi trước bằng bản ghi cuối. Nếu muốn bản ghi đầu thắng, chỉ thêm khi key chưa có.
- Index tốn RAM O(n); ít query thì quét trực tiếp có thể dễ và đủ nhanh.
- Input rỗng hợp lệ: index/result rỗng. ID rỗng bị từ chối, ID thiếu trên record bị bỏ qua.

## `count_frequency.php`

- Record thiếu `type` được bỏ qua; type sai hoặc chuỗi rỗng bị từ chối.
- Bộ đếm gộp theo string chính xác; nếu phân biệt hoa thường không mong muốn, chuẩn hóa trước và nêu locale/Unicode policy.
- Kết quả giữ một counter mỗi loại khác nhau, không giữ một entry cho mọi event.
- List rỗng tạo kết quả rỗng; chuỗi type rỗng bị báo lỗi để tránh nhóm không tên.

## `unique_preserve_order.php`

- Prefix type phân biệt `3` với `"3"`; chuỗi rỗng là giá trị hợp lệ.
- Mảng PHP có thể cast string số thành integer key, nhưng prefix khiến key ở đây luôn có dạng string không số.
- Chỉ dùng trên int/string; object/array cần quy tắc equality/hash rõ hơn.

## `membership_set.php`

- Query trả về cùng thứ tự đầu vào; set chỉ dùng để kiểm tra tồn tại.
- Prefix type giúp int/string khác nhau. Set đổi thời gian lặp lấy thêm O(n) bộ nhớ.
- Numeric string được coi là string vì input đã giới hạn type.
- Query rỗng tạo output rỗng; mã string rỗng bị từ chối, mã int `7` khác string `"7"`.
- Hash set kỳ vọng O(1) lookup, nhưng dựng set và giữ output đều dùng RAM.

## `avoid_in_array_in_loop.php`

- Strict `true` giúp `"7"` không bị coi là int `7`.
- `in_array` scan tuần tự; trong loop query tạo O(n*q). `array_fill_keys` trả phí một lượt dựng set rồi lookup kỳ vọng O(1).
- `array_fill_keys` tuân theo quy tắc key PHP; ví dụ chỉ chứa string codes, không trộn integer code vào cùng namespace.
- Bộ dữ liệu nhỏ có thể khiến scan đơn giản hơn; complexity không thay benchmark.

## `isset_vs_array_key_exists.php`

- `isset($map[$key])` là false khi key có value null; `array_key_exists` trả true.
- `isset` vẫn true với value `false` hoặc `0`; nó không phải phép kiểm tra truthiness.
- Chọn đúng trước khi tối ưu cache miss/hit, nếu không null hit có thể bị tính nhầm là miss.

## `group_by_key.php`

- Giữ nguyên thứ tự nhân viên trong mỗi nhóm.
- Record không phải array bị từ chối; department thiếu/sai kiểu/rỗng bị bỏ qua theo policy của bài.
- Kết quả giữ toàn bộ record, do đó vẫn cần O(n) RAM.
- Department là string; nếu domain dùng mã numeric string, nhớ PHP có thể chuyển string dạng số thành integer array key.


## `filter_map_one_pass.php`

- Chỉ tên active được đưa vào output; record không active bị bỏ qua.
- Một lượt tránh mảng filter trung gian, nhưng output vẫn tốn O(r) RAM.
- Không mutate record gốc. Nếu output nhỏ và có thể stream thẳng consumer, có thể dùng generator nhưng cần đo.

## `partition_once.php`

- Hai bucket cùng chứa toàn bộ record, nên tổng output vẫn O(n) RAM.
- Thứ tự trong mỗi bucket được giữ; id thiếu/sai kiểu và paid không boolean bị từ chối.
- Nếu consumer xử lý xong từng record ngay, có thể xử lý theo nhánh mà không giữ hai bucket.

## `stop_when_found.php`

- Dừng khi câu trả lời có/không đã chắc chắn; suffix không đọc và không validate.
- Nếu chính sách cần kiểm tra toàn bộ dữ liệu trước, validate tại boundary rồi tính pass đó vào thời gian tổng.
- Không dùng khi cần toàn bộ match hoặc cần tổng hợp cả list.

## `chunk_iterable.php`

- Batch size CLI phải là integer dương; batch cuối có thể ngắn.
- `count($chunk)` với array là O(1) cho mỗi ID, nên không làm vòng lặp O(n²). Xem [function costs](function-costs-in-loops.md).
- Chỉ đảm bảo bộ nhớ của chunk; nếu callback tích lũy output, RAM vẫn tăng theo output.

