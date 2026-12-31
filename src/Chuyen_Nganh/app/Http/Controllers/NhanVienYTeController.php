<?php

namespace App\Http\Controllers;

use App\Models\NhanVienYTe;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;



class NhanVienYTeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tim_kiem' => 'nullable|string|max:100',
            'trang_thai' => 'nullable|in:SAN_SANG,DANG_THUC_HIEN,TAM_NGHI,NGUNG_HOAT_DONG',
        ]);

        // Lấy nhân viên y tế kèm thông tin tài khoản
        $query = NhanVienYTe::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,trang_thai_tai_khoan'
        ]);

        // Tìm kiếm nhân viên y tế
        if ($request->filled('tim_kiem')) {

            $tuKhoa = $request->tim_kiem;

            $query->where(function ($q) use ($tuKhoa) {

                $q->where('ho_ten', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('so_dien_thoai', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('chuyen_mon', 'like', '%' . $tuKhoa . '%');

            });
        }

        // Lọc theo trạng thái làm việc
        if ($request->filled('trang_thai')) {

            $query->where(
                'trang_thai_lam_viec',
                $request->trang_thai
            );
        }

        // Danh sách nhân viên y tế
        $danhSachNhanVien = $query
            ->orderByDesc('ma_nv_y_te')
            ->paginate(10)
            ->withQueryString();

        // Thống kê nhân viên y tế
        $tongNhanVien = NhanVienYTe::count();

        $nhanVienSanSang = NhanVienYTe::where(
            'trang_thai_lam_viec', 'SAN_SANG'
        )->count();

        $nhanVienDangThucHien = NhanVienYTe::where(
            'trang_thai_lam_viec', 'DANG_THUC_HIEN'
        )->count();

        $nhanVienTamNghi = NhanVienYTe::where(
            'trang_thai_lam_viec', 'TAM_NGHI'
        )->count();

        $nhanVienNgungHoatDong = NhanVienYTe::where(
            'trang_thai_lam_viec', 'NGUNG_HOAT_DONG'
        )->count();

        return view('nhan_vien_y_te.index', compact(
            'danhSachNhanVien',
            'tongNhanVien',
            'nhanVienSanSang',
            'nhanVienDangThucHien',
            'nhanVienTamNghi',
            'nhanVienNgungHoatDong'
        ));
    }
    // Hiển thị giao diện thêm nhân viên y tế
    public function create()
    {
        return view('nhan_vien_y_te.create');
    }

    // Lưu nhân viên y tế và tài khoản
    public function store(Request $request)
    {
        $validated = $request->validate([

            // Thông tin cá nhân
            'ho_ten' => 'required|string|max:100',
            'ngay_sinh' => 'nullable|date|before:today',
            'gioi_tinh' => 'nullable|in:NAM,NU,KHAC',
            'so_dien_thoai' => 'required|string|max:15',
            'dia_chi' => 'nullable|string|max:255',

            // Thông tin nghề nghiệp
            'chuyen_mon' => 'required|string|max:100',
            'trang_thai_lam_viec' => 'required|in:SAN_SANG,TAM_NGHI',

            // Thông tin tài khoản
            'ten_dang_nhap' => 'required|string|alpha_dash|max:50|unique:TAI_KHOAN,ten_dang_nhap',
            'email' => 'nullable|email|max:100|unique:TAI_KHOAN,email',
            'password' => 'required|string|min:8|max:72|confirmed',

        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ngay_sinh.before' => 'Ngày sinh không hợp lệ.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'chuyen_mon.required' => 'Vui lòng nhập chuyên môn.',
            'trang_thai_lam_viec.required' => 'Vui lòng chọn trạng thái làm việc.',
            'ten_dang_nhap.required' => 'Vui lòng nhập tên đăng nhập.',
            'ten_dang_nhap.unique' => 'Tên đăng nhập đã tồn tại.',
            'ten_dang_nhap.alpha_dash' => 'Tên đăng nhập chỉ được chứa chữ, số, dấu gạch ngang và gạch dưới.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        if (strlen($validated['password']) > 72) {
            throw ValidationException::withMessages([
                'password' => 'Mật khẩu không được vượt quá 72 byte.'
            ]);
        }

        DB::transaction(function () use ($validated) {

            // Bước 1: Tạo tài khoản đăng nhập
            $taiKhoan = TaiKhoan::create([
                'ten_dang_nhap' => $validated['ten_dang_nhap'],
                'mat_khau' => Hash::make($validated['password']),
                'email' => $validated['email'] ?? null,
                'vai_tro' => 'NHAN_VIEN_Y_TE',
                'trang_thai_tai_khoan' => 'HOAT_DONG',
            ]);

            // Bước 2: Tạo hồ sơ nhân viên y tế
            NhanVienYTe::create([
                'ma_tai_khoan' => $taiKhoan->ma_tai_khoan,
                'ho_ten' => $validated['ho_ten'],
                'ngay_sinh' => $validated['ngay_sinh'] ?? null,
                'gioi_tinh' => $validated['gioi_tinh'] ?? null,
                'so_dien_thoai' => $validated['so_dien_thoai'],
                'dia_chi' => $validated['dia_chi'] ?? null,
                'chuyen_mon' => $validated['chuyen_mon'],
                'trang_thai_lam_viec' => $validated['trang_thai_lam_viec'],
            ]);

        });

        return redirect()
            ->route('nhan-vien-y-te.index')
            ->with(
                'success',
                'Thêm nhân viên y tế và tạo tài khoản thành công!'
            );
    }

    // Xem chi tiết nhân viên y tế
    public function show($id)
    {
        // Lấy thông tin nhân viên y tế và tài khoản
        $nhanVien = NhanVienYTe::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,email,vai_tro,trang_thai_tai_khoan,ngay_tao'
        ])->findOrFail($id);

        // Lấy các chuyến được phân công
        $query = DB::table('PHAN_CONG as pc')
            ->join('CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen', '=', 'cc.ma_chuyen')
            ->where('pc.ma_nv_y_te', $id)
            ->where('pc.trang_thai_phan_cong', '!=', 'DA_THAY_THE');

        // Tổng số chuyến
        $tongChuyen = (clone $query)
            ->distinct()
            ->count('pc.ma_chuyen');

        // Số chuyến hoàn thành
        $chuyenHoanThanh = (clone $query)
            ->where('cc.trang_thai_chuyen', 'HOAN_THANH')
            ->where('pc.trang_thai_phan_cong', 'HOAN_THANH')
            ->distinct()
            ->count('pc.ma_chuyen');

        // Số chuyến đang thực hiện
        $chuyenDangThucHien = (clone $query)
            ->where('pc.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->whereIn('cc.trang_thai_chuyen', [
                'DA_PHAN_CONG',
                'DANG_DI_CHUYEN',
                'DA_DEN_NOI',
                'DANG_VAN_CHUYEN'
            ])
            ->distinct()
            ->count('pc.ma_chuyen');

        // Số chuyến đã hủy
        $chuyenDaHuy = (clone $query)
            ->where('cc.trang_thai_chuyen', 'DA_HUY')
            ->distinct()
            ->count('pc.ma_chuyen');

        return view('nhan_vien_y_te.show', compact(
            'nhanVien',
            'tongChuyen',
            'chuyenHoanThanh',
            'chuyenDangThucHien',
            'chuyenDaHuy'
        ));
    }
    // Hiển thị giao diện chỉnh sửa
    public function edit($id)
    {
        $nhanVien = NhanVienYTe::with('taiKhoan')
            ->findOrFail($id);

        if ($this->nhanVienDangBan($nhanVien)) {
            abort(403, 'Không thể chỉnh sửa nhân viên y tế đang được phân công.');
        }

        return view('nhan_vien_y_te.edit', compact('nhanVien'));
    }


    // Cập nhật thông tin nhân viên y tế
    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {

            $nhanVien = NhanVienYTe::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra nhân viên có đang được phân công
            if ($this->nhanVienDangBan($nhanVien)) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên y tế đang được phân công, không thể chỉnh sửa.'
                ]);
            }

            // Lấy tài khoản liên kết
            $taiKhoan = $nhanVien->taiKhoan()
                ->where('vai_tro', 'NHAN_VIEN_Y_TE')
                ->lockForUpdate()
                ->first();

            // Kiểm tra email trùng lặp
            $emailRule = Rule::unique('TAI_KHOAN', 'email');

            if ($taiKhoan) {
                $emailRule->ignore(
                    $taiKhoan->ma_tai_khoan,
                    'ma_tai_khoan'
                );
            }

            // Kiểm tra dữ liệu
            $validated = $request->validate([

                'ho_ten' => 'required|string|max:100',
                'ngay_sinh' => 'nullable|date|before:today',
                'gioi_tinh' => 'nullable|in:NAM,NU,KHAC',
                'so_dien_thoai' => 'required|string|max:15',
                'dia_chi' => 'nullable|string|max:255',
                'chuyen_mon' => 'required|string|max:100',

                'trang_thai_lam_viec' => 'nullable|in:SAN_SANG,TAM_NGHI',

                'email' => [
                    'nullable',
                    'email',
                    'max:100',
                    $emailRule
                ],

            ], [
                'ho_ten.required' => 'Vui lòng nhập họ và tên.',
                'ngay_sinh.before' => 'Ngày sinh không hợp lệ.',
                'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
                'chuyen_mon.required' => 'Vui lòng nhập chuyên môn.',
                'email.email' => 'Email không đúng định dạng.',
                'email.unique' => 'Email đã được sử dụng.',
            ]);

            // Giữ nguyên nếu nhân viên đã ngừng hoạt động
            if ($nhanVien->trang_thai_lam_viec === 'NGUNG_HOAT_DONG') {

                $trangThai = 'NGUNG_HOAT_DONG';

            } else {

                $trangThai = $validated['trang_thai_lam_viec'] ?? null;

                if (!$trangThai) {
                    throw ValidationException::withMessages([
                        'trang_thai_lam_viec' => 'Vui lòng chọn trạng thái làm việc.'
                    ]);
                }

                // Kiểm tra trạng thái tài khoản
                if (
                    $trangThai === 'SAN_SANG'
                    && (!$taiKhoan
                        || $taiKhoan->trang_thai_tai_khoan !== 'HOAT_DONG')
                ) {
                    throw ValidationException::withMessages([
                        'trang_thai_lam_viec' => 'Tài khoản không hoạt động, không thể chuyển sang sẵn sàng.'
                    ]);
                }
            }

            // Cập nhật bảng NHAN_VIEN_Y_TE
            $nhanVien->update([
                'ho_ten' => $validated['ho_ten'],
                'ngay_sinh' => $validated['ngay_sinh'] ?? null,
                'gioi_tinh' => $validated['gioi_tinh'] ?? null,
                'so_dien_thoai' => $validated['so_dien_thoai'],
                'dia_chi' => $validated['dia_chi'] ?? null,
                'chuyen_mon' => $validated['chuyen_mon'],
                'trang_thai_lam_viec' => $trangThai,
            ]);

            // Cập nhật email tài khoản
            if ($taiKhoan && array_key_exists('email', $validated)) {

                $taiKhoan->update([
                    'email' => $validated['email']
                ]);

            }

        });

        return redirect()
            ->route('nhan-vien-y-te.index')
            ->with(
                'success',
                'Cập nhật thông tin nhân viên y tế thành công!'
            );
    }
