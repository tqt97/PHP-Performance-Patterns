# Catalog bài toán

`n` là số record/phần tử, `m` là kích thước list thứ hai, `q` là số truy vấn, `r` là số kết quả, `k` là số giá trị/nhóm khác nhau, `b` là batch size, `w` là window size, `V` là số node, `E` là số cạnh, `N` là số byte input, `L` là kích thước record lớn nhất. Độ phức tạp mô tả xu hướng tăng, không dự báo số mili giây.

## Mảng và tập hợp — `examples/01-arrays/`

| File | Vấn đề → cách xử lý | Thời gian; bộ nhớ thêm |
| --- | --- | --- |
| `lookup_index.php` | Tra nhiều ID bằng quét lặp → map theo ID một lần | `O(n+q)` kỳ vọng; `O(n+r)` |
| `count_frequency.php` | Đếm lại cho từng loại → cập nhật frequency map | `O(n)`; `O(k)` |
| `unique_preserve_order.php` | So sánh nhiều cặp → set phân biệt int/string, giữ lần đầu | `O(n)` kỳ vọng; `O(k)` |
| `membership_set.php` | Quét allowed list cho mỗi query → dựng set một lần | `O(n+q)` kỳ vọng; `O(n)` |
| `avoid_in_array_in_loop.php` | Gọi `in_array` cho từng query → dựng set một lần | `O(n+q)` kỳ vọng; `O(n+q)` |
| `isset_vs_array_key_exists.php` | Dùng `isset` nhầm null hit thành miss → kiểm tra key đúng ngữ nghĩa | `O(q)` kỳ vọng; `O(q)` output |
| `group_by_key.php` | Lọc lại input theo mỗi phòng ban → map nhóm một lượt | `O(n)` kỳ vọng; `O(n)` output |
| `filter_map_one_pass.php` | Tạo mảng filter trung gian → kiểm tra và tạo output cùng lượt | `O(n)`; `O(r)` output |
| `partition_once.php` | Lọc input hai lượt → phân nhánh vào hai bucket | `O(n)`; `O(n)` output |
| `stop_when_found.php` | Duyệt hết dù chỉ cần có/không → dừng ở match đầu | `O(n)` worst case; `O(1)` |
| `chunk_iterable.php` | Giữ toàn bộ iterable → giữ một batch tại một thời điểm | `O(n)`; `O(b)` |

Map/set thêm RAM. Hash lookup có chi phí dựng map nên không mặc định có lợi khi input nhỏ hoặc chỉ có rất ít query. Partition/group cần giữ kết quả, do đó memory vẫn có thể `O(n)`.

## File và dữ liệu lớn — `examples/02-files/`

| File | Vấn đề → cách xử lý | Thời gian; bộ nhớ thêm |
| --- | --- | --- |
| `stream_large_file.php` | Nạp log toàn bộ → `fgets` với giới hạn 1 MiB/dòng | `O(N)`; tối đa một dòng 1 MiB |
| `stream_csv.php` | Nạp CSV → `fgetcsv` từng record, xác thực schema | `O(N)`; `O(L)` record lớn nhất |
| `stream_jsonl.php` | Nạp JSONL → decode từng dòng, giới hạn 1 MiB | `O(N)`; tối đa một dòng 1 MiB |

Streaming không giảm tổng byte phải đọc. CSV record có thể trải qua nhiều dòng vật lý nên một record lớn vẫn tốn RAM. Cần kiểm tra dữ liệu và giới hạn phù hợp định dạng.

## Tìm kiếm và thuật toán — `examples/03-algorithms/`

| File | Vấn đề → cách xử lý | Thời gian; bộ nhớ thêm |
| --- | --- | --- |
| `binary_search.php` | Quét list đã sort → chia đôi vùng tìm | Tìm `O(log n)` sau khi xác thực sort `O(n)`; `O(1)` |
| `top_k_largest.php` | Sort toàn bộ → heap cỡ K và sort output | `O(n log(K+1) + K log K)`; `O(K)` |
| `sliding_window_average.php` | Tính lại từng cửa sổ → rolling sum | `O(n)`; `O(w)` |
| `merge_sorted_lists.php` | Nối rồi sort hai list → merge hai con trỏ | `O(n+m)` gồm xác thực; `O(n+m)` output |
| `two_sum.php` | Thử mọi cặp → map complement | `O(n)` kỳ vọng; `O(n)` |
| `prefix_sum_queries.php` | Quét đoạn cho từng query → prefix sum rồi tra hiệu | `O(n+q)`; `O(n+q)` gồm output |
| `breadth_first_cursor.php` | Lấy đầu queue bằng `array_shift` → đọc queue bằng cursor | `O(V+E)` kỳ vọng; `O(V)` |

Binary search và merge yêu cầu input đã sort. Top-K chỉ tiết kiệm công việc khi K nhỏ so với n; chi phí sort K output đã được tính. Prefix sum cần kiểm tra tràn số và giới hạn chỉ số.

## Benchmark và thư viện dùng chung

`bin/benchmark.php` so nested scan với lập index trên dữ liệu tổng hợp; chi phí dựng index được tính trong nhánh cải thiện. `src/PerformancePatterns.php` được benchmark và `tests/run.php` gọi. Examples là script độc lập và không nạp `src/`.
