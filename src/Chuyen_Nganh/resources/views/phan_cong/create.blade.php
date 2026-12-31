@extends('layouts.app')

@section('title', 'Lựa chọn nguồn lực phân công')

@section('page-title', 'Phân công chuyến cấp cứu')

@section('content')

@php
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
@endphp


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif


<!-- THÔNG TIN YÊU CẦU CẤP CỨU -->
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-clipboard-pulse me-2"></i>
            Thông tin yêu cầu cấp cứu
            #{{ $yeuCau->ma_yeu_cau }}
        </h3>
    </div>

    <div class="card-body">

        <div class="d-flex gap-2 mb-3">

            <span class="badge fs-6 text-bg-{{ $mauUuTien[$yeuCau->muc_do_uu_tien] ?? 'secondary' }}">
                {{ $tenUuTien[$yeuCau->muc_do_uu_tien]
                    ?? $yeuCau->muc_do_uu_tien }}
            </span>

            <span class="badge fs-6 text-bg-warning">
                Chờ phân công
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <tr>
                    <th style="width: 30%;">
                        Mã yêu cầu
                    </th>
                    <td>#{{ $yeuCau->ma_yeu_cau }}</td>
                </tr>

                <tr>
                    <th>Người liên hệ</th>
                    <td>{{ $yeuCau->nguoi_lien_he }}</td>
                </tr>

                <tr>
                    <th>Số điện thoại</th>
                    <td>{{ $yeuCau->sdt_lien_he }}</td>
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
                    <td>
                        <i class="bi bi-geo-alt text-danger me-1"></i>
                        {{ $yeuCau->dia_diem_don }}
                    </td>
                </tr>

                <tr>
                    <th>Tình trạng ban đầu</th>
                    <td style="white-space: pre-wrap;">{{ $yeuCau->tinh_trang_ban_dau }}</td>
                </tr>

                <tr>
                    <th>Ghi chú yêu cầu</th>
                    <td style="white-space: pre-wrap;">{{ $yeuCau->ghi_chu ?? 'Không có' }}</td>
                </tr>

                <tr>
                    <th>Thời gian tiếp nhận</th>
                    <td>
                        {{ $yeuCau->thoi_gian_tiep_nhan
                            ? \Carbon\Carbon::parse(
                                $yeuCau->thoi_gian_tiep_nhan
                            )->format('d/m/Y H:i')
                            : 'Chưa ghi nhận' }}
                    </td>
                </tr>

                <tr>
                    <th>Nhân viên tiếp nhận</th>
                    <td>
                        {{ $yeuCau->nhanVienDieuPhoi?->ho_ten
                            ?? 'Chưa xác định' }}
                    </td>
                </tr>

            </table>

        </div>

    </div>

</div>


<!-- THỐNG KÊ NGUỒN LỰC KHẢ DỤNG -->
<div class="row">

    @foreach ([
        [$soXe, 'Xe cấp cứu khả dụng', 'truck'],
        [$soTaiXe, 'Tài xế khả dụng', 'person-vcard'],
        [$soNhanVienYTe, 'Nhân viên y tế khả dụng', 'heart-pulse']
    ] as $item)

        <div class="col-md-4">

            <div class="small-box text-bg-{{ $item[0] > 0 ? 'success' : 'danger' }}">

                <div class="inner">
                    <h3>{{ $item[0] }}</h3>
                    <p>{{ $item[1] }}</p>
                </div>

                <i class="small-box-icon bi bi-{{ $item[2] }}"></i>

            </div>

        </div>

    @endforeach

</div>


<!-- CẢNH BÁO THIẾU NGUỒN LỰC -->
@if (!$duNguonLuc)

    <div class="alert alert-danger">

        <strong>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Chưa đủ nguồn lực để phân công chuyến.
        </strong>

        <ul class="mt-2 mb-0">

            @if ($soXe === 0)
                <li>Không có xe cấp cứu khả dụng.</li>
            @endif

            @if ($soTaiXe === 0)
                <li>Không có tài xế khả dụng.</li>
            @endif

            @if ($soNhanVienYTe === 0)
                <li>Không có nhân viên y tế khả dụng.</li>
            @endif

        </ul>

    </div>

@endif


