# Checklist chất lượng cho từng bài

Dùng checklist này trước khi thêm bài, sửa thuật toán hoặc commit. Mục tiêu là kiểm tra tính đúng đắn và khả năng học/tự chạy trước khi bàn về hiệu năng.

## Rule bắt buộc

1. **Tên và vấn đề rõ ràng:** tên file nói đúng bài toán; comment đầu file nêu vấn đề, cách xử lý và khi nào cách đó hữu ích.
2. **Hợp đồng input/output:** nêu kiểu, cấu trúc, giá trị rỗng/null, key thiếu, thứ tự, duplicate, giới hạn và hành vi khi dữ liệu sai; ghi output mẫu có thể đối chiếu.
3. **Validation đúng chỗ:** kiểm tra tiền điều kiện trước khi thuật toán phụ thuộc vào chúng. Với early stop, xác định rõ chỉ kiểm tra prefix hay phải kiểm tra toàn input.
4. **Luồng đọc được:** comment đặt ngay trước `continue`/`break` giải thích record bị bỏ qua hoặc điều kiện đã đủ để dừng.
5. **Complexity trung thực:** ghi cả validation/setup lẫn thuật toán; phân biệt expected với worst-case; tính preprocessing và bước sắp xếp output.
6. **Chi phí hàm trong loop:** nói rõ hàm quét dữ liệu (ví dụ `in_array`) hay chỉ kiểm tra metadata/hash kỳ vọng O(1) (ví dụ `count` trên PHP array, lookup key). Không gán độ phức tạp chỉ dựa trên việc hàm nằm trong loop.
7. **Bộ nhớ và giới hạn:** tính output, index, buffer và record lớn vào RAM; giới hạn input không được mô tả như giới hạn tổng file.
8. **Bảo toàn hành vi:** kiểm tra key int/string, null, kiểu dữ liệu, duplicate, thứ tự và không sửa input ngoài ý muốn.
9. **Khả năng chạy độc lập:** mỗi bài có một lệnh chạy, dữ liệu mẫu nhỏ/không nhạy cảm, không phụ thuộc thứ tự chạy bài khác.
10. **Docs đồng bộ:** cập nhật catalog, index, README, notes theo nhóm và CHANGELOG khi nội dung thay đổi.
11. **Kiểm tra trước commit:** khi có PHP, chạy `php -l` cho mọi PHP file liên quan và `php tests/run.php`; chạy từng ví dụ để đối chiếu output. Nếu không có PHP, ghi rõ chỉ review tĩnh và không tuyên bố runtime đã qua.
12. **Git review:** kiểm tra `git status`, diff đầy đủ (kể cả file mới), whitespace và scope trước commit. Không commit khi chưa xem được diff.

## Kết quả rà soát hiện tại

Rà soát tĩnh theo 12 rule ở trên; trạng thái **Đạt tĩnh** nghĩa là source/docs đã được đọc và đối chiếu, không thay thế chạy PHP.

| Nhóm | Bài | Kết quả |
| --- | --- | --- |
| Mảng và tập hợp | `avoid_in_array_in_loop.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `chunk_iterable.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `count_frequency.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `filter_map_one_pass.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `group_by_key.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `isset_vs_array_key_exists.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `lookup_index.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `membership_set.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `partition_once.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `stop_when_found.php` | Đạt tĩnh; runtime chưa chạy |
| Mảng và tập hợp | `unique_preserve_order.php` | Đạt tĩnh; runtime chưa chạy |
| File và dữ liệu lớn | `stream_csv.php` | Đạt tĩnh; runtime chưa chạy |
| File và dữ liệu lớn | `stream_jsonl.php` | Đạt tĩnh; runtime chưa chạy |
| File và dữ liệu lớn | `stream_large_file.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `binary_search.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `breadth_first_cursor.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `merge_sorted_lists.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `prefix_sum_queries.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `sliding_window_average.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `top_k_largest.php` | Đạt tĩnh; runtime chưa chạy |
| Tìm kiếm và thuật toán | `two_sum.php` | Đạt tĩnh; runtime chưa chạy |

### Lưu ý còn lại

- `stop_when_found.php` cố ý chỉ xác thực phần tử đã đọc; suffix sau điểm dừng chưa được kiểm tra. Đây là một phần hợp đồng, không phù hợp nếu cần xác thực toàn bộ payload trước khi dùng.
- `stream_csv.php` dùng parser CSV chuẩn `fgetcsv`; parser phù hợp với CSV thông thường nhưng ví dụ không tự áp đặt một grammar nghiêm ngặt để phát hiện mọi dạng quote sai. Cần validator riêng nếu dữ liệu đòi hỏi từ chối cú pháp malformed theo một chuẩn nghiêm ngặt.
- Các ví dụ không có harness kiểm thử riêng từng input lỗi; dữ liệu mẫu và guard trong code giúp minh họa hợp đồng. Nên thêm test tự động cho một bài khi bài đó được mở rộng thành API dùng chung.
- Kiểm tra `php -l`, chạy 21 script và `php tests/run.php` đang chờ môi trường có PHP CLI. Git review/commit cũng đang chờ checkout có thư mục `.git`.
