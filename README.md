# BookCart — Website bán sách và truyện tranh (OpenCart 4)

Đồ án môn học **Xây dựng Hệ thống Thương mại Điện tử** — Trường Cao đẳng Đồng Tháp (Lớp **CD CNTT**, Khóa **K24**).

## Thông tin thực hiện

- **Giảng viên hướng dẫn:** ThS. Phan Quốc Cường
- **Nhóm:** BOOKCART
  - Nguyễn Thị Thúy Duy – MSSV: `C1220122`
  - Trần Hải Dương – MSSV: `C1240123`
  - Phan Chí Khang – MSSV: `C1240127`
  - Dương Triều Vỹ – MSSV: `C1240143`

## Truy cập trực tuyến

- **Trang chủ cửa hàng:** https://bookcart.gt.tc/
- **Trang quản trị:** https://bookcart.gt.tc/shopadmin/ *(tài khoản đăng nhập gửi riêng cho giảng viên, không công khai trên GitHub)*

## Cấu trúc kho mã nguồn

| Thư mục / Tệp | Nội dung |
| :--- | :--- |
| `bao-cao/Bao_cao_Do_An_BookCart.docx` | Báo cáo đồ án hoàn chỉnh (36 trang, Word) |
| `database/opencart_db.sql` | Cơ sở dữ liệu MySQL (đã kèm bản cập nhật Việt hóa ngày 22/12/2026, lược bỏ dữ liệu phiên tạm) |
| `uml/` | 4 sơ đồ thiết kế (`UseCase`, `ERD`, `Class`, `Sequence`), đầy đủ cả `.png` và `.drawio` |
| `source/opencart/` | Mã nguồn OpenCart 4 đã tùy biến giao diện & Việt hóa |
| `source/storage_opencart/` | Thư mục `storage` kèm `vendor/` và các thư mục rỗng để chạy trên XAMPP |

## Tải về

Vào mục **[Releases → `v1.0`](https://github.com/trieuvyduong88-sketch/BookCart-OpenCart/releases/tag/v1.0)**:

- **`Source code (zip)`** *(hoặc nút **Code → Download ZIP** ở đầu trang)*: tải **1 lần** được trọn bộ mã nguồn, database, 4 sơ đồ UML và báo cáo.
- **`Bao_cao_Do_An_BookCart.docx`**: tải nhanh riêng file báo cáo Word.
- **`opencart_db.sql`**: tải nhanh riêng file SQL để import trực tiếp vào phpMyAdmin.

## Hướng dẫn chạy cục bộ bằng XAMPP

1. Giải nén gói mã nguồn, chép `source/opencart/` vào `C:\xampp\htdocs\opencart` và `source/storage_opencart/` vào `C:\xampp\storage_opencart`.
2. Khởi động **Apache** và **MySQL** trong XAMPP Control Panel.
3. Mở `http://localhost/phpmyadmin`, tạo cơ sở dữ liệu `opencart_db` (`utf8mb4_general_ci`) và nhập `database/opencart_db.sql`.
4. Kiểm tra lại cấu hình kết nối cục bộ trong `opencart/config.php` và `opencart/shopadmin/config.php` nếu khác mặc định (`root`, mật khẩu rỗng).
5. Mở website tại `http://localhost/opencart/`.
