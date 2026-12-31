<?php

namespace App\Http\Controllers;

use App\Models\YeuCauCapCuu;
use App\Models\NhanVienDieuPhoi;
use App\Services\NguonLucCapCuuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\ThongBaoCapCuuService;

class DieuChinhPhanCongController extends Controller
{
    private const TRANG_THAI_HOAT_DONG = [
        'DA_PHAN_CONG',
        'DANG_DI_CHUYEN',
        'DA_DEN_NOI',
        'DANG_VAN_CHUYEN'
    ];

    // Cấu hình ba loại nguồn lực
    private const NGUON_LUC = [
        'ma_xe' => [
            'XE_CAP_CUU',
            'trang_thai_xe',
            null,
            'Xe cấp cứu'
        ],

        'ma_tai_xe' => [
            'TAI_XE',
            'trang_thai_lam_viec',
            'TAI_XE',
            'Tài xế'
        ],

        'ma_nv_y_te' => [
            'NHAN_VIEN_Y_TE',
            'trang_thai_lam_viec',
            'NHAN_VIEN_Y_TE',
            'Nhân viên y tế'
        ]
    ];


    // =========================================
    // 1. HIỂN THỊ GIAO DIỆN ĐIỀU CHỈNH
    // =========================================

    public function edit(
        $id,
        NguonLucCapCuuService $service
    ) {
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trực mới được điều chỉnh chuyến.'
        );

        $yeuCau = YeuCauCapCuu::findOrFail($id);

        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where('ma_yeu_cau', $id)
            ->first();

        abort_unless($chuyen, 404);

        if (
            !in_array(
                $chuyen->trang_thai_chuyen,
                self::TRANG_THAI_HOAT_DONG,
                true
            )
        ) {
            return redirect()
                ->route('trang-thai-chuyen.index')
                ->withErrors([
                    'chuyen' =>
                        'Chuyến không còn ở trạng thái cho phép điều chỉnh.'
                ]);
        }

        // Lấy phân công hiện tại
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

            ->where('pc.ma_chuyen', $chuyen->ma_chuyen)

            ->where(
                'pc.trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )

            ->select(
                'pc.*',
                'xe.bien_so_xe',
                'tx.ho_ten as ten_tai_xe',
                'yt.ho_ten as ten_nhan_vien_y_te'
            )
            ->get();

        if ($danhSachPhanCong->count() !== 1) {

            return redirect()
                ->route('trang-thai-chuyen.index')
                ->withErrors([
                    'phan_cong' =>
                        'Chuyến phải có đúng một phân công đang hiệu lực.'
                ]);
        }

        $phanCong = $danhSachPhanCong->first();


        // Không mở giao diện điều chỉnh khi đã báo hoàn thành
        if (
            $phanCong->thoi_gian_tai_xe_bao_hoan_thanh !== null
        ) {

            return redirect()
                ->route('trang-thai-chuyen.index')
                ->withErrors([
                    'phan_cong' =>
                        'Tài xế đã báo hoàn thành. '
                        . 'Vui lòng xác nhận hoàn thành chuyến.'
                ]);
        }

        // Lấy danh sách nguồn lực thay thế
        $danhSachXe = $service->xeKhaDung()
            ->orderBy('xe.ma_xe')
            ->get();

        $danhSachTaiXe = $service->taiXeKhaDung()
            ->orderBy('tx.ma_tai_xe')
            ->get();

        $danhSachNhanVienYTe = $service
            ->nhanVienYTeKhaDung()
            ->orderBy('yt.ma_nv_y_te')
            ->get();

        return view('dieu_chinh_phan_cong.edit', compact(
            'dieuPhoi',
            'yeuCau',
            'chuyen',
            'phanCong',
            'danhSachXe',
            'danhSachTaiXe',
            'danhSachNhanVienYTe'
        ));
    }


    // =========================================
    // 2. XỬ LÝ THAY THẾ NGUỒN LỰC
    // =========================================

