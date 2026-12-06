# Changelog

## [0.1.0] - 2026-12-06

- Khởi tạo repo PHP Performance Patterns.
- Thêm pattern lập chỉ mục tra cứu, đếm tần suất và đọc file theo luồng.
- Thêm benchmark CLI, bộ kiểm tra PHP thuần và tài liệu về dữ liệu lớn/đo hiệu năng.

## [Unreleased]

- Viết lại ví dụ thành các script PHP độc lập, kèm tên bài toán, input, vấn đề, cách khắc phục, kết quả mong đợi, độ phức tạp và trade-off.
- Thêm hướng dẫn chạy từng ví dụ và catalog bài toán theo nhóm.
- Nhóm examples theo mảng/tập hợp, file/dữ liệu lớn và thuật toán; bổ sung bài loại trùng, dừng sớm, đọc CSV streaming và binary search.
- Ghi rõ vai trò của `src/` trong test/benchmark và `bin/` trong đo nested scan so với lookup index.
- Bổ sung ví dụ membership set, group by key, top-K heap và rolling average; thêm kiểm tra input và ghi chú các nhánh bỏ qua/dừng vòng lặp.
- Bổ sung filter-map, partition, JSONL streaming, merge sorted lists, two-sum và prefix-sum queries; tổng cộng 18 ví dụ.
- Tổ chức lại docs theo chương, thêm mục lục, hướng dẫn validation/control flow và viết lại README theo cấu trúc mới.
- Thêm 3 ví dụ về chi phí `in_array`, ngữ nghĩa `isset`/`array_key_exists` với null, và BFS queue dùng cursor.
- Thêm notes riêng cho từng ví dụ theo nhóm và tài liệu phân tích độ phức tạp của hàm trong vòng lặp; comment trực tiếp tại các lời gọi liên quan.
- Cập nhật tổng số examples lên 21 và bổ sung bẫy/ghi chú riêng cho từng file.
- Thêm quality checklist trước commit, rà soát tĩnh từng ví dụ và giới hạn/đối chiếu kết quả benchmark có nested scan.
