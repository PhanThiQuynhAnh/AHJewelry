# AH Jewelry

Website cửa hàng trang sức viết bằng PHP thuần, MySQL, PDO, HTML, CSS và JavaScript, dành cho WampServer.

## Cài đặt trên WampServer

1. Đặt thư mục dự án tại `C:\wamp64\www\AH`.
2. Khởi động WampServer và bật dịch vụ Apache, MySQL.
3. Mở phpMyAdmin tại `http://localhost/phpmyadmin/`, chọn **Import**, chọn `database.sql` trong thư mục dự án và nhấn **Import**. Tệp sẽ tạo cơ sở dữ liệu `ah_db`, các bảng và sản phẩm mẫu.
4. Mặc định kết nối dùng `127.0.0.1`, tài khoản MySQL `root`, mật khẩu để trống. Nếu cấu hình MySQL của bạn khác, chỉnh các biến `$dbHost`, `$dbUser`, `$dbPass` trong `includes/config.php` (hoặc đặt biến môi trường `AH_DB_HOST`, `AH_DB_NAME`, `AH_DB_USER`, `AH_DB_PASS`).
5. Tạo quản trị viên đầu tiên tại `http://localhost/AH/admin/setup.php`. Trang thiết lập tự khóa sau khi tạo tài khoản quản trị.
6. Mở website tại `http://localhost/AH/`. Đăng ký tài khoản khách hàng, duyệt sản phẩm, thêm giỏ hàng và đặt đơn. Đăng nhập quản trị để quản lý sản phẩm, danh mục và đơn hàng.

Yêu cầu PHP 7.4 trở lên với PDO MySQL và tiện ích `mbstring` được bật.

## Lab thực hành

Mở `http://localhost/AH/labs/` để xem danh sách bài Lab. Mỗi bài có thư mục riêng bên trong `labs/`; thêm bài bằng cách tạo thư mục và tệp `index.php`, sau đó cập nhật danh sách trong `labs/index.php`.

## Ghi chú

- Mật khẩu được lưu bằng `password_hash()` và xác minh bằng `password_verify()`.
- Các thao tác ghi dữ liệu sử dụng PDO prepared statements và token CSRF.
- Hình ảnh sản phẩm mẫu lấy từ Unsplash; cần kết nối Internet để hiển thị ảnh.
