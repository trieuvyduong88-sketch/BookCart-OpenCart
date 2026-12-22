# ĐỒ ÁN XÂY DỰNG HỆ THỐNG CỬA HÀNG SÁCH – TRUYỆN BOOKCART (OPENCART 4)

## 1. Thông tin nhóm thực hiện

- **Nhóm:** BOOKCART (Lớp CD CNTT – Khóa K24, Trường Cao đẳng Đồng Tháp)
- **Giảng viên hướng dẫn:** ThS. Phan Quốc Cường
- **Nguyễn Thị Thúy Duy** – MSSV: C1220122
- **Trần Hải Dương** – MSSV: C1240123
- **Phan Chí Khang** – MSSV: C1240127
- **Dương Triều Vỹ** – MSSV: C1240143

## 2. Thông tin truy cập hệ thống

- **Link website online:** https://bookcart.gt.tc/
- **Trang quản trị (Admin):** https://bookcart.gt.tc/shopadmin/
- **Tài khoản Admin / Mật khẩu:** Không công khai trên GitHub *(nhóm gửi riêng cho giảng viên)*.

## 3. Danh sách tệp đính kèm

Tải nhanh các tệp đóng gói tại mục **[Releases → `v1.0`](https://github.com/trieuvyduong88-sketch/BookCart-OpenCart/releases/tag/v1.0)** (hoặc duyệt trực tiếp trong các thư mục tương ứng của kho mã nguồn):

- `Bao_cao_Do_An_BookCart.docx` : Báo cáo chi tiết đồ án (36 trang, Word) — thư mục `bao-cao/`.
- `Bao_cao_Do_An_BookCart.pdf` : Bản xuất PDF của báo cáo để xem nhanh — thư mục `bao-cao/`.
- `SoDo_UML_BookCart.zip` : Đủ 4 sơ đồ UML (Use Case, ERD 14 bảng, Lớp nghiệp vụ, Tuần tự đặt hàng) gồm cả `.png` và file gốc `.drawio` — thư mục `uml/`.
- `Source_Opencart_BookCart.zip` : Toàn bộ mã nguồn website OpenCart 4 đã tùy biến, Việt hóa và thư mục `storage_opencart/vendor/` — thư mục `source/`.
- `Database_BookCart.sql.zip` : Tệp cơ sở dữ liệu MySQL (`opencart_db.sql`, đã kèm bản cập nhật Việt hóa ngày 22/12/2026 và lược bỏ dữ liệu phiên tạm) — thư mục `database/`.

## 4. Hướng dẫn chạy cục bộ bằng XAMPP

1. Giải nén `Source_Opencart_BookCart.zip`, chép `opencart/` vào `C:\xampp\htdocs\opencart` và `storage_opencart/` vào `C:\xampp\storage_opencart`.
2. Khởi động **Apache** và **MySQL** trong XAMPP Control Panel.
3. Mở `http://localhost/phpmyadmin`, tạo cơ sở dữ liệu `opencart_db` (`utf8mb4_general_ci`) và nhập tệp `opencart_db.sql` từ `Database_BookCart.sql.zip`.
4. Kiểm tra lại cấu hình kết nối cục bộ trong `opencart/config.php` và `opencart/shopadmin/config.php` nếu khác mặc định (`root`, mật khẩu rỗng).
5. Truy cập website tại `http://localhost/opencart/`.