    public function thayThe(Request $request, $id)
    {
        $validated = $request->validate([
            'ma_phan_cong_cu' =>
                'required|integer|min:1',

            'trang_thai_hien_tai' =>
                'required|in:DA_PHAN_CONG,DANG_DI_CHUYEN,DA_DEN_NOI,DANG_VAN_CHUYEN',

            'ma_xe' => 'required|integer|min:1',

            'ma_tai_xe' => 'required|integer|min:1',

            'ma_nv_y_te' => 'required|integer|min:1',

            'ly_do_thay_the' =>
                'required|string|max:1000',

            'xac_nhan_ban_giao' => 'accepted',

        ], [
            'ly_do_thay_the.required' =>
                'Vui lòng nhập lý do thay thế nguồn lực.',

            'xac_nhan_ban_giao.accepted' =>
                'Vui lòng xác nhận việc điều chỉnh và bàn giao an toàn.',
        ]);

        $maChuyen = DB::transaction(
            function () use ($validated, $id) {

                [
                    $dieuPhoi,
                    $taiKhoan,
                    $yeuCau,
                    $chuyen,
                    $phanCong
                ] = $this->khoaChuyen(
                    $id,
                    $validated
                );
                // Không thay thế nguồn lực khi tài xế đã báo hoàn thành
                if ($phanCong->thoi_gian_tai_xe_bao_hoan_thanh !== null) {

                    throw ValidationException::withMessages([
                        'phan_cong' =>
                            'Tài xế đã báo hoàn thành. '
                            . 'Không được thay thế nguồn lực.'
                    ]);
                }

                $luaChon = [
                    'ma_xe' =>
                        (int) $validated['ma_xe'],

                    'ma_tai_xe' =>
                        (int) $validated['ma_tai_xe'],

                    'ma_nv_y_te' =>
                        (int) $validated['ma_nv_y_te']
                ];

                // Phải thay đổi ít nhất một nguồn lực
                if (
                    $luaChon['ma_xe']
                        === (int) $phanCong->ma_xe
                    && $luaChon['ma_tai_xe']
                        === (int) $phanCong->ma_tai_xe
                    && $luaChon['ma_nv_y_te']
                        === (int) $phanCong->ma_nv_y_te
                ) {
                    throw ValidationException::withMessages([
                        'nguon_luc' =>
                            'Bạn chưa thay đổi nguồn lực nào.'
                    ]);
                }

                // Khóa và kiểm tra nguồn lực
                $boNguonLuc = $this->khoaNguonLuc(
                    $phanCong,
                    $luaChon,
                    false
                );

                $thoiGian = now('Asia/Ho_Chi_Minh')
                    ->format('Y-m-d H:i:s');

                $lyDo = $validated['ly_do_thay_the'];

                // Chuyển phân công cũ thành đã thay thế
                DB::table('PHAN_CONG')
                    ->where(
                        'ma_phan_cong',
                        $phanCong->ma_phan_cong
                    )
                    ->update([
                        'trang_thai_phan_cong' =>
                            'DA_THAY_THE'
                    ]);


                // Xác định tài xế có bị thay thế hay không
                $thayTaiXe =
                    (int) $luaChon['ma_tai_xe']
                    !== (int) $phanCong->ma_tai_xe;

                // Xác định nhân viên y tế có bị thay thế hay không
                $thayNhanVienYTe =
                    (int) $luaChon['ma_nv_y_te']
                    !== (int) $phanCong->ma_nv_y_te;
                // Tạo lượt phân công mới
                $maPhanCongMoi = DB::table('PHAN_CONG')
                    ->insertGetId([

                        'ma_chuyen' =>
                            $chuyen->ma_chuyen,

                        'ma_xe' =>
                            $luaChon['ma_xe'],

                        'ma_tai_xe' =>
                            $luaChon['ma_tai_xe'],

                        'ma_nv_y_te' =>
                            $luaChon['ma_nv_y_te'],

                        'ma_nv_dieu_phoi' =>
                            $dieuPhoi->ma_nv_dieu_phoi,

                        'thoi_gian_phan_cong' =>
                            $thoiGian,

                        'trang_thai_phan_cong' =>
                            'DANG_HIEU_LUC',
                        // Giữ xác nhận nếu tài xế không thay đổi
                        'thoi_gian_xac_nhan_tai_xe' =>
                            $thayTaiXe
                                ? null
                                : $phanCong->thoi_gian_xac_nhan_tai_xe,

                        // Giữ xác nhận nếu nhân viên y tế không thay đổi
                        'thoi_gian_xac_nhan_y_te' =>
                            $thayNhanVienYTe
                                ? null
                                : $phanCong->thoi_gian_xac_nhan_y_te,

                        // Lượt phân công mới chưa báo hoàn thành
                        'thoi_gian_tai_xe_bao_hoan_thanh' => null,
                        'ghi_chu' =>
                            'Thay thế phân công #'
                            . $phanCong->ma_phan_cong
                            . "\nLý do: " . $lyDo,

                    ], 'ma_phan_cong');

                $noiDung = "Thay thế nguồn lực chuyến #"
                    . $chuyen->ma_chuyen
                    . "\nPhân công cũ: #"
                    . $phanCong->ma_phan_cong
                    . "\nPhân công mới: #"
                    . $maPhanCongMoi;

                // Cập nhật nguồn lực cũ và nguồn lực mới
                foreach ($boNguonLuc as $cot => $item) {

                    $cu = $item['cu'];
                    $moi = $item['moi'];

                    // Giữ nguyên nếu không thay thế
                    if ((int) $cu->$cot === (int) $moi->$cot) {
                        continue;
                    }

                    // Nguồn lực cũ được đưa ra khỏi chuyến
                    if ($cot === 'ma_xe') {

                        DB::table($item['bang'])
                            ->where($cot, $cu->$cot)
                            ->update([
                                'trang_thai_xe' => 'BAO_TRI',

                                'tinh_trang_ky_thuat' =>
                                    $cu->tinh_trang_ky_thuat === 'BINH_THUONG'
                                    ? 'CAN_KIEM_TRA'
                                    : $cu->tinh_trang_ky_thuat
                            ]);

                    } else {

                        DB::table($item['bang'])
                            ->where($cot, $cu->$cot)
                            ->update([
                                'trang_thai_lam_viec' =>
                                    'TAM_NGHI'
                            ]);
                    }

                    // Giữ nguồn lực mới cho chuyến
                    DB::table($item['bang'])
                        ->where($cot, $moi->$cot)
                        ->update([
                            $item['cot_trang_thai'] =>
                                'DANG_THUC_HIEN'
                        ]);

                    $tenCu = $cot === 'ma_xe'
                        ? $cu->bien_so_xe
                        : $cu->ho_ten;

                    $tenMoi = $cot === 'ma_xe'
                        ? $moi->bien_so_xe
                        : $moi->ho_ten;

                    $noiDung .= "\n"
                        . $item['nhan']
                        . ': ' . $tenCu
                        . ' → ' . $tenMoi;
                }

                $noiDung .= "\nLý do: " . $lyDo;

                // Lưu lịch sử điều phối
                DB::table('LICH_SU_DIEU_PHOI')->insert([

                    'ma_chuyen' =>
                        $chuyen->ma_chuyen,

                    'ma_phan_cong' =>
                        $maPhanCongMoi,

                    'ma_nv_dieu_phoi' =>
                        $dieuPhoi->ma_nv_dieu_phoi,

                    'thoi_gian_dieu_phoi' =>
                        $thoiGian,

                    'noi_dung_dieu_phoi' =>
                        $noiDung,

                    'ghi_chu' =>
                        $lyDo,
                ]);


                // Thông báo cho tài xế bị thay thế
            if ($thayTaiXe) {

                $taiKhoanTaiXeCu =
                    $boNguonLuc['ma_tai_xe']['tai_khoan_cu'];

                if ($taiKhoanTaiXeCu) {

                    ThongBaoCapCuuService::gui(

                        $taiKhoanTaiXeCu->ma_tai_khoan,

                        $phanCong->ma_phan_cong,

                        'THAY_THE_NHAN_SU',

                        'Bạn đã được thay thế khỏi nhiệm vụ',

                        'Phân công của bạn trong chuyến cấp cứu #'
                            . $chuyen->ma_chuyen
                            . ' đã được thay thế và không còn hiệu lực.'

                    );
                }
            }

            // Thông báo cho nhân viên y tế bị thay thế
            if ($thayNhanVienYTe) {

                $taiKhoanYTeCu =
                    $boNguonLuc['ma_nv_y_te']['tai_khoan_cu'];

                if ($taiKhoanYTeCu) {

                    ThongBaoCapCuuService::gui(

                        $taiKhoanYTeCu->ma_tai_khoan,

                        $phanCong->ma_phan_cong,

                        'THAY_THE_NHAN_SU',

                        'Bạn đã được thay thế khỏi nhiệm vụ',

                        'Phân công của bạn trong chuyến cấp cứu #'
                            . $chuyen->ma_chuyen
                            . ' đã được thay thế và không còn hiệu lực.'

                    );
                }
            }

            // Thông tin phân công mới
            $phanCongMoi = (object) [

                'ma_phan_cong' => $maPhanCongMoi,

                'ma_tai_xe' => $luaChon['ma_tai_xe'],

                'ma_nv_y_te' => $luaChon['ma_nv_y_te'],

                'ma_nv_dieu_phoi' =>
                    $dieuPhoi->ma_nv_dieu_phoi,

            ];

            // Thông báo cho nhân sự thuộc phân công mới
            ThongBaoCapCuuService::guiNhanSu(

                $phanCongMoi,

                'CAP_NHAT_PHAN_CONG',

                'Nguồn lực chuyến cấp cứu đã được điều chỉnh',

                'Phân công chuyến cấp cứu #'
                    . $chuyen->ma_chuyen
                    . ' đã được cập nhật. '
                    . 'Vui lòng kiểm tra lịch phân công và xác nhận '
                    . 'nếu bạn chưa xác nhận tham gia.'

            );
                return $chuyen->ma_chuyen;
            },
            3
        );

        return redirect()
            ->route('yeu-cau-cap-cuu.show', $id)
            ->with(
                'success',
                'Thay thế nguồn lực chuyến #'
                . $maChuyen . ' thành công!'
            );
    }


