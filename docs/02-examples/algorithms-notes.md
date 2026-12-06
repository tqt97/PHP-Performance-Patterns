# Mẹo và bẫy: tìm kiếm và thuật toán

Lệnh chạy: [examples](../../examples/README.md#3-tìm-kiếm-và-thuật-toán). Mô hình chi phí helper: [function costs](function-costs-in-loops.md).

## `binary_search.php`

- Input phải tăng dần theo đúng so sánh integer; code validate trong O(n), sau đó thao tác tìm là O(log n).
- Nếu list immutable, validate/sort một lần khi tạo index thay vì trước mọi query. Nếu cần sort cho một lần tìm thì tổng sort + lookup có thể kém hơn scan.
- Khi có duplicate, thuật toán trả về một vị trí match bất kỳ theo đường đi hiện tại, không đảm bảo vị trí đầu tiên.

## `top_k_largest.php`

- Min-heap giữ K số lớn nhất bằng cách loại số nhỏ nhất khi heap vượt K.
- Code sort K kết quả cuối để output tăng dần; bước này thêm O(K log K).
- Khi K gần n, heap và output sort có thể không có lợi so với sort toàn bộ; đo mới kết luận.

## `sliding_window_average.php`

- Buffer vòng lưu đúng w giá trị cũ; không dùng `array_shift` mỗi lượt.
- Kết quả được in ngay, không giữ mảng output. Float có thể tích lũy sai số dù tổng hữu hạn.
- Input rỗng hoặc window ngoài `[1, n]` bị từ chối.

## `merge_sorted_lists.php`

- Hai list phải tăng dần; validation đọc mỗi input một lượt, merge đọc mỗi phần tử tối đa một lần.
- Duplicate được giữ. Khi bằng nhau lấy phần tử từ left trước.
- Output cần O(n+m) RAM; nếu consumer hỗ trợ stream, có thể yield từng phần tử thay vì giữ list kết quả.

## `two_sum.php`

- Lookup trước khi insert phần tử hiện tại để không ghép một phần tử với chính nó.
- Map lưu index xuất hiện đầu tiên cho mỗi số; output là cặp tìm thấy đầu tiên theo thứ tự duyệt, không phải mọi cặp.
- Guard overflow bảo vệ phép trừ tìm complement. Hash lookup expected O(1), không phải worst-case bảo đảm.

## `prefix_sum_queries.php`

- Range inclusive `[start, end]` dùng `prefix[end+1] - prefix[start]`; chỉ số bắt đầu từ 0.
- Prefix có thể tràn ngay cả khi mỗi phần tử hợp lệ; code kiểm tra add/subtract và báo lỗi.
- Prefix có ích khi có nhiều query trên cùng list. Với một query, scan đoạn có thể ít setup hơn.

## `breadth_first_cursor.php`

- Graph mẫu là directed adjacency list; node không được lặp lại nhờ visited set.
- Node IDs là string tên chữ; PHP có thể đổi string key dạng số thành integer, vì vậy numeric string IDs không phù hợp map này.
- Cursor tăng head thay vì `array_shift`, tránh reindex queue mỗi lần lấy node.
- `array_is_list` xác thực từng neighbor list; tổng validation theo tổng số node/cạnh, không gọi lại trên toàn graph cho mỗi edge.
