<?php

namespace App\Http\Controllers;

use App\Models\YeuCauCapCuu;
use App\Models\NhanVienDieuPhoi;
use App\Services\NguonLucCapCuuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Services\ThongBaoCapCuuService;

class PhanCongController extends Controller
{
    // Danh sách yêu cầu chờ phân công
    public function index(
        Request $request,
        NguonLucCapCuuService $nguonLucService
    ) {
        // 1. Xác định nhân viên điều phối
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec
                !== 'NGUNG_HOAT_DONG',
            403,
            'Hồ sơ nhân viên điều phối không hợp lệ.'
        );

        // 2. Kiểm tra dữ liệu bộ lọc
        $validator = Validator::make(
            $request->query(),
            [
                'tim_kiem' => 'nullable|string|max:100',

                'muc_do_uu_tien' =>
                    'nullable|in:KHAN_CAP,CAO,TRUNG_BINH,THAP',

                'per_page' =>
                    'nullable|in:10,20,30,50,all',

                'page' =>
                    'nullable|integer|min:1'
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('phan-cong.index')
                ->withErrors($validator);
        }

        $validated = $validator->validated();

        // 3. Thống kê các yêu cầu đang chờ
        $thongKeUuTien = YeuCauCapCuu::where(
            'trang_thai_yeu_cau',
            'CHO_PHAN_CONG'
        )

        ->selectRaw(
            'muc_do_uu_tien, COUNT(*) as so_luong'
        )

        ->groupBy('muc_do_uu_tien')

        ->pluck(
            'so_luong',
            'muc_do_uu_tien'
        );

        $tongChoPhanCong = $thongKeUuTien->sum();

        $khanCap = $thongKeUuTien['KHAN_CAP'] ?? 0;

        $cao = $thongKeUuTien['CAO'] ?? 0;

        $trungBinh = $thongKeUuTien['TRUNG_BINH'] ?? 0;

        $thap = $thongKeUuTien['THAP'] ?? 0;

        // 4. Kiểm tra nguồn lực hiện có
        $thongKeNguonLuc = $nguonLucService
            ->thongKeNguonLuc();

        // 5. Lấy danh sách yêu cầu chờ phân công
        $query = DB::table('YEU_CAU_CAP_CUU as yc')

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'yc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            ->leftJoin(
                'CHUYEN_CAP_CUU as cc',
                'yc.ma_yeu_cau',
                '=',
                'cc.ma_yeu_cau'
            )

            ->where(
                'yc.trang_thai_yeu_cau',
                'CHO_PHAN_CONG'
            )

            ->select(
                'yc.ma_yeu_cau',
                'yc.nguoi_lien_he',
                'yc.sdt_lien_he',
                'yc.nguoi_can_ho_tro',
                'yc.dia_diem_don',
                'yc.muc_do_uu_tien',
                'yc.thoi_gian_tiep_nhan',
                'yc.trang_thai_yeu_cau',
                'dp.ho_ten as ten_dieu_phoi'
            )

