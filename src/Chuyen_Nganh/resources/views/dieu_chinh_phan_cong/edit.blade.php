@extends('layouts.app')

@section('title', 'Điều chỉnh phân công')

@section('page-title', 'Điều chỉnh phân công chuyến cấp cứu')

@section('content')

@php
    $tenTrangThai = [
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển'
    ];

    $tenUuTien = [
        'KHAN_CAP' => 'Khẩn cấp',
        'CAO' => 'Cao',
        'TRUNG_BINH' => 'Trung bình',
        'THAP' => 'Thấp'
    ];

    $mauUuTien = [
        'KHAN_CAP' => 'danger',
        'CAO' => 'warning',
        'TRUNG_BINH' => 'info',
        'THAP' => 'secondary'
    ];

    $coTheHuy =
        $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
        && $chuyen->thoi_gian_bat_dau === null;
@endphp


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<!-- THÔNG TIN CHUYẾN CẤP CỨU -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-truck me-2"></i>

            Thông tin chuyến cấp cứu

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <tr>
                    <th style="width: 30%;">Mã chuyến</th>
                    <td>#{{ $chuyen->ma_chuyen }}</td>
                </tr>

                <tr>
                    <th>Mã yêu cầu</th>
                    <td>#{{ $yeuCau->ma_yeu_cau }}</td>
                </tr>

                <tr>
                    <th>Người cần hỗ trợ</th>
                    <td>
                        {{ $yeuCau->nguoi_can_ho_tro
                            ?? 'Chưa xác định' }}
                    </td>
                </tr>

                <tr>
                    <th>Địa điểm đón</th>
                    <td>{{ $yeuCau->dia_diem_don }}</td>
                </tr>

                <tr>
                    <th>Mức độ ưu tiên</th>
                    <td>
                        <span class="badge text-bg-{{ $mauUuTien[$yeuCau->muc_do_uu_tien] ?? 'secondary' }}">

                            {{ $tenUuTien[$yeuCau->muc_do_uu_tien]
                                ?? $yeuCau->muc_do_uu_tien }}

                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Trạng thái chuyến</th>
                    <td>
                        <span class="badge text-bg-info">

                            {{ $tenTrangThai[$chuyen->trang_thai_chuyen]
                                ?? $chuyen->trang_thai_chuyen }}

                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Điều phối viên thực hiện</th>
                    <td>{{ $dieuPhoi->ho_ten }}</td>
                </tr>

            </table>

        </div>

    </div>

</div>


<!-- NGUỒN LỰC HIỆN TẠI -->
<div class="card card-outline card-info">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-people me-2"></i>

            Nguồn lực đang được phân công
            #{{ $phanCong->ma_phan_cong }}

        </h3>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">

                <div class="border rounded p-3 h-100">

                    <i class="bi bi-truck text-info fs-2"></i>

                    <h6 class="mt-2">Xe cấp cứu hiện tại</h6>

                    <h5>{{ $phanCong->bien_so_xe }}</h5>

                    <span class="badge text-bg-primary">
                        Đang thực hiện
                    </span>

                </div>

            </div>

            <div class="col-md-4">

                <div class="border rounded p-3 h-100">

                    <i class="bi bi-person-vcard text-warning fs-2"></i>

                    <h6 class="mt-2">Tài xế hiện tại</h6>

                    <h5>{{ $phanCong->ten_tai_xe }}</h5>

                    <span class="badge text-bg-primary">
                        Đang thực hiện
                    </span>

                </div>

            </div>

            <div class="col-md-4">

                <div class="border rounded p-3 h-100">

                    <i class="bi bi-heart-pulse text-success fs-2"></i>

                    <h6 class="mt-2">Nhân viên y tế hiện tại</h6>

                    <h5>{{ $phanCong->ten_nhan_vien_y_te }}</h5>

                    <span class="badge text-bg-primary">
                        Đang thực hiện
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="alert alert-info">

    <h6 class="fw-bold">

        <i class="bi bi-info-circle-fill me-2"></i>

        Quy định xác nhận khi thay thế nguồn lực

    </h6>

    <ul class="mb-0">

        <li>
            Nhân sự được giữ nguyên sẽ giữ trạng thái
            xác nhận hiện tại.
        </li>

        <li>
            Tài xế hoặc nhân viên y tế mới phải
            xác nhận tham gia nhiệm vụ.
        </li>

        <li>
            Hệ thống sẽ gửi thông báo đến những
            nhân sự liên quan.
        </li>

        <li>
            Chỉ tiếp tục quy trình khi cả tài xế
            và nhân viên y tế đã xác nhận.
        </li>

    </ul>

