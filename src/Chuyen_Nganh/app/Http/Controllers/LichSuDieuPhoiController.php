<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LichSuDieuPhoiController extends Controller
{
    // Kiểm tra quyền truy cập
    private function kiemTraQuyen()
    {
        $taiKhoan = Auth::user();

        abort_unless(
            $taiKhoan
            && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG'
            && in_array($taiKhoan->vai_tro, [
                'QUAN_TRI_VIEN',
                'NHAN_VIEN_DIEU_PHOI'
            ], true),
            403
        );

        if ($taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI') {

            $hopLe = DB::table('NHAN_VIEN_DIEU_PHOI')
                ->where('ma_tai_khoan', Auth::id())
                ->where(
                    'trang_thai_lam_viec',
                    '<>',
                    'NGUNG_HOAT_DONG'
                )
                ->exists();

            abort_unless($hopLe, 403);
        }
    }


    // Tên các trạng thái chuyến
    private function tenTrangThaiChuyen()
    {
        return [
            'CHO_PHAN_CONG' => 'Chờ phân công',
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_DI_CHUYEN' => 'Đang di chuyển',
            'DA_DEN_NOI' => 'Đã đến nơi',
            'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
            'HOAN_THANH' => 'Hoàn thành',
            'DA_HUY' => 'Đã hủy',
        ];
    }


    // Danh sách lịch sử điều phối
    public function index(Request $request)
    {
        $this->kiemTraQuyen();

        // 1. Kiểm tra bộ lọc
        $validator = Validator::make(
            $request->query(),
            [
                'tim_kiem' => 'nullable|string|max:100',
                'ma_xe' => 'nullable|integer|min:1',
                'ma_tai_xe' => 'nullable|integer|min:1',
                'ma_nv_y_te' => 'nullable|integer|min:1',
                'ma_nv_dieu_phoi' => 'nullable|integer|min:1',
                'tu_ngay' => 'nullable|date_format:Y-m-d',
                'den_ngay' => 'nullable|date_format:Y-m-d',
                'per_page' => 'nullable|in:10,30,50',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('lich-su-dieu-phoi.index')
                ->withErrors($validator);
        }

        $validated = $validator->validated();

        if (
            !empty($validated['tu_ngay'])
            && !empty($validated['den_ngay'])
            && $validated['tu_ngay'] > $validated['den_ngay']
        ) {
            return redirect()
                ->route('lich-su-dieu-phoi.index')
                ->withErrors([
                    'den_ngay' =>
                        'Đến ngày phải lớn hơn hoặc bằng từ ngày.'
                ]);
        }

        // 2. Danh sách nguồn lực cho bộ lọc
        $danhSachXe = DB::table('XE_CAP_CUU')
            ->orderBy('bien_so_xe')
            ->get(['ma_xe', 'bien_so_xe']);

        $danhSachTaiXe = DB::table('TAI_XE')
            ->orderBy('ho_ten')
            ->get(['ma_tai_xe', 'ho_ten']);

        $danhSachYTe = DB::table('NHAN_VIEN_Y_TE')
            ->orderBy('ho_ten')
            ->get(['ma_nv_y_te', 'ho_ten']);

        $danhSachDieuPhoi = DB::table('NHAN_VIEN_DIEU_PHOI')
            ->orderBy('ho_ten')
            ->get(['ma_nv_dieu_phoi', 'ho_ten']);

        // 3. Truy vấn nhật ký điều phối
        $query = DB::table('LICH_SU_DIEU_PHOI as ls')

            ->join(
                'CHUYEN_CAP_CUU as cc',
                'ls.ma_chuyen',
                '=',
                'cc.ma_chuyen'
            )

            ->join(
                'YEU_CAU_CAP_CUU as yc',
                'cc.ma_yeu_cau',
                '=',
                'yc.ma_yeu_cau'
            )

            ->leftJoin('PHAN_CONG as pc', function ($join) {
                $join->on(
                    'ls.ma_phan_cong',
                    '=',
                    'pc.ma_phan_cong'
                )->on(
                    'ls.ma_chuyen',
                    '=',
                    'pc.ma_chuyen'
                );
            })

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

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'ls.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            ->select(
                'ls.ma_lich_su_dp',
                'ls.ma_chuyen',
                'ls.ma_phan_cong',
                'ls.thoi_gian_dieu_phoi',
                'ls.noi_dung_dieu_phoi',
                'ls.ghi_chu',

                'cc.ma_yeu_cau',
                'cc.trang_thai_chuyen',

                'yc.dia_diem_don',

                'xe.bien_so_xe',
                'tx.ho_ten as ten_tai_xe',
                'yt.ho_ten as ten_nhan_vien_y_te',
                'dp.ho_ten as ten_dieu_phoi'
            );

        // 4. Tìm kiếm
        if (
            isset($validated['tim_kiem'])
            && $validated['tim_kiem'] !== ''
        ) {
            $tuKhoa = '%' . $validated['tim_kiem'] . '%';

            $query->where(function ($q) use ($tuKhoa) {

                $q->where('ls.ma_chuyen', 'like', $tuKhoa)
                    ->orWhere('cc.ma_yeu_cau', 'like', $tuKhoa)
                    ->orWhere('xe.bien_so_xe', 'like', $tuKhoa)
                    ->orWhere('tx.ho_ten', 'like', $tuKhoa)
                    ->orWhere('yt.ho_ten', 'like', $tuKhoa)
                    ->orWhere('dp.ho_ten', 'like', $tuKhoa)
                    ->orWhere('yc.dia_diem_don', 'like', $tuKhoa);
            });
        }

        // 5. Lọc theo nguồn lực và người thực hiện
        $cotLoc = [
            'ma_xe' => 'pc.ma_xe',
            'ma_tai_xe' => 'pc.ma_tai_xe',
            'ma_nv_y_te' => 'pc.ma_nv_y_te',
            'ma_nv_dieu_phoi' => 'ls.ma_nv_dieu_phoi',
        ];

        foreach ($cotLoc as $key => $column) {

            if (!empty($validated[$key])) {
                $query->where($column, $validated[$key]);
            }
        }

        // 6. Lọc theo ngày điều phối
        if (!empty($validated['tu_ngay'])) {

            $query->whereDate(
                'ls.thoi_gian_dieu_phoi',
                '>=',
                $validated['tu_ngay']
            );
        }

        if (!empty($validated['den_ngay'])) {

            $query->whereDate(
                'ls.thoi_gian_dieu_phoi',
                '<=',
                $validated['den_ngay']
            );
        }

        // 7. Thống kê toàn hệ thống
        $tongLichSu = DB::table('LICH_SU_DIEU_PHOI')
            ->count();

        $tongChuyen = DB::table('LICH_SU_DIEU_PHOI')
            ->distinct()
            ->count('ma_chuyen');

        $tongThayThe = DB::table('PHAN_CONG')
            ->where('trang_thai_phan_cong', 'DA_THAY_THE')
            ->count();

        $tongHoanThanh = DB::table('CHUYEN_CAP_CUU')
            ->where('trang_thai_chuyen', 'HOAN_THANH')
            ->count();

        // 8. Sắp xếp và phân trang
        $perPage = (int) ($validated['per_page'] ?? 10);

        $danhSachLichSu = $query
            ->orderByDesc('ls.thoi_gian_dieu_phoi')
            ->orderByDesc('ls.ma_lich_su_dp')
            ->paginate($perPage)
            ->withQueryString();

        $tenTrangThaiChuyen = $this->tenTrangThaiChuyen();

        return view('lich_su_dieu_phoi.index', compact(
            'danhSachLichSu',
            'danhSachXe',
            'danhSachTaiXe',
            'danhSachYTe',
            'danhSachDieuPhoi',
            'tongLichSu',
            'tongChuyen',
            'tongThayThe',
            'tongHoanThanh',
            'tenTrangThaiChuyen'
        ));
    }


    // Xem chi tiết toàn bộ lịch sử của một chuyến
    public function show($id)
    {
        $this->kiemTraQuyen();

        // 1. Thông tin chuyến và yêu cầu cấp cứu
        $chuyen = DB::table('CHUYEN_CAP_CUU as cc')
            ->join(
                'YEU_CAU_CAP_CUU as yc',
                'cc.ma_yeu_cau',
                '=',
                'yc.ma_yeu_cau'
            )
            ->where('cc.ma_chuyen', $id)
            ->select(
                'cc.*',
                'yc.dia_diem_don',
                'yc.muc_do_uu_tien',
                'yc.thoi_gian_tiep_nhan',
                'yc.trang_thai_yeu_cau'
            )
            ->first();

        abort_unless($chuyen, 404);

        // 2. Toàn bộ các lượt phân công của chuyến
        $danhSachPhanCong = DB::table('PHAN_CONG as pc')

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

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'pc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            ->where('pc.ma_chuyen', $id)

            ->select(
                'pc.*',
                'xe.bien_so_xe',
                'tx.ho_ten as ten_tai_xe',
                'yt.ho_ten as ten_nhan_vien_y_te',
                'dp.ho_ten as ten_dieu_phoi'
            )

            ->orderBy('pc.thoi_gian_phan_cong')
            ->orderBy('pc.ma_phan_cong')
            ->get();

        // 3. Lịch sử các thao tác điều phối
        $lichSuDieuPhoi = DB::table('LICH_SU_DIEU_PHOI as ls')

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'ls.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            ->where('ls.ma_chuyen', $id)

            ->select(
                'ls.*',
                'dp.ho_ten as ten_dieu_phoi'
            )

            ->orderBy('ls.thoi_gian_dieu_phoi')
            ->orderBy('ls.ma_lich_su_dp')
            ->get();

        // 4. Lịch sử cập nhật trạng thái
        $lichSuTrangThai = DB::table('LICH_SU_TRANG_THAI as ls')

            ->leftJoin(
                'TAI_KHOAN as tk',
                'ls.ma_tai_khoan',
                '=',
                'tk.ma_tai_khoan'
            )

            ->where('ls.ma_chuyen', $id)

            ->select(
                'ls.*',
                'tk.ten_dang_nhap'
            )

            ->orderBy('ls.thoi_gian_cap_nhat')
            ->orderBy('ls.ma_lich_su_tt')
            ->get();

        $tenTrangThaiChuyen = $this->tenTrangThaiChuyen();

        return view('lich_su_dieu_phoi.show', compact(
            'chuyen',
            'danhSachPhanCong',
            'lichSuDieuPhoi',
            'lichSuTrangThai',
            'tenTrangThaiChuyen'
        ));
    }
    

    }