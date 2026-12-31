<?php

namespace App\Http\Controllers;

use App\Models\XeCapCuu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class XeCapCuuController extends Controller
{
    public function index(Request $request)
    {
        $query = XeCapCuu::query();

        // Tìm kiếm theo biển số xe
        if ($request->filled('tim_kiem')) {
            $query->where(
                'bien_so_xe',
                'like',
                '%' . $request->tim_kiem . '%'
            );
        }

        // Lọc theo trạng thái xe
        if ($request->filled('trang_thai')) {
            $query->where(
                'trang_thai_xe',
                $request->trang_thai
            );
        }

        // Lấy danh sách xe cấp cứu
        $danhSachXe = $query
            ->orderBy('ma_xe', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Thống kê số lượng xe
        $tongXe = XeCapCuu::count();

        $xeSanSang = XeCapCuu::where(
            'trang_thai_xe', 'SAN_SANG'
        )->count();

        $xeDangThucHien = XeCapCuu::where(
            'trang_thai_xe', 'DANG_THUC_HIEN'
        )->count();

        $xeBaoTri = XeCapCuu::where(
            'trang_thai_xe', 'BAO_TRI'
        )->count();

        $xeNgungHoatDong = XeCapCuu::where(
            'trang_thai_xe', 'NGUNG_HOAT_DONG'
        )->count();

        return view('xe_cap_cuu.index', compact(
            'danhSachXe',
            'tongXe',
            'xeSanSang',
            'xeDangThucHien',
            'xeBaoTri',
            'xeNgungHoatDong'
        ));
    }
        // Hiển thị giao diện thêm xe
    public function create()
    {
        return view('xe_cap_cuu.create');
    }

    // Lưu xe cấp cứu vào cơ sở dữ liệu
    public function store(Request $request)
    {
        $request->merge([
            'bien_so_xe' => strtoupper(trim($request->input('bien_so_xe', '')))
        ]);

        $validated = $request->validate([
            'bien_so_xe' => 'required|string|max:20|unique:XE_CAP_CUU,bien_so_xe',
            'loai_xe' => 'required|string|max:100',
            'hang_xe' => 'nullable|string|max:50',
            'nam_san_xuat' => 'nullable|integer|min:1901|max:' . date('Y'),
            'tinh_trang_ky_thuat' => 'required|in:BINH_THUONG,CAN_KIEM_TRA,HU_HONG',
            'mo_ta' => 'nullable|string',
        ], [
            'bien_so_xe.required' => 'Vui lòng nhập biển số xe.',
            'bien_so_xe.unique' => 'Biển số xe đã tồn tại.',
            'loai_xe.required' => 'Vui lòng nhập loại xe.',
            'nam_san_xuat.integer' => 'Năm sản xuất phải là số nguyên.',
            'nam_san_xuat.min' => 'Năm sản xuất không hợp lệ.',
            'nam_san_xuat.max' => 'Năm sản xuất không hợp lệ.',
            'tinh_trang_ky_thuat.required' => 'Vui lòng chọn tình trạng kỹ thuật.',
        ]);

        // Xác định trạng thái hoạt động ban đầu
        $validated['trang_thai_xe'] =
            $validated['tinh_trang_ky_thuat'] === 'BINH_THUONG'
            ? 'SAN_SANG'
            : 'BAO_TRI';

        XeCapCuu::create($validated);

        return redirect()
            ->route('xe-cap-cuu.index')
            ->with('success', 'Thêm xe cấp cứu thành công!');
    }
    // Xem chi tiết xe cấp cứu
        public function show($id)
        {
            $xe = XeCapCuu::findOrFail($id);

            return view('xe_cap_cuu.show', compact('xe'));
        }
        // Hiển thị giao diện chỉnh sửa
        public function edit($id)
        {
            $xe = XeCapCuu::findOrFail($id);

            if ($this->xeDangBan($xe)) {
                abort(403, 'Không thể chỉnh sửa xe đang được phân công.');
            }

            return view('xe_cap_cuu.edit', compact('xe'));
        }

        // Cập nhật thông tin xe cấp cứu
        public function update(Request $request, $id)
        {
            $xe = XeCapCuu::findOrFail($id);

            if (is_string($request->input('bien_so_xe'))) {
                $request->merge([
                    'bien_so_xe' => strtoupper(trim($request->bien_so_xe))
                ]);
            }

            $validated = $request->validate([
                'bien_so_xe' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('XE_CAP_CUU', 'bien_so_xe')
                        ->ignore($xe->ma_xe, 'ma_xe')
                ],
                'loai_xe' => 'required|string|max:100',
                'hang_xe' => 'nullable|string|max:50',
                'nam_san_xuat' => 'nullable|integer|min:1901|max:' . date('Y'),
                'tinh_trang_ky_thuat' => 'required|in:BINH_THUONG,CAN_KIEM_TRA,HU_HONG',
                'trang_thai_xe' => 'nullable|in:SAN_SANG,BAO_TRI',
                'mo_ta' => 'nullable|string',
            ], [
                'bien_so_xe.required' => 'Vui lòng nhập biển số xe.',
                'bien_so_xe.unique' => 'Biển số xe đã tồn tại.',
                'loai_xe.required' => 'Vui lòng nhập loại xe.',
                'nam_san_xuat.max' => 'Năm sản xuất không hợp lệ.',
            ]);

            DB::transaction(function () use ($id, $validated) {

                $xe = XeCapCuu::lockForUpdate()->findOrFail($id);

                // Kiểm tra lại trước khi cập nhật
                if ($this->xeDangBan($xe)) {
                    throw ValidationException::withMessages([
                        'trang_thai_xe' => 'Xe đang được phân công, không thể chỉnh sửa.'
                    ]);
                }

                // Giữ nguyên trạng thái nếu xe đã ngừng hoạt động
                if ($xe->trang_thai_xe === 'NGUNG_HOAT_DONG') {
                    $validated['trang_thai_xe'] = 'NGUNG_HOAT_DONG';
                } else {

                    if (empty($validated['trang_thai_xe'])) {
                        throw ValidationException::withMessages([
                            'trang_thai_xe' => 'Vui lòng chọn trạng thái hoạt động.'
                        ]);
                    }

                    if (
                        $validated['tinh_trang_ky_thuat'] !== 'BINH_THUONG'
                        && $validated['trang_thai_xe'] === 'SAN_SANG'
                    ) {
                        throw ValidationException::withMessages([
                            'trang_thai_xe' => 'Xe cần kiểm tra hoặc hư hỏng không thể ở trạng thái sẵn sàng.'
                        ]);
                    }
                }

                $xe->update($validated);
            });

            return redirect()
                ->route('xe-cap-cuu.index')
                ->with('success', 'Cập nhật thông tin xe cấp cứu thành công!');
        }

        // Kiểm tra xe có đang được sử dụng hay không
        private function xeDangBan(XeCapCuu $xe): bool
        {
            return $xe->trang_thai_xe === 'DANG_THUC_HIEN'
                || DB::table('PHAN_CONG')
                    ->where('ma_xe', $xe->ma_xe)
                    ->where('trang_thai_phan_cong', 'DANG_HIEU_LUC')
                    ->exists();
        }
        // Ngừng hoạt động xe cấp cứu
        public function ngungHoatDong($id)
        {
            DB::transaction(function () use ($id) {

                $xe = XeCapCuu::lockForUpdate()->findOrFail($id);

                // Không cho phép ngừng xe đang được phân công
                if ($this->xeDangBan($xe)) {
                    throw ValidationException::withMessages([
                        'xe' => 'Xe đang thực hiện chuyến cấp cứu, không thể ngừng hoạt động.'
                    ]);
                }

                if ($xe->trang_thai_xe === 'NGUNG_HOAT_DONG') {
                    throw ValidationException::withMessages([
                        'xe' => 'Xe này đã ngừng hoạt động.'
                    ]);
                }

                $xe->update([
                    'trang_thai_xe' => 'NGUNG_HOAT_DONG'
                ]);

            });

            return redirect()
                ->route('xe-cap-cuu.index')
                ->with('success', 'Ngừng hoạt động xe cấp cứu thành công!');
        }


        // Kích hoạt lại xe cấp cứu
        public function kichHoat($id)
        {
            DB::transaction(function () use ($id) {

                $xe = XeCapCuu::lockForUpdate()->findOrFail($id);

                if ($xe->trang_thai_xe !== 'NGUNG_HOAT_DONG') {
                    throw ValidationException::withMessages([
                        'xe' => 'Xe này không ở trạng thái ngừng hoạt động.'
                    ]);
                }

                if ($this->xeDangBan($xe)) {
                    throw ValidationException::withMessages([
                        'xe' => 'Xe đang có phân công hiệu lực.'
                    ]);
                }

                // Xác định trạng thái theo tình trạng kỹ thuật
                $trangThai =
                    $xe->tinh_trang_ky_thuat === 'BINH_THUONG'
                    ? 'SAN_SANG'
                    : 'BAO_TRI';

                $xe->update([
                    'trang_thai_xe' => $trangThai
                ]);

            });

            return redirect()
                ->route('xe-cap-cuu.index')
                ->with('success', 'Kích hoạt lại xe cấp cứu thành công!');
        }

}