<!-- LỰA CHỌN NGUỒN LỰC -->
<form id="form-phan-cong"
      action="{{ route('phan-cong.store', $yeuCau->ma_yeu_cau) }}"
      method="POST"
      onsubmit="return confirm('Bạn có chắc chắn muốn xác nhận phân công chuyến cấp cứu này không?');">

    @csrf

    <input type="hidden"
           name="phien_ban_yeu_cau"
           value="{{ hash('sha256', serialize($yeuCau->getRawOriginal())) }}">

    <div class="card card-outline card-success">

        <div class="card-header">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                <h3 class="card-title">
                    <i class="bi bi-people me-2"></i>
                    Lựa chọn nguồn lực
                </h3>

                @if ($duNguonLuc)

                    <a href="{{ route('phan-cong.create', [
                        'id' => $yeuCau->ma_yeu_cau,
                        'goi_y' => 1
                    ]) }}"
                       class="btn btn-outline-success btn-sm">

                        <i class="bi bi-magic me-1"></i>
                        Đề xuất nhanh

                    </a>

                @endif

            </div>

        </div>

        <div class="card-body">

            @if ($goiY)

                <div class="alert alert-info">

                    <i class="bi bi-info-circle me-2"></i>

                    Hệ thống đã lựa chọn một bộ nguồn lực
                    khả dụng để tham khảo.

                    Vui lòng kiểm tra sự phù hợp trước khi
                    xác nhận phân công.

                </div>

            @endif


            <!-- LỰA CHỌN XE CẤP CỨU -->
            <div class="mb-4">

                <label for="ma_xe"
                       class="form-label fw-bold">

                    <i class="bi bi-truck text-primary me-2"></i>

                    Xe cấp cứu

                    <span class="text-danger">*</span>

                </label>

                <select name="ma_xe"
                        id="ma_xe"
                        class="form-select"
                        required>

                    <option value="">
                        -- Chọn xe cấp cứu --
                    </option>

                    @foreach ($danhSachXe as $xe)

                        <option value="{{ $xe->ma_xe }}"
                            @selected(
                                (string) old('ma_xe', $xeDeXuat)
                                === (string) $xe->ma_xe
                            )>

                            {{ $xe->bien_so_xe }}
                            | {{ $xe->loai_xe }}
                            | {{ $xe->hang_xe ?? 'Chưa xác định hãng' }}

                        </option>

                    @endforeach

                </select>

                <div class="form-text">

                    Chỉ hiển thị xe sẵn sàng,
                    kỹ thuật bình thường và chưa có
                    phân công đang hiệu lực.

                </div>

            </div>


            <!-- LỰA CHỌN TÀI XẾ -->
            <div class="mb-4">

                <label for="ma_tai_xe"
                       class="form-label fw-bold">

                    <i class="bi bi-person-vcard text-warning me-2"></i>

                    Tài xế

                    <span class="text-danger">*</span>

                </label>

                <select name="ma_tai_xe"
                        id="ma_tai_xe"
                        class="form-select"
                        required>

                    <option value="">
                        -- Chọn tài xế --
                    </option>

                    @foreach ($danhSachTaiXe as $taiXe)

                        <option value="{{ $taiXe->ma_tai_xe }}"
                            @selected(
                                (string) old('ma_tai_xe', $taiXeDeXuat)
                                === (string) $taiXe->ma_tai_xe
                            )>

                            {{ $taiXe->ho_ten }}
                            | GPLX: {{ $taiXe->hang_gplx }}
                            | SĐT: {{ $taiXe->so_dien_thoai }}

                        </option>

                    @endforeach

                </select>

                <div class="form-text">

                    Chỉ hiển thị tài xế sẵn sàng,
                    tài khoản hoạt động và chưa được
                    giữ cho chuyến khác.

                </div>

            </div>


            <!-- LỰA CHỌN NHÂN VIÊN Y TẾ -->
            <div class="mb-4">

                <label for="ma_nv_y_te"
                       class="form-label fw-bold">

                    <i class="bi bi-heart-pulse text-success me-2"></i>

                    Nhân viên y tế

                    <span class="text-danger">*</span>

                </label>

                <select name="ma_nv_y_te"
                        id="ma_nv_y_te"
                        class="form-select"
                        required>

                    <option value="">
                        -- Chọn nhân viên y tế --
                    </option>

                    @foreach ($danhSachNhanVienYTe as $nhanVien)

                        <option value="{{ $nhanVien->ma_nv_y_te }}"
                            @selected(
                                (string) old('ma_nv_y_te', $nhanVienYTeDeXuat)
                                === (string) $nhanVien->ma_nv_y_te
                            )>

                            {{ $nhanVien->ho_ten }}
                            | {{ $nhanVien->chuyen_mon }}
                            | SĐT: {{ $nhanVien->so_dien_thoai }}

                        </option>

                    @endforeach

                </select>

                <div class="form-text">

                    Chỉ hiển thị nhân viên y tế sẵn sàng,
                    tài khoản hoạt động và chưa có
                    phân công đang hiệu lực.

                </div>

            </div>


            <!-- NHÂN VIÊN THỰC HIỆN PHÂN CÔNG -->
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nhân viên thực hiện phân công
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $dieuPhoi->ho_ten }}"
                               readonly>

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Thời gian phân công
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="Tự động ghi nhận khi xác nhận"
                               readonly>

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                    </div>

                </div>

            </div>


            <!-- GHI CHÚ PHÂN CÔNG -->
            <div class="mb-3">

                <label for="ghi_chu"
                       class="form-label">

                    Ghi chú phân công

                </label>

                <textarea name="ghi_chu"
                          id="ghi_chu"
                          class="form-control"
                          rows="3"
                          maxlength="2000"
                          placeholder="Nhập thông tin bổ sung phục vụ chuyến cấp cứu...">{{ old('ghi_chu') }}</textarea>

            </div>

        </div>

    </div>


    <!-- LƯU Ý NGHIỆP VỤ -->
    <div class="alert alert-warning">

        <i class="bi bi-exclamation-triangle me-2"></i>

        Việc lựa chọn nguồn lực chưa đồng nghĩa
        với phân công thành công.

        Hệ thống phải kiểm tra lại tình trạng
        xe và nhân sự khi xác nhận để tránh
        phân công trùng lặp.

    </div>


    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end
                    gap-2 flex-wrap">

            <a href="{{ route('phan-cong.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Quay lại danh sách

            </a>

            <a href="{{ route('phan-cong.create', $yeuCau->ma_yeu_cau) }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-clockwise me-1"></i>
                Đặt lại lựa chọn

            </a>

            <!-- Xác nhận phân công chính thức -->
            <button type="submit"
                    class="btn btn-success"
                    @disabled(!$duNguonLuc)>

                <i class="bi bi-calendar-check me-1"></i>

                Xác nhận phân công

            </button>

        </div>

    </div>

</form>

@endsection