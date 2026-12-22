# BookCart — Cửa hàng Sách và Truyện (OpenCart 4)

- **Đề tài:** Xây dựng website bán sách và truyện tranh **BookCart** trên nền tảng OpenCart 4
- **Nhóm thực hiện:** BOOKCART (Lớp **CD CNTT – Khóa K24**, Trường Cao đẳng Đồng Tháp)

## Truy cập trực tuyến

- **Trang chủ cửa hàng:** https://bookcart.gt.tc/
- **Trang quản trị:** https://bookcart.gt.tc/shopadmin/
- TK: `admin`
- MK: `Adsc1234`

## Cấu trúc kho mã nguồn

```text
BookCart-OpenCart/
├── bao-cao/
│   └── Bao_cao_Do_An_BookCart.docx    # Báo cáo đồ án (36 trang, Word)
├── database/
│   └── opencart_db.sql                # CSDL MySQL (cập nhật 22/12/2026)
├── uml/                               # 4 sơ đồ (.png + .drawio)
│   ├── BookCart_UseCase.*             #   Use Case (Hình 2.1)
│   ├── BookCart_ERD.*                 #   ERD 14 bảng (Hình 2.2)
│   ├── BookCart_Class.*               #   Lớp nghiệp vụ (Hình 2.3)
│   └── BookCart_Sequence.*            #   Tuần tự đặt hàng (Hình 2.4)
└── source/
    ├── opencart/                      # Mã nguồn OpenCart 4 đã Việt hóa
    └── storage_opencart/              # Thư mục storage (gồm vendor/)
```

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
