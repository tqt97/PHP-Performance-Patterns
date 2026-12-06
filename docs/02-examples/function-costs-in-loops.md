# Chi phí hàm PHP bên trong vòng lặp

Việc nhìn thấy lời gọi hàm trong `foreach` chưa đủ để kết luận thuật toán chậm. Hãy hỏi: hàm làm việc bao nhiêu mỗi lần gọi, dữ liệu nào nó quét, và nó có tạo bản sao hay không?

## Mô hình cho các hàm trong repo

| Hàm/operation | Chi phí thường dùng để phân tích | Tác động nếu lặp |
| --- | --- | --- |
| `count($array)` | `O(1)` cho array PHP thông thường: số phần tử được lưu trong HashTable | `n` lần vẫn `O(n)`, không biến thành `O(n²)` |
| `count($countable)` | Gọi `Countable::count()` của object | Có thể tùy implementation; không mặc định là `O(1)` |
| `array_is_list($array)` | PHP 8.1+; packed list thường có fast path, trường hợp tổng quát có thể kiểm tra keys, worst-case `O(n)` | Gọi với cùng mảng `n` lần có thể thành `O(n²)` worst case; kiểm tra một lần ở boundary |
| `is_array`, `is_int`, `is_string`, `is_bool`, `is_finite` | Kiểm tra type/giá trị scalar, `O(1)` | Một check cho mỗi record giữ pass tổng `O(n)` |
| `$array[$key]`, `isset`, `array_key_exists` | Lookup một key trong PHP array/hash table, `O(1)` kỳ vọng | `n` lookup kỳ vọng `O(n)`; `array_key_exists` vẫn trả đúng khi value là `null` |
| `in_array`, `array_search` | Tìm tuần tự trong list, tối đa `O(n)` | Gọi trong vòng `q` lần có thể thành `O(n*q)` |
| `strlen($string)` | Đọc độ dài byte đã lưu trên PHP string, `O(1)` | Không duyệt ký tự; tìm substring bằng `str_contains` lại quét chuỗi |
| `str_contains($string, $needle)` | Tìm chuỗi con, chi phí theo số byte chuỗi | Trên mỗi dòng, tổng chi phí tỷ lệ tổng byte được đọc |
| `fgets`, `fgetcsv`, `json_decode` | Đọc/parse theo độ dài record | Streaming giới hạn memory theo record, không miễn phí CPU |
| `array_is_list` trên từng adjacency list | Chi phí theo số neighbor list đang kiểm tra | Trên graph, tổng kiểm tra là `O(E)` nếu mỗi list kiểm tra một lần |
| `array_unique` | Thường `O(n log n)`; ngoại lệ `SORT_STRING` có thể `O(n)` theo PHP RFC | Có chi phí duyệt/sort và output mới; không đặt trong loop nếu input không đổi |
| `array_fill_keys` | `O(n)` để dựng map | Tính vào preprocessing; không dựng lại cho từng query |
| `sort` | Thường phân tích `O(n log n)` | Sort lại trong mỗi lượt làm tăng chi phí bậc cao |
| `array_shift($queue)` | Có thể dời/reindex các numeric key còn lại, `O(n)` mỗi lần | Lặp cho mọi phần tử có thể tạo `O(n²)`; queue dùng cursor thường tránh được việc này |

Đây là mô hình độ phức tạp theo cấu trúc và cách dùng trong các ví dụ, không phải cam kết nanosecond của từng phiên bản PHP. Khi phân tích `in_array`, thường coi phép so scalar là O(1); so string rất dài còn phụ thuộc số byte cần so. Lời gọi hàm có overhead hằng số; bỏ một lời gọi O(1) có thể không tạo khác biệt đo được. Chỉ micro-optimize khi benchmark phù hợp chứng minh lợi ích.

## Tính O(n) hay O(n²) trong loop

```php
foreach ($items as $item) {
    $size = count($items); // count(array) O(1); n lượt vẫn O(n)
}
```

```php
foreach ($needles as $needle) {
    in_array($needle, $haystack, true); // mỗi lần quét haystack O(n)
} // q lượt: O(n*q)
```

Nếu chỉ cần membership nhiều lần, dựng set một lần: `O(n+q)` kỳ vọng và thêm `O(n)` RAM. Với input nhỏ, dựng set có thể tốn hơn; đo trên phân bố thật.

## Điều cần nhớ về validation

- `array_is_list` không tương đương `count`: nó xác thực cấu trúc key. Dùng một lần trước thuật toán; fast path phụ thuộc cách PHP lưu array, worst-case vẫn tuyến tính.
- `count(array)` không duyệt từng phần tử. Tuy vậy, đừng suy rộng sang object `Countable` có method tùy biến.
- Guard `is_array`/`array_key_exists` trong mỗi vòng lặp thường là constant work cho record hiện tại; tổng validation của một pass vẫn `O(n)`.
- Nếu guard quét toàn bộ input (ví dụ xác thực tất cả phần tử trước xử lý), hãy cộng pass đó vào tổng thời gian. Early stop không thể bỏ qua yêu cầu validate toàn bộ input.
- `array_key_exists` khác `isset` khi key có value `null`; chọn đúng ngữ nghĩa trước khi tối ưu.

## Tham khảo PHP

- [`count()` manual](https://www.php.net/manual/en/function.count.php) và [php-src implementation](https://github.com/php/php-src/blob/master/ext/standard/array.c) — array thường lấy số phần tử từ HashTable; `Countable` gọi code object.
- [`array_is_list()` manual](https://www.php.net/manual/en/function.array-is-list.php) và [RFC](https://wiki.php.net/rfc/is_list) — định nghĩa list liên tiếp và fast path cho packed array.
- [`array_key_exists()` manual](https://www.php.net/manual/en/function.array-key-exists.php) — key có value `null` vẫn tồn tại.
- [`in_array()` manual](https://www.php.net/manual/en/function.in-array.php) — so sánh strict bằng đối số thứ ba `true`.
- [`array_shift()` manual](https://www.php.net/manual/en/function.array-shift.php) — phần tử còn lại được dời và numeric key được đánh lại.
- [`array_fill_keys()` manual](https://www.php.net/manual/en/function.array-fill-keys.php) — tạo map từ danh sách key.
- [PHP RFC về unique list/assoc](https://wiki.php.net/rfc/list_assoc_unique) — so sánh độ phức tạp của các hàm unique với `array_unique`.
