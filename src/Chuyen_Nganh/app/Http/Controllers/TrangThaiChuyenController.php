<?php

namespace App\Http\Controllers;

use App\Models\YeuCauCapCuu;
use App\Models\NhanVienDieuPhoi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\ThongBaoCapCuuService;

class TrangThaiChuyenController extends Controller
{
    // Các trạng thái được phép chuyển tiếp tại bước 21
    private const CHUYEN_TRANG_THAI = [

        // Nhân viên điều phối chỉ bắt đầu chuyến
        'DA_PHAN_CONG' => 'DANG_DI_CHUYEN',

    ];

    // Tên hiển thị trạng thái chuyến
    private const TEN_TRANG_THAI = [
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy',
    ];


    // =========================================
    // 1. DANH SÁCH CHUYẾN CẤP CỨU
    // =========================================

    public function index(Request $request)
    {
        // Xác định nhân viên điều phối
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

        // Kiểm tra bộ lọc
        $validated = $request->validate([
            'tim_kiem' => 'nullable|string|max:100',

            'trang_thai' =>
                'nullable|in:DA_PHAN_CONG,DANG_DI_CHUYEN,DA_DEN_NOI,DANG_VAN_CHUYEN',
        ]);

        $trangThaiHoatDong = [
            'DA_PHAN_CONG',
            'DANG_DI_CHUYEN',
            'DA_DEN_NOI',
            'DANG_VAN_CHUYEN'
        ];

        // Thống kê theo trạng thái chuyến
        $thongKe = DB::table('CHUYEN_CAP_CUU')
            ->whereIn(
                'trang_thai_chuyen',
                $trangThaiHoatDong
            )
            ->selectRaw(
                'trang_thai_chuyen, COUNT(*) as so_luong'
            )
            ->groupBy('trang_thai_chuyen')
            ->pluck('so_luong', 'trang_thai_chuyen');

        // Tổng hợp phân công đang hiệu lực
        // Tránh hiển thị trùng chuyến nếu dữ liệu bất nhất
        $phanCongHieuLuc = DB::table('PHAN_CONG')
            ->where(
                'trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )
            ->selectRaw("
                ma_chuyen,
                COUNT(*) as so_phan_cong,
                MIN(ma_phan_cong) as ma_phan_cong
            ")
            ->groupBy('ma_chuyen');

        // Lấy danh sách chuyến
        $query = DB::table('CHUYEN_CAP_CUU as cc')

            ->join(
                'YEU_CAU_CAP_CUU as yc',
                'cc.ma_yeu_cau',
                '=',
                'yc.ma_yeu_cau'
            )

            ->leftJoinSub(
                $phanCongHieuLuc,
                'hl',
                function ($join) {
                    $join->on(
                        'cc.ma_chuyen',
                        '=',
                        'hl.ma_chuyen'
                    );
                }
            )

            ->leftJoin(
                'PHAN_CONG as pc',
                'hl.ma_phan_cong',
                '=',
                'pc.ma_phan_cong'
            )

            ->leftJoin(
                'XE_CAP_CUU as xe',
                'pc.ma_xe',
                '=',
                'xe.ma_xe'
            )

            ->leftJoin(
                'TAI_XE as tx',
                'pc.ma_tai_xe',
                '=',
                'tx.ma_tai_xe'
            )

            ->leftJoin(
                'NHAN_VIEN_Y_TE as yt',
                'pc.ma_nv_y_te',
                '=',
                'yt.ma_nv_y_te'
            )

            ->whereIn(
                'cc.trang_thai_chuyen',
                $trangThaiHoatDong
            )

            ->select(
                'cc.ma_chuyen',
                'cc.ma_yeu_cau',
                'cc.trang_thai_chuyen',
                'cc.thoi_gian_bat_dau',
                'cc.thoi_gian_hoan_thanh',

                'yc.nguoi_can_ho_tro',
                'yc.dia_diem_don',
                'yc.muc_do_uu_tien',
                'yc.trang_thai_yeu_cau',
                'yc.thoi_gian_tiep_nhan',

                'hl.so_phan_cong',

                'pc.ma_phan_cong',
                'pc.thoi_gian_phan_cong',
                'pc.thoi_gian_xac_nhan_tai_xe',
                'pc.thoi_gian_xac_nhan_y_te',
                'pc.thoi_gian_tai_xe_bao_hoan_thanh',

                'xe.bien_so_xe',
                'xe.tinh_trang_ky_thuat',

                'tx.ho_ten as ten_tai_xe',

                'yt.ho_ten as ten_nhan_vien_y_te'
            );

        // Tìm kiếm chuyến
        if (!empty($validated['tim_kiem'])) {

            $tuKhoa = $validated['tim_kiem'];

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'cc.ma_chuyen',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'cc.ma_yeu_cau',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'xe.bien_so_xe',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'tx.ho_ten',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yt.ho_ten',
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

        // Lọc theo trạng thái
        if (!empty($validated['trang_thai'])) {

            $query->where(
                'cc.trang_thai_chuyen',
                $validated['trang_thai']
            );
        }

        // Sắp xếp theo tiến trình chuyến
        $query->orderByRaw("
            CASE cc.trang_thai_chuyen
                WHEN 'DA_PHAN_CONG' THEN 1
                WHEN 'DANG_DI_CHUYEN' THEN 2
                WHEN 'DA_DEN_NOI' THEN 3
                WHEN 'DANG_VAN_CHUYEN' THEN 4
                ELSE 5
            END
        ");

        // Trong cùng trạng thái, ưu tiên yêu cầu khẩn cấp
        $query->orderByRaw("
            CASE yc.muc_do_uu_tien
                WHEN 'KHAN_CAP' THEN 1
                WHEN 'CAO' THEN 2
                WHEN 'TRUNG_BINH' THEN 3
                WHEN 'THAP' THEN 4
                ELSE 5
            END
        ");

        $danhSachChuyen = $query
            ->orderBy('yc.thoi_gian_tiep_nhan')
            ->orderBy('cc.ma_chuyen')
            ->paginate(10)
            ->withQueryString();

        $tenTrangThai = self::TEN_TRANG_THAI;

        $chuyenTrangThai = self::CHUYEN_TRANG_THAI;

        return view('trang_thai_chuyen.index', compact(
            'dieuPhoi',
            'danhSachChuyen',
            'thongKe',
            'tenTrangThai',
            'chuyenTrangThai',
            'trangThaiHoatDong'
        ));
    }


    // =========================================
    // 2. CẬP NHẬT TRẠNG THÁI CHUYẾN
    // =========================================

    public function update(Request $request, $id)
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'ma_phan_cong' =>
                'required|integer|min:1',

            'trang_thai_hien_tai' =>
                'required|in:DA_PHAN_CONG',

            'trang_thai_moi' =>
                'required|in:DANG_DI_CHUYEN',

            'ghi_chu' =>
                'nullable|string|max:2000',

        ], [

            'trang_thai_moi.required' =>
                'Vui lòng xác định trạng thái tiếp theo.',

            'trang_thai_moi.in' =>
                'Trạng thái cập nhật không hợp lệ.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 2000 ký tự.',

        ]);

        // Xử lý trong Transaction
        $ketQua = DB::transaction(
            function () use ($validated, $id) {

                // 1. Khóa hồ sơ điều phối viên
                $dieuPhoi = NhanVienDieuPhoi::where(
                    'ma_tai_khoan',
                    Auth::id()
                )->lockForUpdate()->first();

                abort_unless(
                    $dieuPhoi
                    && $dieuPhoi->trang_thai_lam_viec
                        === 'DANG_TRUC',
                    403,
                    'Bạn phải đang trực mới được cập nhật chuyến.'
                );

                // 2. Kiểm tra tài khoản
                $taiKhoan = DB::table('TAI_KHOAN')
                    ->where('ma_tai_khoan', Auth::id())
                    ->lockForUpdate()
                    ->first();

                abort_unless(
                    $taiKhoan
                    && $taiKhoan->vai_tro
                        === 'NHAN_VIEN_DIEU_PHOI'
                    && $taiKhoan->trang_thai_tai_khoan
                        === 'HOAT_DONG',
                    403,
                    'Tài khoản không đủ điều kiện hoạt động.'
                );

                // 3. Khóa yêu cầu trước khi khóa chuyến
                // $id ở Route là mã yêu cầu
                $yeuCau = YeuCauCapCuu::lockForUpdate()
                    ->findOrFail($id);

                $chuyen = DB::table('CHUYEN_CAP_CUU')
                    ->where('ma_yeu_cau', $id)
                    ->lockForUpdate()
                    ->first();

                abort_unless(
                    $chuyen,
                    404,
                    'Không tìm thấy chuyến cấp cứu.'
                );

                // 4. Kiểm tra trạng thái hiện tại
                $trangThaiCu = $chuyen->trang_thai_chuyen;

                $trangThaiMoi =
                    $validated['trang_thai_moi'];

                // Ngăn cập nhật từ giao diện đã cũ
                if (
                    $trangThaiCu !==
                    $validated['trang_thai_hien_tai']
                ) {

                    throw ValidationException::withMessages([
                        'trang_thai' =>
                            'Trạng thái chuyến đã thay đổi. Vui lòng kiểm tra lại.'
                    ]);
                }

                // 5. Kiểm tra quy tắc chuyển trạng thái
                if (
                    (self::CHUYEN_TRANG_THAI[$trangThaiCu]
                        ?? null) !== $trangThaiMoi
                ) {

                    throw ValidationException::withMessages([
                        'trang_thai' =>
                            'Không được bỏ qua hoặc chuyển ngược trạng thái chuyến.'
                    ]);
                }

                // 6. Kiểm tra sự đồng bộ với yêu cầu
                $trangThaiYeuCauMongMuon =
                    $trangThaiCu === 'DA_PHAN_CONG'
                        ? 'DA_PHAN_CONG'
                        : 'DANG_THUC_HIEN';

                if (
                    $yeuCau->trang_thai_yeu_cau
                        !== $trangThaiYeuCauMongMuon
                ) {

                    throw ValidationException::withMessages([
                        'yeu_cau' =>
                            'Trạng thái yêu cầu và chuyến không nhất quán.'
                    ]);
                }

                // 7. Kiểm tra phân công đang hiệu lực
                $phanCongHieuLuc = DB::table('PHAN_CONG')
                    ->where(
                        'ma_chuyen',
                        $chuyen->ma_chuyen
                    )
                    ->where(
                        'trang_thai_phan_cong',
                        'DANG_HIEU_LUC'
                    )
                    ->lockForUpdate()
                    ->get();

                if ($phanCongHieuLuc->count() !== 1) {

                    throw ValidationException::withMessages([
                        'phan_cong' =>
                            'Chuyến phải có đúng một lượt phân công đang hiệu lực.'
                    ]);
                }
                // Kiểm tra phân công hiện tại
                $phanCong = $phanCongHieuLuc->first();

                // Kiểm tra phân công có bị thay thế hay không
                if (
                    (int) $phanCong->ma_phan_cong
                    !== (int) $validated['ma_phan_cong']
                ) {
                    throw ValidationException::withMessages([
                        'phan_cong' =>
                            'Phân công đã thay đổi. Vui lòng tải lại trang.'
                    ]);
                }

                // Kiểm tra tài xế đã xác nhận
                if ($phanCong->thoi_gian_xac_nhan_tai_xe === null) {

                    throw ValidationException::withMessages([
                        'xac_nhan' =>
                            'Tài xế chưa xác nhận tham gia nhiệm vụ.'
                    ]);
                }

                // Kiểm tra nhân viên y tế đã xác nhận
                if ($phanCong->thoi_gian_xac_nhan_y_te === null) {

                    throw ValidationException::withMessages([
                        'xac_nhan' =>
                            'Nhân viên y tế chưa xác nhận tham gia nhiệm vụ.'
                    ]);
                }

                // Kiểm tra nhiệm vụ chưa được báo hoàn thành
                if ($phanCong->thoi_gian_tai_xe_bao_hoan_thanh !== null) {

                    throw ValidationException::withMessages([
                        'chuyen' =>
                            'Nhiệm vụ đã được tài xế báo hoàn thành.'
                    ]);
                }

                // Kiểm tra xe cấp cứu
                $xe = DB::table('XE_CAP_CUU')
                    ->where('ma_xe', $phanCong->ma_xe)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$xe
                    || $xe->trang_thai_xe !== 'DANG_THUC_HIEN'
                    || $xe->tinh_trang_ky_thuat !== 'BINH_THUONG'
                ) {
                    throw ValidationException::withMessages([
                        'xe' => 'Xe cấp cứu chưa đủ điều kiện xuất phát.'
                    ]);
                }

                // Kiểm tra tài xế và nhân viên y tế
                foreach ([
                    ['TAI_XE', 'ma_tai_xe'],
                    ['NHAN_VIEN_Y_TE', 'ma_nv_y_te']
                ] as [$bang, $cot]) {

                    $nhanSu = DB::table($bang)
                        ->where($cot, $phanCong->{$cot})
                        ->lockForUpdate()
                        ->first();

                    $taiKhoanNhanSu = $nhanSu
                        ? DB::table('TAI_KHOAN')
                            ->where(
                                'ma_tai_khoan',
                                $nhanSu->ma_tai_khoan
                            )
                            ->lockForUpdate()
                            ->first()
                        : null;

                    if (
                        !$nhanSu
                        || $nhanSu->trang_thai_lam_viec
                            !== 'DANG_THUC_HIEN'
                        || !$taiKhoanNhanSu
                        || $taiKhoanNhanSu->vai_tro !== $bang
                        || $taiKhoanNhanSu->trang_thai_tai_khoan
                            !== 'HOAT_DONG'
                    ) {
                        throw ValidationException::withMessages([
                            'nhan_su' =>
                                'Nhân sự chưa đủ điều kiện xuất phát.'
                        ]);
                    }
                }

                // Kiểm tra nguồn lực có bị phân công trùng
                $phanCongTrung = DB::table('PHAN_CONG')
                    ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
                    ->where('ma_phan_cong', '<>', $phanCong->ma_phan_cong)
                    ->where(function ($query) use ($phanCong) {

                        $query->where('ma_xe', $phanCong->ma_xe)
                            ->orWhere('ma_tai_xe', $phanCong->ma_tai_xe)
                            ->orWhere('ma_nv_y_te', $phanCong->ma_nv_y_te);

                    })
                    ->lockForUpdate()
                    ->first();

                if ($phanCongTrung) {

                    throw ValidationException::withMessages([
                        'phan_cong' =>
                            'Nguồn lực đang bị phân công trùng.'
                    ]);
                }

                // 8. Kiểm tra dữ liệu thời gian
                if (
                    $chuyen->thoi_gian_hoan_thanh !== null
                    || (
                        $trangThaiCu === 'DA_PHAN_CONG'
                        && $chuyen->thoi_gian_bat_dau !== null
                    )
                    || (
                        $trangThaiCu !== 'DA_PHAN_CONG'
                        && $chuyen->thoi_gian_bat_dau === null
                    )
                ) {

                    throw ValidationException::withMessages([
                        'chuyen' =>
                            'Dữ liệu thời gian của chuyến không nhất quán.'
                    ]);
                }

                // 9. Xác định thời gian cập nhật
                $thoiGian = now('Asia/Ho_Chi_Minh')
                    ->format('Y-m-d H:i:s');

                $duLieuCapNhat = [

                    'trang_thai_chuyen' =>
                        $trangThaiMoi,

                ];

                // Chỉ ghi thời gian bắt đầu khi xe xuất phát
                if ($trangThaiMoi === 'DANG_DI_CHUYEN') {

                    $duLieuCapNhat['thoi_gian_bat_dau']
                        = $thoiGian;
                }

                // 10. Cập nhật chuyến
                DB::table('CHUYEN_CAP_CUU')
                    ->where(
                        'ma_chuyen',
                        $chuyen->ma_chuyen
                    )
                    ->update($duLieuCapNhat);

                // 11. Đồng bộ yêu cầu cấp cứu
                $yeuCau->update([

                    'trang_thai_yeu_cau' =>
                        'DANG_THUC_HIEN',

                ]);

                // 12. Lưu lịch sử trạng thái
                DB::table('LICH_SU_TRANG_THAI')
                    ->insert([

                        'ma_chuyen' =>
                            $chuyen->ma_chuyen,

                        'ma_tai_khoan' =>
                            $taiKhoan->ma_tai_khoan,

                        'trang_thai_cu' =>
                            $trangThaiCu,

                        'trang_thai_moi' =>
                            $trangThaiMoi,

                        'thoi_gian_cap_nhat' =>
                            $thoiGian,

                        'noi_dung_ghi_chu' =>
                            $validated['ghi_chu'] ?? null,

                    ]);

                // Thông báo cho tài xế và nhân viên y tế
                ThongBaoCapCuuService::guiNhanSu(
                    $phanCong,
                    'BAT_DAU_CHUYEN',
                    'Chuyến cấp cứu đã bắt đầu',
                    'Nhân viên điều phối đã bắt đầu chuyến cấp cứu #'
                        . $chuyen->ma_chuyen
                        . '. Vui lòng thực hiện nhiệm vụ được giao.'
                );



                return [
                    'ma_chuyen' => $chuyen->ma_chuyen,
                    'trang_thai' => $trangThaiMoi,
                ];

            },
            3
        );

        // 13. Thông báo thành công
        return redirect()
            ->route('trang-thai-chuyen.index')
            ->with(
                'success',
                'Đã cập nhật chuyến #'
                . $ketQua['ma_chuyen']
                . ' sang trạng thái '
                . self::TEN_TRANG_THAI[$ketQua['trang_thai']]
                . ' thành công!'
            );
    }
}