<?php

namespace App\Http\Controllers;

use App\Models\TaiXe;
use Illuminate\Http\Request;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaiXeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tim_kiem' => 'nullable|string|max:100',
            'trang_thai' => 'nullable|in:SAN_SANG,DANG_THUC_HIEN,TAM_NGHI,NGUNG_HOAT_DONG',
        ]);

        // Lấy tài xế kèm thông tin tài khoản
        $query = TaiXe::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,trang_thai_tai_khoan'
        ]);

        // Tìm kiếm tài xế
        if ($request->filled('tim_kiem')) {

            $tuKhoa = $request->tim_kiem;

            $query->where(function ($q) use ($tuKhoa) {

                $q->where('ho_ten', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('so_dien_thoai', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('so_gplx', 'like', '%' . $tuKhoa . '%');

            });
        }

        // Lọc theo trạng thái làm việc
        if ($request->filled('trang_thai')) {

            $query->where(
                'trang_thai_lam_viec',
                $request->trang_thai
            );
        }

        // Danh sách tài xế
        $danhSachTaiXe = $query
            ->orderByDesc('ma_tai_xe')
            ->paginate(10)
            ->withQueryString();

        // Thống kê tài xế
        $tongTaiXe = TaiXe::count();

        $taiXeSanSang = TaiXe::where(
            'trang_thai_lam_viec', 'SAN_SANG'
        )->count();

        $taiXeDangThucHien = TaiXe::where(
            'trang_thai_lam_viec', 'DANG_THUC_HIEN'
        )->count();

        $taiXeTamNghi = TaiXe::where(
            'trang_thai_lam_viec', 'TAM_NGHI'
        )->count();

        $taiXeNgungHoatDong = TaiXe::where(
            'trang_thai_lam_viec', 'NGUNG_HOAT_DONG'
        )->count();

        return view('tai_xe.index', compact(
            'danhSachTaiXe',
            'tongTaiXe',
            'taiXeSanSang',
            'taiXeDangThucHien',
            'taiXeTamNghi',
            'taiXeNgungHoatDong'
        ));
    }
        // Hiển thị giao diện thêm tài xế
        public function create()
        {
            return view('tai_xe.create');
        }

        // Lưu tài xế và tài khoản đăng nhập
        public function store(Request $request)
        {
            // Kiểm tra dữ liệu đầu vào
            $validated = $request->validate([

                // Thông tin cá nhân
                'ho_ten' => 'required|string|max:100',
                'ngay_sinh' => 'nullable|date|before:today',
                'gioi_tinh' => 'nullable|in:NAM,NU,KHAC',
                'so_dien_thoai' => 'required|string|max:15',
                'dia_chi' => 'nullable|string|max:255',

                // Thông tin nghề nghiệp
                'so_gplx' => 'required|string|max:20|unique:TAI_XE,so_gplx',
                'hang_gplx' => 'required|string|max:10',
                'trang_thai_lam_viec' => 'required|in:SAN_SANG,TAM_NGHI',

                // Thông tin tài khoản
                'ten_dang_nhap' => 'required|string|alpha_dash|max:50|unique:TAI_KHOAN,ten_dang_nhap',
                'email' => 'nullable|email|max:100|unique:TAI_KHOAN,email',
                'password' => 'required|string|min:8|max:72|confirmed',

            ], [
                'ho_ten.required' => 'Vui lòng nhập họ và tên.',
                'ngay_sinh.before' => 'Ngày sinh không hợp lệ.',
                'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
                'so_gplx.required' => 'Vui lòng nhập số giấy phép lái xe.',
                'so_gplx.unique' => 'Số giấy phép lái xe đã tồn tại.',
                'hang_gplx.required' => 'Vui lòng nhập hạng giấy phép lái xe.',
                'ten_dang_nhap.required' => 'Vui lòng nhập tên đăng nhập.',
                'ten_dang_nhap.unique' => 'Tên đăng nhập đã tồn tại.',
                'ten_dang_nhap.alpha_dash' => 'Tên đăng nhập không được chứa khoảng trắng hoặc ký tự đặc biệt ngoài dấu gạch.',
                'email.email' => 'Email không đúng định dạng.',
                'email.unique' => 'Email đã được sử dụng.',
                'password.required' => 'Vui lòng nhập mật khẩu.',
                'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
                'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            ]);

            if (strlen($validated['password']) > 72) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'password' => 'Mật khẩu không được vượt quá 72 byte.'
                ]);
            }

            DB::transaction(function () use ($validated) {

                // Bước 1: Tạo tài khoản đăng nhập
                $taiKhoan = TaiKhoan::create([
                    'ten_dang_nhap' => $validated['ten_dang_nhap'],
                    'mat_khau' => Hash::make($validated['password']),
                    'email' => $validated['email'] ?? null,
                    'vai_tro' => 'TAI_XE',
                    'trang_thai_tai_khoan' => 'HOAT_DONG',
                ]);

                // Bước 2: Tạo hồ sơ tài xế
                TaiXe::create([
                    'ma_tai_khoan' => $taiKhoan->ma_tai_khoan,
                    'ho_ten' => $validated['ho_ten'],
                    'ngay_sinh' => $validated['ngay_sinh'] ?? null,
                    'gioi_tinh' => $validated['gioi_tinh'] ?? null,
                    'so_dien_thoai' => $validated['so_dien_thoai'],
                    'dia_chi' => $validated['dia_chi'] ?? null,
                    'so_gplx' => $validated['so_gplx'],
                    'hang_gplx' => $validated['hang_gplx'],
                    'trang_thai_lam_viec' => $validated['trang_thai_lam_viec'],
                ]);

            });

            return redirect()
                ->route('tai-xe.index')
                ->with('success', 'Thêm tài xế và tạo tài khoản thành công!');
        }
        // Xem chi tiết tài xế
        public function show($id)
        {
            // Lấy thông tin tài xế và tài khoản
            $taiXe = TaiXe::with([
                'taiKhoan:ma_tai_khoan,ten_dang_nhap,email,vai_tro,trang_thai_tai_khoan,ngay_tao'
            ])->findOrFail($id);

            // Lấy các chuyến được phân công cho tài xế
            $query = DB::table('PHAN_CONG as pc')
                ->join('CHUYEN_CAP_CUU as cc',
                    'pc.ma_chuyen', '=', 'cc.ma_chuyen')
                ->where('pc.ma_tai_xe', $id)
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

            return view('tai_xe.show', compact(
                'taiXe',
                'tongChuyen',
                'chuyenHoanThanh',
                'chuyenDangThucHien',
                'chuyenDaHuy'
            ));
        }
        // Xem lịch sử chuyến cấp cứu của tài xế
        public function lichSu(Request $request, $id)
        {
            // Lấy thông tin tài xế
            $taiXe = TaiXe::with([
                'taiKhoan:ma_tai_khoan,ten_dang_nhap,trang_thai_tai_khoan'
            ])->findOrFail($id);

            // Kiểm tra điều kiện tìm kiếm
            $validated = $request->validate([
                'tim_kiem' => 'nullable|string|max:100',
                'trang_thai' => 'nullable|in:DANG_HIEU_LUC,DA_THAY_THE,HOAN_THANH,DA_HUY',
                'tu_ngay' => 'nullable|date_format:Y-m-d',
                'den_ngay' => 'nullable|date_format:Y-m-d',
            ]);

            if (
                $request->filled('tu_ngay')
                && $request->filled('den_ngay')
                && $validated['den_ngay'] < $validated['tu_ngay']
            ) {
                throw ValidationException::withMessages([
                    'den_ngay' => 'Đến ngày phải lớn hơn hoặc bằng từ ngày.'
                ]);
            }

            // Thống kê toàn bộ lượt phân công
            $thongKe = DB::table('PHAN_CONG')
                ->where('ma_tai_xe', $id);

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

            // Liên kết các bảng dữ liệu
            $query = DB::table('PHAN_CONG as pc')

                ->join('CHUYEN_CAP_CUU as cc',
                    'pc.ma_chuyen', '=', 'cc.ma_chuyen')

                ->join('YEU_CAU_CAP_CUU as yc',
                    'cc.ma_yeu_cau', '=', 'yc.ma_yeu_cau')

                ->leftJoin('XE_CAP_CUU as xe',
                    'pc.ma_xe', '=', 'xe.ma_xe')

                ->leftJoin('NHAN_VIEN_Y_TE as yt',
                    'pc.ma_nv_y_te', '=', 'yt.ma_nv_y_te')

                ->leftJoin('NHAN_VIEN_DIEU_PHOI as dp',
                    'pc.ma_nv_dieu_phoi', '=', 'dp.ma_nv_dieu_phoi')

                ->where('pc.ma_tai_xe', $id)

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
                    'yt.ho_ten as ten_nhan_vien_y_te',
                    'dp.ho_ten as ten_dieu_phoi_vien'
                );

            // Tìm kiếm
            if ($request->filled('tim_kiem')) {

                $tuKhoa = $validated['tim_kiem'];

                $query->where(function ($q) use ($tuKhoa) {

                    $q->where('pc.ma_chuyen', 'like', '%' . $tuKhoa . '%')

                    ->orWhere('xe.bien_so_xe', 'like', '%' . $tuKhoa . '%')

                    ->orWhere('yt.ho_ten', 'like', '%' . $tuKhoa . '%')

                    ->orWhere('dp.ho_ten', 'like', '%' . $tuKhoa . '%')

                    ->orWhere('yc.dia_diem_don', 'like', '%' . $tuKhoa . '%');

                });
            }

            // Lọc theo trạng thái phân công
            if ($request->filled('trang_thai')) {

                $query->where(
                    'pc.trang_thai_phan_cong',
                    $validated['trang_thai']
                );
            }

            // Lọc từ ngày
            if ($request->filled('tu_ngay')) {

                $query->whereDate(
                    'pc.thoi_gian_phan_cong',
                    '>=',
                    $validated['tu_ngay']
                );
            }

            // Lọc đến ngày
            if ($request->filled('den_ngay')) {

                $query->whereDate(
                    'pc.thoi_gian_phan_cong',
                    '<=',
                    $validated['den_ngay']
                );
            }

            // Sắp xếp và phân trang
            $lichSuChuyen = $query
                ->orderByDesc('pc.thoi_gian_phan_cong')
                ->orderByDesc('pc.ma_phan_cong')
                ->paginate(10)
                ->withQueryString();

            return view('tai_xe.lich_su', compact(
                'taiXe',
                'lichSuChuyen',
                'tongLuot',
                'luotHoanThanh',
                'luotHieuLuc',
                'luotDaHuy',
                'luotThayThe'
            ));
        }
            // Kích hoạt lại tài xế
    public function kichHoat($id)
    {
        DB::transaction(function () use ($id) {

            // Lấy và khóa bản ghi tài xế
            $taiXe = TaiXe::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra trạng thái hiện tại
            if (
                $taiXe->trang_thai_lam_viec
                    !== 'NGUNG_HOAT_DONG'
            ) {
                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Tài xế không ở trạng thái ngừng hoạt động.'
                ]);
            }

            // Kiểm tra phân công đang hiệu lực
            $conPhanCong = DB::table('PHAN_CONG')
                ->where('ma_tai_xe', $taiXe->ma_tai_xe)
                ->where(
                    'trang_thai_phan_cong',
                    'DANG_HIEU_LUC'
                )
                ->exists();

            if ($conPhanCong) {

                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Tài xế còn phân công đang hiệu lực. Vui lòng kiểm tra dữ liệu.'
                ]);

            }

            // Lấy tài khoản liên kết
            $taiKhoan = $taiXe->taiKhoan()
                ->where('vai_tro', 'TAI_XE')
                ->lockForUpdate()
                ->first();

            if (!$taiKhoan) {

                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Không tìm thấy tài khoản tài xế hợp lệ.'
                ]);

            }