    // =========================================
    // 3. XỬ LÝ HỦY CHUYẾN CHƯA XUẤT PHÁT
    // =========================================

    public function huy(Request $request, $id)
    {
        $validated = $request->validate([

            'ma_phan_cong_cu' =>
                'required|integer|min:1',

            'trang_thai_hien_tai' =>
                'required|in:DA_PHAN_CONG',

            'ly_do_huy' =>
                'required|string|max:1000',

            'xac_nhan_huy' => 'accepted',

        ], [
            'ly_do_huy.required' =>
                'Vui lòng nhập lý do hủy chuyến.',

            'xac_nhan_huy.accepted' =>
                'Vui lòng xác nhận điều kiện hủy chuyến.',
        ]);

        $maChuyen = DB::transaction(
            function () use ($validated, $id) {

                [
                    $dieuPhoi,
                    $taiKhoan,
                    $yeuCau,
                    $chuyen,
                    $phanCong
                ] = $this->khoaChuyen(
                    $id,
                    $validated
                );

                // Chỉ hủy chuyến chưa xuất phát
                if (
                    $chuyen->trang_thai_chuyen
                        !== 'DA_PHAN_CONG'
                    || $chuyen->thoi_gian_bat_dau !== null
                ) {
                    throw ValidationException::withMessages([
                        'chuyen' =>
                            'Chỉ được hủy chuyến chưa xuất phát tại chức năng này.'
                    ]);
                }

                // Khóa các nguồn lực đang được giữ
                $boNguonLuc = $this->khoaNguonLuc(
                    $phanCong,
                    [],
                    true
                );

                $thoiGian = now('Asia/Ho_Chi_Minh')
                    ->format('Y-m-d H:i:s');

                $lyDo = $validated['ly_do_huy'];

                // Hủy lượt phân công
                DB::table('PHAN_CONG')
                    ->where(
                        'ma_phan_cong',
                        $phanCong->ma_phan_cong
                    )
                    ->update([
                        'trang_thai_phan_cong' => 'DA_HUY'
                    ]);

                // Hủy chuyến
                DB::table('CHUYEN_CAP_CUU')
                    ->where(
                        'ma_chuyen',
                        $chuyen->ma_chuyen
                    )
                    ->update([
                        'trang_thai_chuyen' => 'DA_HUY'
                    ]);

                // Hủy yêu cầu
                $yeuCau->update([
                    'trang_thai_yeu_cau' => 'DA_HUY'
                ]);

                // Giải phóng nguồn lực
                foreach ($boNguonLuc as $cot => $item) {

                    $cu = $item['cu'];

                    if ($cot === 'ma_xe') {

                        // Xe bình thường mới trở về sẵn sàng
                        $trangThaiMoi =
                            $cu->tinh_trang_ky_thuat === 'BINH_THUONG'
                            ? 'SAN_SANG'
                            : 'BAO_TRI';

                    } else {

                        $tk = $item['tai_khoan_cu'];

                        // Nhân sự phải có tài khoản hợp lệ
                        $trangThaiMoi =
                            $tk
                            && $tk->vai_tro === $item['vai_tro']
                            && $tk->trang_thai_tai_khoan === 'HOAT_DONG'
                            ? 'SAN_SANG'
                            : 'TAM_NGHI';
                    }

                    DB::table($item['bang'])
                        ->where($cot, $cu->$cot)
                        ->update([
                            $item['cot_trang_thai'] =>
                                $trangThaiMoi
                        ]);
                }

                $noiDung =
                    'Hủy chuyến cấp cứu #'
                    . $chuyen->ma_chuyen
                    . "\nLý do: " . $lyDo;

                // Lịch sử trạng thái
                DB::table('LICH_SU_TRANG_THAI')->insert([

                    'ma_chuyen' =>
                        $chuyen->ma_chuyen,

                    'ma_tai_khoan' =>
                        $taiKhoan->ma_tai_khoan,

                    'trang_thai_cu' =>
                        'DA_PHAN_CONG',

                    'trang_thai_moi' =>
                        'DA_HUY',

                    'thoi_gian_cap_nhat' =>
                        $thoiGian,

                    'noi_dung_ghi_chu' =>
                        $noiDung,
                ]);

                // Lịch sử điều phối
                DB::table('LICH_SU_DIEU_PHOI')->insert([

                    'ma_chuyen' =>
                        $chuyen->ma_chuyen,

                    'ma_phan_cong' =>
                        $phanCong->ma_phan_cong,

                    'ma_nv_dieu_phoi' =>
                        $dieuPhoi->ma_nv_dieu_phoi,

                    'thoi_gian_dieu_phoi' =>
                        $thoiGian,

                    'noi_dung_dieu_phoi' =>
                        $noiDung,

                    'ghi_chu' =>
                        $lyDo,
                ]);

                // Gửi thông báo hủy chuyến cho nhân sự
                ThongBaoCapCuuService::guiNhanSu(

                    $phanCong,

                    'HUY_CHUYEN',

                    'Chuyến cấp cứu đã bị hủy',

                    'Nhân viên điều phối đã hủy chuyến cấp cứu #'
                        . $chuyen->ma_chuyen
                        . '. Lý do: '
                        . $lyDo
                        . '. Vui lòng kiểm tra lại trạng thái công việc.'

                );
                return $chuyen->ma_chuyen;
            },
            3
        );

        return redirect()
            ->route('yeu-cau-cap-cuu.show', $id)
            ->with(
                'success',
                'Đã hủy chuyến cấp cứu #'
                . $maChuyen . ' thành công!'
            );
    }


