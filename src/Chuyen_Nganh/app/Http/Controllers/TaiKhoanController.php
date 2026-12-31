<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\TaiKhoan;
use App\Models\TaiXe;
use App\Models\NhanVienYTe;
use App\Models\NhanVienDieuPhoi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;


class TaiKhoanController extends Controller
{
    public function index(Request $request)
    {
        // Kiểm tra dữ liệu tìm kiếm và lọc
        $validator = Validator::make($request->query(), [
            'tim_kiem' => 'nullable|string|max:100',
            'vai_tro' => 'nullable|in:QUAN_TRI_VIEN,NHAN_VIEN_DIEU_PHOI,TAI_XE,NHAN_VIEN_Y_TE',
            'trang_thai' => 'nullable|in:HOAT_DONG,BI_KHOA',
            'per_page' => 'nullable|in:10,20,30,50,all',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('tai-khoan.index')
                ->withErrors($validator);
        }

        // Lấy danh sách tài khoản và hồ sơ liên kết
        $query = DB::table('TAI_KHOAN as tk')

            ->leftJoin('TAI_XE as tx', function ($join) {
                $join->on(
                    'tk.ma_tai_khoan',
                    '=',
                    'tx.ma_tai_khoan'
                )->where('tk.vai_tro', 'TAI_XE');
            })

            ->leftJoin('NHAN_VIEN_Y_TE as yt', function ($join) {
                $join->on(
                    'tk.ma_tai_khoan',
                    '=',
                    'yt.ma_tai_khoan'
                )->where('tk.vai_tro', 'NHAN_VIEN_Y_TE');
            })

            ->leftJoin('NHAN_VIEN_DIEU_PHOI as dp', function ($join) {
                $join->on(
                    'tk.ma_tai_khoan',
                    '=',
                    'dp.ma_tai_khoan'
                )->where('tk.vai_tro', 'NHAN_VIEN_DIEU_PHOI');
            })

            ->select(
                'tk.ma_tai_khoan',
                'tk.ten_dang_nhap',
                'tk.email',
                'tk.vai_tro',
                'tk.trang_thai_tai_khoan',
                'tk.ngay_tao'
            )

            ->selectRaw(
                'COALESCE(tx.ho_ten, yt.ho_ten, dp.ho_ten) as ho_ten'
            );

        // Tìm kiếm tài khoản
        if ($request->filled('tim_kiem')) {

            $tuKhoa = $request->tim_kiem;

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'tk.ten_dang_nhap',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'tk.email',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'tx.ho_ten',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yt.ho_ten',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'dp.ho_ten',
                    'like',
                    '%' . $tuKhoa . '%'
                );

            });

        }

        // Lọc theo vai trò
        if ($request->filled('vai_tro')) {

            $query->where(
                'tk.vai_tro',
                $request->vai_tro
            );

        }

        // Lọc theo trạng thái tài khoản
        if ($request->filled('trang_thai')) {

            $query->where(
                'tk.trang_thai_tai_khoan',
                $request->trang_thai
            );

        }

        // Danh sách tài khoản
        // Số lượng tài khoản hiển thị trên mỗi trang
        $perPage = $validator->validated()['per_page'] ?? '10';

        // Xử lý tùy chọn xem tất cả
        if ($perPage === 'all') {

            $soLuongHienThi = max(1, (clone $query)->count());

        } else {

            $soLuongHienThi = (int) $perPage;

        }

        // Danh sách tài khoản
        $danhSachTaiKhoan = $query
            ->orderByDesc('tk.ma_tai_khoan')
            ->paginate(
                $soLuongHienThi,
                ['*'],
                'page',
                $perPage === 'all' ? 1 : null
            )
            ->withQueryString();

        // Tổng số tài khoản
        $tongTaiKhoan = TaiKhoan::count();

        // Tài khoản đang hoạt động
        $taiKhoanHoatDong = TaiKhoan::where(
            'trang_thai_tai_khoan',
            'HOAT_DONG'
        )->count();

        // Tài khoản bị khóa
        $taiKhoanBiKhoa = TaiKhoan::where(
            'trang_thai_tai_khoan',
            'BI_KHOA'
        )->count();

        // Số lượng quản trị viên
        $tongQuanTriVien = TaiKhoan::where(
            'vai_tro',
            'QUAN_TRI_VIEN'
        )->count();

        return view('tai_khoan.index', compact(
            'danhSachTaiKhoan',
            'tongTaiKhoan',
            'taiKhoanHoatDong',
            'taiKhoanBiKhoa',
            'tongQuanTriVien',
            'perPage'
        ));
    }
    // Xem chi tiết tài khoản
    public function show($id)
    {
        // Lấy thông tin tài khoản, không truy xuất mật khẩu
        $taiKhoan = TaiKhoan::select(
            'ma_tai_khoan',
            'ten_dang_nhap',
            'email',
            'vai_tro',
            'trang_thai_tai_khoan',
            'ngay_tao'
        )->findOrFail($id);

        // Khởi tạo thông tin hồ sơ liên kết
        $hoSo = null;
        $maNhanVien = null;
        $routeHoSo = null;
        $tenLoaiHoSo = null;

        // Xác định hồ sơ theo vai trò
        switch ($taiKhoan->vai_tro) {

            // Tài khoản tài xế
            case 'TAI_XE':

                $hoSo = TaiXe::where(
                    'ma_tai_khoan', $id
                )->first();

                $maNhanVien = $hoSo?->ma_tai_xe;

                $routeHoSo = 'tai-xe.show';

                $tenLoaiHoSo = 'Hồ sơ tài xế';

                break;

            // Tài khoản nhân viên y tế
            case 'NHAN_VIEN_Y_TE':

                $hoSo = NhanVienYTe::where(
                    'ma_tai_khoan', $id
                )->first();

                $maNhanVien = $hoSo?->ma_nv_y_te;

                $routeHoSo = 'nhan-vien-y-te.show';

                $tenLoaiHoSo = 'Hồ sơ nhân viên y tế';

                break;

            // Tài khoản nhân viên điều phối
            case 'NHAN_VIEN_DIEU_PHOI':

                $hoSo = NhanVienDieuPhoi::where(
                    'ma_tai_khoan', $id
                )->first();

                $maNhanVien = $hoSo?->ma_nv_dieu_phoi;

                $routeHoSo = 'nhan-vien-dieu-phoi.show';

                $tenLoaiHoSo = 'Hồ sơ nhân viên điều phối';

                break;

        }

        // Danh sách quyền truy cập theo vai trò
        $danhSachQuyen = [

            'QUAN_TRI_VIEN' => [
                'Xem tổng quan hệ thống',
                'Quản lý xe cấp cứu',
                'Quản lý tài xế',
                'Quản lý nhân viên y tế',
                'Quản lý nhân viên điều phối',
                'Quản lý tài khoản',
                'Xem lịch sử điều phối toàn hệ thống',
                'Xem thống kê và báo cáo'
            ],

            'NHAN_VIEN_DIEU_PHOI' => [
                'Xem tổng quan công việc',
                'Tiếp nhận yêu cầu cấp cứu',
                'Phân công chuyến cấp cứu',
                'Cập nhật trạng thái chuyến',
                'Tìm kiếm xe cấp cứu',
                'Xem lịch sử điều phối'
            ],

            'TAI_XE' => [
                'Xem tổng quan công việc',
                'Xem lịch phân công',
                'Cập nhật trạng thái cá nhân',
                'Báo tình trạng xe',
                'Xem lịch sử chuyến của mình'
            ],

            'NHAN_VIEN_Y_TE' => [
                'Xem tổng quan công việc',
                'Xem lịch phân công',
                'Cập nhật trạng thái cá nhân',
                'Xem lịch sử chuyến của mình'
            ],

        ];

        $quyenTruyCap = $danhSachQuyen[
            $taiKhoan->vai_tro
        ] ?? [];

        return view('tai_khoan.show', compact(
            'taiKhoan',
            'hoSo',
            'maNhanVien',
            'routeHoSo',
            'tenLoaiHoSo',
            'quyenTruyCap'
        ));
    }

    // Hiển thị giao diện chỉnh sửa tài khoản
    public function edit($id)
    {
        $taiKhoan = TaiKhoan::select(
            'ma_tai_khoan',
            'ten_dang_nhap',
            'email',
            'vai_tro',
            'trang_thai_tai_khoan',
            'ngay_tao'
        )->findOrFail($id);

        return view(
            'tai_khoan.edit',
            compact('taiKhoan')
        );
    }


    // Cập nhật thông tin tài khoản
    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {

            // Lấy và khóa bản ghi tài khoản
            $taiKhoan = TaiKhoan::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra dữ liệu đầu vào
            $validated = $request->validate([

                'email' => [
                    'present',
                    'nullable',
                    'email',
                    'max:100',

                    Rule::unique('TAI_KHOAN', 'email')
                        ->ignore(
                            $taiKhoan->ma_tai_khoan,
                            'ma_tai_khoan'
                        )
                ],

            ], [

                'email.present' =>
                    'Thiếu thông tin email.',

                'email.email' =>
                    'Email không đúng định dạng.',

                'email.max' =>
                    'Email không được vượt quá 100 ký tự.',

                'email.unique' =>
                    'Email đã được sử dụng bởi tài khoản khác.',

            ]);

            // Chỉ cho phép cập nhật email
            $taiKhoan->update([
                'email' => $validated['email']
            ]);

        });

        return redirect()
            ->route('tai-khoan.index')
            ->with(
                'success',
                'Cập nhật thông tin tài khoản thành công!'
            );
    }
    // Khóa tài khoản
    public function khoaTaiKhoan($id)
    {
        $this->capNhatTrangThaiTaiKhoan($id, true);

        return redirect()
            ->route('tai-khoan.index')
            ->with('success', 'Khóa tài khoản thành công!');
    }


    // Mở khóa tài khoản
    public function moKhoaTaiKhoan($id)
    {
        $this->capNhatTrangThaiTaiKhoan($id, false);

        return redirect()
            ->route('tai-khoan.index')
            ->with('success', 'Mở khóa tài khoản thành công!');
    }


    // Xử lý chung việc khóa và mở khóa
    private function capNhatTrangThaiTaiKhoan($id, bool $khoa): void
    {
        // Lấy thông tin vai trò của tài khoản
        $thongTin = TaiKhoan::select(
            'ma_tai_khoan',
            'vai_tro'
        )->findOrFail($id);

        // Bảo vệ tài khoản quản trị viên
        if (
            $thongTin->vai_tro === 'QUAN_TRI_VIEN'
            || (int) $id === (int) Auth::id()
        ) {
            throw ValidationException::withMessages([
                'tai_khoan' =>
                    'Không được phép khóa hoặc mở khóa tài khoản quản trị viên.'
            ]);
        }

        DB::transaction(function () use ($id, $khoa, $thongTin) {

            // Tìm và khóa hồ sơ nhân viên tương ứng
            $hoSo = match ($thongTin->vai_tro) {

                'TAI_XE' => TaiXe::where(
                    'ma_tai_khoan', $id
                )->lockForUpdate()->first(),

                'NHAN_VIEN_Y_TE' => NhanVienYTe::where(
                    'ma_tai_khoan', $id
                )->lockForUpdate()->first(),

                'NHAN_VIEN_DIEU_PHOI' => NhanVienDieuPhoi::where(
                    'ma_tai_khoan', $id
                )->lockForUpdate()->first(),

                default => null,

            };

            // Lấy và khóa bản ghi tài khoản
            $taiKhoan = TaiKhoan::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra lại vai trò
            if (
                $taiKhoan->vai_tro === 'QUAN_TRI_VIEN'
                || (int) $taiKhoan->ma_tai_khoan === (int) Auth::id()
                || $taiKhoan->vai_tro !== $thongTin->vai_tro
            ) {
                throw ValidationException::withMessages([
                    'tai_khoan' =>
                        'Không được phép thay đổi trạng thái tài khoản này.'
                ]);
            }

            // Kiểm tra hồ sơ liên kết
            if (!$hoSo) {
                throw ValidationException::withMessages([
                    'tai_khoan' =>
                        'Không tìm thấy hồ sơ nhân viên liên kết hợp lệ.'
                ]);
            }

            $trangThaiLamViec = $hoSo->trang_thai_lam_viec;

            // =====================================
            // XỬ LÝ KHÓA TÀI KHOẢN
            // =====================================

            if ($khoa) {

                // Kiểm tra tài khoản đã bị khóa chưa
                if (
                    $taiKhoan->trang_thai_tai_khoan
                        === 'BI_KHOA'
                ) {
                    throw ValidationException::withMessages([
                        'tai_khoan' =>
                            'Tài khoản này đã bị khóa.'
                    ]);
                }

                // Kiểm tra công việc chưa kết thúc
                if ($this->nhanVienConCongViec(
                    $taiKhoan->vai_tro,
                    $hoSo
                )) {
                    throw ValidationException::withMessages([
                        'tai_khoan' =>
                            'Nhân viên còn công việc cấp cứu chưa kết thúc. Không thể khóa tài khoản.'
                    ]);
                }

                // Đồng bộ trạng thái làm việc
                if (
                    $trangThaiLamViec
                        !== 'NGUNG_HOAT_DONG'
                ) {

                    // Nhân viên điều phối
                    if (
                        $taiKhoan->vai_tro
                            === 'NHAN_VIEN_DIEU_PHOI'
                    ) {

                        if ($trangThaiLamViec === 'DANG_TRUC') {

                            $hoSo->update([
                                'trang_thai_lam_viec' => 'NGOAI_CA'
                            ]);

                        }

                    } else {

                        // Tài xế và nhân viên y tế
                        $hoSo->update([
                            'trang_thai_lam_viec' => 'TAM_NGHI'
                        ]);

                    }

                }

                // Khóa tài khoản đăng nhập
                $taiKhoan->update([
                    'trang_thai_tai_khoan' => 'BI_KHOA'
                ]);

            }


            // =====================================
            // XỬ LÝ MỞ KHÓA TÀI KHOẢN
            // =====================================

            else {

                // Kiểm tra trạng thái tài khoản
                if (
                    $taiKhoan->trang_thai_tai_khoan
                        !== 'BI_KHOA'
                ) {
                    throw ValidationException::withMessages([
                        'tai_khoan' =>
                            'Tài khoản này đang hoạt động.'
                    ]);
                }

                // Không mở khóa nhân viên đã ngừng hoạt động
                if (
                    $trangThaiLamViec
                        === 'NGUNG_HOAT_DONG'
                ) {
                    throw ValidationException::withMessages([
                        'tai_khoan' =>
                            'Nhân viên đã ngừng hoạt động. Vui lòng kích hoạt lại tại chức năng quản lý nhân viên tương ứng.'
                    ]);
                }

                // Kiểm tra và chuẩn hóa trạng thái làm việc
                if (
                    $taiKhoan->vai_tro
                        === 'NHAN_VIEN_DIEU_PHOI'
                ) {

                    if ($trangThaiLamViec === 'DANG_TRUC') {

                        $hoSo->update([
                            'trang_thai_lam_viec' => 'NGOAI_CA'
                        ]);

                    }

                } else {

                    // Kiểm tra dữ liệu phân công
                    $conCongViec = $this->nhanVienConCongViec(
                        $taiKhoan->vai_tro,
                        $hoSo
                    );

                    if (
                        $conCongViec
                        && $trangThaiLamViec !== 'DANG_THUC_HIEN'
                    ) {
                        throw ValidationException::withMessages([
                            'tai_khoan' =>
                                'Trạng thái nhân viên và dữ liệu phân công không nhất quán. Cần kiểm tra trước khi mở khóa.'
                        ]);
                    }

                    // Không tự động đưa nhân viên vào trạng thái sẵn sàng
                    if ($trangThaiLamViec === 'SAN_SANG') {

                        $hoSo->update([
                            'trang_thai_lam_viec' => 'TAM_NGHI'
                        ]);

                    }

                }

                // Mở khóa tài khoản
                $taiKhoan->update([
                    'trang_thai_tai_khoan' => 'HOAT_DONG'
                ]);

            }

        });
    }


    // Kiểm tra nhân viên còn công việc chưa kết thúc
    private function nhanVienConCongViec($vaiTro, $hoSo): bool
    {
        // =====================================
        // KIỂM TRA TÀI XẾ
        // =====================================

        if ($vaiTro === 'TAI_XE') {

            return
                $hoSo->trang_thai_lam_viec === 'DANG_THUC_HIEN'

                || DB::table('PHAN_CONG')
                    ->where('ma_tai_xe', $hoSo->ma_tai_xe)
                    ->where(
                        'trang_thai_phan_cong',
                        'DANG_HIEU_LUC'
                    )
                    ->exists();

        }


        // =====================================
        // KIỂM TRA NHÂN VIÊN Y TẾ
        // =====================================

        if ($vaiTro === 'NHAN_VIEN_Y_TE') {

            return
                $hoSo->trang_thai_lam_viec === 'DANG_THUC_HIEN'

                || DB::table('PHAN_CONG')
                    ->where('ma_nv_y_te', $hoSo->ma_nv_y_te)
                    ->where(
                        'trang_thai_phan_cong',
                        'DANG_HIEU_LUC'
                    )
                    ->exists();

        }


        // =====================================
        // KIỂM TRA NHÂN VIÊN ĐIỀU PHỐI
        // =====================================

        if ($vaiTro === 'NHAN_VIEN_DIEU_PHOI') {

            // Kiểm tra yêu cầu cấp cứu chưa kết thúc
            $conYeuCau = DB::table('YEU_CAU_CAP_CUU')

                ->where(
                    'ma_nv_dieu_phoi',
                    $hoSo->ma_nv_dieu_phoi
                )

                ->whereIn('trang_thai_yeu_cau', [
                    'CHO_PHAN_CONG',
                    'DA_PHAN_CONG',
                    'DANG_THUC_HIEN'
                ])

                ->exists();

            // Kiểm tra lượt phân công đang hiệu lực
            $conPhanCong = DB::table('PHAN_CONG')

                ->where(
                    'ma_nv_dieu_phoi',
                    $hoSo->ma_nv_dieu_phoi
                )

                ->where(
                    'trang_thai_phan_cong',
                    'DANG_HIEU_LUC'
                )

                ->exists();

            return $conYeuCau || $conPhanCong;

        }

        return false;
    }

   
}