# Đồ án BookCart — Website bán sách và truyện tranh (OpenCart 4)

Repository lưu trữ đầy đủ báo cáo, cơ sở dữ liệu, mã nguồn và các sơ đồ thiết kế UML của đồ án **BookCart** (xây dựng trên nền tảng OpenCart 4, PHP 8, MySQL, Bootstrap 5).

- **Website trực tuyến:** https://bookcart.gt.tc/
- **Trang quản trị:** https://bookcart.gt.tc/shopadmin/

## Cấu trúc thư mục

```text
BookCart-OpenCart/
├── bao-cao/
│   ├── Bao_cao_Do_An_BookCart.docx    # File báo cáo hoàn chỉnh (Word)
│   └── Bao_cao_Do_An_BookCart.pdf     # Bản xuất PDF để xem nhanh
├── database/
│   └── opencart_db.sql                # Cơ sở dữ liệu MySQL (đã kèm bản cập nhật Việt hóa 22/12/2026)
├── uml/
│   ├── BookCart_UseCase.png / .drawio     # Sơ đồ Use Case (Hình 2.1)
│   ├── BookCart_ERD.png / .drawio         # Sơ đồ ERD 14 bảng (Hình 2.2)
│   ├── BookCart_Class.png / .drawio       # Sơ đồ lớp nghiệp vụ (Hình 2.3)
│   └── BookCart_Sequence.png / .drawio    # Sơ đồ tuần tự đặt hàng (Hình 2.4)
└── source/
    ├── opencart/                      # Mã nguồn OpenCart 4 đã tùy biến & Việt hóa
    └── storage_opencart/              # Thư mục storage (gồm vendor/ và các thư mục rỗng)
```

## Sơ đồ thiết kế UML

### 1. Sơ đồ Use Case (Hình 2.1)
![Sơ đồ Use Case BookCart](uml/BookCart_UseCase.png)

[Tải file nguồn draw.io](uml/BookCart_UseCase.drawio)

### 2. Sơ đồ ERD 14 bảng (Hình 2.2)
![Sơ đồ ERD BookCart](uml/BookCart_ERD.png)

[Tải file nguồn draw.io](uml/BookCart_ERD.drawio)

### 3. Sơ đồ lớp nghiệp vụ (Hình 2.3)
![Sơ đồ lớp BookCart](uml/BookCart_Class.png)

[Tải file nguồn draw.io](uml/BookCart_Class.drawio)

### 4. Sơ đồ tuần tự đặt hàng (Hình 2.4)
![Sơ đồ tuần tự BookCart](uml/BookCart_Sequence.png)

[Tải file nguồn draw.io](uml/BookCart_Sequence.drawio)

## Hướng dẫn chạy cục bộ bằng XAMPP

1. Sao chép thư mục `source/opencart` vào `C:\xampp\htdocs\opencart`.
2. Sao chép thư mục `source/storage_opencart` vào `C:\xampp\storage_opencart`.
3. Mở XAMPP Control Panel, khởi động **Apache** và **MySQL**.
4. Mở `http://localhost/phpmyadmin`, tạo cơ sở dữ liệu mới tên `opencart_db` (collation `utf8mb4_general_ci`) và nhập file `database/opencart_db.sql`.
5. Kiểm tra lại cấu hình kết nối cục bộ trong `opencart/config.php` và `opencart/shopadmin/config.php` nếu khác thư mục hoặc mật khẩu MySQL mặc định (`root`, mật khẩu rỗng).
6. Truy cập website tại `http://localhost/opencart/`.

## Ghi chú bảo mật

- Repository **không** chứa tệp mật khẩu đăng nhập hosting hay tài khoản quản trị dạng văn bản thuần.
- Dữ liệu phiên tạm (`oc_session`, `oc_user_login`, `oc_cart`) và bộ nhớ đệm runtime đã được lược bỏ trước khi đẩy lên GitHub.
