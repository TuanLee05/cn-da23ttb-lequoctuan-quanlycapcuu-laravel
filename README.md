# Xây dựng phần mềm quản lý và điều phối xe cấp cứu

**Đồ án chuyên ngành Công nghệ thông tin · Trường Đại học Trà Vinh**

Phần mềm hỗ trợ nhân viên điều phối tiếp nhận yêu cầu cấp cứu, chọn xe và nhân sự sẵn sàng, theo dõi chuyến đi và xác nhận hoàn thành khi xe trở về đơn vị. Hệ thống lưu lại từng lần phân công, thay thế nguồn lực và thay đổi trạng thái để người phụ trách có thể tra cứu khi cần.

## 1. Thông tin đồ án và liên hệ

| Nội dung             | Thông tin                 |
| -------------------- | ------------------------- |
| Sinh viên thực hiện  | Lê Quốc Tuấn              |
| Mã số sinh viên      | 110123059                 |
| Lớp                  | DA23TTB                   |
| Giảng viên hướng dẫn | ThS. Lê Phong Dũ          |
| Email                | [110123059@st.tvu.edu.vn] |
| Điện thoại           | 0347543022                |

## 2. Chức năng theo vai trò

| Vai trò                 | Chức năng chính                                                                                                                                                         |
| ----------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Quản trị viên**       | Quản lý tài khoản, nhân sự, ca trực và xe cấp cứu. Tra cứu lịch sử điều phối, xem thống kê và xuất báo cáo Excel hoặc PDF.                                              |
| **Nhân viên điều phối** | Tiếp nhận yêu cầu, ghi nhận mức độ ưu tiên, phân công hoặc thay thế xe và nhân sự. Theo dõi xác nhận, bắt đầu chuyến, hủy chuyến chưa xuất phát và xác nhận hoàn thành. |
| **Tài xế**              | Cập nhật trạng thái làm việc, báo cáo tình trạng kỹ thuật của xe, xác nhận nhiệm vụ, cập nhật tiến trình và báo hoàn thành khi trở về đơn vị.                           |
| **Nhân viên y tế**      | Cập nhật trạng thái làm việc, nhận thông báo, xác nhận nhiệm vụ, xem thông tin chuyến và tra cứu lịch sử tham gia.                                                      |

Mỗi lượt phân công gồm **một xe cấp cứu, một tài xế và một nhân viên y tế**. Nhân viên điều phối chỉ có thể bắt đầu chuyến khi cả hai nhân sự đã xác nhận và các nguồn lực vẫn đáp ứng điều kiện thực hiện nhiệm vụ. Hệ thống ghi nhận riêng thời điểm đọc thông báo và thời điểm xác nhận tham gia.

## 3. Công nghệ sử dụng

| Thành phần            | Công nghệ                                 |
| --------------------- | ----------------------------------------- |
| Xử lý phía máy chủ    | PHP 8.2, Laravel 12 theo mô hình MVC      |
| Giao diện             | Blade, Bootstrap 5, HTML, CSS, JavaScript |
| Cơ sở dữ liệu         | MySQL hoặc MariaDB                        |
| Cài đặt và biên dịch  | Composer, Node.js, npm, Vite              |
| Môi trường phát triển | XAMPP, phpMyAdmin, Visual Studio Code     |

## 4. Cấu trúc thư mục

| Đường dẫn                                | Nội dung                                                           |
| ---------------------------------------- | ------------------------------------------------------------------ |
| [src/Chuyen_Nganh/](./src/Chuyen_Nganh/) | Mã nguồn Laravel, gồm `artisan`, `composer.json` và `package.json` |
| [setup/](./setup/)                       | Tệp cơ sở dữ liệu mẫu `.sql` và hướng dẫn cài đặt                  |
| [progress-report/](./progress-report/)   | Báo cáo tiến độ hằng tuần                                          |
| [thesis/doc/](./thesis/doc/)             | Báo cáo đồ án dạng Word                                            |
| [thesis/pdf/](./thesis/pdf/)             | Báo cáo đồ án dạng PDF                                             |
| [thesis/abs/](./thesis/abs/)             | Slide thuyết trình, poster và video demo nếu có                    |
| [thesis/refs/](./thesis/refs/)           | Tài liệu tham khảo                                                 |
| `thesis/html/`                           | Tài liệu dạng web nếu có                                           |
| `soft/`                                  | Phần mềm và công cụ hỗ trợ nếu có                                  |