    // =========================================
    // 4. KHÓA VÀ KIỂM TRA CHUYẾN
    // =========================================

    private function khoaChuyen($id, array $validated)
    {
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->lockForUpdate()->first();

        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trực mới được thực hiện thao tác.'
        );

        $taiKhoan = DB::table('TAI_KHOAN')
            ->where('ma_tai_khoan', Auth::id())
            ->lockForUpdate()
            ->first();

        abort_unless(
            $taiKhoan
            && $taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI'
            && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
            403,
            'Tài khoản không đủ điều kiện hoạt động.'
        );

        // Khóa yêu cầu trước khi khóa chuyến
        $yeuCau = YeuCauCapCuu::lockForUpdate()
            ->findOrFail($id);

        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where('ma_yeu_cau', $id)
            ->lockForUpdate()
            ->first();

        abort_unless($chuyen, 404);

        if (
            !in_array(
                $chuyen->trang_thai_chuyen,
                self::TRANG_THAI_HOAT_DONG,
                true
            )
            || $chuyen->trang_thai_chuyen
                !== $validated['trang_thai_hien_tai']
        ) {
            throw ValidationException::withMessages([
                'chuyen' =>
                    'Trạng thái chuyến đã thay đổi. Vui lòng kiểm tra lại.'
            ]);
        }

        $trangThaiYeuCauMongMuon =
            $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                ? 'DA_PHAN_CONG'
                : 'DANG_THUC_HIEN';