// Bổ sung sau
            // Kích hoạt lại tài xế
            $taiXe->update([
                'trang_thai_lam_viec' => 'TAM_NGHI'
            ]);

            // Mở khóa tài khoản đăng nhập
            $taiKhoan->update([
                'trang_thai_tai_khoan' => 'HOAT_DONG'
            ]);

        });

        return redirect()
            ->route('tai-xe.index')
            ->with(
                'success',
                'Kích hoạt lại tài xế thành công!'
            );
    }
    // Ngừng hoạt động tài xế
    public function ngungHoatDong($id)
    {
        DB::transaction(function () use ($id) {

            // Lấy và khóa bản ghi tài xế
            $taiXe = TaiXe::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra tài xế đã ngừng hoạt động
            if (
                $taiXe->trang_thai_lam_viec
                    === 'NGUNG_HOAT_DONG'
            ) {
                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Tài xế này đã ngừng hoạt động.'
                ]);
            }

            // Kiểm tra tài xế đang thực hiện chuyến
            $conPhanCong = DB::table('PHAN_CONG')
                ->where('ma_tai_xe', $taiXe->ma_tai_xe)
                ->where(
                    'trang_thai_phan_cong',
                    'DANG_HIEU_LUC'
                )
                ->exists();

            if (
                $taiXe->trang_thai_lam_viec
                    === 'DANG_THUC_HIEN'
                || $conPhanCong
            ) {
                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Tài xế đang thực hiện chuyến cấp cứu hoặc còn phân công hiệu lực. Không thể ngừng hoạt động.'
                ]);
            }

            // Lấy tài khoản liên kết
            $taiKhoan = $taiXe->taiKhoan()
                ->where('vai_tro', 'TAI_XE')
                ->lockForUpdate()
                ->first();

            // Kiểm tra tài khoản hợp lệ
            if (!$taiKhoan) {

                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Không tìm thấy tài khoản tài xế hợp lệ.'
                ]);

            }

            // Cập nhật trạng thái làm việc
            $taiXe->update([
                'trang_thai_lam_viec' => 'NGUNG_HOAT_DONG'
            ]);

            // Khóa tài khoản đăng nhập
            $taiKhoan->update([
                'trang_thai_tai_khoan' => 'BI_KHOA'
            ]);

        });

        return redirect()
            ->route('tai-xe.index')
            ->with(
                'success',
                'Ngừng hoạt động tài xế thành công!'
            );
    }