## 5. Cài đặt và chạy trên Windows

### Bước 1. Chuẩn bị môi trường

Cài đặt Git, XAMPP có PHP 8.2, Composer và Node.js kèm npm. Trong XAMPP Control Panel, khởi động **Apache** để mở phpMyAdmin và **MySQL** để chạy cơ sở dữ liệu.

Mở PowerShell và kiểm tra các công cụ cần dùng.

```powershell
git --version
php --version
composer --version
node --version
npm --version
```

Nếu PowerShell chưa nhận lệnh `php`, thêm thư mục PHP của XAMPP vào biến môi trường `Path` rồi mở lại PowerShell. Đường dẫn thường dùng là `C:\xampp\php`.

### Bước 2. Tải mã nguồn

Trong PowerShell, mở thư mục muốn lưu đồ án rồi chạy các lệnh sau.

```powershell
git clone https://github.com/TuanLee05/cn-da23ttb-lequoctuan-quanlycapcuu-laravel.git
Set-Location .\cn-da23ttb-lequoctuan-quanlycapcuu-laravel\src\Chuyen_Nganh
```

Nếu đã tải và giải nén tệp ZIP, mở PowerShell trực tiếp trong `src\Chuyen_Nganh`. Thực hiện các lệnh còn lại tại thư mục chứa tệp `artisan`.

### Bước 3. Nhập dữ liệu mẫu

1. Mở [phpMyAdmin](http://localhost/phpmyadmin/).
2. Tạo cơ sở dữ liệu trống, ví dụ `quanlycapcuu`, với bộ ký tự `utf8mb4`.
3. Chọn cơ sở dữ liệu vừa tạo, mở thẻ **Import** và chọn tệp `.sql` trong thư mục [setup](./setup/) ở thư mục gốc của đồ án.
4. Nhấn **Import** và kiểm tra danh sách bảng sau khi quá trình nhập hoàn tất.

### Bước 4. Cấu hình Laravel

Tạo tệp cấu hình từ mẫu nếu chưa có, sau đó cài đặt các thư viện PHP.

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
```

Mở `.env` và cập nhật các dòng bên dưới theo cấu hình MySQL trên máy. Ví dụ sau dùng cổng `3306` và tài khoản `root` trên máy cá nhân. Nếu tài khoản có mật khẩu, điền mật khẩu vào `DB_PASSWORD`.

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quanlycapcuu
DB_USERNAME=root
DB_PASSWORD=
```

Đặt `DB_DATABASE` trùng với tên cơ sở dữ liệu đã nhập ở bước 3. Lưu tệp và chạy lệnh sau **chỉ khi `APP_KEY` đang trống**.

```powershell
php artisan key:generate
```

### Bước 5. Biên dịch giao diện và khởi động ứng dụng

```powershell
php artisan config:clear
npm ci
npm run build
php artisan serve
```

Nếu bản mã nguồn không kèm `package-lock.json`, dùng `npm install` thay cho `npm ci`. Giữ cửa sổ PowerShell đang chạy và truy cập [trang đăng nhập](http://127.0.0.1:8000/login). Nếu Laravel hiển thị cổng khác, dùng địa chỉ trong PowerShell và thêm `/login`.

## 6. Kiểm tra sau khi cài đặt

Dùng các tài khoản thử nghiệm tương ứng trong bộ dữ liệu mẫu. Liên hệ sinh viên thực hiện để nhận thông tin đăng nhập nếu cần.

1. **Nhân viên điều phối** tạo yêu cầu cấp cứu, chọn mức độ ưu tiên và phân công xe, tài xế, nhân viên y tế.
2. **Tài xế và nhân viên y tế** đăng nhập bằng tài khoản riêng, mở thông báo và xác nhận tham gia nhiệm vụ.
3. **Nhân viên điều phối** kiểm tra hai xác nhận và bắt đầu chuyến khi đủ điều kiện.
4. **Tài xế** cập nhật tiến trình và báo hoàn thành khi xe trở về đơn vị.
5. **Nhân viên điều phối** kiểm tra bàn giao, xác nhận hoàn thành và đối chiếu các mốc thời gian trong lịch sử điều phối.

Password:
admin: CapCuu@123
dieuphoi01:CapCuu@123
yte01:CapCuu@123
taixe01:CapCuu@123