        if (
            $yeuCau->trang_thai_yeu_cau
                !== $trangThaiYeuCauMongMuon

            || $chuyen->thoi_gian_hoan_thanh !== null

            || (
                $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                    ? $chuyen->thoi_gian_bat_dau !== null
                    : $chuyen->thoi_gian_bat_dau === null
            )
        ) {
            throw ValidationException::withMessages([
                'chuyen' =>
                    'Dữ liệu yêu cầu và chuyến không nhất quán.'
            ]);
        }

        // Khóa phân công hiện tại
        $danhSach = DB::table('PHAN_CONG')
            ->where('ma_chuyen', $chuyen->ma_chuyen)
            ->where(
                'trang_thai_phan_cong',
                'DANG_HIEU_LUC'
            )
            ->lockForUpdate()
            ->get();

        if ($danhSach->count() !== 1) {

            throw ValidationException::withMessages([
                'phan_cong' =>
                    'Dữ liệu phân công hiện tại không hợp lệ.'
            ]);
        }

        $phanCong = $danhSach->first();
        if (
            $phanCong->thoi_gian_xac_nhan_tai_xe === null
            || $phanCong->thoi_gian_xac_nhan_y_te === null
            || $phanCong->thoi_gian_tai_xe_bao_hoan_thanh === null
        ) {
            return redirect()
                ->route('trang-thai-chuyen.index')
                ->withErrors([
                    'chuyen' =>
                        'Chưa đủ xác nhận hoặc tài xế chưa báo hoàn thành.'
                ]);
        }
        // Kiểm tra biểu mẫu đã cũ
        if (
            (int) $phanCong->ma_phan_cong
                !== (int) $validated['ma_phan_cong_cu']
        ) {
            throw ValidationException::withMessages([
                'phan_cong' =>
                    'Nguồn lực vừa được thay đổi. Vui lòng kiểm tra lại.'
            ]);
        }

