<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $vaiTro = Auth::user()->vai_tro;

        if ($vaiTro === 'QUAN_TRI_VIEN') {

            // Thống kê xe cấp cứu
            $tongXe = DB::table('XE_CAP_CUU')->count();

            $xeSanSang = DB::table('XE_CAP_CUU')
                ->where('trang_thai_xe', 'SAN_SANG')
                ->count();

            $xeDangThucHien = DB::table('XE_CAP_CUU')
                ->where('trang_thai_xe', 'DANG_THUC_HIEN')
                ->count();

            $xeBaoTri = DB::table('XE_CAP_CUU')
                ->where('trang_thai_xe', 'BAO_TRI')
                ->count();

            $xeNgungHoatDong = DB::table('XE_CAP_CUU')
                ->where('trang_thai_xe', 'NGUNG_HOAT_DONG')
                ->count();

            // Thống kê nhân sự
            $tongTaiXe = DB::table('TAI_XE')->count();

            $tongNhanVienYTe = DB::table('NHAN_VIEN_Y_TE')->count();

            // Thống kê yêu cầu và chuyến cấp cứu
            $tongYeuCau = DB::table('YEU_CAU_CAP_CUU')->count();

            $chuyenHoanThanh = DB::table('CHUYEN_CAP_CUU')
                ->where('trang_thai_chuyen', 'HOAN_THANH')
                ->count();

            // BIỂU ĐỒ 1: Trạng thái xe cấp cứu
            $duLieuXe = [
                $xeSanSang,
                $xeDangThucHien,
                $xeBaoTri,
                $xeNgungHoatDong
            ];

            // BIỂU ĐỒ 2: Trạng thái yêu cầu cấp cứu
            $thongKeYeuCau = DB::table('YEU_CAU_CAP_CUU')
                ->selectRaw('trang_thai_yeu_cau, COUNT(*) AS tong')
                ->groupBy('trang_thai_yeu_cau')
                ->pluck('tong', 'trang_thai_yeu_cau');

            $duLieuYeuCau = [
                $thongKeYeuCau['CHO_PHAN_CONG'] ?? 0,
                $thongKeYeuCau['DA_PHAN_CONG'] ?? 0,
                $thongKeYeuCau['DANG_THUC_HIEN'] ?? 0,
                $thongKeYeuCau['HOAN_THANH'] ?? 0,
                $thongKeYeuCau['DA_HUY'] ?? 0
            ];

            // BIỂU ĐỒ 3: Yêu cầu cấp cứu theo tháng
            $thongKeThang = DB::table('YEU_CAU_CAP_CUU')
                ->selectRaw("
                    DATE_FORMAT(thoi_gian_tiep_nhan, '%Y-%m') AS thang,
                    COUNT(*) AS tong
                ")
                ->groupByRaw("
                    DATE_FORMAT(thoi_gian_tiep_nhan, '%Y-%m')
                ")
                ->orderBy('thang')
                ->get();

            $nhanThang = $thongKeThang->pluck('thang');

            $duLieuThang = $thongKeThang->pluck('tong');

            return view('dashboards.admin', compact(
                'tongXe',
                'xeSanSang',
                'xeDangThucHien',
                'xeBaoTri',
                'tongTaiXe',
                'tongNhanVienYTe',
                'tongYeuCau',
                'chuyenHoanThanh',
                'duLieuXe',
                'duLieuYeuCau',
                'nhanThang',
                'duLieuThang'
            ));
        }

            // Dashboard nhân viên điều phối
    if ($vaiTro === 'NHAN_VIEN_DIEU_PHOI') {

        // Thống kê nguồn lực sẵn sàng
        $xeSanSang = DB::table('XE_CAP_CUU')
            ->where('trang_thai_xe', 'SAN_SANG')
            ->where('tinh_trang_ky_thuat', 'BINH_THUONG')
            ->count();

        $taiXeSanSang = DB::table('TAI_XE')
            ->join('TAI_KHOAN', 'TAI_XE.ma_tai_khoan',
                '=', 'TAI_KHOAN.ma_tai_khoan')
            ->where('TAI_XE.trang_thai_lam_viec', 'SAN_SANG')
            ->where('TAI_KHOAN.trang_thai_tai_khoan', 'HOAT_DONG')
            ->count();

        $yTeSanSang = DB::table('NHAN_VIEN_Y_TE')
            ->join('TAI_KHOAN', 'NHAN_VIEN_Y_TE.ma_tai_khoan',
                '=', 'TAI_KHOAN.ma_tai_khoan')
            ->where('NHAN_VIEN_Y_TE.trang_thai_lam_viec', 'SAN_SANG')
            ->where('TAI_KHOAN.trang_thai_tai_khoan', 'HOAT_DONG')
            ->count();

        // Thống kê trạng thái yêu cầu
        $choPhanCong = DB::table('YEU_CAU_CAP_CUU')
            ->where('trang_thai_yeu_cau', 'CHO_PHAN_CONG')
            ->count();

        $daPhanCong = DB::table('YEU_CAU_CAP_CUU')
            ->where('trang_thai_yeu_cau', 'DA_PHAN_CONG')
            ->count();

        $dangThucHien = DB::table('YEU_CAU_CAP_CUU')
            ->where('trang_thai_yeu_cau', 'DANG_THUC_HIEN')
            ->count();

        // Danh sách yêu cầu chờ phân công
        $danhSachCho = DB::table('YEU_CAU_CAP_CUU')
            ->where('trang_thai_yeu_cau', 'CHO_PHAN_CONG')
            ->orderByRaw("
                CASE muc_do_uu_tien
                    WHEN 'KHAN_CAP' THEN 1
                    WHEN 'CAO' THEN 2
                    WHEN 'TRUNG_BINH' THEN 3
                    WHEN 'THAP' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('thoi_gian_tiep_nhan', 'asc')
            ->limit(10)
            ->get();

        return view('dashboards.dieuphoi', compact(
            'xeSanSang',
            'taiXeSanSang',
            'yTeSanSang',
            'choPhanCong',
            'daPhanCong',
            'dangThucHien',
            'danhSachCho'
        ));
    }

        // Các vai trò còn lại
        // Dashboard tài xế
    if ($vaiTro === 'TAI_XE') {

        // Lấy thông tin tài xế đang đăng nhập
        $taiXe = DB::table('TAI_XE')
            ->where('ma_tai_khoan', Auth::id())
            ->first();

        if (!$taiXe) {
            abort(403, 'Không tìm thấy thông tin tài xế.');
        }

        // Truy vấn phân công của tài xế
        $phanCong = DB::table('PHAN_CONG as p')
            ->join('CHUYEN_CAP_CUU as c',
                'p.ma_chuyen', '=', 'c.ma_chuyen')
            ->join('XE_CAP_CUU as x',
                'p.ma_xe', '=', 'x.ma_xe')
            ->join('YEU_CAU_CAP_CUU as y',
                'c.ma_yeu_cau', '=', 'y.ma_yeu_cau')
            ->join('NHAN_VIEN_Y_TE as n',
                'p.ma_nv_y_te', '=', 'n.ma_nv_y_te')
            ->where('p.ma_tai_xe', $taiXe->ma_tai_xe);

        // Tổng số chuyến được phân công
        $tongChuyen = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', '!=', 'DA_THAY_THE')
            ->distinct()
            ->count('p.ma_chuyen');

        // Số chuyến đã hoàn thành
        $chuyenHoanThanh = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', 'HOAN_THANH')
            ->where('c.trang_thai_chuyen', 'HOAN_THANH')
            ->distinct()
            ->count('p.ma_chuyen');

        // Số chuyến đang được phân công
        $chuyenDangThucHien = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->distinct()
            ->count('p.ma_chuyen');

        // Thông tin chuyến cấp cứu hiện tại
        $chuyenHienTai = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->select(
                'p.ma_chuyen',
                'x.bien_so_xe',
                'x.loai_xe',
                'y.dia_diem_don',
                'n.ho_ten as ten_nv_y_te',
                'p.thoi_gian_phan_cong',
                'c.trang_thai_chuyen'
            )
            ->orderByDesc('p.thoi_gian_phan_cong')
            ->first();

        // Lịch sử chuyến gần đây
        $lichSuChuyen = (clone $phanCong)
            ->whereIn('p.trang_thai_phan_cong', [
                'HOAN_THANH',
                'DA_HUY'
            ])
            ->select(
                'p.ma_chuyen',
                'x.bien_so_xe',
                'y.dia_diem_don',
                'p.thoi_gian_phan_cong',
                'c.trang_thai_chuyen'
            )
            ->orderByDesc('p.thoi_gian_phan_cong')
            ->limit(5)
            ->get();

        return view('dashboards.taixe', compact(
            'taiXe',
            'tongChuyen',
            'chuyenHoanThanh',
            'chuyenDangThucHien',
            'chuyenHienTai',
            'lichSuChuyen'
        ));
    }

        // Các vai trò còn lại
    // Dashboard nhân viên y tế
    if ($vaiTro === 'NHAN_VIEN_Y_TE') {

        // Lấy thông tin nhân viên y tế đang đăng nhập
        $nhanVienYTe = DB::table('NHAN_VIEN_Y_TE')
            ->where('ma_tai_khoan', Auth::id())
            ->first();

        if (!$nhanVienYTe) {
            abort(403, 'Không tìm thấy thông tin nhân viên y tế.');
        }

        // Truy vấn phân công cá nhân
        $phanCong = DB::table('PHAN_CONG as p')
            ->join('CHUYEN_CAP_CUU as c',
                'p.ma_chuyen', '=', 'c.ma_chuyen')
            ->join('XE_CAP_CUU as x',
                'p.ma_xe', '=', 'x.ma_xe')
            ->join('YEU_CAU_CAP_CUU as y',
                'c.ma_yeu_cau', '=', 'y.ma_yeu_cau')
            ->join('TAI_XE as t',
                'p.ma_tai_xe', '=', 't.ma_tai_xe')
            ->where('p.ma_nv_y_te', $nhanVienYTe->ma_nv_y_te);

        // Tổng số chuyến được phân công
        $tongChuyen = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', '!=', 'DA_THAY_THE')
            ->distinct()
            ->count('p.ma_chuyen');

        // Số chuyến đã hoàn thành
        $chuyenHoanThanh = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', 'HOAN_THANH')
            ->where('c.trang_thai_chuyen', 'HOAN_THANH')
            ->distinct()
            ->count('p.ma_chuyen');

        // Số chuyến đang được phân công
        $chuyenDangThucHien = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->distinct()
            ->count('p.ma_chuyen');

        // Thông tin chuyến cấp cứu hiện tại
        $chuyenHienTai = (clone $phanCong)
            ->where('p.trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->select(
                'p.ma_chuyen',
                'x.bien_so_xe',
                'x.loai_xe',
                't.ho_ten as ten_tai_xe',
                'y.dia_diem_don',
                'y.tinh_trang_ban_dau',
                'y.muc_do_uu_tien',
                'p.thoi_gian_phan_cong',
                'c.trang_thai_chuyen'
            )
            ->orderByDesc('p.thoi_gian_phan_cong')
            ->first();

        // Lịch sử chuyến gần đây
        $lichSuChuyen = (clone $phanCong)
            ->whereIn('p.trang_thai_phan_cong', [
                'HOAN_THANH',
                'DA_HUY'
            ])
            ->select(
                'p.ma_chuyen',
                'x.bien_so_xe',
                't.ho_ten as ten_tai_xe',
                'y.dia_diem_don',
                'p.thoi_gian_phan_cong',
                'c.trang_thai_chuyen'
            )
            ->orderByDesc('p.thoi_gian_phan_cong')
            ->limit(5)
            ->get();

        return view('dashboards.yte', compact(
            'nhanVienYTe',
            'tongChuyen',
            'chuyenHoanThanh',
            'chuyenDangThucHien',
            'chuyenHienTai',
            'lichSuChuyen'
        ));
    }

    return view('dashboard');
    }
}