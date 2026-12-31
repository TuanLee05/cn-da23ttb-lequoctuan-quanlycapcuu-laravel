<?php

namespace App\Http\Controllers;

use App\Models\NhanVienDieuPhoi;
use App\Services\NguonLucCapCuuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TimKiemXeController extends Controller
{
    public function index(
        Request $request,
        NguonLucCapCuuService $service
    ) {
        // 1. Kiểm tra hồ sơ điều phối viên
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

        // 2. Kiểm tra dữ liệu tìm kiếm và bộ lọc
        $validator = Validator::make(
            $request->query(),
            [
                'tim_kiem' => 'nullable|string|max:100',

                'trang_thai' =>
                    'nullable|in:SAN_SANG,DANG_THUC_HIEN,BAO_TRI,NGUNG_HOAT_DONG',

                'ky_thuat' =>
                    'nullable|in:BINH_THUONG,CAN_KIEM_TRA,HU_HONG',

                'kha_dung' =>
                    'nullable|in:CO,KHONG',

                'page' =>
                    'nullable|integer|min:1',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('tim-kiem-xe.index')
                ->withErrors($validator);
        }

        $validated = $validator->validated();

        // 3. Khai báo tên trạng thái hiển thị
        $tenTrangThai = [
            'SAN_SANG' => 'Sẵn sàng',
            'DANG_THUC_HIEN' => 'Đang thực hiện',
            'BAO_TRI' => 'Bảo trì',
            'NGUNG_HOAT_DONG' => 'Ngừng hoạt động',
        ];

        $tenKyThuat = [
            'BINH_THUONG' => 'Bình thường',
            'CAN_KIEM_TRA' => 'Cần kiểm tra',
            'HU_HONG' => 'Hư hỏng',
        ];

        $tenTrangThaiChuyen = [
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_DI_CHUYEN' => 'Đang di chuyển',
            'DA_DEN_NOI' => 'Đã đến nơi',
            'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
        ];

        // 4. Thống kê toàn bộ xe
        $thongKe = DB::table('XE_CAP_CUU')
            ->selectRaw(
                'trang_thai_xe, COUNT(*) as so_luong'
            )
            ->groupBy('trang_thai_xe')
            ->pluck('so_luong', 'trang_thai_xe');

        $tongXe = $thongKe->sum();

        // Sử dụng Service đã xây dựng ở bước 19
        $soXeKhaDung = $service->xeKhaDung()->count();

        $xeKhaDung = $service->xeKhaDung()
            ->select('xe.ma_xe');

        // 5. Tổng hợp phân công hiệu lực theo từng xe
        $phanCongHieuLuc = DB::table('PHAN_CONG')
            ->where(
                'trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )
            ->selectRaw("
                ma_xe,
                COUNT(*) as so_phan_cong,
                MIN(ma_phan_cong) as ma_phan_cong
            ")
            ->groupBy('ma_xe');

        // 6. Truy vấn danh sách xe và chuyến hiện tại
        $query = DB::table('XE_CAP_CUU as xe')

            ->leftJoinSub(
                $xeKhaDung,
                'kd',
                function ($join) {
                    $join->on(
                        'xe.ma_xe',
                        '=',
                        'kd.ma_xe'
                    );
                }
            )

            ->leftJoinSub(
                $phanCongHieuLuc,
                'hl',
                function ($join) {
                    $join->on(
                        'xe.ma_xe',
                        '=',
                        'hl.ma_xe'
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
                'CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen',
                '=',
                'cc.ma_chuyen'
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

            ->select(
                'xe.*',

                'hl.so_phan_cong',

                'pc.ma_phan_cong',
                'pc.thoi_gian_phan_cong',

                'cc.ma_chuyen',
                'cc.ma_yeu_cau',
                'cc.trang_thai_chuyen',

                'tx.ho_ten as ten_tai_xe',

                'yt.ho_ten as ten_nhan_vien_y_te'
            )

            ->selectRaw("
                CASE
                    WHEN kd.ma_xe IS NOT NULL THEN 1
                    ELSE 0
                END AS co_the_phan_cong
            ");

        // 7. Tìm kiếm theo mã, biển số, loại và hãng xe
        if (
            isset($validated['tim_kiem'])
            && $validated['tim_kiem'] !== ''
        ) {
            $tuKhoa = $validated['tim_kiem'];

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'xe.ma_xe',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'xe.bien_so_xe',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'xe.loai_xe',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'xe.hang_xe',
                    'like',
                    '%' . $tuKhoa . '%'
                );

            });
        }

        // 8. Lọc theo trạng thái xe
        if (!empty($validated['trang_thai'])) {

            $query->where(
                'xe.trang_thai_xe',
                $validated['trang_thai']
            );
        }

        // 9. Lọc theo tình trạng kỹ thuật
        if (!empty($validated['ky_thuat'])) {

            $query->where(
                'xe.tinh_trang_ky_thuat',
                $validated['ky_thuat']
            );
        }

        // 10. Lọc theo khả năng phân công
        if (($validated['kha_dung'] ?? null) === 'CO') {

            $query->whereNotNull('kd.ma_xe');

        } elseif (
            ($validated['kha_dung'] ?? null) === 'KHONG'
        ) {

            $query->whereNull('kd.ma_xe');
        }

        // 11. Sắp xếp xe khả dụng lên trước
        $query->orderByDesc('co_the_phan_cong');

        $query->orderByRaw("
            CASE xe.trang_thai_xe
                WHEN 'SAN_SANG' THEN 1
                WHEN 'DANG_THUC_HIEN' THEN 2
                WHEN 'BAO_TRI' THEN 3
                WHEN 'NGUNG_HOAT_DONG' THEN 4
                ELSE 5
            END ASC
        ");

        // 12. Phân trang
        $danhSachXe = $query
            ->orderBy('xe.ma_xe')
            ->paginate(10)
            ->withQueryString();

        // 13. Trả dữ liệu về giao diện
        return view('tim_kiem_xe.index', compact(
            'dieuPhoi',
            'danhSachXe',
            'thongKe',
            'tongXe',
            'soXeKhaDung',
            'tenTrangThai',
            'tenKyThuat',
            'tenTrangThaiChuyen'
        ));
    }
}