            // Kiểm tra dữ liệu chuyến liên kết
            ->selectRaw("
                CASE
                    WHEN cc.ma_chuyen IS NULL
                    THEN 1

                    WHEN cc.trang_thai_chuyen = 'CHO_PHAN_CONG'
                        AND NOT EXISTS (
                            SELECT 1
                            FROM PHAN_CONG pc
                            WHERE pc.ma_chuyen = cc.ma_chuyen
                        )
                    THEN 1

                    ELSE 0
                END AS co_the_phan_cong
            ");

        // 6. Tìm kiếm
        if (
            isset($validated['tim_kiem'])
            && $validated['tim_kiem'] !== ''
        ) {

            $tuKhoa = $validated['tim_kiem'];

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'yc.ma_yeu_cau',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yc.nguoi_lien_he',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yc.sdt_lien_he',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yc.dia_diem_don',
                    'like',
                    '%' . $tuKhoa . '%'
                );

            });

        }

        // 7. Lọc mức độ ưu tiên
        if (!empty($validated['muc_do_uu_tien'])) {

            $query->where(
                'yc.muc_do_uu_tien',
                $validated['muc_do_uu_tien']
            );

        }

        // 8. Sắp xếp theo mức độ ưu tiên
        $query->orderByRaw("
            CASE yc.muc_do_uu_tien
                WHEN 'KHAN_CAP' THEN 1
                WHEN 'CAO' THEN 2
                WHEN 'TRUNG_BINH' THEN 3
                WHEN 'THAP' THEN 4
                ELSE 5
            END ASC
        ");

        // Cùng mức ưu tiên: yêu cầu cũ lên trước
        $query->orderBy(
            'yc.thoi_gian_tiep_nhan',
            'asc'
        )
        ->orderByDesc('yc.ma_yeu_cau');

        // 9. Tùy chọn số lượng hiển thị
        $perPage = $validated['per_page'] ?? '10';

        $soLuongHienThi = $perPage === 'all'
            ? max(1, (clone $query)->reorder()->count())
            : (int) $perPage;

        // 10. Phân trang
        $danhSachYeuCau = $query->paginate(
            $soLuongHienThi,
            ['*'],
            'page',
            $perPage === 'all' ? 1 : null
        )->withQueryString();

        // 11. Trả dữ liệu về giao diện
        return view('phan_cong.index', compact(
            'dieuPhoi',
            'danhSachYeuCau',
            'tongChoPhanCong',
            'khanCap',
            'cao',
            'trungBinh',
            'thap',
            'thongKeNguonLuc',
            'perPage'
        ));
    }
    // Hiển thị giao diện lựa chọn nguồn lực
    public function create(
        Request $request,
        $id,
        NguonLucCapCuuService $nguonLucService
    ) {
        // 1. Xác định nhân viên điều phối
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        // 2. Kiểm tra điều kiện ca trực
        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trong ca trực mới được phân công chuyến.'
        );

        // 3. Lấy thông tin yêu cầu cấp cứu
        $yeuCau = YeuCauCapCuu::with(
            'nhanVienDieuPhoi'
        )->findOrFail($id);

        // 4. Kiểm tra trạng thái yêu cầu
        if (
            $yeuCau->trang_thai_yeu_cau
                !== 'CHO_PHAN_CONG'
        ) {
            return redirect()
                ->route('phan-cong.index')
                ->withErrors([
                    'yeu_cau' =>
                        'Yêu cầu không còn ở trạng thái chờ phân công.'
                ]);
        }

        // 5. Kiểm tra chuyến cấp cứu liên kết
        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where('ma_yeu_cau', $id)
            ->first();

        if ($chuyen) {

            $daCoPhanCong = DB::table('PHAN_CONG')
                ->where(
                    'ma_chuyen',
                    $chuyen->ma_chuyen
                )
                ->exists();

            if (
                $chuyen->trang_thai_chuyen
                    !== 'CHO_PHAN_CONG'
                || $daCoPhanCong
            ) {
                return redirect()
                    ->route('phan-cong.index')
                    ->withErrors([
                        'yeu_cau' =>
                            'Yêu cầu đã có dữ liệu chuyến hoặc phân công không phù hợp.'
                    ]);
            }
        }

        // 6. Lấy danh sách xe khả dụng
        $danhSachXe = $nguonLucService
            ->xeKhaDung()
            ->orderBy('xe.ma_xe', 'asc')
            ->get();

        // 7. Lấy danh sách tài xế khả dụng
        $danhSachTaiXe = $nguonLucService
            ->taiXeKhaDung()
            ->orderBy('tx.ma_tai_xe', 'asc')
            ->get();

        // 8. Lấy danh sách nhân viên y tế khả dụng
        $danhSachNhanVienYTe = $nguonLucService
            ->nhanVienYTeKhaDung()
            ->orderBy('yt.ma_nv_y_te', 'asc')
            ->get();

        // 9. Thống kê nguồn lực
        $soXe = $danhSachXe->count();

        $soTaiXe = $danhSachTaiXe->count();

        $soNhanVienYTe = $danhSachNhanVienYTe->count();

        $duNguonLuc =
            $soXe > 0
            && $soTaiXe > 0
            && $soNhanVienYTe > 0;

        // 10. Đề xuất nhanh nguồn lực
        $goiY = $request->boolean('goi_y')
            && $duNguonLuc;

        $xeDeXuat = null;

        $taiXeDeXuat = null;

        $nhanVienYTeDeXuat = null;

        if ($goiY) {

            $xeDeXuat = $danhSachXe
                ->first()->ma_xe;

            $taiXeDeXuat = $danhSachTaiXe
                ->first()->ma_tai_xe;

            $nhanVienYTeDeXuat = $danhSachNhanVienYTe
                ->first()->ma_nv_y_te;

        }

        // 11. Trả dữ liệu về giao diện
        return view('phan_cong.create', compact(
            'dieuPhoi',
            'yeuCau',
            'danhSachXe',
            'danhSachTaiXe',
            'danhSachNhanVienYTe',
            'soXe',
            'soTaiXe',
            'soNhanVienYTe',
            'duNguonLuc',
            'goiY',
            'xeDeXuat',
            'taiXeDeXuat',
            'nhanVienYTeDeXuat'
        ));
    }
    // Xác nhận phân công chuyến cấp cứu
    public function store(Request $request, $id)
    {
        // =========================================
        // 1. KIỂM TRA DỮ LIỆU ĐẦU VÀO
        // =========================================

        $validated = $request->validate([

            'ma_xe' => 'required|integer|min:1',

            'ma_tai_xe' => 'required|integer|min:1',

            'ma_nv_y_te' => 'required|integer|min:1',

            'ghi_chu' => 'nullable|string|max:2000',

            'phien_ban_yeu_cau' => 'required|string|size:64',

        ], [

            'ma_xe.required' =>
                'Vui lòng lựa chọn xe cấp cứu.',

            'ma_tai_xe.required' =>
                'Vui lòng lựa chọn tài xế.',

            'ma_nv_y_te.required' =>
                'Vui lòng lựa chọn nhân viên y tế.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 2000 ký tự.',

            'phien_ban_yeu_cau.required' =>
                'Vui lòng tải lại biểu mẫu phân công.',

        ]);


        // =========================================
        // 2. BẮT ĐẦU TRANSACTION
        // =========================================

        $ketQua = DB::transaction(
            function () use ($validated, $id) {

                // ---------------------------------
                // 3. KIỂM TRA ĐIỀU PHỐI VIÊN
                // ---------------------------------

                $dieuPhoi = NhanVienDieuPhoi::where(
                    'ma_tai_khoan',
                    Auth::id()
                )->lockForUpdate()->first();

                abort_unless(
                    $dieuPhoi
                    && $dieuPhoi->trang_thai_lam_viec
                        === 'DANG_TRUC',
                    403,
                    'Bạn phải đang trong ca trực mới được phân công.'
                );

                $taiKhoanDieuPhoi = DB::table('TAI_KHOAN')
                    ->where('ma_tai_khoan', Auth::id())
                    ->lockForUpdate()
                    ->first();

                abort_unless(
                    $taiKhoanDieuPhoi
                    && $taiKhoanDieuPhoi->vai_tro
                        === 'NHAN_VIEN_DIEU_PHOI'
                    && $taiKhoanDieuPhoi->trang_thai_tai_khoan
                        === 'HOAT_DONG',
                    403,
                    'Tài khoản không đủ điều kiện phân công.'
                );


                // ---------------------------------
                // 4. KHÓA YÊU CẦU CẤP CỨU
                // ---------------------------------

                $yeuCau = YeuCauCapCuu::lockForUpdate()
                    ->findOrFail($id);

                if (
                    $yeuCau->trang_thai_yeu_cau
                        !== 'CHO_PHAN_CONG'
                ) {

                    throw ValidationException::withMessages([
                        'yeu_cau' =>
                            'Yêu cầu đã được xử lý hoặc không còn chờ phân công.'
                    ]);

                }

                // Kiểm tra yêu cầu có bị chỉnh sửa
                // sau khi mở biểu mẫu hay không

                $phienBanHienTai = hash(
                    'sha256',
                    serialize($yeuCau->getRawOriginal())
                );

                if (!hash_equals(
                    $phienBanHienTai,
                    $validated['phien_ban_yeu_cau']
                )) {

                    throw ValidationException::withMessages([
                        'yeu_cau' =>
                            'Thông tin yêu cầu đã thay đổi. Vui lòng kiểm tra lại trước khi phân công.'
                    ]);

                }


                // ---------------------------------
                // 5. KIỂM TRA CHUYẾN LIÊN KẾT
                // ---------------------------------

                $chuyen = DB::table('CHUYEN_CAP_CUU')
                    ->where('ma_yeu_cau', $id)
                    ->lockForUpdate()
                    ->first();

                if ($chuyen) {

                    $daCoPhanCong = DB::table('PHAN_CONG')
                        ->where(
                            'ma_chuyen',
                            $chuyen->ma_chuyen
                        )
                        ->lockForUpdate()
                        ->first();

                    if (
                        $chuyen->trang_thai_chuyen
                            !== 'CHO_PHAN_CONG'
                        || $daCoPhanCong
                        || $chuyen->thoi_gian_bat_dau !== null
                        || $chuyen->thoi_gian_hoan_thanh !== null
                    ) {

                        throw ValidationException::withMessages([
                            'yeu_cau' =>
                                'Yêu cầu đã có dữ liệu chuyến không phù hợp để phân công mới.'
                        ]);

                    }

                }


                // ---------------------------------
                // 6. KHÓA VÀ KIỂM TRA XE CẤP CỨU
                // ---------------------------------

                $xe = DB::table('XE_CAP_CUU')
                    ->where('ma_xe', $validated['ma_xe'])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$xe
                    || $xe->trang_thai_xe !== 'SAN_SANG'
                    || $xe->tinh_trang_ky_thuat
                        !== 'BINH_THUONG'
                ) {

                    throw ValidationException::withMessages([
                        'ma_xe' =>
                            'Xe cấp cứu không còn khả dụng. Vui lòng chọn xe khác.'
                    ]);

                }


                // ---------------------------------
                // 7. KHÓA VÀ KIỂM TRA TÀI XẾ
                // ---------------------------------

                $taiXe = DB::table('TAI_XE')
                    ->where(
                        'ma_tai_xe',
                        $validated['ma_tai_xe']
                    )
                    ->lockForUpdate()
                    ->first();

                if (
                    !$taiXe
                    || $taiXe->trang_thai_lam_viec
                        !== 'SAN_SANG'
                ) {

                    throw ValidationException::withMessages([
                        'ma_tai_xe' =>
                            'Tài xế không còn sẵn sàng. Vui lòng chọn tài xế khác.'
                    ]);

                }

                // Kiểm tra tài khoản tài xế

                $taiKhoanTaiXe = DB::table('TAI_KHOAN')
                    ->where(
                        'ma_tai_khoan',
                        $taiXe->ma_tai_khoan
                    )
                    ->lockForUpdate()
                    ->first();

                if (
                    !$taiKhoanTaiXe
                    || $taiKhoanTaiXe->vai_tro !== 'TAI_XE'
                    || $taiKhoanTaiXe->trang_thai_tai_khoan
                        !== 'HOAT_DONG'
                ) {

                    throw ValidationException::withMessages([
                        'ma_tai_xe' =>
                            'Tài khoản tài xế không đủ điều kiện hoạt động.'
                    ]);

                }


                // ---------------------------------
                // 8. KHÓA VÀ KIỂM TRA NHÂN VIÊN Y TẾ
                // ---------------------------------

                $nhanVienYTe = DB::table('NHAN_VIEN_Y_TE')
                    ->where(
                        'ma_nv_y_te',
                        $validated['ma_nv_y_te']
                    )
                    ->lockForUpdate()
                    ->first();

                if (
                    !$nhanVienYTe
                    || $nhanVienYTe->trang_thai_lam_viec
                        !== 'SAN_SANG'
                ) {

                    throw ValidationException::withMessages([
                        'ma_nv_y_te' =>
                            'Nhân viên y tế không còn sẵn sàng. Vui lòng chọn người khác.'
                    ]);

                }

                // Kiểm tra tài khoản nhân viên y tế

                $taiKhoanYTe = DB::table('TAI_KHOAN')
                    ->where(
                        'ma_tai_khoan',
                        $nhanVienYTe->ma_tai_khoan
                    )
                    ->lockForUpdate()
                    ->first();

                if (
                    !$taiKhoanYTe
                    || $taiKhoanYTe->vai_tro
                        !== 'NHAN_VIEN_Y_TE'
                    || $taiKhoanYTe->trang_thai_tai_khoan
                        !== 'HOAT_DONG'
                ) {

                    throw ValidationException::withMessages([
                        'ma_nv_y_te' =>
                            'Tài khoản nhân viên y tế không đủ điều kiện hoạt động.'
                    ]);

                }


                // ---------------------------------
                // 9. KIỂM TRA TRÙNG PHÂN CÔNG
                // ---------------------------------

                if ($this->coPhanCongHieuLuc(
                    'ma_xe',
                    $xe->ma_xe
                )) {

                    throw ValidationException::withMessages([
                        'ma_xe' =>
                            'Xe cấp cứu đã được phân công cho chuyến khác.'
                    ]);

                }

                if ($this->coPhanCongHieuLuc(
                    'ma_tai_xe',
                    $taiXe->ma_tai_xe
                )) {

                    throw ValidationException::withMessages([
                        'ma_tai_xe' =>
                            'Tài xế đã được phân công cho chuyến khác.'
                    ]);

                }

                if ($this->coPhanCongHieuLuc(
                    'ma_nv_y_te',
                    $nhanVienYTe->ma_nv_y_te
                )) {

                    throw ValidationException::withMessages([
                        'ma_nv_y_te' =>
                            'Nhân viên y tế đã được phân công cho chuyến khác.'
                    ]);

                }


                // ---------------------------------
                // 10. XÁC ĐỊNH THỜI GIAN PHÂN CÔNG
                // ---------------------------------

                $thoiGian = now('Asia/Ho_Chi_Minh')
                    ->format('Y-m-d H:i:s');

                $ghiChu = $validated['ghi_chu'] ?? null;


                // ---------------------------------
                // 11. TẠO HOẶC CẬP NHẬT CHUYẾN
                // ---------------------------------

                $trangThaiCu = $chuyen
                    ? $chuyen->trang_thai_chuyen
                    : null;

                if ($chuyen) {

                    $maChuyen = $chuyen->ma_chuyen;

                    DB::table('CHUYEN_CAP_CUU')
                        ->where('ma_chuyen', $maChuyen)
                        ->update([
                            'trang_thai_chuyen' =>
                                'DA_PHAN_CONG'
                        ]);

                } else {

                    $maChuyen = DB::table('CHUYEN_CAP_CUU')
                        ->insertGetId([

                            'ma_yeu_cau' =>
                                $yeuCau->ma_yeu_cau,

                            'thoi_gian_bat_dau' =>
                                null,

                            'thoi_gian_hoan_thanh' =>
                                null,

                            'trang_thai_chuyen' =>
                                'DA_PHAN_CONG',

                            'ghi_chu' =>
                                null,

                        ], 'ma_chuyen');

                }


                // ---------------------------------
                // 12. TẠO LƯỢT PHÂN CÔNG
                // ---------------------------------

                $maPhanCong = DB::table('PHAN_CONG')
                    ->insertGetId([

                        'ma_chuyen' =>
                            $maChuyen,

                        'ma_xe' =>
                            $xe->ma_xe,

                        'ma_tai_xe' =>
                            $taiXe->ma_tai_xe,

                        'ma_nv_y_te' =>
                            $nhanVienYTe->ma_nv_y_te,

                        'ma_nv_dieu_phoi' =>
                            $dieuPhoi->ma_nv_dieu_phoi,

                        'thoi_gian_phan_cong' =>
                            $thoiGian,

                        'trang_thai_phan_cong' =>
                            'DANG_HIEU_LUC',

                        'ghi_chu' =>
                            $ghiChu,

                    ], 'ma_phan_cong');


                // ---------------------------------
                // 13. CẬP NHẬT TRẠNG THÁI YÊU CẦU
                // ---------------------------------

                $yeuCau->update([

                    'trang_thai_yeu_cau' =>
                        'DA_PHAN_CONG',

                ]);


                // ---------------------------------
                // 14. GIỮ XE CẤP CỨU
                // ---------------------------------

                DB::table('XE_CAP_CUU')
                    ->where('ma_xe', $xe->ma_xe)
                    ->update([

                        'trang_thai_xe' =>
                            'DANG_THUC_HIEN',

                    ]);


                // ---------------------------------
                // 15. GIỮ TÀI XẾ
                // ---------------------------------

                DB::table('TAI_XE')
                    ->where(
                        'ma_tai_xe',
                        $taiXe->ma_tai_xe
                    )
                    ->update([

                        'trang_thai_lam_viec' =>
                            'DANG_THUC_HIEN',

                    ]);


                // ---------------------------------
                // 16. GIỮ NHÂN VIÊN Y TẾ
                // ---------------------------------

                DB::table('NHAN_VIEN_Y_TE')
                    ->where(
                        'ma_nv_y_te',
                        $nhanVienYTe->ma_nv_y_te
                    )
                    ->update([

                        'trang_thai_lam_viec' =>
                            'DANG_THUC_HIEN',

                    ]);


                // ---------------------------------
                // 17. TẠO NỘI DUNG LỊCH SỬ
                // ---------------------------------

                $noiDungDieuPhoi =
                    "Phân công chuyến cấp cứu #{$maChuyen}"
                    . " cho yêu cầu #{$yeuCau->ma_yeu_cau}.\n"
                    . "Xe cấp cứu: {$xe->bien_so_xe}.\n"
                    . "Tài xế: {$taiXe->ho_ten}.\n"
                    . "Nhân viên y tế: {$nhanVienYTe->ho_ten}.\n"
                    . "Người phân công: {$dieuPhoi->ho_ten}.";


                // ---------------------------------
                // 18. LƯU LỊCH SỬ ĐIỀU PHỐI
                // ---------------------------------

                DB::table('LICH_SU_DIEU_PHOI')
                    ->insert([

                        'ma_chuyen' =>
                            $maChuyen,

                        'ma_phan_cong' =>
                            $maPhanCong,

                        'ma_nv_dieu_phoi' =>
                            $dieuPhoi->ma_nv_dieu_phoi,

                        'thoi_gian_dieu_phoi' =>
                            $thoiGian,

                        'noi_dung_dieu_phoi' =>
                            $noiDungDieuPhoi,

                        'ghi_chu' =>
                            $ghiChu,

                    ]);


                // ---------------------------------
                // 19. LƯU LỊCH SỬ TRẠNG THÁI CHUYẾN
                // ---------------------------------

                DB::table('LICH_SU_TRANG_THAI')
                    ->insert([

                        'ma_chuyen' =>
                            $maChuyen,

                        'ma_tai_khoan' =>
                            $taiKhoanDieuPhoi->ma_tai_khoan,

                        'trang_thai_cu' =>
                            $trangThaiCu,

                        'trang_thai_moi' =>
                            'DA_PHAN_CONG',

                        'thoi_gian_cap_nhat' =>
                            $thoiGian,

                        'noi_dung_ghi_chu' =>
                            $noiDungDieuPhoi,

                    ]);

                // ---------------------------------
                // GỬI THÔNG BÁO PHÂN CÔNG
                // ---------------------------------

                ThongBaoCapCuuService::guiNhanSu(

                    (object) [

                        'ma_phan_cong' =>
                            $maPhanCong,

                        'ma_tai_xe' =>
                            $taiXe->ma_tai_xe,

                        'ma_nv_y_te' =>
                            $nhanVienYTe->ma_nv_y_te,

                    ],

                    'PHAN_CONG_MOI',

                    'Nhiệm vụ cấp cứu mới',

                    "Bạn được phân công thực hiện chuyến cấp cứu #{$maChuyen}. "
                    . "Vui lòng mở lịch phân công để xác nhận tham gia nhiệm vụ."

                );
                // ---------------------------------
                // 20. TRẢ KẾT QUẢ GIAO DỊCH
                // ---------------------------------

                return [

                    'ma_yeu_cau' =>
                        $yeuCau->ma_yeu_cau,

                    'ma_chuyen' =>
                        $maChuyen,

                    'ma_phan_cong' =>
                        $maPhanCong,

                ];

            },
            3
        );


        // =========================================
        // 21. THÔNG BÁO PHÂN CÔNG THÀNH CÔNG
        // =========================================

        return redirect()
            ->route(
                'yeu-cau-cap-cuu.show',
                $ketQua['ma_yeu_cau']
            )
            ->with(
                'success',
                'Phân công yêu cầu cấp cứu #'
                . $ketQua['ma_yeu_cau']
                . ' thành công! Mã chuyến: #'
                . $ketQua['ma_chuyen']
            );
    }

    // Kiểm tra nguồn lực có phân công đang hiệu lực
    private function coPhanCongHieuLuc(
        string $cot,
        int $id
    ): bool
    {
        return DB::table('PHAN_CONG')

            ->where($cot, $id)

            ->where(
                'trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )

            ->lockForUpdate()

            ->first() !== null;
    }


    
}