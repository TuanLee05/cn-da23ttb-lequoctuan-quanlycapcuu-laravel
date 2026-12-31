<?php

namespace App\Http\Controllers;

use App\Models\YeuCauCapCuu;
use App\Models\NhanVienDieuPhoi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\TaiKhoan;

class YeuCauCapCuuController extends Controller
{
    // Hiển thị danh sách yêu cầu cấp cứu
    public function index(Request $request)
    {
        // 1. Xác định nhân viên điều phối đang đăng nhập
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        // Kiểm tra hồ sơ điều phối hợp lệ
        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec !== 'NGUNG_HOAT_DONG',
            403,
            'Hồ sơ nhân viên điều phối không hợp lệ.'
        );

        // 2. Kiểm tra dữ liệu tìm kiếm và bộ lọc
        $validator = Validator::make($request->query(), [

            'tim_kiem' => 'nullable|string|max:100',

            'muc_do_uu_tien' =>
                'nullable|in:THAP,TRUNG_BINH,CAO,KHAN_CAP',

            'trang_thai' =>
                'nullable|in:CHO_PHAN_CONG,DA_PHAN_CONG,DANG_THUC_HIEN,HOAN_THANH,DA_HUY',

            'tu_ngay' => 'nullable|date_format:Y-m-d',

            'den_ngay' => 'nullable|date_format:Y-m-d',

            'per_page' => 'nullable|in:10,20,30,50,all',

            'page' => 'nullable|integer|min:1'

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('yeu-cau-cap-cuu.index')
                ->withErrors($validator);
        }

        $validated = $validator->validated();

        // 3. Kiểm tra khoảng thời gian
        if (
            !empty($validated['tu_ngay'])
            && !empty($validated['den_ngay'])
            && $validated['den_ngay'] < $validated['tu_ngay']
        ) {
            return redirect()
                ->route('yeu-cau-cap-cuu.index')
                ->withErrors([
                    'den_ngay' =>
                        'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.'
                ]);
        }

        // 4. Danh sách trạng thái
        $trangThai = [
            'CHO_PHAN_CONG' => 'Chờ phân công',
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_THUC_HIEN' => 'Đang thực hiện',
            'HOAN_THANH' => 'Hoàn thành',
            'DA_HUY' => 'Đã hủy'
        ];

        // 5. Danh sách mức độ ưu tiên
        $mucDoUuTien = [
            'KHAN_CAP' => 'Khẩn cấp',
            'CAO' => 'Cao',
            'TRUNG_BINH' => 'Trung bình',
            'THAP' => 'Thấp'
        ];

        // 6. Lấy danh sách yêu cầu và người tiếp nhận
        $query = DB::table('YEU_CAU_CAP_CUU as yc')

            ->leftJoin(
                'NHAN_VIEN_DIEU_PHOI as dp',
                'yc.ma_nv_dieu_phoi',
                '=',
                'dp.ma_nv_dieu_phoi'
            )

            ->select(
                'yc.ma_yeu_cau',
                'yc.nguoi_lien_he',
                'yc.sdt_lien_he',
                'yc.nguoi_can_ho_tro',
                'yc.dia_diem_don',
                'yc.muc_do_uu_tien',
                'yc.thoi_gian_tiep_nhan',
                'yc.trang_thai_yeu_cau',
                'dp.ho_ten as ten_dieu_phoi'
            );

        // 7. Tìm kiếm yêu cầu
        if (!empty($validated['tim_kiem'])) {

            $tuKhoa = $validated['tim_kiem'];

            $query->where(function ($q) use ($tuKhoa) {

                $q->where(
                    'yc.ma_yeu_cau',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yc.nguoi_lien_he',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yc.sdt_lien_he',
                    'like',
                    '%' . $tuKhoa . '%'
                )

                ->orWhere(
                    'yc.nguoi_can_ho_tro',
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

        // 8. Lọc theo mức độ ưu tiên
        if (!empty($validated['muc_do_uu_tien'])) {

            $query->where(
                'yc.muc_do_uu_tien',
                $validated['muc_do_uu_tien']
            );

        }

        // 9. Lọc theo trạng thái
        if (!empty($validated['trang_thai'])) {

            $query->where(
                'yc.trang_thai_yeu_cau',
                $validated['trang_thai']
            );

        }

        // 10. Lọc theo thời gian tiếp nhận
        if (!empty($validated['tu_ngay'])) {

            $query->whereDate(
                'yc.thoi_gian_tiep_nhan',
                '>=',
                $validated['tu_ngay']
            );

        }

        if (!empty($validated['den_ngay'])) {

            $query->whereDate(
                'yc.thoi_gian_tiep_nhan',
                '<=',
                $validated['den_ngay']
            );

        }

        // 11. Sắp xếp yêu cầu theo thứ tự xử lý
        // 11. Sắp xếp yêu cầu theo nhóm trạng thái
        $query->orderByRaw("
            CASE yc.trang_thai_yeu_cau
                WHEN 'CHO_PHAN_CONG' THEN 1
                WHEN 'DA_PHAN_CONG' THEN 2
                WHEN 'DANG_THUC_HIEN' THEN 3
                WHEN 'DA_HUY' THEN 4
                WHEN 'HOAN_THANH' THEN 5
                ELSE 6
            END ASC
        ");

        // Sắp xếp mức độ ưu tiên trong nhóm chờ phân công
        $query->orderByRaw("
            CASE
                WHEN yc.trang_thai_yeu_cau = 'CHO_PHAN_CONG'
                THEN CASE yc.muc_do_uu_tien
                    WHEN 'KHAN_CAP' THEN 1
                    WHEN 'CAO' THEN 2
                    WHEN 'TRUNG_BINH' THEN 3
                    WHEN 'THAP' THEN 4
                    ELSE 5
                END
                ELSE 0
            END ASC
        ");

        // Cùng mức độ ưu tiên: yêu cầu tiếp nhận trước lên trước
        $query->orderByRaw("
            CASE
                WHEN yc.trang_thai_yeu_cau = 'CHO_PHAN_CONG'
                THEN yc.thoi_gian_tiep_nhan
            END ASC
        ");

        // Các nhóm còn lại: yêu cầu mới nhất lên trước
        $query->orderByDesc('yc.thoi_gian_tiep_nhan')
            ->orderByDesc('yc.ma_yeu_cau');


        // 12. Tùy chọn số lượng hiển thị
        $perPage = $validated['per_page'] ?? '10';

        if ($perPage === 'all') {

            $soLuongHienThi = max(
                1,
                (clone $query)->reorder()->count()
            );

        } else {

            $soLuongHienThi = (int) $perPage;

        }

        // 13. Phân trang
        $danhSachYeuCau = $query
            ->paginate(
                $soLuongHienThi,
                ['*'],
                'page',
                $perPage === 'all' ? 1 : null
            )
            ->withQueryString();

        // 14. Thống kê theo trạng thái
        $thongKe = YeuCauCapCuu::query()
            ->selectRaw(
                'trang_thai_yeu_cau, COUNT(*) as so_luong'
            )
            ->groupBy('trang_thai_yeu_cau')
            ->pluck('so_luong', 'trang_thai_yeu_cau');

        $tongYeuCau = $thongKe->sum();

        $choPhanCong =
            $thongKe['CHO_PHAN_CONG'] ?? 0;

        $daPhanCong =
            $thongKe['DA_PHAN_CONG'] ?? 0;

        $dangThucHien =
            $thongKe['DANG_THUC_HIEN'] ?? 0;

        $hoanThanh =
            $thongKe['HOAN_THANH'] ?? 0;

        $daHuy =
            $thongKe['DA_HUY'] ?? 0;

        // 15. Thống kê yêu cầu khẩn cấp chưa phân công
        $khanCapDangCho = YeuCauCapCuu::where(
            'trang_thai_yeu_cau',
            'CHO_PHAN_CONG'
        )
        ->where('muc_do_uu_tien', 'KHAN_CAP')
        ->count();

        // 16. Trả dữ liệu về giao diện
        return view('yeu_cau_cap_cuu.index', compact(
            'dieuPhoi',
            'danhSachYeuCau',
            'trangThai',
            'mucDoUuTien',
            'perPage',
            'tongYeuCau',
            'choPhanCong',
            'daPhanCong',
            'dangThucHien',
            'hoanThanh',
            'daHuy',
            'khanCapDangCho'
        ));
    }
        // Hiển thị biểu mẫu tiếp nhận yêu cầu cấp cứu
    public function create()
    {
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        // Chỉ điều phối viên đang trực mới được tiếp nhận
        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trong ca trực mới được tiếp nhận yêu cầu cấp cứu.'
        );

        return view('yeu_cau_cap_cuu.create', compact(
            'dieuPhoi'
        ));
    }


    // Lưu yêu cầu cấp cứu mới
    public function store(Request $request)
    {
        // 1. Kiểm tra thông tin tiếp nhận
        $validated = $request->validate([

            'nguoi_lien_he' =>
                'required|string|max:100',

            'sdt_lien_he' => [
                'required',
                'string',
                'max:15',
                'regex:/^\+?[0-9]{7,14}$/'
            ],

            'nguoi_can_ho_tro' =>
                'nullable|string|max:100',

            'dia_diem_don' =>
                'required|string|max:255',

            'tinh_trang_ban_dau' =>
                'required|string|max:2000',

            'muc_do_uu_tien' =>
                'required|in:THAP,TRUNG_BINH,CAO,KHAN_CAP',

            'ghi_chu' =>
                'nullable|string|max:2000',

        ], [

            'nguoi_lien_he.required' =>
                'Vui lòng nhập họ tên người liên hệ.',

            'nguoi_lien_he.max' =>
                'Họ tên người liên hệ không được vượt quá 100 ký tự.',

            'sdt_lien_he.required' =>
                'Vui lòng nhập số điện thoại liên hệ.',

            'sdt_lien_he.regex' =>
                'Số điện thoại không đúng định dạng.',

            'sdt_lien_he.max' =>
                'Số điện thoại không được vượt quá 15 ký tự.',

            'nguoi_can_ho_tro.max' =>
                'Tên người cần hỗ trợ không được vượt quá 100 ký tự.',

            'dia_diem_don.required' =>
                'Vui lòng nhập địa điểm đón.',

            'dia_diem_don.max' =>
                'Địa điểm đón không được vượt quá 255 ký tự.',

            'tinh_trang_ban_dau.required' =>
                'Vui lòng nhập thông tin tình trạng ban đầu.',

            'tinh_trang_ban_dau.max' =>
                'Tình trạng ban đầu không được vượt quá 2000 ký tự.',

            'muc_do_uu_tien.required' =>
                'Vui lòng lựa chọn mức độ ưu tiên.',

            'muc_do_uu_tien.in' =>
                'Mức độ ưu tiên không hợp lệ.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 2000 ký tự.',

        ]);

        // 2. Thực hiện lưu trong Transaction
        $yeuCau = DB::transaction(function () use ($validated) {

            // Xác định và khóa hồ sơ điều phối viên
            $dieuPhoi = NhanVienDieuPhoi::where(
                'ma_tai_khoan',
                Auth::id()
            )->lockForUpdate()->first();

            // Kiểm tra lại trạng thái làm việc
            abort_unless(
                $dieuPhoi
                && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
                403,
                'Bạn không trong ca trực nên không thể tiếp nhận yêu cầu.'
            );

            // Kiểm tra lại tài khoản
            $taiKhoan = TaiKhoan::lockForUpdate()
                ->findOrFail(Auth::id());

            abort_unless(
                $taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI'
                && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
                403,
                'Tài khoản không đủ điều kiện tiếp nhận yêu cầu.'
            );

            // 3. Tạo yêu cầu cấp cứu mới
            return YeuCauCapCuu::create([

                // Thông tin hệ thống tự động xử lý
                'ma_nv_dieu_phoi' =>
                    $dieuPhoi->ma_nv_dieu_phoi,

                'thoi_gian_tiep_nhan' =>
                    now('Asia/Ho_Chi_Minh'),

                'trang_thai_yeu_cau' =>
                    'CHO_PHAN_CONG',

                // Thông tin do điều phối viên nhập
                'nguoi_lien_he' =>
                    $validated['nguoi_lien_he'],

                'sdt_lien_he' =>
                    $validated['sdt_lien_he'],

                'nguoi_can_ho_tro' =>
                    $validated['nguoi_can_ho_tro'] ?? null,

                'dia_diem_don' =>
                    $validated['dia_diem_don'],

                'tinh_trang_ban_dau' =>
                    $validated['tinh_trang_ban_dau'],

                'muc_do_uu_tien' =>
                    $validated['muc_do_uu_tien'],

                'ghi_chu' =>
                    $validated['ghi_chu'] ?? null,

            ]);

        });

        // 4. Quay lại danh sách yêu cầu
        return redirect()
            ->route('yeu-cau-cap-cuu.index')
            ->with(
                'success',
                'Tiếp nhận yêu cầu cấp cứu #' .
                $yeuCau->ma_yeu_cau .
                ' thành công! Yêu cầu đang chờ phân công.'
            );
    }
    // Xem chi tiết yêu cầu cấp cứu
    public function show($id)
    {
        // 1. Kiểm tra hồ sơ nhân viên điều phối
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec !== 'NGUNG_HOAT_DONG',
            403,
            'Hồ sơ nhân viên điều phối không hợp lệ.'
        );

        // 2. Lấy thông tin yêu cầu và người tiếp nhận
        $yeuCau = YeuCauCapCuu::with(
            'nhanVienDieuPhoi'
        )->findOrFail($id);

        // 3. Lấy thông tin chuyến cấp cứu
        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where('ma_yeu_cau', $id)
            ->first();

        // Khởi tạo danh sách rỗng
        $danhSachPhanCong = collect();
        $lichSuTrangThai = collect();

        // 4. Nếu yêu cầu đã có chuyến cấp cứu
        if ($chuyen) {

            // Lấy thông tin các lượt phân công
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

                ->where(
                    'pc.ma_chuyen',
                    $chuyen->ma_chuyen
                )

                ->select(
                    'pc.ma_phan_cong',
                    'pc.thoi_gian_phan_cong',
                    'pc.trang_thai_phan_cong',
                    'pc.ghi_chu',
                    'xe.bien_so_xe',
                    'xe.loai_xe',
                    'tx.ho_ten as ten_tai_xe',
                    'tx.so_dien_thoai as sdt_tai_xe',
                    'yt.ho_ten as ten_nhan_vien_y_te',
                    'yt.chuyen_mon',
                    'dp.ho_ten as ten_dieu_phoi'
                )

                ->orderByDesc('pc.thoi_gian_phan_cong')
                ->orderByDesc('pc.ma_phan_cong')
                ->get();


            // 5. Lấy lịch sử cập nhật trạng thái chuyến
            $lichSuTrangThai = DB::table(
                'LICH_SU_TRANG_THAI as ls'
            )

                ->leftJoin(
                    'TAI_KHOAN as tk',
                    'ls.ma_tai_khoan',
                    '=',
                    'tk.ma_tai_khoan'
                )

                ->where(
                    'ls.ma_chuyen',
                    $chuyen->ma_chuyen
                )

                ->select(
                    'ls.ma_lich_su_tt',
                    'ls.trang_thai_cu',
                    'ls.trang_thai_moi',
                    'ls.thoi_gian_cap_nhat',
                    'ls.noi_dung_ghi_chu',
                    'tk.ten_dang_nhap'
                )

                ->orderBy('ls.thoi_gian_cap_nhat')
                ->orderBy('ls.ma_lich_su_tt')
                ->get();

        }

        // 6. Trả dữ liệu về giao diện
        return view('yeu_cau_cap_cuu.show', compact(
            'dieuPhoi',
            'yeuCau',
            'chuyen',
            'danhSachPhanCong',
            'lichSuTrangThai'
        ));
    }
    // Hiển thị giao diện chỉnh sửa yêu cầu
    public function edit($id)
    {
        // Xác định nhân viên điều phối
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        // Kiểm tra ca trực
        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trong ca trực mới được chỉnh sửa yêu cầu.'
        );

        // Lấy thông tin yêu cầu
        $yeuCau = YeuCauCapCuu::with(
            'nhanVienDieuPhoi'
        )->findOrFail($id);

        // Kiểm tra điều kiện chỉnh sửa
        if (!$this->yeuCauCoTheChinhSua($yeuCau)) {

            return redirect()
                ->route('yeu-cau-cap-cuu.show', $id)
                ->withErrors([
                    'yeu_cau' =>
                        'Yêu cầu không còn đủ điều kiện chỉnh sửa.'
                ]);

        }

        return view('yeu_cau_cap_cuu.edit', compact(
            'dieuPhoi',
            'yeuCau'
        ));
    }
    // Cập nhật thông tin yêu cầu cấp cứu
    public function update(Request $request, $id)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'nguoi_lien_he' =>
                'required|string|max:100',

            'sdt_lien_he' => [
                'required',
                'string',
                'max:15',
                'regex:/^\+?[0-9]{7,14}$/'
            ],

            'nguoi_can_ho_tro' =>
                'nullable|string|max:100',

            'dia_diem_don' =>
                'required|string|max:255',

            'tinh_trang_ban_dau' =>
                'required|string|max:2000',

            'muc_do_uu_tien' =>
                'required|in:THAP,TRUNG_BINH,CAO,KHAN_CAP',

            'ghi_chu' =>
                'nullable|string|max:2000',

        ], [

            'nguoi_lien_he.required' =>
                'Vui lòng nhập họ tên người liên hệ.',

            'nguoi_lien_he.max' =>
                'Họ tên không được vượt quá 100 ký tự.',

            'sdt_lien_he.required' =>
                'Vui lòng nhập số điện thoại liên hệ.',

            'sdt_lien_he.regex' =>
                'Số điện thoại không đúng định dạng.',

            'sdt_lien_he.max' =>
                'Số điện thoại không được vượt quá 15 ký tự.',

            'nguoi_can_ho_tro.max' =>
                'Tên người cần hỗ trợ không được vượt quá 100 ký tự.',

            'dia_diem_don.required' =>
                'Vui lòng nhập địa điểm đón.',

            'dia_diem_don.max' =>
                'Địa điểm đón không được vượt quá 255 ký tự.',

            'tinh_trang_ban_dau.required' =>
                'Vui lòng nhập tình trạng ban đầu.',

            'tinh_trang_ban_dau.max' =>
                'Tình trạng ban đầu không được vượt quá 2000 ký tự.',

            'muc_do_uu_tien.required' =>
                'Vui lòng lựa chọn mức độ ưu tiên.',

            'muc_do_uu_tien.in' =>
                'Mức độ ưu tiên không hợp lệ.',

            'ghi_chu.max' =>
                'Ghi chú không được vượt quá 2000 ký tự.',

        ]);

        // 2. Thực hiện cập nhật trong Transaction
        $capNhatThanhCong = DB::transaction(
            function () use ($validated, $id) {

                // Khóa hồ sơ nhân viên điều phối
                $dieuPhoi = NhanVienDieuPhoi::where(
                    'ma_tai_khoan',
                    Auth::id()
                )->lockForUpdate()->first();

                // Kiểm tra lại ca trực
                abort_unless(
                    $dieuPhoi
                    && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
                    403,
                    'Bạn không trong ca trực nên không thể chỉnh sửa yêu cầu.'
                );

                // Kiểm tra tài khoản đăng nhập
                $taiKhoan = TaiKhoan::lockForUpdate()
                    ->findOrFail(Auth::id());

                abort_unless(
                    $taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI'
                    && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
                    403,
                    'Tài khoản không đủ điều kiện thực hiện chức năng.'
                );

                // Khóa bản ghi yêu cầu cấp cứu
                $yeuCau = YeuCauCapCuu::lockForUpdate()
                    ->findOrFail($id);

                // Kiểm tra lại trạng thái yêu cầu
                if (!$this->yeuCauCoTheChinhSua($yeuCau)) {

                    return false;

                }

                // Chỉ cập nhật các thông tin được phép
                $yeuCau->update([

                    'nguoi_lien_he' =>
                        $validated['nguoi_lien_he'],

                    'sdt_lien_he' =>
                        $validated['sdt_lien_he'],

                    'nguoi_can_ho_tro' =>
                        $validated['nguoi_can_ho_tro'] ?? null,

                    'dia_diem_don' =>
                        $validated['dia_diem_don'],

                    'tinh_trang_ban_dau' =>
                        $validated['tinh_trang_ban_dau'],

                    'muc_do_uu_tien' =>
                        $validated['muc_do_uu_tien'],

                    'ghi_chu' =>
                        $validated['ghi_chu'] ?? null,

                ]);

                return true;

            }
        );

        // 3. Xử lý trường hợp yêu cầu đã thay đổi trạng thái
        if (!$capNhatThanhCong) {

            return redirect()
                ->route('yeu-cau-cap-cuu.show', $id)
                ->withErrors([
                    'yeu_cau' =>
                        'Yêu cầu không còn đủ điều kiện chỉnh sửa. Vui lòng kiểm tra trạng thái hiện tại.'
                ]);

        }

        // 4. Thông báo thành công
        return redirect()
            ->route('yeu-cau-cap-cuu.show', $id)
            ->with(
                'success',
                'Cập nhật yêu cầu cấp cứu #' .
                $id .
                ' thành công!'
            );
    }
    // Kiểm tra yêu cầu có được phép chỉnh sửa hay không
    private function yeuCauCoTheChinhSua(
        YeuCauCapCuu $yeuCau
    ): bool
    {
        // Chỉ cho phép chỉnh sửa yêu cầu chờ phân công
        if (
            $yeuCau->trang_thai_yeu_cau
                !== 'CHO_PHAN_CONG'
        ) {
            return false;
        }

        // Kiểm tra chuyến cấp cứu liên kết
        $chuyen = DB::table('CHUYEN_CAP_CUU')
            ->where(
                'ma_yeu_cau',
                $yeuCau->ma_yeu_cau
            )
            ->first();

        // Chưa có chuyến thì được chỉnh sửa
        if (!$chuyen) {

            return true;

        }

        // Nếu có chuyến thì chuyến phải đang chờ phân công
        if (
            $chuyen->trang_thai_chuyen
                !== 'CHO_PHAN_CONG'
        ) {
            return false;
        }

        // Không cho chỉnh sửa nếu đã phát sinh lượt phân công
        $daCoPhanCong = DB::table('PHAN_CONG')
            ->where(
                'ma_chuyen',
                $chuyen->ma_chuyen
            )
            ->exists();

        return !$daCoPhanCong;
    }

    // Hiển thị giao diện xác nhận hủy yêu cầu
    public function xacNhanHuy($id)
    {
        // Xác định nhân viên điều phối đang đăng nhập
        $dieuPhoi = NhanVienDieuPhoi::where(
            'ma_tai_khoan',
            Auth::id()
        )->first();

        // Kiểm tra điều kiện ca trực
        abort_unless(
            $dieuPhoi
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
            403,
            'Bạn phải đang trong ca trực mới được hủy yêu cầu.'
        );

        // Lấy thông tin yêu cầu
        $yeuCau = YeuCauCapCuu::with(
            'nhanVienDieuPhoi'
        )->findOrFail($id);

        // Kiểm tra điều kiện hủy
        if (!$this->yeuCauCoTheChinhSua($yeuCau)) {

            return redirect()
                ->route('yeu-cau-cap-cuu.show', $id)
                ->withErrors([
                    'yeu_cau' =>
                        'Yêu cầu không còn đủ điều kiện hủy tại chức năng tiếp nhận.'
                ]);

        }

        return view('yeu_cau_cap_cuu.huy', compact(
            'dieuPhoi',
            'yeuCau'
        ));
    }
    // Xử lý hủy yêu cầu cấp cứu
    public function huy(Request $request, $id)
    {
        // 1. Kiểm tra lý do hủy
        $validated = $request->validate([

            'ly_do_huy' =>
                'required|string|max:1000',

        ], [

            'ly_do_huy.required' =>
                'Vui lòng nhập lý do hủy yêu cầu cấp cứu.',

            'ly_do_huy.max' =>
                'Lý do hủy không được vượt quá 1000 ký tự.',

        ]);

        // 2. Thực hiện hủy trong Transaction
        $huyThanhCong = DB::transaction(
            function () use ($validated, $id) {

                // Khóa hồ sơ điều phối viên
                $dieuPhoi = NhanVienDieuPhoi::where(
                    'ma_tai_khoan',
                    Auth::id()
                )->lockForUpdate()->first();

                // Kiểm tra lại ca trực
                abort_unless(
                    $dieuPhoi
                    && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC',
                    403,
                    'Bạn không trong ca trực nên không thể hủy yêu cầu.'
                );

                // Khóa và kiểm tra tài khoản
                $taiKhoan = TaiKhoan::lockForUpdate()
                    ->findOrFail(Auth::id());

                abort_unless(
                    $taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI'
                    && $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG',
                    403,
                    'Tài khoản không đủ điều kiện hủy yêu cầu.'
                );

                // Khóa bản ghi yêu cầu
                $yeuCau = YeuCauCapCuu::lockForUpdate()
                    ->findOrFail($id);

                // Kiểm tra trạng thái yêu cầu
                if (
                    $yeuCau->trang_thai_yeu_cau
                        !== 'CHO_PHAN_CONG'
                ) {
                    return false;
                }

                // Kiểm tra chuyến cấp cứu liên kết
                $chuyen = DB::table('CHUYEN_CAP_CUU')
                    ->where('ma_yeu_cau', $id)
                    ->lockForUpdate()
                    ->first();

                if ($chuyen) {

                    // Chuyến phải chưa được phân công
                    if (
                        $chuyen->trang_thai_chuyen
                            !== 'CHO_PHAN_CONG'
                    ) {
                        return false;
                    }

                    // Kiểm tra dữ liệu phân công
                    $daCoPhanCong = DB::table('PHAN_CONG')
                        ->where(
                            'ma_chuyen',
                            $chuyen->ma_chuyen
                        )
                        ->exists();

                    if ($daCoPhanCong) {
                        return false;
                    }

                }

                // 3. Ghi nhận thời gian hủy
                $thoiGianHuy = now('Asia/Ho_Chi_Minh');

                // 4. Tạo nội dung ghi nhận việc hủy
                $noiDungHuy =
                    "THÔNG TIN HỦY YÊU CẦU\n"
                    . "Người thực hiện: "
                    . $dieuPhoi->ho_ten
                    . " (" . $taiKhoan->ten_dang_nhap . ")\n"
                    . "Mã tài khoản: "
                    . $taiKhoan->ma_tai_khoan . "\n"
                    . "Thời gian: "
                    . $thoiGianHuy->format('d/m/Y H:i:s') . "\n"
                    . "Lý do: "
                    . $validated['ly_do_huy'];

                // Giữ lại ghi chú ban đầu
                $ghiChuCu = $yeuCau->ghi_chu;

                $ghiChuMoi = !empty($ghiChuCu)
                    ? $ghiChuCu . "\n\n" . $noiDungHuy
                    : $noiDungHuy;

                // 5. Cập nhật trạng thái yêu cầu
                $yeuCau->update([

                    'trang_thai_yeu_cau' => 'DA_HUY',

                    'ghi_chu' => $ghiChuMoi,

                ]);

                // 6. Đồng bộ chuyến nếu đã có chuyến liên kết
                if ($chuyen) {

                    DB::table('CHUYEN_CAP_CUU')
                        ->where(
                            'ma_chuyen',
                            $chuyen->ma_chuyen
                        )
                        ->update([
                            'trang_thai_chuyen' => 'DA_HUY'
                        ]);

                    // Lưu lịch sử thay đổi trạng thái chuyến
                    DB::table('LICH_SU_TRANG_THAI')->insert([

                        'ma_chuyen' =>
                            $chuyen->ma_chuyen,

                        'ma_tai_khoan' =>
                            $taiKhoan->ma_tai_khoan,

                        'trang_thai_cu' =>
                            'CHO_PHAN_CONG',

                        'trang_thai_moi' =>
                            'DA_HUY',

                        'thoi_gian_cap_nhat' =>
                            $thoiGianHuy->format('Y-m-d H:i:s'),

                        'noi_dung_ghi_chu' =>
                            $noiDungHuy,

                    ]);

                }

                return true;

            }
        );

        // 7. Xử lý nếu yêu cầu không còn đủ điều kiện
        if (!$huyThanhCong) {

            return redirect()
                ->route('yeu-cau-cap-cuu.show', $id)
                ->withErrors([
                    'yeu_cau' =>
                        'Không thể hủy yêu cầu vì trạng thái đã thay đổi hoặc đã phát sinh phân công.'
                ]);

        }

        // 8. Thông báo hủy thành công
        return redirect()
            ->route('yeu-cau-cap-cuu.index')
            ->with(
                'success',
                'Đã hủy yêu cầu cấp cứu #' .
                $id .
                ' thành công!'
            );
    }

}