//
    // Xem lịch sử chuyến cấp cứu của nhân viên y tế
    public function lichSu(Request $request, $id)
    {
        // Lấy thông tin nhân viên y tế
        $nhanVien = NhanVienYTe::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,trang_thai_tai_khoan'
        ])->findOrFail($id);

        // Kiểm tra dữ liệu tìm kiếm và lọc
        $request->validate([
            'tim_kiem' => 'nullable|string|max:100',
            'trang_thai' => 'nullable|in:DANG_HIEU_LUC,DA_THAY_THE,HOAN_THANH,DA_HUY',
            'tu_ngay' => 'nullable|date_format:Y-m-d',
            'den_ngay' => 'nullable|date_format:Y-m-d',
        ]);

        // Kiểm tra khoảng thời gian
        if (
            $request->filled('tu_ngay')
            && $request->filled('den_ngay')
            && $request->den_ngay < $request->tu_ngay
        ) {
            return redirect()
                ->route('nhan-vien-y-te.lich-su', $id)
                ->withErrors([
                    'den_ngay' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.'
                ]);
        }

        // Truy vấn thống kê lượt phân công
        $thongKe = DB::table('PHAN_CONG')
            ->where('ma_nv_y_te', $id);

        $tongLuot = (clone $thongKe)->count();

        $luotHoanThanh = (clone $thongKe)
            ->where('trang_thai_phan_cong', 'HOAN_THANH')
            ->count();

        $luotHieuLuc = (clone $thongKe)
            ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->count();

        $luotDaHuy = (clone $thongKe)
            ->where('trang_thai_phan_cong', 'DA_HUY')
            ->count();

        $luotThayThe = (clone $thongKe)
            ->where('trang_thai_phan_cong', 'DA_THAY_THE')
            ->count();

        // Truy vấn lịch sử chuyến cấp cứu
        $query = DB::table('PHAN_CONG as pc')

            ->join('CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen', '=', 'cc.ma_chuyen')

            ->join('YEU_CAU_CAP_CUU as yc',
                'cc.ma_yeu_cau', '=', 'yc.ma_yeu_cau')

            ->leftJoin('XE_CAP_CUU as xe',
                'pc.ma_xe', '=', 'xe.ma_xe')

            ->leftJoin('TAI_XE as tx',
                'pc.ma_tai_xe', '=', 'tx.ma_tai_xe')

            ->leftJoin('NHAN_VIEN_DIEU_PHOI as dp',
                'pc.ma_nv_dieu_phoi', '=', 'dp.ma_nv_dieu_phoi')

            ->where('pc.ma_nv_y_te', $id)

            ->select(
                'pc.ma_phan_cong',
                'pc.ma_chuyen',
                'pc.thoi_gian_phan_cong',
                'pc.trang_thai_phan_cong',
                'pc.ghi_chu as ghi_chu_phan_cong',

                'cc.thoi_gian_bat_dau',
                'cc.thoi_gian_hoan_thanh',
                'cc.trang_thai_chuyen',

                'yc.dia_diem_don',

                'xe.bien_so_xe',

                'tx.ho_ten as ten_tai_xe',

                'dp.ho_ten as ten_dieu_phoi_vien'
            );

        // Tìm kiếm lịch sử
        if ($request->filled('tim_kiem')) {

            $tuKhoa = $request->tim_kiem;

            $query->where(function ($q) use ($tuKhoa) {

                $q->where('pc.ma_chuyen', 'like', '%' . $tuKhoa . '%')
                ->orWhere('xe.bien_so_xe', 'like', '%' . $tuKhoa . '%')
                ->orWhere('tx.ho_ten', 'like', '%' . $tuKhoa . '%')
                ->orWhere('dp.ho_ten', 'like', '%' . $tuKhoa . '%')
                ->orWhere('yc.dia_diem_don', 'like', '%' . $tuKhoa . '%');

            });
        }

        // Lọc theo trạng thái phân công
        if ($request->filled('trang_thai')) {

            $query->where(
                'pc.trang_thai_phan_cong',
                $request->trang_thai
            );
        }

        // Lọc từ ngày
        if ($request->filled('tu_ngay')) {

            $query->whereDate(
                'pc.thoi_gian_phan_cong',
                '>=',
                $request->tu_ngay
            );
        }

        // Lọc đến ngày
        if ($request->filled('den_ngay')) {

            $query->whereDate(
                'pc.thoi_gian_phan_cong',
                '<=',
                $request->den_ngay
            );
        }

        // Sắp xếp và phân trang
        $lichSuChuyen = $query
            ->orderByDesc('pc.thoi_gian_phan_cong')
            ->orderByDesc('pc.ma_phan_cong')
            ->paginate(10)
            ->withQueryString();

        return view('nhan_vien_y_te.lich_su', compact(
            'nhanVien',
            'lichSuChuyen',
            'tongLuot',
            'luotHoanThanh',
            'luotHieuLuc',
            'luotDaHuy',
            'luotThayThe'
        ));
    }

