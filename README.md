# Hướng dẫn cấu trúc & Giải thích mã nguồn - Shipping Web

Tài liệu này giải thích chi tiết cấu trúc thư mục, chức năng của các file chính và luồng hoạt động của dự án quản lý vận chuyển **Shipping Web**.

---

## 1. Cấu trúc thư mục dự án

```text
shipping_web/
│
├── assets/                 # Các tệp tĩnh (hình ảnh, favicon, avatar...)
├── auth/                   # Xử lý đăng nhập, đăng ký và phân quyền
│   ├── check_admin.php     # Kiểm tra xem người dùng có phải admin không
│   ├── check_login.php     # Kiểm tra xem người dùng đã đăng nhập chưa
│   ├── login.php           # Giao diện và logic đăng nhập
│   ├── logout.php          # Đăng xuất tài khoản
│   └── register.php        # Giao diện và logic đăng ký người dùng mới
│
├── config/                 # Cấu hình hệ thống
│   └── db.php              # Kết nối cơ sở dữ liệu MySQL (shipping_db)
│
├── css/                    # Các file style CSS
│   └── styles.css          # Style chính của toàn bộ hệ thống
│
├── js/                     # Các file mã nguồn Javascript
│
├── carriers/               # Module quản lý Hãng vận chuyển
│   ├── create.php          # Thêm hãng vận chuyển mới
│   ├── delete.php          # Xóa hãng vận chuyển
│   ├── edit.php            # Chỉnh sửa thông tin hãng vận chuyển
│   └── list.php            # Danh sách hãng vận chuyển
│
├── carrier_services/       # Module quản lý dịch vụ của từng hãng
│
├── shipments/              # Module quản lý Đơn hàng (Vận đơn)
│   ├── create.php          # Tạo đơn hàng mới (tự sinh mã tracking dạng TRK...)
│   ├── delete.php          # Xóa đơn hàng
│   ├── edit.php            # Chỉnh sửa đơn hàng (người gửi, nhận, trạng thái...)
│   ├── list.php            # Danh sách đơn hàng
│   └── search.php          # Tra cứu/Lọc đơn hàng nâng cao
│
├── tracking/               # Module theo dõi hành trình đơn hàng
│
├── index.html              # Trang chủ giới thiệu dịch vụ (Landing Page)
├── index.php               # Cổng tra cứu nhanh đơn hàng dành cho khách hàng
├── dashboard.php           # Trang bảng điều khiển trung tâm (sau khi đăng nhập)
└── track.php               # Trang xem chi tiết hành trình vận đơn công khai
```

---

## 2. Giải thích chi tiết các thành phần chính

### A. Cơ sở dữ liệu (`config/db.php`)
* Kết nối tới database MySQL có tên `shipping_db` bằng extension `mysqli`.
* Tài khoản kết nối mặc định: `root`, mật khẩu trống `""`.
* Nếu kết nối thất bại, trang web sẽ dừng hoạt động và thông báo lỗi.

### B. Cơ chế đăng nhập & Phân quyền (`auth/`)
Hệ thống chia làm 2 vai trò (`role`): **ADMIN** và **USER**.
* **Đăng nhập (`auth/login.php`)**: Sử dụng phương thức `POST`. Hệ thống truy vấn thông tin user trong bảng `users` dựa trên `username`. Password được mã hóa và kiểm tra bằng hàm an toàn `password_verify()`.
* **Phân quyền**:
  * `check_login.php`: Đảm bảo người dùng phải đăng nhập mới được vào trang quản trị (`dashboard.php`).
  * `check_admin.php`: Đảm bảo chỉ tài khoản có role `ADMIN` mới thực hiện được các chức năng quản lý hãng vận chuyển và cấu hình hệ thống.
  * *Tài khoản mặc định*: `admin` / `123456` (Quyền Admin) và `thang` / `123456` (Quyền User).

