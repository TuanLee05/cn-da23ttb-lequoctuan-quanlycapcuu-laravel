<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NhanVienYTeCaNhanController extends Controller
{
    // Xác định hồ sơ nhân viên y tế đăng nhập
    private function hoSoNhanVienYTe()
    {
        $nhanVienYTe = DB::table('NHAN_VIEN_Y_TE')
            ->where('ma_tai_khoan', Auth::id())
            ->first();

        abort_unless(
            $nhanVienYTe
            && $nhanVienYTe->trang_thai_lam_viec
                !== 'NGUNG_HOAT_DONG',
            403,
            'Hồ sơ nhân viên y tế không hợp lệ.'
        );

        return $nhanVienYTe;
    }


    // Xem lịch phân công cá nhân
    public function lichPhanCong()
    {
        $nhanVienYTe = $this->hoSoNhanVienYTe();

        $danhSachPhanCong = DB::table('PHAN_CONG as pc')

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
                'TAI_XE as tx',
                'pc.ma_tai_xe',
                '=',
                'tx.ma_tai_xe'
            )

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'pc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            ->where(
                'pc.ma_nv_y_te',
                $nhanVienYTe->ma_nv_y_te
            )

            ->where(
                'pc.trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )

            ->select(
                'pc.ma_phan_cong',
                'pc.ma_chuyen',
                'pc.thoi_gian_phan_cong',
                'pc.thoi_gian_xac_nhan_tai_xe',
                'pc.thoi_gian_xac_nhan_y_te',
                'pc.thoi_gian_tai_xe_bao_hoan_thanh',
                'pc.trang_thai_phan_cong',
                'pc.ghi_chu as ghi_chu_phan_cong',

                'cc.trang_thai_chuyen',
                'cc.thoi_gian_bat_dau',

                'yc.ma_yeu_cau',
                'yc.nguoi_can_ho_tro',
                'yc.nguoi_lien_he',
                'yc.sdt_lien_he',
                'yc.dia_diem_don',
                'yc.tinh_trang_ban_dau',
                'yc.muc_do_uu_tien',
                'yc.trang_thai_yeu_cau',
                'yc.ghi_chu as ghi_chu_yeu_cau',

                'xe.bien_so_xe',
                'xe.loai_xe',
                'xe.tinh_trang_ky_thuat',
                'xe.trang_thai_xe',

                'tx.ho_ten as ten_tai_xe',
                'tx.so_dien_thoai as sdt_tai_xe',

                'dp.ho_ten as ten_dieu_phoi',
                'dp.so_dien_thoai as sdt_dieu_phoi'
            )

            ->orderByDesc('pc.thoi_gian_phan_cong')
            ->orderByDesc('pc.ma_phan_cong')
            ->get();

        return view(
            'nhan_vien_y_te_ca_nhan.lich_phan_cong',
            compact(
                'nhanVienYTe',
                'danhSachPhanCong'
            )
        );
    }
    // Hiển thị trạng thái cá nhân
    public function trangThai()
    {
        $nhanVienYTe = $this->hoSoNhanVienYTe();

        $coPhanCong = DB::table('PHAN_CONG')
            ->where('ma_nv_y_te', $nhanVienYTe->ma_nv_y_te)
            ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->exists();

        $coTheCapNhat = !$coPhanCong
            && in_array(
                $nhanVienYTe->trang_thai_lam_viec,
                ['SAN_SANG', 'TAM_NGHI'],
                true
            );

        return view(
            'nhan_vien_y_te_ca_nhan.trang_thai',
            compact(
                'nhanVienYTe',
                'coPhanCong',
                'coTheCapNhat'
            )
        );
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

            // 1. Khóa hồ sơ nhân viên y tế
            $nhanVienYTe = DB::table('NHAN_VIEN_Y_TE')
                ->where('ma_tai_khoan', Auth::id())
                ->lockForUpdate()
                ->first();

            abort_unless(
                $nhanVienYTe
                && $nhanVienYTe->trang_thai_lam_viec
                    !== 'NGUNG_HOAT_DONG',
                403,
                'Hồ sơ nhân viên y tế không hợp lệ.'
            );

            // 2. Kiểm tra tài khoản
            $taiKhoan = DB::table('TAI_KHOAN')
                ->where('ma_tai_khoan', Auth::id())
                ->lockForUpdate()
                ->first();

            abort_unless(
                $taiKhoan
                && $taiKhoan->vai_tro === 'NHAN_VIEN_Y_TE'
                && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
                403,
                'Tài khoản không đủ điều kiện hoạt động.'
            );

            // 3. Kiểm tra phân công đang hiệu lực
            $phanCong = DB::table('PHAN_CONG')
                ->where(
                    'ma_nv_y_te',
                    $nhanVienYTe->ma_nv_y_te
                )
                ->where(
                    'trang_thai_phan_cong',
                    'DANG_HIEU_LUC'
                )
                ->lockForUpdate()
                ->first();

            if (
                $phanCong
                || $nhanVienYTe->trang_thai_lam_viec
                    === 'DANG_THUC_HIEN'
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Bạn đang có nhiệm vụ cấp cứu, không thể tự thay đổi trạng thái.'
                ]);
            }

            // 4. Kiểm tra trạng thái hợp lệ
            if (!in_array(
                $nhanVienYTe->trang_thai_lam_viec,
                ['SAN_SANG', 'TAM_NGHI'],
                true
            )) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Trạng thái hiện tại không cho phép cập nhật.'
                ]);
            }

            // 5. Kiểm tra biểu mẫu đã cũ
            if (
                $nhanVienYTe->trang_thai_lam_viec
                !== $validated['trang_thai_hien_tai']
            ) {
                throw ValidationException::withMessages([
                    'trang_thai_lam_viec' =>
                        'Trạng thái đã thay đổi. Vui lòng kiểm tra lại.'
                ]);
            }

            $trangThaiMoi = $validated['trang_thai_lam_viec'];

            // Không cập nhật nếu trạng thái không đổi
            if (
                $nhanVienYTe->trang_thai_lam_viec
                === $trangThaiMoi
            ) {
                return false;
            }

            // 6. Cập nhật trạng thái nhân viên y tế
            DB::table('NHAN_VIEN_Y_TE')
                ->where(
                    'ma_nv_y_te',
                    $nhanVienYTe->ma_nv_y_te
                )
                ->update([
                    'trang_thai_lam_viec' => $trangThaiMoi
                ]);

            return true;

        }, 3);

        return redirect()
            ->route('nhan-vien-y-te-ca-nhan.trang-thai')
            ->with(
                'success',
                $daThayDoi
                    ? 'Cập nhật trạng thái cá nhân thành công!'
                    : 'Trạng thái cá nhân không thay đổi.'
            );
    }
    // Xem lịch sử chuyến cấp cứu cá nhân
    public function lichSu(Request $request)
    {
        // 1. Xác định nhân viên y tế đăng nhập
        $nhanVienYTe = $this->hoSoNhanVienYTe();

        // 2. Kiểm tra bộ lọc
        $validator = \Illuminate\Support\Facades\Validator::make(
            $request->query(),
            [
                'tim_kiem' => 'nullable|string|max:100',
                'trang_thai' => 'nullable|in:HOAN_THANH,DA_THAY_THE,DA_HUY',
                'tu_ngay' => 'nullable|date_format:Y-m-d',
                'den_ngay' => 'nullable|date_format:Y-m-d',
                'page' => 'nullable|integer|min:1',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('nhan-vien-y-te-ca-nhan.lich-su')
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
                ->route('nhan-vien-y-te-ca-nhan.lich-su')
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

        // 4. Thống kê lịch sử cá nhân
        $thongKe = DB::table('PHAN_CONG')
            ->where('ma_nv_y_te', $nhanVienYTe->ma_nv_y_te)
            ->whereIn('trang_thai_phan_cong', $trangThaiLichSu)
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
                'TAI_XE as tx',
                'pc.ma_tai_xe',
                '=',
                'tx.ma_tai_xe'
            )

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'pc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            // Chỉ lấy lịch sử của nhân viên đang đăng nhập
            ->where(
                'pc.ma_nv_y_te',
                $nhanVienYTe->ma_nv_y_te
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

                'tx.ho_ten as ten_tai_xe',

                'dp.ho_ten as ten_dieu_phoi'
            );

        // 6. Tìm kiếm
        if (
            isset($validated['tim_kiem'])
            && $validated['tim_kiem'] !== ''
        ) {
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
                    'tx.ho_ten',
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
        return view(
            'nhan_vien_y_te_ca_nhan.lich_su',
            compact(
                'nhanVienYTe',
                'danhSachLichSu',
                'thongKe',
                'tongLuot',
                'tenTrangThai',
                'tenTrangThaiChuyen'
            )
        );
    }



}