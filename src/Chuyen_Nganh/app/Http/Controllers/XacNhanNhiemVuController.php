<?php

namespace App\Http\Controllers;

use App\Services\ThongBaoCapCuuService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class XacNhanNhiemVuController extends Controller
{
    // =========================================
    // 1. TÀI XẾ XÁC NHẬN THAM GIA
    // =========================================
    // Tài xế cập nhật tiến trình chuyến cấp cứu
    public function capNhatTaiXe(Request $request, $id)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'thao_tac' =>
                'required|in:DEN_NOI,VAN_CHUYEN,BAO_HOAN_THANH',

            'trang_thai_hien_tai' =>
                'required|in:DANG_DI_CHUYEN,DA_DEN_NOI,DANG_VAN_CHUYEN',

        ]);

        // 2. Xử lý trong Transaction
        $thongBao = DB::transaction(function () use (
            $validated,
            $id
        ) {

            // Khóa và kiểm tra nhiệm vụ của tài xế
            [
                $yeuCau,
                $chuyen,
                $phanCong,
                $hoSo
            ] = $this->khoaNhiemVu(
                $id,
                'TAI_XE',
                'ma_tai_xe'
            );

            // 3. Kiểm tra xác nhận tham gia
            if (
                $phanCong->thoi_gian_xac_nhan_tai_xe === null
                || $phanCong->thoi_gian_xac_nhan_y_te === null
            ) {

                throw ValidationException::withMessages([
                    'chuyen' =>
                        'Tài xế và nhân viên y tế phải xác nhận tham gia.'
                ]);
            }

            // 4. Kiểm tra chuyến đã bắt đầu
            if (
                $chuyen->thoi_gian_bat_dau === null
                || $chuyen->thoi_gian_hoan_thanh !== null
                || $yeuCau->trang_thai_yeu_cau !== 'DANG_THUC_HIEN'
            ) {

                throw ValidationException::withMessages([
                    'chuyen' =>
                        'Chuyến chưa bắt đầu hoặc không còn hiệu lực.'
                ]);
            }

            // 5. Kiểm tra trạng thái từ biểu mẫu
            if (
                $chuyen->trang_thai_chuyen
                !== $validated['trang_thai_hien_tai']
            ) {

                throw ValidationException::withMessages([
                    'chuyen' =>
                        'Trạng thái chuyến đã thay đổi. Vui lòng tải lại trang.'
                ]);
            }

            // 6. Kiểm tra tình trạng hoàn thành
            if (
                $phanCong->thoi_gian_tai_xe_bao_hoan_thanh !== null
            ) {

                throw ValidationException::withMessages([
                    'chuyen' =>
                        'Bạn đã báo hoàn thành nhiệm vụ trước đó.'
                ]);
            }

            $trangThaiCu = $chuyen->trang_thai_chuyen;

            $thaoTac = $validated['thao_tac'];

            $thoiGian = now('Asia/Ho_Chi_Minh')
                ->format('Y-m-d H:i:s');

            // 7. Quy tắc chuyển trạng thái
            $quyTac = [

                'DEN_NOI' => [
                    'cu' => 'DANG_DI_CHUYEN',
                    'moi' => 'DA_DEN_NOI',
                    'tieu_de' => 'Xe cấp cứu đã đến điểm đón',
                    'noi_dung' =>
                        'Tài xế đã xác nhận đến địa điểm đón.'
                ],

                'VAN_CHUYEN' => [
                    'cu' => 'DA_DEN_NOI',
                    'moi' => 'DANG_VAN_CHUYEN',
                    'tieu_de' => 'Xe cấp cứu bắt đầu vận chuyển',
                    'noi_dung' =>
                        'Tài xế đã xác nhận bắt đầu vận chuyển.'
                ],

                'BAO_HOAN_THANH' => [
                    'cu' => 'DANG_VAN_CHUYEN',
                    'moi' => null,
                    'tieu_de' => 'Tài xế báo hoàn thành nhiệm vụ',
                    'noi_dung' =>
                        'Tài xế đã hoàn thành nhiệm vụ và trở về đơn vị.'
                ],

            ];

            $quyTacHienTai = $quyTac[$thaoTac];

            // Không cho phép bỏ qua các giai đoạn
            if ($trangThaiCu !== $quyTacHienTai['cu']) {

                throw ValidationException::withMessages([
                    'chuyen' =>
                        'Thao tác không phù hợp với trạng thái hiện tại.'
                ]);
            }

            // 8. Trường hợp tài xế báo hoàn thành
            if ($thaoTac === 'BAO_HOAN_THANH') {

                DB::table('PHAN_CONG')
                    ->where(
                        'ma_phan_cong',
                        $phanCong->ma_phan_cong
                    )
                    ->update([

                        'thoi_gian_tai_xe_bao_hoan_thanh'
                            => $thoiGian,

                    ]);

                // Thông báo cho nhân viên điều phối
                ThongBaoCapCuuService::guiDieuPhoi(

                    $phanCong,

                    'TAI_XE_BAO_HOAN_THANH',

                    'Tài xế đã báo hoàn thành nhiệm vụ',

                    'Chuyến cấp cứu #'
                        . $chuyen->ma_chuyen
                        . ' đã được tài xế báo hoàn thành và trở về. '
                        . 'Vui lòng kiểm tra và xác nhận hoàn trả nguồn lực.'

                );

                return 'Đã báo hoàn thành nhiệm vụ. '
                    . 'Đang chờ nhân viên điều phối xác nhận.';
            }

            // 9. Cập nhật trạng thái chuyến
            $trangThaiMoi = $quyTacHienTai['moi'];

            DB::table('CHUYEN_CAP_CUU')
                ->where('ma_chuyen', $chuyen->ma_chuyen)
                ->update([

                    'trang_thai_chuyen' => $trangThaiMoi,

                ]);

            // 10. Lưu lịch sử trạng thái
            DB::table('LICH_SU_TRANG_THAI')->insert([

                'ma_chuyen' =>
                    $chuyen->ma_chuyen,

                'ma_tai_khoan' =>
                    Auth::id(),

                'trang_thai_cu' =>
                    $trangThaiCu,

                'trang_thai_moi' =>
                    $trangThaiMoi,

                'thoi_gian_cap_nhat' =>
                    $thoiGian,

                'noi_dung_ghi_chu' =>
                    $quyTacHienTai['noi_dung'],

            ]);

            // 11. Thông báo cho điều phối viên
            ThongBaoCapCuuService::guiDieuPhoi(

                $phanCong,

                $thaoTac,

                $quyTacHienTai['tieu_de'],

                'Chuyến cấp cứu #'
                    . $chuyen->ma_chuyen
                    . ': '
                    . $quyTacHienTai['noi_dung']

            );

            return $quyTacHienTai['noi_dung'];

        }, 3);

        // 12. Quay lại lịch phân công
        return redirect()
            ->route('tai-xe-ca-nhan.lich-phan-cong')
            ->with('success', $thongBao);
    }    
    public function xacNhanTaiXe($id)
    {
        $this->xacNhan(
            $id,
            'TAI_XE',
            'ma_tai_xe',
            'thoi_gian_xac_nhan_tai_xe',
            'Tài xế'
        );

        return redirect()
            ->route('tai-xe-ca-nhan.lich-phan-cong')
            ->with(
                'success',
                'Bạn đã xác nhận tham gia nhiệm vụ cấp cứu.'
            );
    }


    // =========================================
    // 2. NHÂN VIÊN Y TẾ XÁC NHẬN THAM GIA
    // =========================================

    public function xacNhanYTe($id)
    {
        $this->xacNhan(
            $id,
            'NHAN_VIEN_Y_TE',
            'ma_nv_y_te',
            'thoi_gian_xac_nhan_y_te',
            'Nhân viên y tế'
        );

        return redirect()
            ->route('nhan-vien-y-te-ca-nhan.lich-phan-cong')
            ->with(
                'success',
                'Bạn đã xác nhận tham gia nhiệm vụ cấp cứu.'
            );
    }


    // =========================================
    // 3. KIỂM TRA VÀ KHÓA NHIỆM VỤ
    // =========================================

    private function khoaNhiemVu(
        $id,
        string $vaiTro,
        string $cotMa
    ): array
    {
        // Xác định chuyến liên quan
        $thamChieu = DB::table('PHAN_CONG as pc')

            ->join(
                'CHUYEN_CAP_CUU as cc',
                'pc.ma_chuyen',
                '=',
                'cc.ma_chuyen'
            )

            ->where('pc.ma_phan_cong', $id)

            ->select(
                'cc.ma_yeu_cau',
                'cc.ma_chuyen'
            )

            ->first();

        abort_unless($thamChieu, 404);


        // Khóa yêu cầu cấp cứu
        $yeuCau = DB::table('YEU_CAU_CAP_CUU')
            ->where(
                'ma_yeu_cau',
                $thamChieu->ma_yeu_cau
            )
            ->lockForUpdate()
            ->first();


        // Khóa chuyến cấp cứu
        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where(
                'ma_chuyen',
                $thamChieu->ma_chuyen
            )
            ->lockForUpdate()
            ->first();


        if (
            !$yeuCau
            || !$chuyen
            || !in_array(
                $chuyen->trang_thai_chuyen,
                [
                    'DA_PHAN_CONG',
                    'DANG_DI_CHUYEN',
                    'DA_DEN_NOI',
                    'DANG_VAN_CHUYEN'
                ],
                true
            )
            || $chuyen->thoi_gian_hoan_thanh !== null
        ) {

            throw ValidationException::withMessages([

                'chuyen' =>
                    'Chuyến cấp cứu không còn hoạt động.'

            ]);

        }


        // Kiểm tra phân công đang hiệu lực
        $danhSachPhanCong = DB::table('PHAN_CONG')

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

        $phanCong = $danhSachPhanCong->first();


        if (
            $danhSachPhanCong->count() !== 1
            || (int) $phanCong->ma_phan_cong
                !== (int) $id
        ) {

            throw ValidationException::withMessages([

                'phan_cong' =>
                    'Lượt phân công đã hết hiệu lực hoặc bị thay thế.'

            ]);

        }


        // Kiểm tra hồ sơ của người được phân công
        $hoSo = DB::table($vaiTro)

            ->where(
                $cotMa,
                $phanCong->$cotMa
            )

            ->lockForUpdate()

            ->first();


        // Kiểm tra tài khoản đang đăng nhập
        $taiKhoan = DB::table('TAI_KHOAN')

            ->where(
                'ma_tai_khoan',
                Auth::id()
            )

            ->lockForUpdate()

            ->first();


        abort_unless(

            $hoSo
            && $taiKhoan
            && (int) $hoSo->ma_tai_khoan
                === (int) Auth::id()

            && $taiKhoan->vai_tro === $vaiTro

            && $taiKhoan->trang_thai_tai_khoan
                === 'HOAT_DONG',

            403,

            'Bạn không có quyền xác nhận nhiệm vụ này.'

        );


        // Kiểm tra trạng thái nhiệm vụ
        $trangThaiYeuCauMongMuon =
            $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                ? 'DA_PHAN_CONG'
                : 'DANG_THUC_HIEN';


        if (
            $hoSo->trang_thai_lam_viec
                !== 'DANG_THUC_HIEN'

            || $phanCong->thoi_gian_tai_xe_bao_hoan_thanh
                !== null

            || $yeuCau->trang_thai_yeu_cau
                !== $trangThaiYeuCauMongMuon
        ) {

            throw ValidationException::withMessages([

                'chuyen' =>
                    'Nhiệm vụ không còn đủ điều kiện xác nhận.'

            ]);

        }


        return [
            $yeuCau,
            $chuyen,
            $phanCong,
            $hoSo
        ];
    }


    // =========================================
    // 4. XỬ LÝ XÁC NHẬN THAM GIA
    // =========================================

    private function xacNhan(
        $id,
        string $vaiTro,
        string $cotMa,
        string $cotThoiGian,
        string $tenVaiTro
    ): void
    {
        DB::transaction(function () use (
            $id,
            $vaiTro,
            $cotMa,
            $cotThoiGian,
            $tenVaiTro
        ) {

            // Kiểm tra và khóa nhiệm vụ
            [
                $yeuCau,
                $chuyen,
                $phanCong,
                $hoSo
            ] = $this->khoaNhiemVu(
                $id,
                $vaiTro,
                $cotMa
            );


            // Không xác nhận trùng lặp
            if ($phanCong->$cotThoiGian !== null) {

                return;

            }


            // Ghi nhận thời gian xác nhận
            $thoiGian = now('Asia/Ho_Chi_Minh')
                ->format('Y-m-d H:i:s');


            DB::table('PHAN_CONG')

                ->where('ma_phan_cong', $id)

                ->update([

                    $cotThoiGian => $thoiGian,

                ]);


            // Cập nhật dữ liệu trong bộ nhớ
            $phanCong->$cotThoiGian = $thoiGian;


            // Gửi thông báo cho điều phối viên
            ThongBaoCapCuuService::guiDieuPhoi(

                $phanCong,

                'XAC_NHAN_THAM_GIA',

                'Nhân sự đã xác nhận nhiệm vụ',

                "{$tenVaiTro} {$hoSo->ho_ten} "
                . "đã xác nhận tham gia chuyến cấp cứu "
                . "#{$chuyen->ma_chuyen}."

            );


            // Kiểm tra cả hai đã xác nhận hay chưa
            if (

                $phanCong->thoi_gian_xac_nhan_tai_xe
                    !== null

                && $phanCong->thoi_gian_xac_nhan_y_te
                    !== null

            ) {

                $noiDung =
                    $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'

                    ? "Chuyến #{$chuyen->ma_chuyen} đã đủ "
                      . "2/2 xác nhận tham gia. "

                      . "Điều phối viên có thể kiểm tra "
                      . "và bắt đầu chuyến cấp cứu."

                    : "Các nhân sự hiện tại của chuyến "
                      . "#{$chuyen->ma_chuyen} đã xác nhận tham gia.";


                ThongBaoCapCuuService::guiDieuPhoi(

                    $phanCong,

                    'DU_XAC_NHAN',

                    'Đã đủ xác nhận tham gia',

                    $noiDung

                );

            }

        }, 3);
    }
}