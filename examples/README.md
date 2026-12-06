# Examples theo nhóm

Chạy các lệnh từ thư mục gốc. Mỗi file PHP có dữ liệu mẫu riêng, không cần Composer và không gọi `src/`. File, kiểu dữ liệu, giới hạn và điều kiện đầu vào được kiểm tra trong từng ví dụ. Xem comment đầu file để biết kết quả mong đợi, độ phức tạp và trade-off.

## 1. Mảng và tập hợp

Thư mục: `examples/01-arrays/`.

| Bài toán | Vấn đề → cách xử lý | Lệnh |
| --- | --- | --- |
| Tra nhiều user theo ID | Quét lại danh sách cho từng ID → lập index một lần | `php examples/01-arrays/lookup_index.php` |
| Đếm loại sự kiện | Đếm lại theo từng loại → frequency map trong một lượt | `php examples/01-arrays/count_frequency.php` |
| Loại trùng, giữ thứ tự và kiểu | So sánh nhiều cặp → set khóa có type prefix | `php examples/01-arrays/unique_preserve_order.php` |
| Kiểm tra nhiều mã | Quét danh sách cho từng query → lập set một lần | `php examples/01-arrays/membership_set.php` |
| Tránh `in_array` trong loop | Mỗi query scan lại list → dựng set rồi tra key | `php examples/01-arrays/avoid_in_array_in_loop.php` |
| Kiểm tra key có value null | `isset` gộp null với miss → dùng `array_key_exists` | `php examples/01-arrays/isset_vs_array_key_exists.php` |
| Gom record theo phòng ban | Lọc lại input cho từng nhóm → gom bằng map trong một lượt | `php examples/01-arrays/group_by_key.php` |
| Lọc và chuyển đổi | Tạo mảng trung gian khi filter rồi map → xử lý một lượt | `php examples/01-arrays/filter_map_one_pass.php` |
| Chia record thành hai nhóm | Lọc cùng input hai lần → phân nhánh một lượt | `php examples/01-arrays/partition_once.php` |
| Chỉ cần biết có kết quả | Tiếp tục duyệt sau khi có câu trả lời → dừng sớm | `php examples/01-arrays/stop_when_found.php` |
| Xử lý iterable theo batch | Giữ toàn bộ dữ liệu → chỉ giữ một chunk | `php examples/01-arrays/chunk_iterable.php [batch-size]` |

## 2. File và dữ liệu lớn

Thư mục: `examples/02-files/`.

| Bài toán | Vấn đề → cách xử lý | Lệnh |
| --- | --- | --- |
| Đếm lỗi trong log | Nạp cả file → `fgets` từng dòng, giới hạn dòng 1 MiB | `php examples/02-files/stream_large_file.php [log-path]` |
| Cộng cột amount trong CSV | Nạp mọi record → `fgetcsv` tuần tự, kiểm schema | `php examples/02-files/stream_csv.php [csv-path]` |
| Cộng amount trong JSONL | Nạp toàn file → decode từng dòng và giới hạn record 1 MiB | `php examples/02-files/stream_jsonl.php [jsonl-path]` |

CSV và JSONL mẫu nằm cùng thư mục với script. Khi truyền file khác, script kiểm tra đường dẫn, cấu trúc và giá trị thay vì bỏ qua dữ liệu sai.

## 3. Tìm kiếm và thuật toán

Thư mục: `examples/03-algorithms/`.

| Bài toán | Vấn đề → cách xử lý | Lệnh |
| --- | --- | --- |
| Tìm ID trong list đã sort | Quét tuần tự → binary search | `php examples/03-algorithms/binary_search.php` |
| Lấy K số lớn nhất | Sắp xếp toàn bộ → giữ heap kích thước K | `php examples/03-algorithms/top_k_largest.php` |
| Trung bình trượt | Tính lại tổng mỗi cửa sổ → rolling sum | `php examples/03-algorithms/sliding_window_average.php` |
| Gộp hai list đã sort | Nối rồi sort → merge hai con trỏ | `php examples/03-algorithms/merge_sorted_lists.php` |
| Tìm cặp có tổng bằng target | Thử mọi cặp → tra complement bằng hash map | `php examples/03-algorithms/two_sum.php` |
| Nhiều truy vấn tổng đoạn | Quét lại mỗi đoạn → tiền tố tổng (prefix sum) | `php examples/03-algorithms/prefix_sum_queries.php` |
| Duyệt graph theo chiều rộng | `array_shift` dời queue lặp lại → dùng cursor head/tail | `php examples/03-algorithms/breadth_first_cursor.php` |

## Chạy và kiểm tra

Chạy từng file riêng để đọc output và thử thay input. Ví dụ nhận tham số file hoặc batch size ghi cú pháp ngay trong bảng và trong code. Các ví dụ không phải benchmark; so sánh hiệu năng cần workload riêng và nhiều lần đo.

Điều hướng tài liệu: [mục lục docs](../docs/README.md) · [catalog độ phức tạp](../docs/02-examples/pattern-catalog.md) · [hướng dẫn validation](../docs/02-examples/validation-and-control-flow.md).

Mẹo và bẫy theo từng file: [mảng/tập hợp](../docs/02-examples/arrays-notes.md) · [file](../docs/02-examples/files-notes.md) · [thuật toán](../docs/02-examples/algorithms-notes.md) · [chi phí hàm trong loop](../docs/02-examples/function-costs-in-loops.md).