</div>
<!-- BIỂU MẪU THAY THẾ -->
<form id="thay-the-nguon-luc"
      action="{{ route('trang-thai-chuyen.thay-the', $yeuCau->ma_yeu_cau) }}"
      method="POST"
      onsubmit="return confirm('Bạn xác nhận thay thế nguồn lực của chuyến này?');">

    @csrf
    @method('PATCH')

    <input type="hidden"
           name="ma_phan_cong_cu"
           value="{{ $phanCong->ma_phan_cong }}">

    <input type="hidden"
           name="trang_thai_hien_tai"
           value="{{ $chuyen->trang_thai_chuyen }}">

    <div class="card card-outline card-warning">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-arrow-left-right me-2"></i>

                Lựa chọn nguồn lực thay thế

            </h3>

        </div>

        <div class="card-body">

            <div class="alert alert-info">

                Chỉ cần thay đổi nguồn lực gặp sự cố.
                Các nguồn lực còn lại có thể giữ nguyên.

            </div>


            <!-- THAY XE -->
            <div class="mb-3">

                <label for="ma_xe"
                       class="form-label fw-bold">

                    Xe cấp cứu

                </label>

                <select name="ma_xe"
                        id="ma_xe"
                        class="form-select"
                        required>

                    <option value="">
                        -- Chọn xe cấp cứu --
                    </option>

                    <option value="{{ $phanCong->ma_xe }}"
                        @selected(
                            (string) old('ma_xe', $phanCong->ma_xe)
                            === (string) $phanCong->ma_xe
                        )>

                        Giữ nguyên: {{ $phanCong->bien_so_xe }}

                    </option>

                    @foreach ($danhSachXe as $xe)

                        <option value="{{ $xe->ma_xe }}"
                            @selected(
                                (string) old('ma_xe')
                                === (string) $xe->ma_xe
                            )>

                            {{ $xe->bien_so_xe }}
                            | {{ $xe->loai_xe }}

                        </option>

                    @endforeach

                </select>

                <div class="form-text">

                    Có {{ $danhSachXe->count() }}
                    xe khả dụng để thay thế.

                </div>

            </div>


            <!-- THAY TÀI XẾ -->
            <div class="mb-3">

                <label for="ma_tai_xe"
                       class="form-label fw-bold">

                    Tài xế

                </label>

                <select name="ma_tai_xe"
                        id="ma_tai_xe"
                        class="form-select"
                        required>

                    <option value="">
                        -- Chọn tài xế --
                    </option>

                    <option value="{{ $phanCong->ma_tai_xe }}"
                        @selected(
                            (string) old('ma_tai_xe', $phanCong->ma_tai_xe)
                            === (string) $phanCong->ma_tai_xe
                        )>

                        Giữ nguyên: {{ $phanCong->ten_tai_xe }}

                    </option>

                    @foreach ($danhSachTaiXe as $taiXe)

                        <option value="{{ $taiXe->ma_tai_xe }}"
                            @selected(
                                (string) old('ma_tai_xe')
                                === (string) $taiXe->ma_tai_xe
                            )>

                            {{ $taiXe->ho_ten }}
                            | GPLX: {{ $taiXe->hang_gplx }}

                        </option>

                    @endforeach

                </select>

                <div class="form-text">

                    Có {{ $danhSachTaiXe->count() }}
                    tài xế khả dụng để thay thế.

                </div>

            </div>


            <!-- THAY NHÂN VIÊN Y TẾ -->
            <div class="mb-3">

                <label for="ma_nv_y_te"
                       class="form-label fw-bold">

                    Nhân viên y tế

                </label>

                <select name="ma_nv_y_te"
                        id="ma_nv_y_te"
                        class="form-select"
                        required>

                    <option value="">
                        -- Chọn nhân viên y tế --
                    </option>

                    <option value="{{ $phanCong->ma_nv_y_te }}"
                        @selected(
                            (string) old('ma_nv_y_te', $phanCong->ma_nv_y_te)
                            === (string) $phanCong->ma_nv_y_te
                        )>

                        Giữ nguyên:
                        {{ $phanCong->ten_nhan_vien_y_te }}

                    </option>

                    @foreach ($danhSachNhanVienYTe as $nvyt)

                        <option value="{{ $nvyt->ma_nv_y_te }}"
                            @selected(
                                (string) old('ma_nv_y_te')
                                === (string) $nvyt->ma_nv_y_te
                            )>

                            {{ $nvyt->ho_ten }}
                            | {{ $nvyt->chuyen_mon }}

                        </option>

                    @endforeach

                </select>

                <div class="form-text">

                    Có {{ $danhSachNhanVienYTe->count() }}
                    nhân viên y tế khả dụng để thay thế.

                </div>

            </div>


            <!-- LÝ DO THAY THẾ -->
            <div class="mb-3">

                <label for="ly_do_thay_the"
                       class="form-label fw-bold">

                    Lý do thay thế

                    <span class="text-danger">*</span>

                </label>

                <textarea name="ly_do_thay_the"
                          id="ly_do_thay_the"
                          class="form-control"
                          rows="4"
                          maxlength="1000"
                          placeholder="Nhập lý do thay thế nguồn lực..."
                          required>{{ old('ly_do_thay_the') }}</textarea>

            </div>


            <!-- XÁC NHẬN BÀN GIAO -->
            <div class="form-check mb-3">

                <input type="checkbox"
                       name="xac_nhan_ban_giao"
                       id="xac_nhan_ban_giao"
                       value="1"
                       class="form-check-input"
                       required>

                <label for="xac_nhan_ban_giao"
                       class="form-check-label">

                    Tôi đã kiểm tra nguồn lực thay thế phù hợp
                    và xác nhận việc điều chỉnh hoặc bàn giao
                    nhiệm vụ đã được thực hiện an toàn.

                </label>

            </div>


            <div class="alert alert-warning mb-0">

                Xe được thay ra sẽ chuyển sang bảo trì.
                Tài xế và nhân viên y tế được thay ra
                sẽ chuyển sang tạm nghỉ.

                Lịch sử phân công cũ vẫn được giữ nguyên.

            </div>

        </div>

        <div class="card-footer text-end">

            <button type="submit"
                    class="btn btn-warning">

                <i class="bi bi-arrow-left-right me-1"></i>

                Xác nhận thay thế nguồn lực

            </button>

        </div>

    </div>

