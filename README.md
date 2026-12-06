# PHP Performance Patterns

Tài liệu và bài tập tiếng Việt về cách tìm đúng nút thắt, giữ nguyên kết quả và cải thiện hiệu năng PHP 8.1+ bằng thuật toán, cấu trúc dữ liệu, streaming và đo đạc.

Mỗi bài tập là một file PHP nhỏ, tự chứa dữ liệu mẫu, có tên bài toán, vấn đề, cách xử lý, kiểm tra đầu vào, kết quả mong đợi, độ phức tạp và trade-off. Chạy riêng từng file bằng PHP CLI, không cần Composer hay dependency ngoài.

Thuật ngữ dùng trong repo: **index** là bảng tra cứu; **map** là bảng ánh xạ key/value; **set** là tập khóa để kiểm tra tồn tại; **streaming** là đọc/xử lý theo luồng; **chunk/batch** là lô dữ liệu; **filter-map** là lọc và chuyển đổi trong một lượt; **partition** là chia thành nhóm; **heap** là cấu trúc ưu tiên; **prefix sum** là tổng cộng dồn; **rolling sum** là tổng được cập nhật khi cửa sổ trượt.

> Nguyên tắc: đo trước, thay đổi một yếu tố, so kết quả đúng và đo lại trên workload đại diện. Độ phức tạp tốt hơn không tự động có nghĩa là nhanh hơn với mọi kích thước dữ liệu.

## Bắt đầu

Cần PHP 8.1 trở lên.

```bash
php -v
php examples/01-arrays/lookup_index.php
php examples/02-files/stream_jsonl.php
php examples/03-algorithms/top_k_largest.php
php tests/run.php
php bin/benchmark.php --size=3000 --runs=5
```

Để xem mọi bài theo nhóm, input và lệnh chạy: [Examples](examples/README.md). Để học từ cách nhận diện nút thắt: [Tư duy tối ưu](docs/01-start-here/optimization-workflow.md).

## Bài tập

| Nhóm | Bài toán tiêu biểu | Danh sách |
| --- | --- | --- |
| Mảng và tập hợp | Lập index, đếm, loại trùng, membership, gom nhóm, filter-map, partition, dừng sớm, chunk và key null | [11 bài](examples/README.md#1-mảng-và-tập-hợp) |
| File và dữ liệu lớn | Đọc log, CSV và JSONL theo luồng | [3 bài](examples/README.md#2-file-và-dữ-liệu-lớn) |
| Tìm kiếm và thuật toán | Binary search, top-K, rolling average, merge, two-sum, prefix sum, BFS queue | [7 bài](examples/README.md#3-tìm-kiếm-và-thuật-toán) |

## Tài liệu

Mở [mục lục docs](docs/README.md) để đi theo thứ tự: tìm vấn đề → chọn bài tập → xác thực input và luồng điều khiển → xử lý dữ liệu lớn → đo → chọn phần học tiếp.

## Cấu trúc repo

```text
examples/  21 script độc lập, nhóm theo chủ đề
docs/      Tài liệu theo chương, có mục lục tại docs/README.md
src/       Hàm dùng chung cho tests và benchmark
tests/     Kiểm tra hàm trong src, không dùng framework
bin/       Benchmark scan lặp với lập index
```

Các ví dụ cố ý không nạp `src/` để dễ mở và chạy riêng. `src/` vẫn được `tests/run.php` và `bin/benchmark.php` dùng.

## Kiểm thử và đo đạc

```bash
php -l examples/01-arrays/lookup_index.php
php tests/run.php
php bin/benchmark.php --size=3000 --runs=5
```

Benchmark dùng dữ liệu tổng hợp, chỉ minh họa xu hướng của nested scan và lookup bằng index. Thời gian tùy phiên bản PHP, máy, kích thước và phân bố dữ liệu; không dùng kết quả này như cam kết cho production.

## Phạm vi

Repo tập trung vào PHP CLI. Với dữ liệu trong database, cân nhắc lọc, sắp xếp, phân trang và tổng hợp ngay tại database thay vì tải toàn bộ về PHP. Khi có I/O, tách thời gian chờ khỏi CPU. Chỉ tối ưu cú pháp sau khi profiler chỉ ra đó là nút thắt.

Tác giả: TuanTQ — [GitHub](https://github.com/tqt97)