### C. Quản lý Đơn hàng (`shipments/`)
* **Tạo đơn hàng (`shipments/create.php`)**:
  * Khi tạo đơn hàng mới, hệ thống tự động sinh một mã vận đơn (Tracking Code) duy nhất bắt đầu bằng tiền tố `TRK` kết hợp với dãy số ngẫu nhiên (ví dụ: `TRK1779210715`).
  * Cho phép chọn Hãng vận chuyển và Dịch vụ tương ứng có trong database.
* **Danh sách đơn hàng (`shipments/list.php`)**: Hiển thị bảng tổng hợp toàn bộ các đơn hàng hiện có với trạng thái cập nhật mới nhất.

### D. Trang chủ & Tra cứu nhanh công khai
* **`index.html`**: Trang giới thiệu đẹp mắt xây dựng trên Bootstrap, hiển thị thông tin giới thiệu, các dịch vụ nổi bật của hãng vận chuyển.
* **`index.php`**: Cho phép khách hàng vãng lai nhập mã tracking (ví dụ: `TRK1001`) để tra cứu nhanh tình trạng đơn hàng mà không cần đăng nhập.
* **`track.php`**: Hiển thị chi tiết lịch sử dịch chuyển (tracking logs) của đơn hàng đó dưới dạng timeline trực quan.

---

## 3. Hướng dẫn cài đặt & Chạy trên máy mới

Để chạy dự án này trên một máy tính mới, bạn hãy thực hiện theo các bước chi tiết sau:

### Bước 1: Chuẩn bị môi trường
1. Tải và cài đặt **XAMPP** (hoặc Laragon) hỗ trợ PHP >= 7.4 và MySQL.
2. Khởi động hai dịch vụ **Apache** và **MySQL** trên XAMPP Control Panel.

### Bước 2: Clone source code về thư mục web server
1. Mở terminal/CMD tại thư mục gốc của web server (đối với XAMPP mặc định trên Windows là `C:\xampp\htdocs`).
2. Sử dụng lệnh Git clone để tải mã nguồn về:
   ```bash
   git clone <URL_KHO_GIT_CUA_BAN> shipping_web
   ```
   *(Đảm bảo thư mục lưu trữ dự án có tên là `shipping_web` để khớp với đường dẫn cấu hình).*

### Bước 3: Tạo và Import Cơ sở dữ liệu (Database)
1. Truy cập trang quản trị cơ sở dữ liệu **phpMyAdmin** tại địa chỉ: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
2. Chọn tab **Cơ sở dữ liệu (Databases)**, tạo một database mới có tên chính xác là `shipping_db` (chọn kiểu đối chiếu mã hóa là `utf8mb4_general_ci`).
3. Chọn database `shipping_db` vừa tạo -> Click vào tab **Nhập (Import)** -> Chọn tệp tin `database.sql` có sẵn trong thư mục dự án của bạn.
4. Nhấn nút **Nhập (Import)** / **Thực hiện (Go)** ở cuối trang để hoàn tất nạp cấu trúc bảng và các dữ liệu mẫu.

### Bước 4: Kiểm tra Cấu hình Kết nối CSDL (nếu cần)
Nếu MySQL trên máy mới sử dụng tài khoản/mật khẩu khác mặc định, hãy mở file [config/db.php](file:///c:/xampp/htdocs/shipping_web/config/db.php) và sửa lại thông tin:
```php
$host = "localhost";
$user = "root";       // Thay đổi username nếu khác
$password = "";       // Điền mật khẩu MySQL nếu có
$database = "shipping_db";
```

### Bước 5: Truy cập và Trải nghiệm ứng dụng
Mở trình duyệt web của bạn và truy cập các đường dẫn tương ứng:
* **Trang giới thiệu dịch vụ (Landing Page):** [http://localhost/shipping_web/index.html](http://localhost/shipping_web/index.html)
* **Trang tra cứu đơn hàng cho khách:** [http://localhost/shipping_web/index.php](http://localhost/shipping_web/index.php)
* **Trang quản trị / Bảng điều khiển (Dashboard):** [http://localhost/shipping_web/dashboard.php](http://localhost/shipping_web/dashboard.php)
  * *Tài khoản Admin:* **`admin`** / Mật khẩu: **`123456`**
  * *Tài khoản User:* **`thang`** / Mật khẩu: **`123456`**

