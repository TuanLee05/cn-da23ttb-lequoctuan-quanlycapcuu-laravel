<?php

namespace App\Http\Controllers;

use App\Models\NhanVienDieuPhoi;
use Illuminate\Http\Request;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class NhanVienDieuPhoiController extends Controller
{
    public function index(Request $request)
    {
        // Kiểm tra dữ liệu tìm kiếm và lọc
        $request->validate([
            'tim_kiem' => 'nullable|string|max:100',
            'trang_thai' => 'nullable|in:DANG_TRUC,NGOAI_CA,TAM_NGHI,NGUNG_HOAT_DONG',
        ]);

        // Lấy danh sách nhân viên kèm tài khoản
        $query = NhanVienDieuPhoi::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,trang_thai_tai_khoan'
        ]);

        // Tìm kiếm nhân viên điều phối
        if ($request->filled('tim_kiem')) {

            $tuKhoa = $request->tim_kiem;

            $query->where(function ($q) use ($tuKhoa) {

                $q->where('ho_ten', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('so_dien_thoai', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('ca_truc', 'like', '%' . $tuKhoa . '%');

            });
        }

        // Lọc theo trạng thái làm việc
        if ($request->filled('trang_thai')) {

            $query->where(
                'trang_thai_lam_viec',
                $request->trang_thai
            );
        }

        // Danh sách nhân viên điều phối
        $danhSachNhanVien = $query
            ->orderByDesc('ma_nv_dieu_phoi')
            ->paginate(10)
            ->withQueryString();

        // Thống kê tổng số nhân viên
        $tongNhanVien = NhanVienDieuPhoi::count();

        // Thống kê nhân viên đang trực
        $nhanVienDangTruc = NhanVienDieuPhoi::where(
            'trang_thai_lam_viec', 'DANG_TRUC'
        )->count();

        // Thống kê nhân viên ngoài ca
        $nhanVienNgoaiCa = NhanVienDieuPhoi::where(
            'trang_thai_lam_viec', 'NGOAI_CA'
        )->count();

        // Thống kê nhân viên tạm nghỉ
        $nhanVienTamNghi = NhanVienDieuPhoi::where(
            'trang_thai_lam_viec', 'TAM_NGHI'
        )->count();

        // Thống kê nhân viên ngừng hoạt động
        $nhanVienNgungHoatDong = NhanVienDieuPhoi::where(
            'trang_thai_lam_viec', 'NGUNG_HOAT_DONG'
        )->count();

        return view('nhan_vien_dieu_phoi.index', compact(
            'danhSachNhanVien',
            'tongNhanVien',
            'nhanVienDangTruc',
            'nhanVienNgoaiCa',
            'nhanVienTamNghi',
            'nhanVienNgungHoatDong'
        ));
    }
    // Hiển thị giao diện thêm nhân viên điều phối
    public function create()
    {
        return view('nhan_vien_dieu_phoi.create');
    }


    // Lưu nhân viên điều phối và tài khoản
    public function store(Request $request)
    {
        $validated = $request->validate([

            // Thông tin cá nhân
            'ho_ten' => 'required|string|max:100',
            'ngay_sinh' => 'nullable|date|before:today',
            'gioi_tinh' => 'nullable|in:NAM,NU,KHAC',
            'so_dien_thoai' => 'required|string|max:15',
            'dia_chi' => 'nullable|string|max:255',

            // Thông tin công việc
            'ca_truc' => 'nullable|required_if:trang_thai_lam_viec,DANG_TRUC|string|max:50',

            'trang_thai_lam_viec' => 'required|in:DANG_TRUC,NGOAI_CA,TAM_NGHI',

            // Thông tin tài khoản
            'ten_dang_nhap' => 'required|string|alpha_dash|max:50|unique:TAI_KHOAN,ten_dang_nhap',

            'email' => 'nullable|email|max:100|unique:TAI_KHOAN,email',

            'password' => 'required|string|min:8|max:72|confirmed',

        ], [

            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ngay_sinh.before' => 'Ngày sinh không hợp lệ.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'ca_truc.required_if' => 'Vui lòng nhập ca trực khi nhân viên đang trực.',
            'ca_truc.max' => 'Ca trực không được vượt quá 50 ký tự.',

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

        // Kiểm tra độ dài mật khẩu theo byte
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

                'vai_tro' => 'NHAN_VIEN_DIEU_PHOI',

                'trang_thai_tai_khoan' => 'HOAT_DONG',

            ]);

            // Bước 2: Tạo hồ sơ nhân viên điều phối
            NhanVienDieuPhoi::create([

                'ma_tai_khoan' => $taiKhoan->ma_tai_khoan,

                'ho_ten' => $validated['ho_ten'],

                'ngay_sinh' => $validated['ngay_sinh'] ?? null,

                'gioi_tinh' => $validated['gioi_tinh'] ?? null,

                'so_dien_thoai' => $validated['so_dien_thoai'],

                'dia_chi' => $validated['dia_chi'] ?? null,

                'ca_truc' => $validated['ca_truc'] ?? null,

                'trang_thai_lam_viec' => $validated['trang_thai_lam_viec'],

            ]);

        });

        return redirect()
            ->route('nhan-vien-dieu-phoi.index')
            ->with(
                'success',
                'Thêm nhân viên điều phối và tạo tài khoản thành công!'
            );
    }
    // Xem chi tiết nhân viên điều phối
    public function show($id)
    {
        // Lấy thông tin nhân viên và tài khoản
        $nhanVien = NhanVienDieuPhoi::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,email,vai_tro,trang_thai_tai_khoan,ngay_tao'
        ])->findOrFail($id);

        // Tổng yêu cầu cấp cứu đã tiếp nhận
        $tongYeuCau = DB::table('YEU_CAU_CAP_CUU')
            ->where('ma_nv_dieu_phoi', $id)
            ->count();

        // Tổng lượt phân công đã thực hiện
        $tongPhanCong = DB::table('PHAN_CONG')
            ->where('ma_nv_dieu_phoi', $id)
            ->count();

        // Số lượt phân công đang hiệu lực
        $phanCongHieuLuc = DB::table('PHAN_CONG')
            ->where('ma_nv_dieu_phoi', $id)
            ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->count();

        // Tổng lượt điều phối được ghi nhận
        $tongDieuPhoi = DB::table('LICH_SU_DIEU_PHOI')
            ->where('ma_nv_dieu_phoi', $id)
            ->count();

        return view('nhan_vien_dieu_phoi.show', compact(
            'nhanVien',
            'tongYeuCau',
            'tongPhanCong',
            'phanCongHieuLuc',
            'tongDieuPhoi'
        ));
    }
    // Hiển thị giao diện chỉnh sửa nhân viên điều phối
    public function edit($id)
    {
        $nhanVien = NhanVienDieuPhoi::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,email,vai_tro,trang_thai_tai_khoan'
        ])->findOrFail($id);

        return view(
            'nhan_vien_dieu_phoi.edit',
            compact('nhanVien')
        );
    }


    // Cập nhật thông tin nhân viên điều phối
    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {

            // Lấy và khóa bản ghi nhân viên
            $nhanVien = NhanVienDieuPhoi::lockForUpdate()
                ->findOrFail($id);

            // Lấy tài khoản liên kết
            $taiKhoan = $nhanVien->taiKhoan()
                ->where('vai_tro', 'NHAN_VIEN_DIEU_PHOI')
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

            // Kiểm tra dữ liệu đầu vào
            $validated = $request->validate([

                // Thông tin cá nhân
                'ho_ten' => 'required|string|max:100',
                'ngay_sinh' => 'nullable|date|before:today',
                'gioi_tinh' => 'nullable|in:NAM,NU,KHAC',
                'so_dien_thoai' => 'required|string|max:15',
                'dia_chi' => 'nullable|string|max:255',

                // Thông tin công việc
                'ca_truc' => 'nullable|string|max:50',

                'trang_thai_lam_viec' => 'nullable|in:DANG_TRUC,NGOAI_CA,TAM_NGHI',

                // Thông tin tài khoản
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
                'ca_truc.max' => 'Ca trực không được vượt quá 50 ký tự.',
                'email.email' => 'Email không đúng định dạng.',
                'email.unique' => 'Email đã được sử dụng.',

            ]);

            // Kiểm tra trạng thái làm việc
            if (
                $nhanVien->trang_thai_lam_viec
                    === 'NGUNG_HOAT_DONG'
            ) {

                // Giữ nguyên trạng thái nếu đã ngừng hoạt động
                $trangThai = 'NGUNG_HOAT_DONG';

            } else {

                $trangThai = $validated['trang_thai_lam_viec']
                    ?? null;

                if (!$trangThai) {

                    throw ValidationException::withMessages([
                        'trang_thai_lam_viec' =>
                            'Vui lòng chọn trạng thái làm việc.'
                    ]);

                }

            }

            // Kiểm tra điều kiện đang trực
            if ($trangThai === 'DANG_TRUC') {

                // Bắt buộc có ca trực
                if (blank($validated['ca_truc'] ?? null)) {

                    throw ValidationException::withMessages([
                        'ca_truc' =>
                            'Vui lòng nhập ca trực khi nhân viên đang trực.'
                    ]);

                }

                // Tài khoản phải đang hoạt động
                if (
                    !$taiKhoan
                    || $taiKhoan->trang_thai_tai_khoan
                        !== 'HOAT_DONG'
                ) {

                    throw ValidationException::withMessages([
                        'trang_thai_lam_viec' =>
                            'Tài khoản không hoạt động, không thể chuyển sang đang trực.'
                    ]);

                }

            }

            // Cập nhật hồ sơ nhân viên điều phối
            $nhanVien->update([

                'ho_ten' => $validated['ho_ten'],

                'ngay_sinh' => $validated['ngay_sinh'] ?? null,

                'gioi_tinh' => $validated['gioi_tinh'] ?? null,

                'so_dien_thoai' => $validated['so_dien_thoai'],

                'dia_chi' => $validated['dia_chi'] ?? null,

                'ca_truc' => $validated['ca_truc'] ?? null,

                'trang_thai_lam_viec' => $trangThai,

            ]);

            // Cập nhật email của tài khoản
            if ($taiKhoan && array_key_exists('email', $validated)) {

                $taiKhoan->update([
                    'email' => $validated['email']
                ]);

            }

        });

        return redirect()
            ->route('nhan-vien-dieu-phoi.index')
            ->with(
                'success',
                'Cập nhật thông tin nhân viên điều phối thành công!'
            );
    }
        // Ngừng hoạt động nhân viên điều phối
    public function ngungHoatDong($id)
    {
        DB::transaction(function () use ($id) {

            // Lấy và khóa bản ghi nhân viên
            $nhanVien = NhanVienDieuPhoi::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra trạng thái hiện tại
            if (
                $nhanVien->trang_thai_lam_viec
                    === 'NGUNG_HOAT_DONG'
            ) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên điều phối này đã ngừng hoạt động.'
                ]);
            }

            // Kiểm tra công việc chưa kết thúc
            if ($this->conCongViec($nhanVien)) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên điều phối còn yêu cầu cấp cứu chưa kết thúc hoặc phân công đang hiệu lực. Không thể ngừng hoạt động.'
                ]);
            }

            // Lấy tài khoản liên kết
            $taiKhoan = $nhanVien->taiKhoan()
                ->where('vai_tro', 'NHAN_VIEN_DIEU_PHOI')
                ->lockForUpdate()
                ->first();

            if (!$taiKhoan) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Không tìm thấy tài khoản nhân viên điều phối hợp lệ.'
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
            ->route('nhan-vien-dieu-phoi.index')
            ->with(
                'success',
                'Ngừng hoạt động nhân viên điều phối thành công!'
            );
    }


    // Kích hoạt lại nhân viên điều phối
    public function kichHoat($id)
    {
        DB::transaction(function () use ($id) {

            // Lấy và khóa bản ghi nhân viên
            $nhanVien = NhanVienDieuPhoi::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra trạng thái hiện tại
            if (
                $nhanVien->trang_thai_lam_viec
                    !== 'NGUNG_HOAT_DONG'
            ) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Nhân viên điều phối không ở trạng thái ngừng hoạt động.'
                ]);
            }

            // Lấy tài khoản liên kết
            $taiKhoan = $nhanVien->taiKhoan()
                ->where('vai_tro', 'NHAN_VIEN_DIEU_PHOI')
                ->lockForUpdate()
                ->first();

            if (!$taiKhoan) {
                throw ValidationException::withMessages([
                    'nhan_vien' => 'Không tìm thấy tài khoản nhân viên điều phối hợp lệ.'
                ]);
            }

            // Chuyển về trạng thái ngoài ca
            $nhanVien->update([
                'trang_thai_lam_viec' => 'NGOAI_CA'
            ]);

            // Mở khóa tài khoản
            $taiKhoan->update([
                'trang_thai_tai_khoan' => 'HOAT_DONG'
            ]);

        });

        return redirect()
            ->route('nhan-vien-dieu-phoi.index')
            ->with(
                'success',
                'Kích hoạt lại nhân viên điều phối thành công!'
            );
    }


    // Kiểm tra công việc chưa kết thúc
    private function conCongViec(NhanVienDieuPhoi $nhanVien): bool
    {
        // Kiểm tra yêu cầu cấp cứu chưa kết thúc
        $conYeuCau = DB::table('YEU_CAU_CAP_CUU')
            ->where(
                'ma_nv_dieu_phoi',
                $nhanVien->ma_nv_dieu_phoi
            )
            ->whereIn('trang_thai_yeu_cau', [
                'CHO_PHAN_CONG',
                'DA_PHAN_CONG',
                'DANG_THUC_HIEN'
            ])
            ->exists();

        // Kiểm tra lượt phân công đang hiệu lực
        $conPhanCong = DB::table('PHAN_CONG')
            ->where(
                'ma_nv_dieu_phoi',
                $nhanVien->ma_nv_dieu_phoi
            )
            ->where(
                'trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )
            ->exists();

        return $conYeuCau || $conPhanCong;
    }
        // Xem lịch sử làm việc của nhân viên điều phối
    public function lichSu(Request $request, $id)
    {
        // Lấy thông tin nhân viên
        $nhanVien = NhanVienDieuPhoi::with([
            'taiKhoan:ma_tai_khoan,ten_dang_nhap,trang_thai_tai_khoan'
        ])->findOrFail($id);

        // Kiểm tra dữ liệu tìm kiếm và bộ lọc
        $validator = Validator::make($request->query(), [

            'tab' => 'nullable|in:tiep_nhan,phan_cong,nhat_ky',

            'tim_kiem' => 'nullable|string|max:100',

            'trang_thai' => 'nullable|string|max:30',

            'tu_ngay' => 'nullable|date_format:Y-m-d',

            'den_ngay' => 'nullable|date_format:Y-m-d',

            'page' => 'nullable|integer|min:1',

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('nhan-vien-dieu-phoi.lich-su', $id)
                ->withErrors($validator);
        }

        $validated = $validator->validated();

        // Xác định tab đang mở
        $tab = $validated['tab'] ?? 'tiep_nhan';

        // Kiểm tra khoảng thời gian
        if (
            !empty($validated['tu_ngay'])
            && !empty($validated['den_ngay'])
            && $validated['den_ngay'] < $validated['tu_ngay']
        ) {
            return redirect()
                ->route('nhan-vien-dieu-phoi.lich-su', [
                    'id' => $id,
                    'tab' => $tab
                ])
                ->withErrors([
                    'den_ngay' =>
                        'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.'
                ]);
        }

        // Thống kê toàn bộ lịch sử
        $tongYeuCau = DB::table('YEU_CAU_CAP_CUU')
            ->where('ma_nv_dieu_phoi', $id)
            ->count();

        $tongPhanCong = DB::table('PHAN_CONG')
            ->where('ma_nv_dieu_phoi', $id)
            ->count();

        $phanCongHieuLuc = DB::table('PHAN_CONG')
            ->where('ma_nv_dieu_phoi', $id)
            ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->count();

        $tongDieuPhoi = DB::table('LICH_SU_DIEU_PHOI')
            ->where('ma_nv_dieu_phoi', $id)
            ->count();


        // ==========================================
        // TAB 1: LỊCH SỬ TIẾP NHẬN YÊU CẦU
        // ==========================================
        if ($tab === 'tiep_nhan') {

            $trangThaiLoc = [
                'CHO_PHAN_CONG' => 'Chờ phân công',
                'DA_PHAN_CONG' => 'Đã phân công',
                'DANG_THUC_HIEN' => 'Đang thực hiện',
                'HOAN_THANH' => 'Hoàn thành',
                'DA_HUY' => 'Đã hủy'
            ];

            $query = DB::table('YEU_CAU_CAP_CUU as yc')
                ->where('yc.ma_nv_dieu_phoi', $id)
                ->select(
                    'yc.ma_yeu_cau',
                    'yc.nguoi_lien_he',
                    'yc.nguoi_can_ho_tro',
                    'yc.dia_diem_don',
                    'yc.muc_do_uu_tien',
                    'yc.thoi_gian_tiep_nhan',
                    'yc.trang_thai_yeu_cau',
                    'yc.ghi_chu'
                );

            // Các cột dùng để tìm kiếm
            $cotTimKiem = [
                'yc.ma_yeu_cau',
                'yc.nguoi_lien_he',
                'yc.nguoi_can_ho_tro',
                'yc.dia_diem_don'
            ];

            $cotTrangThai = 'yc.trang_thai_yeu_cau';

            $cotThoiGian = 'yc.thoi_gian_tiep_nhan';

            $cotMa = 'yc.ma_yeu_cau';

        }


        // ==========================================
        // TAB 2: LỊCH SỬ PHÂN CÔNG
        // ==========================================
        elseif ($tab === 'phan_cong') {

            $trangThaiLoc = [
                'DANG_HIEU_LUC' => 'Đang hiệu lực',
                'DA_THAY_THE' => 'Đã thay thế',
                'HOAN_THANH' => 'Hoàn thành',
                'DA_HUY' => 'Đã hủy'
            ];

            $query = DB::table('PHAN_CONG as pc')

                ->join('CHUYEN_CAP_CUU as cc',
                    'pc.ma_chuyen', '=', 'cc.ma_chuyen')

                ->join('YEU_CAU_CAP_CUU as yc',
                    'cc.ma_yeu_cau', '=', 'yc.ma_yeu_cau')

                ->leftJoin('XE_CAP_CUU as xe',
                    'pc.ma_xe', '=', 'xe.ma_xe')

                ->leftJoin('TAI_XE as tx',
                    'pc.ma_tai_xe', '=', 'tx.ma_tai_xe')

                ->leftJoin('NHAN_VIEN_Y_TE as yt',
                    'pc.ma_nv_y_te', '=', 'yt.ma_nv_y_te')

                ->where('pc.ma_nv_dieu_phoi', $id)

                ->select(
                    'pc.ma_phan_cong',
                    'pc.ma_chuyen',
                    'pc.thoi_gian_phan_cong',
                    'pc.trang_thai_phan_cong',
                    'pc.ghi_chu',

                    'cc.trang_thai_chuyen',

                    'yc.dia_diem_don',

                    'xe.bien_so_xe',

                    'tx.ho_ten as ten_tai_xe',

                    'yt.ho_ten as ten_nhan_vien_y_te'
                );

            $cotTimKiem = [
                'pc.ma_phan_cong',
                'pc.ma_chuyen',
                'xe.bien_so_xe',
                'tx.ho_ten',
                'yt.ho_ten',
                'yc.dia_diem_don'
            ];

            $cotTrangThai = 'pc.trang_thai_phan_cong';

            $cotThoiGian = 'pc.thoi_gian_phan_cong';

            $cotMa = 'pc.ma_phan_cong';

        }


        // ==========================================
        // TAB 3: NHẬT KÝ ĐIỀU PHỐI
        // ==========================================
        else {

            $trangThaiLoc = [];

            $query = DB::table('LICH_SU_DIEU_PHOI as ls')

                ->where('ls.ma_nv_dieu_phoi', $id)

                ->select(
                    'ls.ma_lich_su_dp',
                    'ls.ma_chuyen',
                    'ls.ma_phan_cong',
                    'ls.thoi_gian_dieu_phoi',
                    'ls.noi_dung_dieu_phoi',
                    'ls.ghi_chu'
                );

            $cotTimKiem = [
                'ls.ma_lich_su_dp',
                'ls.ma_chuyen',
                'ls.ma_phan_cong',
                'ls.noi_dung_dieu_phoi',
                'ls.ghi_chu'
            ];

            $cotTrangThai = null;

            $cotThoiGian = 'ls.thoi_gian_dieu_phoi';

            $cotMa = 'ls.ma_lich_su_dp';

        }


        // ==========================================
        // XỬ LÝ TÌM KIẾM VÀ LỌC CHUNG
        // ==========================================

        // Tìm kiếm theo từng tab
        if ($request->filled('tim_kiem')) {

            $tuKhoa = $validated['tim_kiem'];

            $query->where(function ($q) use (
                $tuKhoa,
                $cotTimKiem
            ) {

                foreach ($cotTimKiem as $cot) {

                    $q->orWhere(
                        $cot,
                        'like',
                        '%' . $tuKhoa . '%'
                    );

                }

            });

        }

        // Lọc theo trạng thái
        if ($request->filled('trang_thai') && $cotTrangThai) {

            if (!array_key_exists(
                $validated['trang_thai'],
                $trangThaiLoc
            )) {
                return redirect()
                    ->route('nhan-vien-dieu-phoi.lich-su', [
                        'id' => $id,
                        'tab' => $tab
                    ])
                    ->withErrors([
                        'trang_thai' => 'Trạng thái lọc không hợp lệ.'
                    ]);
            }

            $query->where(
                $cotTrangThai,
                $validated['trang_thai']
            );

        }

        // Lọc từ ngày
        if ($request->filled('tu_ngay')) {

            $query->whereDate(
                $cotThoiGian,
                '>=',
                $validated['tu_ngay']
            );

        }

        // Lọc đến ngày
        if ($request->filled('den_ngay')) {

            $query->whereDate(
                $cotThoiGian,
                '<=',
                $validated['den_ngay']
            );

        }

        // Sắp xếp và phân trang
        $lichSu = $query
            ->orderByDesc($cotThoiGian)
            ->orderByDesc($cotMa)
            ->paginate(10)
            ->withQueryString();

        // Trả dữ liệu về giao diện
        return view('nhan_vien_dieu_phoi.lich_su', compact(
            'nhanVien',
            'tab',
            'lichSu',
            'trangThaiLoc',
            'tongYeuCau',
            'tongPhanCong',
            'phanCongHieuLuc',
            'tongDieuPhoi'
        ));
    }

}