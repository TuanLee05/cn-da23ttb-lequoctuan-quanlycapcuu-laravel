<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ThongBaoController extends Controller
{
    // =========================================
    // 1. LẤY THÔNG BÁO CỦA TÀI KHOẢN HIỆN TẠI
    // =========================================

    private function cuaToi()
    {
        return DB::table('THONG_BAO')
            ->where('ma_tai_khoan', Auth::id());
    }


    // =========================================
    // 2. HIỂN THỊ DANH SÁCH THÔNG BÁO
    // =========================================

    public function index(Request $request)
    {
        $request->validate([
            'loc' => 'nullable|in:chua-doc',
        ]);

        // Đếm số thông báo chưa đọc
        $soChuaDoc = $this->cuaToi()
            ->whereNull('thoi_gian_doc')
            ->count();

        // Lấy thông tin thông báo và chuyến
        $query = DB::table('THONG_BAO as tb')

            ->join(
                'PHAN_CONG as pc',
                'tb.ma_phan_cong',
                '=',
                'pc.ma_phan_cong'
            )

            ->where(
                'tb.ma_tai_khoan',
                Auth::id()
            )

            ->select(
                'tb.*',
                'pc.ma_chuyen',
                'pc.trang_thai_phan_cong'
            );

        // Lọc thông báo chưa đọc
        if ($request->input('loc') === 'chua-doc') {

            $query->whereNull(
                'tb.thoi_gian_doc'
            );

        }

        // Sắp xếp thông báo mới nhất trước
        $danhSach = $query

            ->orderByDesc('tb.ma_thong_bao')

            ->paginate(15)

            ->withQueryString();

        return view(
            'thong_bao.index',
            compact(
                'danhSach',
                'soChuaDoc'
            )
        );
    }


    // =========================================
    // 3. ĐẾM SỐ THÔNG BÁO CHƯA ĐỌC
    // =========================================

    public function soChuaDoc()
    {
        $soChuaDoc = $this->cuaToi()
            ->whereNull('thoi_gian_doc')
            ->count();

        return response()
            ->json([
                'so_chua_doc' => $soChuaDoc,
            ])
            ->header(
                'Cache-Control',
                'no-store'
            );
    }


    // =========================================
    // 4. ĐÁNH DẤU MỘT THÔNG BÁO ĐÃ ĐỌC
    // =========================================

    public function danhDauDaDoc($id)
    {
        $query = $this->cuaToi()
            ->where('ma_thong_bao', $id);

        $thongBao = $query->first();

        // Không cho phép truy cập thông báo
        // của tài khoản khác
        abort_unless(
            $thongBao,
            404,
            'Không tìm thấy thông báo.'
        );

        $query->whereNull('thoi_gian_doc')
            ->update([

                'thoi_gian_doc' =>
                    now('Asia/Ho_Chi_Minh')
                        ->format('Y-m-d H:i:s'),

            ]);

        return back();
    }


    // =========================================
    // 5. ĐÁNH DẤU TẤT CẢ ĐÃ ĐỌC
    // =========================================

    public function docTatCa()
    {
        $this->cuaToi()

            ->whereNull('thoi_gian_doc')

            ->update([

                'thoi_gian_doc' =>
                    now('Asia/Ho_Chi_Minh')
                        ->format('Y-m-d H:i:s'),

            ]);

        return back()->with(
            'success',
            'Đã đánh dấu tất cả thông báo là đã đọc.'
        );
    }
}