        return [
            $dieuPhoi,
            $taiKhoan,
            $yeuCau,
            $chuyen,
            $phanCong
        ];
    }


    // =========================================
    // 5. KHÓA VÀ KIỂM TRA NGUỒN LỰC
    // =========================================

    private function khoaNguonLuc(
        $phanCong,
        array $luaChon,
        bool $huy
    ): array {
        $ketQua = [];

        foreach (self::NGUON_LUC as $cot => $cauHinh) {

            [
                $bang,
                $cotTrangThai,
                $vaiTro,
                $nhan
            ] = $cauHinh;

            $maCu = (int) $phanCong->$cot;

            $maMoi = $huy
                ? $maCu
                : (int) $luaChon[$cot];

            // Khóa theo thứ tự mã tăng dần
            $danhSachMa = array_unique([
                $maCu,
                $maMoi
            ]);

            sort($danhSachMa, SORT_NUMERIC);

            $banGhi = [];
            $taiKhoan = [];

            foreach ($danhSachMa as $ma) {

                $banGhi[$ma] = DB::table($bang)
                    ->where($cot, $ma)
                    ->lockForUpdate()
                    ->first();

                if (!$banGhi[$ma]) {

                    throw ValidationException::withMessages([
                        $cot =>
                            $nhan . ' không tồn tại.'
                    ]);
                }

                $taiKhoan[$ma] = null;

                // Kiểm tra tài khoản đối với nhân sự
                if ($vaiTro !== null) {

                    $taiKhoan[$ma] = DB::table('TAI_KHOAN')
                        ->where(
                            'ma_tai_khoan',
                            $banGhi[$ma]->ma_tai_khoan
                        )
                        ->lockForUpdate()
                        ->first();
                }
            }

            $cu = $banGhi[$maCu];
            $moi = $banGhi[$maMoi];

            // Nguồn lực cũ phải đang được giữ
            if ($cu->$cotTrangThai !== 'DANG_THUC_HIEN') {

                throw ValidationException::withMessages([
                    $cot =>
                        'Trạng thái ' . $nhan
                        . ' hiện tại không nhất quán.'
                ]);
            }

            if (!$huy) {

                // Nguồn lực mới phải sẵn sàng
                if (
                    $maMoi !== $maCu
                    && $moi->$cotTrangThai !== 'SAN_SANG'
                ) {
                    throw ValidationException::withMessages([
                        $cot =>
                            $nhan . ' thay thế không còn khả dụng.'
                    ]);
                }

                // Kiểm tra kỹ thuật xe sẽ thực hiện chuyến
                if (
                    $cot === 'ma_xe'
                    && $moi->tinh_trang_ky_thuat
                        !== 'BINH_THUONG'
                ) {
                    throw ValidationException::withMessages([
                        $cot =>
                            'Xe được lựa chọn không đủ điều kiện kỹ thuật.'
                    ]);
                }

                // Kiểm tra nhân sự sẽ thực hiện chuyến
                if ($vaiTro !== null) {

                    $tk = $taiKhoan[$maMoi];

                    if (
                        !$tk
                        || $tk->vai_tro !== $vaiTro
                        || $tk->trang_thai_tai_khoan
                            !== 'HOAT_DONG'
                    ) {
                        throw ValidationException::withMessages([
                            $cot =>
                                'Tài khoản ' . $nhan
                                . ' không đủ điều kiện hoạt động.'
                        ]);
                    }
                }
            }

            $ketQua[$cot] = [
                'bang' => $bang,
                'cot_trang_thai' => $cotTrangThai,
                'vai_tro' => $vaiTro,
                'nhan' => $nhan,
                'cu' => $cu,
                'moi' => $moi,
                'tai_khoan_cu' => $taiKhoan[$maCu],
                'danh_sach_ma' => $danhSachMa,
            ];
        }

        // Kiểm tra nguồn lực không thuộc chuyến khác
        foreach ($ketQua as $cot => $item) {

            $trungPhanCong = DB::table('PHAN_CONG')
                ->whereIn(
                    $cot,
                    $item['danh_sach_ma']
                )
                ->where(
                    'trang_thai_phan_cong',
                    'DANG_HIEU_LUC'
                )
                ->where(
                    'ma_phan_cong',
                    '<>',
                    $phanCong->ma_phan_cong
                )
                ->lockForUpdate()
                ->first();

            if ($trungPhanCong) {

                throw ValidationException::withMessages([
                    $cot =>
                        $item['nhan']
                        . ' đang có phân công hiệu lực khác.'
                ]);
            }
        }

        return $ketQua;
    }
    // Hiển thị giao diện hoàn thành chuyến
    public function hoanThanhForm($id)
    {
        // 1. Kiểm tra nhân viên điều phối
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trực mới được hoàn thành chuyến.'
        );

        // 2. Lấy yêu cầu và chuyến cấp cứu
        $yeuCau = YeuCauCapCuu::findOrFail($id);

        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where('ma_yeu_cau', $id)
            ->first();

        abort_unless($chuyen, 404);

        // 3. Kiểm tra điều kiện hoàn thành
        if (
            $chuyen->trang_thai_chuyen !== 'DANG_VAN_CHUYEN'
            || $yeuCau->trang_thai_yeu_cau !== 'DANG_THUC_HIEN'
            || $chuyen->thoi_gian_bat_dau === null
            || $chuyen->thoi_gian_hoan_thanh !== null
        ) {
            return redirect()
                ->route('trang-thai-chuyen.index')
                ->withErrors([
                    'chuyen' =>
                        'Chuyến chưa đủ điều kiện hoàn thành.'
                ]);
        }

        // 4. Lấy phân công đang hiệu lực
        $danhSach = DB::table('PHAN_CONG')
            ->where('ma_chuyen', $chuyen->ma_chuyen)
            ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
            ->get();

        if ($danhSach->count() !== 1) {

            return redirect()
                ->route('trang-thai-chuyen.index')
                ->withErrors([
                    'phan_cong' =>
                        'Chuyến phải có đúng một phân công đang hiệu lực.'
                ]);
        }

        $phanCong = $danhSach->first();

        // 5. Lấy thông tin nguồn lực hiện tại
        $xe = DB::table('XE_CAP_CUU')
            ->where('ma_xe', $phanCong->ma_xe)
            ->first();

        $taiXe = DB::table('TAI_XE')
            ->where('ma_tai_xe', $phanCong->ma_tai_xe)
            ->first();

        $nhanVienYTe = DB::table('NHAN_VIEN_Y_TE')
            ->where('ma_nv_y_te', $phanCong->ma_nv_y_te)
            ->first();

        abort_unless(
            $xe && $taiXe && $nhanVienYTe,
            409,
            'Dữ liệu nguồn lực không đầy đủ.'
        );

        // 6. Kiểm tra tài khoản nhân sự
        $taiKhoanTaiXe = DB::table('TAI_KHOAN')
            ->where('ma_tai_khoan', $taiXe->ma_tai_khoan)
            ->first();

        $taiKhoanYTe = DB::table('TAI_KHOAN')
            ->where('ma_tai_khoan', $nhanVienYTe->ma_tai_khoan)
            ->first();

        $xeCoTheSanSang =
            $xe->tinh_trang_ky_thuat === 'BINH_THUONG';

        $taiXeCoTheSanSang =
            $taiKhoanTaiXe
            && $taiKhoanTaiXe->vai_tro === 'TAI_XE'
            && $taiKhoanTaiXe->trang_thai_tai_khoan === 'HOAT_DONG';

        $yTeCoTheSanSang =
            $taiKhoanYTe
            && $taiKhoanYTe->vai_tro === 'NHAN_VIEN_Y_TE'
            && $taiKhoanYTe->trang_thai_tai_khoan === 'HOAT_DONG';

        // 7. Trả dữ liệu về giao diện
        return view('trang_thai_chuyen.hoan_thanh', compact(
            'dieuPhoi',
            'yeuCau',
            'chuyen',
            'phanCong',
            'xe',
            'taiXe',
            'nhanVienYTe',
            'xeCoTheSanSang',
            'taiXeCoTheSanSang',
            'yTeCoTheSanSang'
        ));
    }

    // Xử lý hoàn thành chuyến và giải phóng nguồn lực
    public function hoanThanh(Request $request, $id)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'ma_phan_cong_cu' =>
                'required|integer|min:1',

            'trang_thai_hien_tai' =>
                'required|in:DANG_VAN_CHUYEN',

            'trang_thai_xe' =>
                'required|in:SAN_SANG,BAO_TRI',

            'trang_thai_tai_xe' =>
                'required|in:SAN_SANG,TAM_NGHI',

            'trang_thai_y_te' =>
                'required|in:SAN_SANG,TAM_NGHI',

            'ghi_chu' =>
                'nullable|string|max:2000',

            'xac_nhan_hoan_thanh' =>
                'accepted',

        ], [

            'trang_thai_xe.required' =>
                'Vui lòng xác định trạng thái xe sau chuyến.',

            'trang_thai_tai_xe.required' =>
                'Vui lòng xác định trạng thái tài xế.',

            'trang_thai_y_te.required' =>
                'Vui lòng xác định trạng thái nhân viên y tế.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 2000 ký tự.',

            'xac_nhan_hoan_thanh.accepted' =>
                'Vui lòng xác nhận nhiệm vụ và việc bàn giao đã hoàn tất.',

        ]);


        // 2. Bắt đầu Transaction
        $maChuyen = DB::transaction(
            function () use ($validated, $id) {

                // Khóa điều phối viên, yêu cầu,
                // chuyến và phân công đang hiệu lực
                [
                    $dieuPhoi,
                    $taiKhoan,
                    $yeuCau,
                    $chuyen,
                    $phanCong
                ] = $this->khoaChuyen(
                    $id,
                    $validated
                );


                // 3. Kiểm tra trạng thái chuyến
                if (
                    $chuyen->trang_thai_chuyen !== 'DANG_VAN_CHUYEN'
                    || $chuyen->thoi_gian_bat_dau === null
                    || $chuyen->thoi_gian_hoan_thanh !== null
                ) {
                    throw ValidationException::withMessages([
                        'chuyen' =>
                            'Chuyến không đủ điều kiện hoàn thành.'
                    ]);
                }

                if (
                    $phanCong->thoi_gian_xac_nhan_tai_xe === null
                    || $phanCong->thoi_gian_xac_nhan_y_te === null
                    || $phanCong->thoi_gian_tai_xe_bao_hoan_thanh === null
                ) {
                    throw ValidationException::withMessages([
                        'chuyen' =>
                            'Chưa đủ xác nhận hoặc tài xế chưa báo hoàn thành.'
                    ]);
                }
                // 4. Khóa nguồn lực của phân công hiện tại
                $boNguonLuc = $this->khoaNguonLuc(
                    $phanCong,
                    [],
                    true
                );

                $xe = $boNguonLuc['ma_xe']['cu'];

                $taiXe = $boNguonLuc['ma_tai_xe']['cu'];

                $nhanVienYTe =
                    $boNguonLuc['ma_nv_y_te']['cu'];

                $taiKhoanTaiXe =
                    $boNguonLuc['ma_tai_xe']['tai_khoan_cu'];

                $taiKhoanYTe =
                    $boNguonLuc['ma_nv_y_te']['tai_khoan_cu'];


                // 5. Xác định trạng thái sau chuyến
                $trangThaiXe = $validated['trang_thai_xe'];

                $trangThaiTaiXe =
                    $validated['trang_thai_tai_xe'];

                $trangThaiYTe =
                    $validated['trang_thai_y_te'];


                // 6. Kiểm tra xe có thể sẵn sàng không
                if (
                    $trangThaiXe === 'SAN_SANG'
                    && $xe->tinh_trang_ky_thuat !== 'BINH_THUONG'
                ) {
                    throw ValidationException::withMessages([
                        'trang_thai_xe' =>
                            'Xe chưa đủ điều kiện kỹ thuật để chuyển sang sẵn sàng. Vui lòng chọn bảo trì.'
                    ]);
                }


                // 7. Kiểm tra tài khoản tài xế
                if (
                    $trangThaiTaiXe === 'SAN_SANG'
                    && (
                        !$taiKhoanTaiXe
                        || $taiKhoanTaiXe->vai_tro !== 'TAI_XE'
                        || $taiKhoanTaiXe->trang_thai_tai_khoan !== 'HOAT_DONG'
                    )
                ) {
                    throw ValidationException::withMessages([
                        'trang_thai_tai_xe' =>
                            'Tài khoản tài xế không đủ điều kiện hoạt động. Vui lòng chọn tạm nghỉ.'
                    ]);
                }


                // 8. Kiểm tra tài khoản nhân viên y tế
                if (
                    $trangThaiYTe === 'SAN_SANG'
                    && (
                        !$taiKhoanYTe
                        || $taiKhoanYTe->vai_tro !== 'NHAN_VIEN_Y_TE'
                        || $taiKhoanYTe->trang_thai_tai_khoan !== 'HOAT_DONG'
                    )
                ) {
                    throw ValidationException::withMessages([
                        'trang_thai_y_te' =>
                            'Tài khoản nhân viên y tế không đủ điều kiện hoạt động. Vui lòng chọn tạm nghỉ.'
                    ]);
                }


                // 9. Ghi nhận thời gian hoàn thành
                $thoiGian = now('Asia/Ho_Chi_Minh')
                    ->format('Y-m-d H:i:s');

                if ($thoiGian < $chuyen->thoi_gian_bat_dau) {

                    throw ValidationException::withMessages([
                        'thoi_gian' =>
                            'Thời gian hoàn thành không được nhỏ hơn thời gian bắt đầu.'
                    ]);
                }

                // Kiểm tra thời gian tài xế báo hoàn thành
                if (
                    $phanCong->thoi_gian_tai_xe_bao_hoan_thanh
                        < $chuyen->thoi_gian_bat_dau

                    || $thoiGian
                        < $phanCong->thoi_gian_tai_xe_bao_hoan_thanh
                ) {

                    throw ValidationException::withMessages([
                        'thoi_gian' =>
                            'Thời gian báo hoàn thành và xác nhận chuyến '
                            . 'không hợp lệ.'
                    ]);
                }
                $ghiChu = $validated['ghi_chu'] ?? null;


                // 10. Hoàn thành lượt phân công hiện tại
                DB::table('PHAN_CONG')
                    ->where(
                        'ma_phan_cong',
                        $phanCong->ma_phan_cong
                    )
                    ->update([
                        'trang_thai_phan_cong' =>
                            'HOAN_THANH'
                    ]);


                // 11. Hoàn thành chuyến cấp cứu
                DB::table('CHUYEN_CAP_CUU')
                    ->where(
                        'ma_chuyen',
                        $chuyen->ma_chuyen
                    )
                    ->update([

                        'trang_thai_chuyen' =>
                            'HOAN_THANH',

                        'thoi_gian_hoan_thanh' =>
                            $thoiGian,

                    ]);


                // 12. Hoàn thành yêu cầu cấp cứu
                $yeuCau->update([
                    'trang_thai_yeu_cau' =>
                        'HOAN_THANH'
                ]);


                // 13. Giải phóng xe cấp cứu
                DB::table('XE_CAP_CUU')
                    ->where('ma_xe', $xe->ma_xe)
                    ->update([
                        'trang_thai_xe' =>
                            $trangThaiXe
                    ]);


                // 14. Giải phóng tài xế
                DB::table('TAI_XE')
                    ->where('ma_tai_xe', $taiXe->ma_tai_xe)
                    ->update([
                        'trang_thai_lam_viec' =>
                            $trangThaiTaiXe
                    ]);


                // 15. Giải phóng nhân viên y tế
                DB::table('NHAN_VIEN_Y_TE')
                    ->where(
                        'ma_nv_y_te',
                        $nhanVienYTe->ma_nv_y_te
                    )
                    ->update([
                        'trang_thai_lam_viec' =>
                            $trangThaiYTe
                    ]);


                // 16. Tạo nội dung lịch sử điều phối
                $tenTrangThai = [
                    'SAN_SANG' => 'Sẵn sàng',
                    'BAO_TRI' => 'Bảo trì',
                    'TAM_NGHI' => 'Tạm nghỉ',
                ];

                $noiDung =
                    "Hoàn thành chuyến cấp cứu #"
                    . $chuyen->ma_chuyen . "\n"
                    . "Yêu cầu: #" . $yeuCau->ma_yeu_cau . "\n"
                    . "Xe: " . $xe->bien_so_xe
                    . " - " . $tenTrangThai[$trangThaiXe] . "\n"
                    . "Tài xế: " . $taiXe->ho_ten
                    . " - " . $tenTrangThai[$trangThaiTaiXe] . "\n"
                    . "Nhân viên y tế: " . $nhanVienYTe->ho_ten
                    . " - " . $tenTrangThai[$trangThaiYTe] . "\n"
                    . "Người xác nhận: " . $dieuPhoi->ho_ten;

                // Bổ sung thời gian tài xế báo hoàn thành
                $noiDung .= "\nThời gian tài xế báo hoàn thành: "
                    . $phanCong->thoi_gian_tai_xe_bao_hoan_thanh;

                $noiDung .= "\nThời gian điều phối viên xác nhận: "
                    . $thoiGian;                 
                if ($ghiChu) {
                    $noiDung .= "\nGhi chú: " . $ghiChu;
                }


                // 17. Lưu lịch sử trạng thái
                DB::table('LICH_SU_TRANG_THAI')
                    ->insert([

                        'ma_chuyen' =>
                            $chuyen->ma_chuyen,

                        'ma_tai_khoan' =>
                            $taiKhoan->ma_tai_khoan,

                        'trang_thai_cu' =>
                            'DANG_VAN_CHUYEN',

                        'trang_thai_moi' =>
                            'HOAN_THANH',

                        'thoi_gian_cap_nhat' =>
                            $thoiGian,

                        'noi_dung_ghi_chu' =>
                            $noiDung,

                    ]);


                // 18. Lưu lịch sử điều phối
                DB::table('LICH_SU_DIEU_PHOI')
                    ->insert([

                        'ma_chuyen' =>
                            $chuyen->ma_chuyen,

                        'ma_phan_cong' =>
                            $phanCong->ma_phan_cong,

                        'ma_nv_dieu_phoi' =>
                            $dieuPhoi->ma_nv_dieu_phoi,

                        'thoi_gian_dieu_phoi' =>
                            $thoiGian,

                        'noi_dung_dieu_phoi' =>
                            $noiDung,

                        'ghi_chu' =>
                            $ghiChu,

                    ]);
                // Thông báo kết thúc nhiệm vụ cho nhân sự
                ThongBaoCapCuuService::guiNhanSu(

                    $phanCong,

                    'HOAN_THANH_CHUYEN',

                    'Chuyến cấp cứu đã hoàn thành',

                    'Nhân viên điều phối đã xác nhận hoàn thành chuyến cấp cứu #'
                        . $chuyen->ma_chuyen
                        . '. Nguồn lực đã được hoàn trả và cập nhật trạng thái.'

                );
                return $chuyen->ma_chuyen;

            },
            3
        );


        // 19. Thông báo thành công
        return redirect()
            ->route('yeu-cau-cap-cuu.show', $id)
            ->with(
                'success',
                'Hoàn thành chuyến cấp cứu #'
                . $maChuyen
                . ' thành công! Đã cập nhật trạng thái nguồn lực.'
            );
    }

}