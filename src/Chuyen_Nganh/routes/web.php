<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\XeCapCuuController;
use App\Http\Controllers\TaiXeController;
use App\Http\Controllers\NhanVienYTeController;
use App\Http\Controllers\NhanVienDieuPhoiController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\YeuCauCapCuuController;
use App\Http\Controllers\PhanCongController;
use App\Http\Controllers\TrangThaiChuyenController;
use App\Http\Controllers\DieuChinhPhanCongController;
use App\Http\Controllers\TimKiemXeController;
use App\Http\Controllers\TaiXeCaNhanController;
use App\Http\Controllers\NhanVienYTeCaNhanController;
use App\Http\Controllers\LichSuDieuPhoiController;
use App\Http\Controllers\ThongKeBaoCaoController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\XacNhanNhiemVuController;

// Người dùng chưa đăng nhập
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

});

// Người dùng đã đăng nhập
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(
         'role:QUAN_TRI_VIEN,NHAN_VIEN_DIEU_PHOI,TAI_XE,NHAN_VIEN_Y_TE'
    )->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


        // =========================================
        // THÔNG BÁO DÙNG CHUNG CHO BA NHÓM NGƯỜI DÙNG
        // =========================================

        Route::middleware(
            'role:NHAN_VIEN_DIEU_PHOI,TAI_XE,NHAN_VIEN_Y_TE'
        )->group(function () {

            // Danh sách thông báo
            Route::get('/thong-bao',
                [ThongBaoController::class, 'index'])
                ->name('thong-bao.index');


            // Đếm số thông báo chưa đọc
            Route::get('/thong-bao/so-chua-doc',
                [ThongBaoController::class, 'soChuaDoc'])
                ->name('thong-bao.so-chua-doc');


            // Đánh dấu tất cả thông báo đã đọc
            Route::post('/thong-bao/doc-tat-ca',
                [ThongBaoController::class, 'docTatCa'])
                ->name('thong-bao.doc-tat-ca');


            // Đánh dấu một thông báo đã đọc
            Route::post('/thong-bao/{id}/doc',
                [ThongBaoController::class, 'danhDauDaDoc'])
                ->whereNumber('id')
                ->name('thong-bao.doc');

        });
    // 1. QUẢN TRỊ VIÊN

    Route::middleware('role:QUAN_TRI_VIEN')->group(function () {

        Route::get('/admin/test', function () {
            return 'Bạn có quyền quản trị viên';
        });
        // Thống kê và báo cáo
        // Thống kê và báo cáo
        Route::get('/thong-ke-bao-cao',
            [ThongKeBaoCaoController::class, 'index'])
            ->name('thong-ke-bao-cao.index');

        // Xuất báo cáo Excel
        Route::get('/thong-ke-bao-cao/excel',
            [ThongKeBaoCaoController::class, 'xuatExcel'])
            ->name('thong-ke-bao-cao.excel');

        // Xuất báo cáo PDF
        Route::get('/thong-ke-bao-cao/pdf',
            [ThongKeBaoCaoController::class, 'xuatPdf'])
            ->name('thong-ke-bao-cao.pdf');
        //1.1.Quản lý xe cấp cứu
        // Danh sách xe cấp cứu
        Route::get('/xe-cap-cuu', [XeCapCuuController::class, 'index'])
            ->name('xe-cap-cuu.index');

        // Giao diện thêm xe
        Route::get('/xe-cap-cuu/create', [XeCapCuuController::class, 'create'])
            ->name('xe-cap-cuu.create');

        // Lưu xe cấp cứu
        Route::post('/xe-cap-cuu', [XeCapCuuController::class, 'store'])
            ->name('xe-cap-cuu.store');

        // Xem chi tiết xe cấp cứu
        Route::get('/xe-cap-cuu/{id}', [XeCapCuuController::class, 'show'])
            ->whereNumber('id')
            ->name('xe-cap-cuu.show');
        // Giao diện chỉnh sửa xe
        Route::get('/xe-cap-cuu/{id}/edit',
            [XeCapCuuController::class, 'edit'])
            ->whereNumber('id')
            ->name('xe-cap-cuu.edit');

        // Cập nhật thông tin xe
        Route::put('/xe-cap-cuu/{id}',
            [XeCapCuuController::class, 'update'])
            ->whereNumber('id')
            ->name('xe-cap-cuu.update');
        // Ngừng hoạt động xe
        Route::patch('/xe-cap-cuu/{id}/ngung-hoat-dong',
            [XeCapCuuController::class, 'ngungHoatDong'])
            ->whereNumber('id')
            ->name('xe-cap-cuu.ngung-hoat-dong');

        // Kích hoạt lại xe
        Route::patch('/xe-cap-cuu/{id}/kich-hoat',
            [XeCapCuuController::class, 'kichHoat'])
            ->whereNumber('id')
            ->name('xe-cap-cuu.kich-hoat');

        //1.2. Quản lý tài xế
        Route::get('/tai-xe', [TaiXeController::class, 'index'])
            ->name('tai-xe.index');
        // Giao diện thêm tài xế
        Route::get('/tai-xe/create', [TaiXeController::class, 'create'])
            ->name('tai-xe.create');

        // Lưu tài xế và tài khoản
        Route::post('/tai-xe', [TaiXeController::class, 'store'])
            ->name('tai-xe.store');
        // Xem chi tiết tài xế
        Route::get('/tai-xe/{id}', [TaiXeController::class, 'show'])
            ->whereNumber('id')
            ->name('tai-xe.show');
        // Giao diện chỉnh sửa tài xế
        Route::get('/tai-xe/{id}/edit',
            [TaiXeController::class, 'edit'])
            ->whereNumber('id')
            ->name('tai-xe.edit');

        // Cập nhật thông tin tài xế
        Route::put('/tai-xe/{id}',
            [TaiXeController::class, 'update'])
            ->whereNumber('id')
            ->name('tai-xe.update');
        // Ngừng hoạt động tài xế
        Route::patch('/tai-xe/{id}/ngung-hoat-dong',
            [TaiXeController::class, 'ngungHoatDong'])
            ->whereNumber('id')
            ->name('tai-xe.ngung-hoat-dong');

        // Kích hoạt lại tài xế
        Route::patch('/tai-xe/{id}/kich-hoat',
            [TaiXeController::class, 'kichHoat'])
            ->whereNumber('id')
            ->name('tai-xe.kich-hoat');
            // Xem lịch sử chuyến cấp cứu của tài xế
        Route::get('/tai-xe/{id}/lich-su',
            [TaiXeController::class, 'lichSu'])
            ->whereNumber('id')
            ->name('tai-xe.lich-su');

            //1.3. Quản lý nhân viên y tế
            // danh sách nhân viên y tế
        Route::get('/nhan-vien-y-te',
            [NhanVienYTeController::class, 'index'])
            ->name('nhan-vien-y-te.index');
        // Giao diện thêm nhân viên y tế
        Route::get('/nhan-vien-y-te/create',
            [NhanVienYTeController::class, 'create'])
            ->name('nhan-vien-y-te.create');

        // Lưu nhân viên y tế
        Route::post('/nhan-vien-y-te',
            [NhanVienYTeController::class, 'store'])
            ->name('nhan-vien-y-te.store');
        // Xem chi tiết nhân viên y tế
        Route::get('/nhan-vien-y-te/{id}',
            [NhanVienYTeController::class, 'show'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te.show');
        // Giao diện chỉnh sửa nhân viên y tế
        Route::get('/nhan-vien-y-te/{id}/edit',
            [NhanVienYTeController::class, 'edit'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te.edit');

        // Cập nhật thông tin nhân viên y tế
        Route::put('/nhan-vien-y-te/{id}',
            [NhanVienYTeController::class, 'update'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te.update');
        // Ngừng hoạt động nhân viên y tế
        Route::patch('/nhan-vien-y-te/{id}/ngung-hoat-dong',
            [NhanVienYTeController::class, 'ngungHoatDong'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te.ngung-hoat-dong');

        // Kích hoạt lại nhân viên y tế
        Route::patch('/nhan-vien-y-te/{id}/kich-hoat',
            [NhanVienYTeController::class, 'kichHoat'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te.kich-hoat');
        // Xem lịch sử chuyến cấp cứu của nhân viên y tế
        Route::get('/nhan-vien-y-te/{id}/lich-su',
            [NhanVienYTeController::class, 'lichSu'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te.lich-su');

        //1.4. Quản lý nhân viên điều phối
        Route::get('/nhan-vien-dieu-phoi',
            [NhanVienDieuPhoiController::class, 'index'])
            ->name('nhan-vien-dieu-phoi.index');
        // Giao diện thêm nhân viên điều phối
        Route::get('/nhan-vien-dieu-phoi/create',
            [NhanVienDieuPhoiController::class, 'create'])
            ->name('nhan-vien-dieu-phoi.create');

        // Lưu nhân viên điều phối
        Route::post('/nhan-vien-dieu-phoi',
            [NhanVienDieuPhoiController::class, 'store'])
            ->name('nhan-vien-dieu-phoi.store');
        // Xem chi tiết nhân viên điều phối
        Route::get('/nhan-vien-dieu-phoi/{id}',
            [NhanVienDieuPhoiController::class, 'show'])
            ->whereNumber('id')
            ->name('nhan-vien-dieu-phoi.show');
            // Giao diện chỉnh sửa nhân viên điều phối
        Route::get('/nhan-vien-dieu-phoi/{id}/edit',
            [NhanVienDieuPhoiController::class, 'edit'])
            ->whereNumber('id')
            ->name('nhan-vien-dieu-phoi.edit');

        // Cập nhật thông tin nhân viên điều phối
        Route::put('/nhan-vien-dieu-phoi/{id}',
            [NhanVienDieuPhoiController::class, 'update'])
            ->whereNumber('id')
            ->name('nhan-vien-dieu-phoi.update');
        // Ngừng hoạt động nhân viên điều phối
        Route::patch('/nhan-vien-dieu-phoi/{id}/ngung-hoat-dong',
            [NhanVienDieuPhoiController::class, 'ngungHoatDong'])
            ->whereNumber('id')
            ->name('nhan-vien-dieu-phoi.ngung-hoat-dong');

        // Kích hoạt lại nhân viên điều phối
        Route::patch('/nhan-vien-dieu-phoi/{id}/kich-hoat',
            [NhanVienDieuPhoiController::class, 'kichHoat'])
            ->whereNumber('id')
            ->name('nhan-vien-dieu-phoi.kich-hoat');
        // Xem lịch sử nhân viên điều phối
        Route::get('/nhan-vien-dieu-phoi/{id}/lich-su',
            [NhanVienDieuPhoiController::class, 'lichSu'])
            ->whereNumber('id')
            ->name('nhan-vien-dieu-phoi.lich-su');

        //1.5. Quản lý tài khoản
        Route::get('/tai-khoan',
            [TaiKhoanController::class, 'index'])
            ->name('tai-khoan.index');
        // Xem chi tiết tài khoản
        Route::get('/tai-khoan/{id}',
            [TaiKhoanController::class, 'show'])
            ->whereNumber('id')
            ->name('tai-khoan.show');
        // Giao diện chỉnh sửa tài khoản
        Route::get('/tai-khoan/{id}/edit',
            [TaiKhoanController::class, 'edit'])
            ->whereNumber('id')
            ->name('tai-khoan.edit');

        // Cập nhật thông tin tài khoản
        Route::put('/tai-khoan/{id}',
            [TaiKhoanController::class, 'update'])
            ->whereNumber('id')
            ->name('tai-khoan.update');
        // Khóa tài khoản
        Route::patch('/tai-khoan/{id}/khoa',
            [TaiKhoanController::class, 'khoaTaiKhoan'])
            ->whereNumber('id')
            ->name('tai-khoan.khoa');

        // Mở khóa tài khoản
        Route::patch('/tai-khoan/{id}/mo-khoa',
            [TaiKhoanController::class, 'moKhoaTaiKhoan'])
            ->whereNumber('id')
            ->name('tai-khoan.mo-khoa');
    });

    // 2. NHÂN VIÊN ĐIỀU PHỐI
    Route::middleware('role:NHAN_VIEN_DIEU_PHOI')->group(function () {

        Route::get('/dieuphoi/test', function () {
            return 'Bạn có quyền nhân viên điều phối';
        });
        // Danh sách yêu cầu cấp cứu
        Route::get('/yeu-cau-cap-cuu',
            [YeuCauCapCuuController::class, 'index'])
            ->name('yeu-cau-cap-cuu.index');
        // Giao diện tiếp nhận yêu cầu mới
        Route::get('/yeu-cau-cap-cuu/create',
            [YeuCauCapCuuController::class, 'create'])
            ->name('yeu-cau-cap-cuu.create');

        // Lưu yêu cầu cấp cứu mới
        Route::post('/yeu-cau-cap-cuu',
            [YeuCauCapCuuController::class, 'store'])
            ->name('yeu-cau-cap-cuu.store');
        // Xem chi tiết yêu cầu cấp cứu
        Route::get('/yeu-cau-cap-cuu/{id}',
            [YeuCauCapCuuController::class, 'show'])
            ->whereNumber('id')
            ->name('yeu-cau-cap-cuu.show');
        // Giao diện chỉnh sửa yêu cầu cấp cứu
        Route::get('/yeu-cau-cap-cuu/{id}/edit',
            [YeuCauCapCuuController::class, 'edit'])
            ->whereNumber('id')
            ->name('yeu-cau-cap-cuu.edit');

        // Cập nhật yêu cầu cấp cứu
        Route::put('/yeu-cau-cap-cuu/{id}',
            [YeuCauCapCuuController::class, 'update'])
            ->whereNumber('id')
            ->name('yeu-cau-cap-cuu.update');

        // Giao diện xác nhận hủy yêu cầu
        Route::get('/yeu-cau-cap-cuu/{id}/huy',
            [YeuCauCapCuuController::class, 'xacNhanHuy'])
            ->whereNumber('id')
            ->name('yeu-cau-cap-cuu.huy-form');

        // Xử lý hủy yêu cầu cấp cứu
        Route::patch('/yeu-cau-cap-cuu/{id}/huy',
            [YeuCauCapCuuController::class, 'huy'])
            ->whereNumber('id')
            ->name('yeu-cau-cap-cuu.huy');

        // Danh sách yêu cầu chờ phân công
        Route::get('/phan-cong',
            [PhanCongController::class, 'index'])
            ->name('phan-cong.index');
            // Giao diện lựa chọn nguồn lực phân công
        Route::get('/phan-cong/{id}/create',
            [PhanCongController::class, 'create'])
            ->whereNumber('id')
            ->name('phan-cong.create');

        // Xác nhận phân công chuyến cấp cứu
        Route::post('/phan-cong/{id}',
            [PhanCongController::class, 'store'])
            ->whereNumber('id')
            ->name('phan-cong.store');
        // Danh sách chuyến cấp cứu đang hoạt động
        Route::get('/trang-thai-chuyen',
            [TrangThaiChuyenController::class, 'index'])
            ->name('trang-thai-chuyen.index');

        // Cập nhật trạng thái chuyến cấp cứu
        Route::patch('/trang-thai-chuyen/{id}',
            [TrangThaiChuyenController::class, 'update'])
            ->whereNumber('id')
            ->name('trang-thai-chuyen.update');
        // Giao diện điều chỉnh phân công
        Route::get('/trang-thai-chuyen/{id}/dieu-chinh',
            [DieuChinhPhanCongController::class, 'edit'])
            ->whereNumber('id')
            ->name('trang-thai-chuyen.dieu-chinh');

        // Thay thế nguồn lực
        Route::patch('/trang-thai-chuyen/{id}/thay-the',
            [DieuChinhPhanCongController::class, 'thayThe'])
            ->whereNumber('id')
            ->name('trang-thai-chuyen.thay-the');

        // Hủy chuyến cấp cứu
        Route::patch('/trang-thai-chuyen/{id}/huy',
            [DieuChinhPhanCongController::class, 'huy'])
            ->whereNumber('id')
            ->name('trang-thai-chuyen.huy');
        // Giao diện xác nhận hoàn thành chuyến
        Route::get('/trang-thai-chuyen/{id}/hoan-thanh',
            [DieuChinhPhanCongController::class, 'hoanThanhForm'])
            ->whereNumber('id')
            ->name('trang-thai-chuyen.hoan-thanh-form');

        // Xử lý hoàn thành chuyến cấp cứu
        Route::patch('/trang-thai-chuyen/{id}/hoan-thanh',
            [DieuChinhPhanCongController::class, 'hoanThanh'])
            ->whereNumber('id')
            ->name('trang-thai-chuyen.hoan-thanh');
        // Tìm kiếm và tra cứu xe cấp cứu
        Route::get('/tim-kiem-xe',
            [TimKiemXeController::class, 'index'])
            ->name('tim-kiem-xe.index');
    });

    // 3. TÀI XẾ
    Route::middleware('role:TAI_XE')->group(function () {

        Route::get('/taixe/test', function () {
            return 'Bạn có quyền tài xế';
        });
        // Xem lịch phân công cá nhân
        Route::get('/tai-xe-ca-nhan/lich-phan-cong',
            [TaiXeCaNhanController::class, 'lichPhanCong'])
            ->name('tai-xe-ca-nhan.lich-phan-cong');
        // Xác nhận tham gia nhiệm vụ cấp cứu
        Route::patch('/tai-xe-ca-nhan/phan-cong/{id}/xac-nhan',
            [XacNhanNhiemVuController::class, 'xacNhanTaiXe'])
            ->whereNumber('id')
            ->name('tai-xe-ca-nhan.xac-nhan-nhiem-vu');
        // Tài xế cập nhật tiến trình chuyến
        Route::patch(
            '/tai-xe-ca-nhan/phan-cong/{id}/tien-trinh',
            [XacNhanNhiemVuController::class, 'capNhatTaiXe']
        )
            ->whereNumber('id')
            ->name('tai-xe-ca-nhan.tien-trinh');


        // Xem trạng thái cá nhân
        Route::get('/tai-xe-ca-nhan/trang-thai',
            [TaiXeCaNhanController::class, 'trangThai'])
            ->name('tai-xe-ca-nhan.trang-thai');

        // Cập nhật trạng thái cá nhân
        Route::patch('/tai-xe-ca-nhan/trang-thai',
            [TaiXeCaNhanController::class, 'capNhatTrangThai'])
            ->name('tai-xe-ca-nhan.cap-nhat-trang-thai');
        // Xem tình trạng xe được phân công
        Route::get('/tai-xe-ca-nhan/tinh-trang-xe',
            [TaiXeCaNhanController::class, 'tinhTrangXe'])
            ->name('tai-xe-ca-nhan.tinh-trang-xe');

        // Báo cáo tình trạng kỹ thuật xe
        Route::patch('/tai-xe-ca-nhan/tinh-trang-xe',
            [TaiXeCaNhanController::class, 'baoCaoTinhTrangXe'])
            ->name('tai-xe-ca-nhan.bao-tinh-trang-xe');
        // Xem lịch sử chuyến cấp cứu cá nhân
        Route::get('/tai-xe-ca-nhan/lich-su',
            [TaiXeCaNhanController::class, 'lichSu'])
            ->name('tai-xe-ca-nhan.lich-su');
    });

    // 4. NHÂN VIÊN Y TẾ
    Route::middleware('role:NHAN_VIEN_Y_TE')->group(function () {

        Route::get('/yte/test', function () {
            return 'Bạn có quyền nhân viên y tế';
        });
        // Xem lịch phân công cá nhân của nhân viên y tế
        Route::get('/nhan-vien-y-te-ca-nhan/lich-phan-cong',
            [NhanVienYTeCaNhanController::class, 'lichPhanCong'])
            ->name('nhan-vien-y-te-ca-nhan.lich-phan-cong');
        // Xác nhận tham gia nhiệm vụ cấp cứu
        Route::patch('/nhan-vien-y-te-ca-nhan/phan-cong/{id}/xac-nhan',
            [XacNhanNhiemVuController::class, 'xacNhanYTe'])
            ->whereNumber('id')
            ->name('nhan-vien-y-te-ca-nhan.xac-nhan-nhiem-vu');

        // Xem trạng thái cá nhân
        Route::get('/nhan-vien-y-te-ca-nhan/trang-thai',
            [NhanVienYTeCaNhanController::class, 'trangThai'])
            ->name('nhan-vien-y-te-ca-nhan.trang-thai');

        // Cập nhật trạng thái cá nhân
        Route::patch('/nhan-vien-y-te-ca-nhan/trang-thai',
            [NhanVienYTeCaNhanController::class, 'capNhatTrangThai'])
            ->name('nhan-vien-y-te-ca-nhan.cap-nhat-trang-thai');
        // Xem lịch sử chuyến cá nhân
        Route::get('/nhan-vien-y-te-ca-nhan/lich-su',
            [NhanVienYTeCaNhanController::class, 'lichSu'])
            ->name('nhan-vien-y-te-ca-nhan.lich-su');
    });

    // 5. LỊCH SỬ ĐIỀU PHỐI DÙNG CHUNG
    Route::middleware(
        'role:QUAN_TRI_VIEN,NHAN_VIEN_DIEU_PHOI'
    )->group(function () {

        Route::get('/lich-su-dieu-phoi',
            [LichSuDieuPhoiController::class, 'index'])
            ->name('lich-su-dieu-phoi.index');

        Route::get('/lich-su-dieu-phoi/{id}',
            [LichSuDieuPhoiController::class, 'show'])
            ->whereNumber('id')
            ->name('lich-su-dieu-phoi.show');

    });

});