//

    // Kiểm tra nhân viên y tế đang được phân công
    private function nhanVienDangBan(NhanVienYTe $nhanVien): bool
    {
        return $nhanVien->trang_thai_lam_viec === 'DANG_THUC_HIEN'
            || DB::table('PHAN_CONG')
                ->where('ma_nv_y_te', $nhanVien->ma_nv_y_te)
                ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
                ->exists();
    }
        // Ngừng hoạt động nhân viên y tế
    public function ngungHoatDong($id)
    {
        DB::transaction(function () use ($id) {

            $nhanVien = NhanVienYTe::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra nhân viên đang được phân công
            if ($this->nhanVienDangBan($nhanVien)) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên y tế đang được phân công, không thể ngừng hoạt động.'
                ]);
            }

            // Kiểm tra trạng thái hiện tại
            if ($nhanVien->trang_thai_lam_viec === 'NGUNG_HOAT_DONG') {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên y tế này đã ngừng hoạt động.'
                ]);
            }

            // Lấy tài khoản liên kết
            $taiKhoan = $nhanVien->taiKhoan()
                ->where('vai_tro', 'NHAN_VIEN_Y_TE')
                ->lockForUpdate()
                ->first();

            if (!$taiKhoan) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Không tìm thấy tài khoản nhân viên y tế hợp lệ.'
                ]);
            }

            // Cập nhật trạng thái làm việc
            $nhanVien->update([
                'trang_thai_lam_viec' => 'NGUNG_HOAT_DONG'
            ]);

            // Khóa tài khoản đăng nhập
            $taiKhoan->update([
                'trang_thai_tai_khoan' => 'BI_KHOA'
            ]);

        });

        return redirect()
            ->route('nhan-vien-y-te.index')
            ->with(
                'success',
                'Ngừng hoạt động nhân viên y tế thành công!'
            );
    }


    // Kích hoạt lại nhân viên y tế
    public function kichHoat($id)
    {
        DB::transaction(function () use ($id) {

            $nhanVien = NhanVienYTe::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra trạng thái hiện tại
            if ($nhanVien->trang_thai_lam_viec !== 'NGUNG_HOAT_DONG') {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên y tế không ở trạng thái ngừng hoạt động.'
                ]);
            }

            // Kiểm tra phân công hiệu lực
            if ($this->nhanVienDangBan($nhanVien)) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên y tế đang có phân công hiệu lực.'
                ]);
            }

            // Lấy tài khoản liên kết
            $taiKhoan = $nhanVien->taiKhoan()
                ->where('vai_tro', 'NHAN_VIEN_Y_TE')
                ->lockForUpdate()
                ->first();

            if (!$taiKhoan) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Không tìm thấy tài khoản nhân viên y tế hợp lệ.'
                ]);
            }

            // Chuyển nhân viên sang trạng thái tạm nghỉ
            $nhanVien->update([
                'trang_thai_lam_viec' => 'TAM_NGHI'
            ]);

            // Mở khóa tài khoản
            $taiKhoan->update([
                'trang_thai_tai_khoan' => 'HOAT_DONG'
            ]);

        });

        return redirect()
            ->route('nhan-vien-y-te.index')
            ->with(
                'success',
                'Kích hoạt lại nhân viên y tế thành công!'
            );
    }


}