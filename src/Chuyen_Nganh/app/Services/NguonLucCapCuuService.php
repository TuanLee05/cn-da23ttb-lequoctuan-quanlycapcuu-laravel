<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NguonLucCapCuuService
{
    // =========================================
    // 1. DANH SÁCH XE CẤP CỨU KHẢ DỤNG
    // =========================================

    public function xeKhaDung()
    {
        return DB::table('XE_CAP_CUU as xe')

            ->where(
                'xe.trang_thai_xe',
                'SAN_SANG'
            )

            ->where(
                'xe.tinh_trang_ky_thuat',
                'BINH_THUONG'
            )

            // Không có phân công đang hiệu lực
            ->whereNotExists(function ($query) {

                $query->selectRaw('1')
                    ->from('PHAN_CONG as pc')

                    ->whereColumn(
                        'pc.ma_xe',
                        'xe.ma_xe'
                    )

                    ->where(
                        'pc.trang_thai_phan_cong',
                        'DANG_HIEU_LUC'
                    );

            })

            ->select(
                'xe.ma_xe',
                'xe.bien_so_xe',
                'xe.loai_xe',
                'xe.hang_xe',
                'xe.nam_san_xuat',
                'xe.tinh_trang_ky_thuat',
                'xe.trang_thai_xe'
            );
    }


    // =========================================
    // 2. DANH SÁCH TÀI XẾ KHẢ DỤNG
    // =========================================

    public function taiXeKhaDung()
    {
        return DB::table('TAI_XE as tx')

            ->join(
                'TAI_KHOAN as tk',
                'tx.ma_tai_khoan',
                '=',
                'tk.ma_tai_khoan'
            )

            ->where(
                'tx.trang_thai_lam_viec',
                'SAN_SANG'
            )

            ->where(
                'tk.trang_thai_tai_khoan',
                'HOAT_DONG'
            )

            ->where(
                'tk.vai_tro',
                'TAI_XE'
            )

            // Không có phân công đang hiệu lực
            ->whereNotExists(function ($query) {

                $query->selectRaw('1')
                    ->from('PHAN_CONG as pc')

                    ->whereColumn(
                        'pc.ma_tai_xe',
                        'tx.ma_tai_xe'
                    )

                    ->where(
                        'pc.trang_thai_phan_cong',
                        'DANG_HIEU_LUC'
                    );

            })

            ->select(
                'tx.ma_tai_xe',
                'tx.ma_tai_khoan',
                'tx.ho_ten',
                'tx.so_dien_thoai',
                'tx.so_gplx',
                'tx.hang_gplx',
                'tx.trang_thai_lam_viec'
            );
    }


    // =========================================
    // 3. NHÂN VIÊN Y TẾ KHẢ DỤNG
    // =========================================

    public function nhanVienYTeKhaDung()
    {
        return DB::table('NHAN_VIEN_Y_TE as yt')

            ->join(
                'TAI_KHOAN as tk',
                'yt.ma_tai_khoan',
                '=',
                'tk.ma_tai_khoan'
            )

            ->where(
                'yt.trang_thai_lam_viec',
                'SAN_SANG'
            )

            ->where(
                'tk.trang_thai_tai_khoan',
                'HOAT_DONG'
            )

            ->where(
                'tk.vai_tro',
                'NHAN_VIEN_Y_TE'
            )

            // Không có phân công đang hiệu lực
            ->whereNotExists(function ($query) {

                $query->selectRaw('1')
                    ->from('PHAN_CONG as pc')

                    ->whereColumn(
                        'pc.ma_nv_y_te',
                        'yt.ma_nv_y_te'
                    )

                    ->where(
                        'pc.trang_thai_phan_cong',
                        'DANG_HIEU_LUC'
                    );

            })

            ->select(
                'yt.ma_nv_y_te',
                'yt.ma_tai_khoan',
                'yt.ho_ten',
                'yt.so_dien_thoai',
                'yt.chuyen_mon',
                'yt.trang_thai_lam_viec'
            );
    }


    // =========================================
    // 4. THỐNG KÊ NGUỒN LỰC KHẢ DỤNG
    // =========================================

    public function thongKeNguonLuc(): array
    {
        $soXe = $this->xeKhaDung()->count();

        $soTaiXe = $this->taiXeKhaDung()->count();

        $soNhanVienYTe = $this
            ->nhanVienYTeKhaDung()
            ->count();

        return [

            'xe' => $soXe,

            'tai_xe' => $soTaiXe,

            'nhan_vien_y_te' => $soNhanVienYTe,

            // Số bộ nguồn lực có thể bố trí theo số lượng
            'so_toi_da' => min(
                $soXe,
                $soTaiXe,
                $soNhanVienYTe
            ),

            'du_nguon_luc' =>
                $soXe > 0
                && $soTaiXe > 0
                && $soNhanVienYTe > 0,

        ];
    }
}