////// đã hết đoạn bổ sung

    // Hiển thị giao diện chỉnh sửa tài xế
    public function edit($id)
    {
        // 1. Lấy thông tin tài xế
        $taiXe = TaiXe::with('taiKhoan')->findOrFail($id);

        // 2. Lấy tài khoản liên kết
        $taiKhoan = $taiXe->taiKhoan;

        abort_unless(
            $taiKhoan && $taiKhoan->vai_tro === 'TAI_XE',
            403,
            'Tài khoản liên kết không hợp lệ.'
        );

        // 3. Kiểm tra phân công đang hiệu lực
        $dangCoPhanCong = DB::table('PHAN_CONG')
            ->where('ma_tai_xe', $id)
            ->where(
                'trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )
            ->exists();

        // 4. Không cho chỉnh sửa tài xế đang thực hiện chuyến
        if (
            $taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
            || $dangCoPhanCong
        ) {
            return redirect()
                ->route('tai-xe.index')
                ->withErrors([
                    'tai_xe' =>
                        'Tài xế đang thực hiện chuyến cấp cứu, không thể chỉnh sửa thông tin.'
                ]);
        }

        // 5. Trả dữ liệu về giao diện
        return view('tai_xe.edit', compact(
            'taiXe',
            'taiKhoan'
        ));
    }
    // Cập nhật thông tin tài xế
    public function update(Request $request, $id)
    {
        // 1. Kiểm tra tài xế tồn tại
        TaiXe::findOrFail($id);

        // 2. Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'ho_ten' =>
                'required|string|max:100',

            'ngay_sinh' =>
                'nullable|date|before_or_equal:today',

            'gioi_tinh' =>
                'nullable|in:NAM,NU,KHAC',

            'so_dien_thoai' => [
                'required',
                'string',
                'max:15',
                'regex:/^\+?[0-9]{7,14}$/'
            ],

            'dia_chi' =>
                'nullable|string|max:255',

            'so_gplx' => [
                'required',
                'string',
                'max:20',
                Rule::unique('TAI_XE', 'so_gplx')
                    ->ignore($id, 'ma_tai_xe')
            ],

            'hang_gplx' =>
                'required|string|max:10',

            'trang_thai_lam_viec' =>
                'sometimes|required|in:SAN_SANG,TAM_NGHI,NGUNG_HOAT_DONG',

        ], [

            'ho_ten.required' =>
                'Vui lòng nhập họ tên tài xế.',

            'ho_ten.max' =>
                'Họ tên không được vượt quá 100 ký tự.',

            'ngay_sinh.date' =>
                'Ngày sinh không hợp lệ.',

            'ngay_sinh.before_or_equal' =>
                'Ngày sinh không được lớn hơn ngày hiện tại.',

            'gioi_tinh.in' =>
                'Giới tính không hợp lệ.',

            'so_dien_thoai.required' =>
                'Vui lòng nhập số điện thoại.',

            'so_dien_thoai.regex' =>
                'Số điện thoại không đúng định dạng.',

            'dia_chi.max' =>
                'Địa chỉ không được vượt quá 255 ký tự.',

            'so_gplx.required' =>
                'Vui lòng nhập số giấy phép lái xe.',

            'so_gplx.unique' =>
                'Số giấy phép lái xe đã tồn tại.',

            'so_gplx.max' =>
                'Số giấy phép lái xe không được vượt quá 20 ký tự.',

            'hang_gplx.required' =>
                'Vui lòng nhập hạng giấy phép lái xe.',

            'hang_gplx.max' =>
                'Hạng giấy phép lái xe không được vượt quá 10 ký tự.',

            'trang_thai_lam_viec.in' =>
                'Trạng thái làm việc không hợp lệ.',

        ]);

        // 3. Thực hiện cập nhật trong Transaction
        DB::transaction(function () use ($validated, $id) {

            // Khóa bản ghi tài xế
            $taiXe = TaiXe::lockForUpdate()
                ->findOrFail($id);

            // Khóa tài khoản liên kết
            $taiKhoan = TaiKhoan::lockForUpdate()
                ->findOrFail($taiXe->ma_tai_khoan);

            abort_unless(
                $taiKhoan->vai_tro === 'TAI_XE',
                403,
                'Tài khoản liên kết không hợp lệ.'
            );

            // Kiểm tra phân công đang hiệu lực
            $dangCoPhanCong = DB::table('PHAN_CONG')
                ->where('ma_tai_xe', $id)
                ->where(
                    'trang_thai_phan_cong',
                    'DANG_HIEU_LUC'
                )
                ->lockForUpdate()
                ->first();

            // Không cho cập nhật tài xế đang có nhiệm vụ
            if (
                $taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
                || $dangCoPhanCong
            ) {
                throw ValidationException::withMessages([
                    'tai_xe' =>
                        'Tài xế đang thực hiện chuyến cấp cứu, không thể chỉnh sửa.'
                ]);
            }

            // Xác định trạng thái làm việc
            $trangThaiMoi =
                $validated['trang_thai_lam_viec']
                ?? $taiXe->trang_thai_lam_viec;

            // Không kích hoạt tài xế bằng chức năng chỉnh sửa
            if (
                $taiXe->trang_thai_lam_viec === 'NGUNG_HOAT_DONG'
                && $trangThaiMoi !== 'NGUNG_HOAT_DONG'
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Vui lòng sử dụng chức năng kích hoạt tài xế.'
                ]);
            }

            // Không ngừng hoạt động bằng chức năng chỉnh sửa
            if (
                $taiXe->trang_thai_lam_viec !== 'NGUNG_HOAT_DONG'
                && $trangThaiMoi === 'NGUNG_HOAT_DONG'
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Vui lòng sử dụng chức năng ngừng hoạt động tài xế.'
                ]);
            }

            // Tài khoản bị khóa không được chuyển sang sẵn sàng
            if (
                $taiKhoan->trang_thai_tai_khoan !== 'HOAT_DONG'
                && $trangThaiMoi === 'SAN_SANG'
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Tài khoản đang bị khóa, không thể chuyển tài xế sang trạng thái sẵn sàng.'
                ]);
            }

            // 4. Cập nhật thông tin tài xế
            // 4. Cập nhật thông tin tài xế
            $taiXe->update([

                'ho_ten' =>
                    $validated['ho_ten'],

                'ngay_sinh' =>
                    array_key_exists('ngay_sinh', $validated)
                        ? $validated['ngay_sinh']
                        : $taiXe->ngay_sinh,

                'gioi_tinh' =>
                    array_key_exists('gioi_tinh', $validated)
                        ? $validated['gioi_tinh']
                        : $taiXe->gioi_tinh,

                'so_dien_thoai' =>
                    $validated['so_dien_thoai'],

                'dia_chi' =>
                    array_key_exists('dia_chi', $validated)
                        ? $validated['dia_chi']
                        : $taiXe->dia_chi,

                'so_gplx' =>
                    $validated['so_gplx'],

                'hang_gplx' =>
                    $validated['hang_gplx'],

                'trang_thai_lam_viec' =>
                    $trangThaiMoi,

            ]);

        }, 3);

        // 5. Thông báo thành công
        return redirect()
            ->route('tai-xe.index')
            ->with(
                'success',
                'Cập nhật thông tin tài xế thành công!'
            );
    }


}