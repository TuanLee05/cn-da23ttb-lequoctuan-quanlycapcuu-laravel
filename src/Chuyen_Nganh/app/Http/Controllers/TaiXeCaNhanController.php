<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaiXeCaNhanController extends Controller
{
    // Lấy hồ sơ tài xế đang đăng nhập
    private function hoSoTaiXe()
    {
        $taiXe = DB::table('TAI_XE')
            ->where('ma_tai_khoan', Auth::id())
            ->first();

        abort_unless(
            $taiXe
            && $taiXe->trang_thai_lam_viec !== 'NGUNG_HOAT_DONG',
            403,
            'Hồ sơ tài xế không đủ điều kiện hoạt động.'
        );

        return $taiXe;
    }

    // Xem lịch phân công cá nhân
    public function lichPhanCong()
    {
        // 1. Xác định tài xế đăng nhập
        $taiXe = $this->hoSoTaiXe();

        // 2. Lấy phân công của chính tài xế
        $danhSachPhanCong = DB::table('PHAN_CONG as pc')

            ->leftJoin(
                'CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen',
                '=',
                'cc.ma_chuyen'
            )

            ->leftJoin(
                'YEU_CAU_CAP_CUU as yc',
                'cc.ma_yeu_cau',
                '=',
                'yc.ma_yeu_cau'
            )

            ->leftJoin(
                'XE_CAP_CUU as xe',
                'pc.ma_xe',
                '=',
                'xe.ma_xe'
            )

            ->leftJoin(
                'NHAN_VIEN_Y_TE as yt',
                'pc.ma_nv_y_te',
                '=',
                'yt.ma_nv_y_te'
            )

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'pc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            // Chỉ lấy phân công của tài xế đăng nhập
            ->where(
                'pc.ma_tai_xe',
                $taiXe->ma_tai_xe
            )

            // Chỉ lấy phân công đang hiệu lực
            ->where(
                'pc.trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )

            ->select(
                'pc.ma_phan_cong',
                'pc.ma_chuyen',
                'pc.thoi_gian_phan_cong',

                // Thông tin xác nhận nhiệm vụ
                'pc.thoi_gian_xac_nhan_tai_xe',
                'pc.thoi_gian_xac_nhan_y_te',
                'pc.thoi_gian_tai_xe_bao_hoan_thanh',

                'pc.trang_thai_phan_cong',
                'pc.ghi_chu as ghi_chu_phan_cong',



                
                'cc.trang_thai_chuyen',
                'cc.thoi_gian_bat_dau',

                'yc.ma_yeu_cau',
                'yc.nguoi_lien_he',
                'yc.sdt_lien_he',
                'yc.dia_diem_don',
                'yc.muc_do_uu_tien',
                'yc.trang_thai_yeu_cau',

                'xe.bien_so_xe',
                'xe.loai_xe',
                'xe.tinh_trang_ky_thuat',
                'xe.trang_thai_xe',

                'yt.ho_ten as ten_nhan_vien_y_te',
                'yt.so_dien_thoai as sdt_nhan_vien_y_te',

                'dp.ho_ten as ten_dieu_phoi',
                'dp.so_dien_thoai as sdt_dieu_phoi'
            )

            ->orderByDesc('pc.thoi_gian_phan_cong')
            ->orderByDesc('pc.ma_phan_cong')
            ->get();

        return view('tai_xe_ca_nhan.lich_phan_cong', compact(
            'taiXe',
            'danhSachPhanCong'
        ));
    }
    // Hiển thị giao diện cập nhật trạng thái
    public function trangThai()
    {
        $taiXe = $this->hoSoTaiXe();

        $coPhanCong = DB::table('PHAN_CONG')
            ->where('ma_tai_xe', $taiXe->ma_tai_xe)
            ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->exists();

        $coTheCapNhat = !$coPhanCong
            && in_array(
                $taiXe->trang_thai_lam_viec,
                ['SAN_SANG', 'TAM_NGHI'],
                true
            );

        return view('tai_xe_ca_nhan.trang_thai', compact(
            'taiXe',
            'coPhanCong',
            'coTheCapNhat'
        ));
    }


    // Xử lý cập nhật trạng thái cá nhân
    public function capNhatTrangThai(Request $request)
    {
        $validated = $request->validate([
            'trang_thai_hien_tai' =>
                'required|in:SAN_SANG,TAM_NGHI',

            'trang_thai_lam_viec' =>
                'required|in:SAN_SANG,TAM_NGHI',
        ]);

        $daThayDoi = DB::transaction(function () use ($validated) {

            // Khóa hồ sơ tài xế
            $taiXe = DB::table('TAI_XE')
                ->where('ma_tai_khoan', Auth::id())
                ->lockForUpdate()
                ->first();

            abort_unless(
                $taiXe
                && $taiXe->trang_thai_lam_viec !== 'NGUNG_HOAT_DONG',
                403,
                'Hồ sơ tài xế không hợp lệ.'
            );

            // Kiểm tra tài khoản
            $taiKhoan = DB::table('TAI_KHOAN')
                ->where('ma_tai_khoan', Auth::id())
                ->lockForUpdate()
                ->first();

            abort_unless(
                $taiKhoan
                && $taiKhoan->vai_tro === 'TAI_XE'
                && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
                403,
                'Tài khoản không đủ điều kiện hoạt động.'
            );

            // Kiểm tra phân công đang hiệu lực
            $phanCong = DB::table('PHAN_CONG')
                ->where('ma_tai_xe', $taiXe->ma_tai_xe)
                ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
                ->lockForUpdate()
                ->first();

            if (
                $phanCong
                || $taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Bạn đang có nhiệm vụ cấp cứu, không thể tự thay đổi trạng thái.'
                ]);
            }

            // Kiểm tra trạng thái hiện tại
            if (!in_array(
                $taiXe->trang_thai_lam_viec,
                ['SAN_SANG', 'TAM_NGHI'],
                true
            )) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Trạng thái hiện tại không cho phép cập nhật.'
                ]);
            }

            // Kiểm tra biểu mẫu đã cũ
            if (
                $taiXe->trang_thai_lam_viec
                !== $validated['trang_thai_hien_tai']
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Trạng thái đã thay đổi. Vui lòng kiểm tra lại.'
                ]);
            }

            $trangThaiMoi = $validated['trang_thai_lam_viec'];

            if ($taiXe->trang_thai_lam_viec === $trangThaiMoi) {
                return false;
            }

            // Cập nhật trạng thái
            DB::table('TAI_XE')
                ->where('ma_tai_xe', $taiXe->ma_tai_xe)
                ->update([
                    'trang_thai_lam_viec' => $trangThaiMoi
                ]);

            return true;

        }, 3);

        return redirect()
            ->route('tai-xe-ca-nhan.trang-thai')
            ->with(
                'success',
                $daThayDoi
                    ? 'Cập nhật trạng thái cá nhân thành công!'
                    : 'Trạng thái cá nhân không thay đổi.'
            );
    }
    // Hiển thị giao diện báo tình trạng xe
    public function tinhTrangXe()
    {
        $taiXe = $this->hoSoTaiXe();

        $danhSach = DB::table('PHAN_CONG as pc')
            ->join(
                'XE_CAP_CUU as xe',
                'pc.ma_xe',
                '=',
                'xe.ma_xe'
            )
            ->join(
                'CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen',
                '=',
                'cc.ma_chuyen'
            )
            ->where('pc.ma_tai_xe', $taiXe->ma_tai_xe)
            ->where('pc.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->select(
                'pc.ma_phan_cong',
                'pc.ma_chuyen',
                'pc.thoi_gian_phan_cong',
                'pc.ghi_chu',
                'xe.ma_xe',
                'xe.bien_so_xe',
                'xe.loai_xe',
                'xe.hang_xe',
                'xe.tinh_trang_ky_thuat',
                'xe.trang_thai_xe',
                'cc.trang_thai_chuyen'
            )
            ->get();

        $phanCong = $danhSach->count() === 1
            ? $danhSach->first()
            : null;

        $coTheBaoCao = $phanCong
            && $taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
            && $phanCong->trang_thai_xe === 'DANG_THUC_HIEN'
            && in_array($phanCong->trang_thai_chuyen, [
                'DA_PHAN_CONG',
                'DANG_DI_CHUYEN',
                'DA_DEN_NOI',
                'DANG_VAN_CHUYEN'
            ], true);

        return view('tai_xe_ca_nhan.tinh_trang_xe', compact(
            'taiXe',
            'danhSach',
            'phanCong',
            'coTheBaoCao'
        ));
    }


    // Xử lý báo cáo tình trạng kỹ thuật xe
    public function baoCaoTinhTrangXe(Request $request)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'ma_phan_cong' => 'required|integer|min:1',

            'tinh_trang_hien_tai' =>
                'required|in:BINH_THUONG,CAN_KIEM_TRA,HU_HONG',

            'tinh_trang_ky_thuat' =>
                'required|in:BINH_THUONG,CAN_KIEM_TRA,HU_HONG',

            'noi_dung_bao_cao' =>
                'required|string|max:1000',

        ], [
            'tinh_trang_ky_thuat.required' =>
                'Vui lòng lựa chọn tình trạng kỹ thuật.',

            'noi_dung_bao_cao.required' =>
                'Vui lòng nhập nội dung báo cáo.',

            'noi_dung_bao_cao.max' =>
                'Nội dung báo cáo không được vượt quá 1000 ký tự.',
        ]);

        // 2. Xác định tài xế đang đăng nhập
        $hoSo = $this->hoSoTaiXe();

        // Xác định yêu cầu để khóa đúng thứ tự
        $thamChieu = DB::table('PHAN_CONG as pc')
            ->join(
                'CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen',
                '=',
                'cc.ma_chuyen'
            )
            ->where('pc.ma_phan_cong', $validated['ma_phan_cong'])
            ->where('pc.ma_tai_xe', $hoSo->ma_tai_xe)
            ->where('pc.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->select('cc.ma_yeu_cau', 'cc.ma_chuyen')
            ->first();

        if (!$thamChieu) {
            throw ValidationException::withMessages([
                'phan_cong' =>
                    'Bạn không còn được phân công cho xe này.'
            ]);
        }

        // 3. Xử lý trong Transaction
        DB::transaction(function () use (
            $validated,
            $hoSo,
            $thamChieu
        ) {
            // Khóa yêu cầu cấp cứu
            $yeuCau = DB::table('YEU_CAU_CAP_CUU')
                ->where('ma_yeu_cau', $thamChieu->ma_yeu_cau)
                ->lockForUpdate()
                ->first();

            // Khóa chuyến cấp cứu
            $chuyen = DB::table('CHUYEN_CAP_CUU')
                ->where('ma_chuyen', $thamChieu->ma_chuyen)
                ->lockForUpdate()
                ->first();

            if (
                !$yeuCau
                || !$chuyen
                || (int) $chuyen->ma_yeu_cau !==
                    (int) $yeuCau->ma_yeu_cau
                || !in_array($chuyen->trang_thai_chuyen, [
                    'DA_PHAN_CONG',
                    'DANG_DI_CHUYEN',
                    'DA_DEN_NOI',
                    'DANG_VAN_CHUYEN'
                ], true)
            ) {
                throw ValidationException::withMessages([
                    'chuyen' =>
                        'Chuyến không còn ở trạng thái hoạt động.'
                ]);
            }

            // 4. Kiểm tra phân công hiện tại
            $danhSachPhanCong = DB::table('PHAN_CONG')
                ->where('ma_chuyen', $chuyen->ma_chuyen)
                ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
                ->lockForUpdate()
                ->get();

            $phanCong = $danhSachPhanCong->first();

            if (
                $danhSachPhanCong->count() !== 1
                || (int) $phanCong->ma_phan_cong !==
                    (int) $validated['ma_phan_cong']
                || (int) $phanCong->ma_tai_xe !==
                    (int) $hoSo->ma_tai_xe
            ) {
                throw ValidationException::withMessages([
                    'phan_cong' =>
                        'Phân công đã thay đổi. Vui lòng tải lại trang.'
                ]);
            }

            // 5. Khóa xe đang được phân công
            $xe = DB::table('XE_CAP_CUU')
                ->where('ma_xe', $phanCong->ma_xe)
                ->lockForUpdate()
                ->first();

            // 6. Khóa hồ sơ tài xế
            $taiXe = DB::table('TAI_XE')
                ->where('ma_tai_xe', $hoSo->ma_tai_xe)
                ->lockForUpdate()
                ->first();

            // 7. Kiểm tra tài khoản đăng nhập
            $taiKhoan = DB::table('TAI_KHOAN')
                ->where('ma_tai_khoan', Auth::id())
                ->lockForUpdate()
                ->first();

            abort_unless(
                $taiXe
                && $taiKhoan
                && (int) $taiXe->ma_tai_khoan === (int) Auth::id()
                && $taiKhoan->vai_tro === 'TAI_XE'
                && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
                403,
                'Tài khoản không đủ điều kiện báo cáo.'
            );

            // 8. Kiểm tra trạng thái nguồn lực
            if (
                !$xe
                || $xe->trang_thai_xe !== 'DANG_THUC_HIEN'
                || $taiXe->trang_thai_lam_viec !== 'DANG_THUC_HIEN'
            ) {
                throw ValidationException::withMessages([
                    'xe' =>
                        'Trạng thái xe hoặc tài xế không nhất quán.'
                ]);
            }

            // Kiểm tra phân công trùng bất thường
            $phanCongKhac = DB::table('PHAN_CONG')
                ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
                ->where('ma_phan_cong', '<>', $phanCong->ma_phan_cong)
                ->where(function ($q) use ($xe, $taiXe) {
                    $q->where('ma_xe', $xe->ma_xe)
                    ->orWhere('ma_tai_xe', $taiXe->ma_tai_xe);
                })
                ->lockForUpdate()
                ->first();

            if ($phanCongKhac) {
                throw ValidationException::withMessages([
                    'phan_cong' =>
                        'Phát hiện dữ liệu phân công không nhất quán.'
                ]);
            }

            // 9. Từ chối biểu mẫu có dữ liệu đã cũ
            if (
                $xe->tinh_trang_ky_thuat !==
                    $validated['tinh_trang_hien_tai']
            ) {
                throw ValidationException::withMessages([
                    'xe' =>
                        'Tình trạng xe đã thay đổi. Vui lòng kiểm tra lại.'
                ]);
            }

            $trangThaiCu = $xe->tinh_trang_ky_thuat;
            $trangThaiMoi = $validated['tinh_trang_ky_thuat'];

            // 10. Không tự xác nhận xe đã được sửa chữa
            $mucDo = [
                'BINH_THUONG' => 0,
                'CAN_KIEM_TRA' => 1,
                'HU_HONG' => 2
            ];

            if ($mucDo[$trangThaiMoi] < $mucDo[$trangThaiCu]) {
                throw ValidationException::withMessages([
                    'tinh_trang_ky_thuat' =>
                        'Xe cần được kiểm tra bởi người phụ trách trước khi giảm mức độ sự cố.'
                ]);
            }

            // 11. Tạo nội dung báo cáo
            $tenTinhTrang = [
                'BINH_THUONG' => 'Bình thường',
                'CAN_KIEM_TRA' => 'Cần kiểm tra',
                'HU_HONG' => 'Hư hỏng'
            ];

            $thoiGian = now('Asia/Ho_Chi_Minh')
                ->format('d/m/Y H:i:s');

            $baoCao =
                "BÁO CÁO TÌNH TRẠNG XE\n"
                . "Thời gian: " . $thoiGian . "\n"
                . "Tài xế: " . $taiXe->ho_ten
                . " (#" . $taiXe->ma_tai_xe . ")\n"
                . "Xe: " . $xe->bien_so_xe . "\n"
                . "Tình trạng cũ: "
                . $tenTinhTrang[$trangThaiCu] . "\n"
                . "Tình trạng báo cáo: "
                . $tenTinhTrang[$trangThaiMoi] . "\n"
                . "Nội dung: "
                . $validated['noi_dung_bao_cao'];

            // Giữ lại toàn bộ ghi chú phân công trước đó
            $ghiChuCu = $phanCong->ghi_chu ?? '';

            $ghiChuMoi = $ghiChuCu === ''
                ? $baoCao
                : $ghiChuCu . "\n\n--------------------\n" . $baoCao;

            // Giới hạn an toàn cho cột TEXT trong MySQL
            if (strlen($ghiChuMoi) > 60000) {
                throw ValidationException::withMessages([
                    'noi_dung_bao_cao' =>
                        'Ghi chú phân công đã vượt giới hạn lưu trữ. Vui lòng liên hệ quản trị viên.'
                ]);
            }

            // 12. Chỉ cập nhật tình trạng kỹ thuật xe
            DB::table('XE_CAP_CUU')
                ->where('ma_xe', $xe->ma_xe)
                ->update([
                    'tinh_trang_ky_thuat' => $trangThaiMoi
                ]);

            // 13. Lưu nội dung báo cáo vào ghi chú phân công
            DB::table('PHAN_CONG')
                ->where('ma_phan_cong', $phanCong->ma_phan_cong)
                ->update([
                    'ghi_chu' => $ghiChuMoi
                ]);

        }, 3);

        // 14. Thông báo kết quả
        return redirect()
            ->route('tai-xe-ca-nhan.tinh-trang-xe')
            ->with(
                'success',
                'Đã lưu báo cáo tình trạng xe cấp cứu thành công!'
            );
    }

    // Xem lịch sử chuyến cấp cứu cá nhân
    public function lichSu(Request $request)
    {
        // 1. Xác định tài xế đang đăng nhập
        $taiXe = $this->hoSoTaiXe();

        // 2. Kiểm tra bộ lọc
        $validator = \Illuminate\Support\Facades\Validator::make(
            $request->query(),
            [
                'tim_kiem' => 'nullable|string|max:100',

                'trang_thai' =>
                    'nullable|in:HOAN_THANH,DA_THAY_THE,DA_HUY',

                'tu_ngay' => 'nullable|date_format:Y-m-d',

                'den_ngay' => 'nullable|date_format:Y-m-d',

                'page' => 'nullable|integer|min:1',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('tai-xe-ca-nhan.lich-su')
                ->withErrors($validator);
        }

        $validated = $validator->validated();

        // Kiểm tra khoảng thời gian
        if (
            !empty($validated['tu_ngay'])
            && !empty($validated['den_ngay'])
            && $validated['tu_ngay'] > $validated['den_ngay']
        ) {
            return redirect()
                ->route('tai-xe-ca-nhan.lich-su')
                ->withErrors([
                    'den_ngay' =>
                        'Đến ngày phải lớn hơn hoặc bằng từ ngày.'
                ]);
        }

        // 3. Khai báo trạng thái lịch sử
        $trangThaiLichSu = [
            'HOAN_THANH',
            'DA_THAY_THE',
            'DA_HUY'
        ];

        $tenTrangThai = [
            'HOAN_THANH' => 'Hoàn thành',
            'DA_THAY_THE' => 'Đã thay thế',
            'DA_HUY' => 'Đã hủy'
        ];

        $tenTrangThaiChuyen = [
            'CHO_PHAN_CONG' => 'Chờ phân công',
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_DI_CHUYEN' => 'Đang di chuyển',
            'DA_DEN_NOI' => 'Đã đến nơi',
            'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
            'HOAN_THANH' => 'Hoàn thành',
            'DA_HUY' => 'Đã hủy'
        ];

        // 4. Thống kê lịch sử của tài xế
        $thongKe = DB::table('PHAN_CONG')
            ->where('ma_tai_xe', $taiXe->ma_tai_xe)
            ->whereIn(
                'trang_thai_phan_cong',
                $trangThaiLichSu
            )
            ->selectRaw(
                'trang_thai_phan_cong, COUNT(*) as so_luong'
            )
            ->groupBy('trang_thai_phan_cong')
            ->pluck('so_luong', 'trang_thai_phan_cong');

        $tongLuot = $thongKe->sum();

        // 5. Truy vấn lịch sử phân công
        $query = DB::table('PHAN_CONG as pc')

            ->join(
                'CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen',
                '=',
                'cc.ma_chuyen'
            )

            ->join(
                'YEU_CAU_CAP_CUU as yc',
                'cc.ma_yeu_cau',
                '=',
                'yc.ma_yeu_cau'
            )

            ->leftJoin(
                'XE_CAP_CUU as xe',
                'pc.ma_xe',
                '=',
                'xe.ma_xe'
            )

            ->leftJoin(
                'NHAN_VIEN_Y_TE as yt',
                'pc.ma_nv_y_te',
                '=',
                'yt.ma_nv_y_te'
            )

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'pc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            // Chỉ lấy lịch sử của chính tài xế
            ->where(
                'pc.ma_tai_xe',
                $taiXe->ma_tai_xe
            )

            ->whereIn(
                'pc.trang_thai_phan_cong',
                $trangThaiLichSu
            )

            ->select(
                'pc.ma_phan_cong',
                'pc.ma_chuyen',
                'pc.thoi_gian_phan_cong',
                'pc.trang_thai_phan_cong',
                'pc.ghi_chu as ghi_chu_phan_cong',

                'cc.ma_yeu_cau',
                'cc.trang_thai_chuyen',
                'cc.thoi_gian_bat_dau',
                'cc.thoi_gian_hoan_thanh',

                'yc.dia_diem_don',
                'yc.muc_do_uu_tien',

                'xe.bien_so_xe',
                'xe.loai_xe',

                'yt.ho_ten as ten_nhan_vien_y_te',

                'dp.ho_ten as ten_dieu_phoi'
            );

        // 6. Tìm kiếm
        if (!empty($validated['tim_kiem'])) {

            $tuKhoa = $validated['tim_kiem'];

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'pc.ma_chuyen',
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
                    'yc.dia_diem_don',
                    'like',
                    '%' . $tuKhoa . '%'
                );

            });
        }

        // 7. Lọc theo trạng thái phân công
        if (!empty($validated['trang_thai'])) {

            $query->where(
                'pc.trang_thai_phan_cong',
                $validated['trang_thai']
            );
        }
        // 8. Lọc theo ngày phân công
        if (!empty($validated['tu_ngay'])) {

            $query->whereDate(
                'pc.thoi_gian_phan_cong',
                '>=',
                $validated['tu_ngay']
            );
        }

        if (!empty($validated['den_ngay'])) {

            $query->whereDate(
                'pc.thoi_gian_phan_cong',
                '<=',
                $validated['den_ngay']
            );
        }

        // 9. Sắp xếp và phân trang
        $danhSachLichSu = $query
            ->orderByDesc('pc.thoi_gian_phan_cong')
            ->orderByDesc('pc.ma_phan_cong')
            ->paginate(10)
            ->withQueryString();

        // 10. Trả dữ liệu về giao diện
        return view('tai_xe_ca_nhan.lich_su', compact(
            'taiXe',
            'danhSachLichSu',
            'thongKe',
            'tongLuot',
            'tenTrangThai',
            'tenTrangThaiChuyen'
        ));
    }



}