</form>


<!-- BIỂU MẪU HỦY CHUYẾN -->
@if ($coTheHuy)

    <form id="huy-chuyen"
      action="{{ route('trang-thai-chuyen.huy', $yeuCau->ma_yeu_cau) }}"
          method="POST"
          onsubmit="return confirm('Bạn có chắc chắn muốn hủy chuyến và yêu cầu cấp cứu này không?');">

        @csrf
        @method('PATCH')

        <input type="hidden"
               name="ma_phan_cong_cu"
               value="{{ $phanCong->ma_phan_cong }}">

        <input type="hidden"
               name="trang_thai_hien_tai"
               value="{{ $chuyen->trang_thai_chuyen }}">

        <div class="card card-outline card-danger">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="bi bi-x-circle me-2"></i>

                    Hủy chuyến cấp cứu

                </h3>

            </div>

            <div class="card-body">

                <div class="alert alert-danger">

                    Thao tác này sẽ hủy chuyến,
                    yêu cầu cấp cứu và phân công hiện tại.

                    Nguồn lực đủ điều kiện sẽ được giải phóng
                    để nhận nhiệm vụ khác.

                </div>

                <div class="mb-3">

                    <label for="ly_do_huy"
                           class="form-label fw-bold">

                        Lý do hủy chuyến

                        <span class="text-danger">*</span>

                    </label>

                    <textarea name="ly_do_huy"
                              id="ly_do_huy"
                              class="form-control"
                              rows="3"
                              maxlength="1000"
                              required>{{ old('ly_do_huy') }}</textarea>

                </div>

                <div class="form-check">

                    <input type="checkbox"
                           name="xac_nhan_huy"
                           id="xac_nhan_huy"
                           value="1"
                           class="form-check-input"
                           required>

                    <label for="xac_nhan_huy"
                           class="form-check-label">

                        Tôi đã xác nhận chuyến chưa xuất phát,
                        việc hủy không làm gián đoạn hỗ trợ cần thiết,
                        và đã kiểm tra nguồn lực có thể được giải phóng.

                    </label>

                </div>

            </div>

            <div class="card-footer text-end">

                <button type="submit"
                        class="btn btn-danger">

                    <i class="bi bi-x-circle me-1"></i>

                    Xác nhận hủy chuyến

                </button>

            </div>

        </div>

    </form>

@else

    <div class="alert alert-secondary">

        <i class="bi bi-lock me-2"></i>

        Chuyến đã xuất phát nên không được hủy
        bằng chức năng hủy chuyến thông thường.

    </div>

@endif


<!-- NÚT QUAY LẠI -->
<div class="card">

    <div class="card-body d-flex justify-content-end
                gap-2 flex-wrap">

        <a href="{{ route('trang-thai-chuyen.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Quay lại danh sách

        </a>

        <a href="{{ route('yeu-cau-cap-cuu.show', $yeuCau->ma_yeu_cau) }}"
           class="btn btn-info">

            <i class="bi bi-eye me-1"></i>

            Xem chi tiết

        </a>

    </div>

</div>

@endsection