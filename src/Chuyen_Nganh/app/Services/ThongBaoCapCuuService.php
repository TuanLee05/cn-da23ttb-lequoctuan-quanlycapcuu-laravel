<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ThongBaoCapCuuService
{
    // 1. Gửi thông báo cho một tài khoản
    public static function gui(
        $maTaiKhoan,
        $maPhanCong,
        string $loai,
        string $tieuDe,
        string $noiDung
    ): void
    {
        DB::table('THONG_BAO')->insert([

            'ma_tai_khoan' => $maTaiKhoan,

            'ma_phan_cong' => $maPhanCong,

            'loai_thong_bao' => $loai,

            'tieu_de' => $tieuDe,

            'noi_dung' => $noiDung,

            'thoi_gian_tao' =>
                now('Asia/Ho_Chi_Minh')
                    ->format('Y-m-d H:i:s'),

            'thoi_gian_doc' => null,

        ]);
    }


    // 2. Gửi thông báo cho tài xế và nhân viên y tế
    public static function guiNhanSu(
        $phanCong,
        string $loai,
        string $tieuDe,
        string $noiDung
    ): void
    {
        // Lấy tài khoản tài xế
        $maTaiKhoanTaiXe = DB::table('TAI_XE')
            ->where(
                'ma_tai_xe',
                $phanCong->ma_tai_xe
            )
            ->value('ma_tai_khoan');

        // Lấy tài khoản nhân viên y tế
        $maTaiKhoanYTe = DB::table('NHAN_VIEN_Y_TE')
            ->where(
                'ma_nv_y_te',
                $phanCong->ma_nv_y_te
            )
            ->value('ma_tai_khoan');

        // Gửi thông báo cho tài xế
        if ($maTaiKhoanTaiXe) {

            self::gui(
                $maTaiKhoanTaiXe,
                $phanCong->ma_phan_cong,
                $loai,
                $tieuDe,
                $noiDung
            );

        }

        // Gửi thông báo cho nhân viên y tế
        if ($maTaiKhoanYTe) {

            self::gui(
                $maTaiKhoanYTe,
                $phanCong->ma_phan_cong,
                $loai,
                $tieuDe,
                $noiDung
            );

        }
    }


    // 3. Gửi thông báo cho nhân viên điều phối
    public static function guiDieuPhoi(
        $phanCong,
        string $loai,
        string $tieuDe,
        string $noiDung
    ): void
    {
        $danhSach = DB::table('NHAN_VIEN_DIEU_PHOI as dp')

            ->join(
                'TAI_KHOAN as tk',
                'dp.ma_tai_khoan',
                '=',
                'tk.ma_tai_khoan'
            )

            ->where(
                'tk.vai_tro',
                'NHAN_VIEN_DIEU_PHOI'
            )

            ->where(
                'tk.trang_thai_tai_khoan',
                'HOAT_DONG'
            )

            ->where(
                'dp.trang_thai_lam_viec',
                '<>',
                'NGUNG_HOAT_DONG'
            )

            ->where(function ($query) use ($phanCong) {

                $query->where(
                    'dp.ma_nv_dieu_phoi',
                    $phanCong->ma_nv_dieu_phoi
                )

                ->orWhere(
                    'dp.trang_thai_lam_viec',
                    'DANG_TRUC'
                );

            })

            ->distinct()

            ->pluck('dp.ma_tai_khoan');

        foreach ($danhSach as $maTaiKhoan) {

            self::gui(
                $maTaiKhoan,
                $phanCong->ma_phan_cong,
                $loai,
                $tieuDe,
                $noiDung
            );

        }
    }
}