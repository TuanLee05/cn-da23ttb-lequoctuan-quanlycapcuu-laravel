@extends('layouts.app')

@section('title', 'Chi tiết yêu cầu cấp cứu')

@section('page-title', 'Chi tiết yêu cầu cấp cứu')

@section('content')

@php

    // Tên mức độ ưu tiên
    $mucDoUuTien = [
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

    // Tên trạng thái yêu cầu
    $trangThaiYeuCau = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    // Tên trạng thái chuyến
    $trangThaiChuyen = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    // Màu trạng thái
    $mauTrangThai = [
        'CHO_PHAN_CONG' => 'warning',
        'DA_PHAN_CONG' => 'primary',
        'DANG_THUC_HIEN' => 'info',
        'DANG_DI_CHUYEN' => 'info',
        'DA_DEN_NOI' => 'info',
        'DANG_VAN_CHUYEN' => 'info',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    // Trạng thái phân công
    $trangThaiPhanCong = [
        'DANG_HIEU_LUC' => 'Đang hiệu lực',
        'DA_THAY_THE' => 'Đã thay thế',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    $mauPhanCong = [
        'DANG_HIEU_LUC' => 'primary',
        'DA_THAY_THE' => 'secondary',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    // Định dạng ngày giờ
    $dinhDangNgay = function ($ngay) {
        return $ngay
            ? \Carbon\Carbon::parse($ngay)->format('d/m/Y H:i')
            : 'Chưa ghi nhận';
    };

@endphp


<!-- THÔNG BÁO THÀNH CÔNG -->
@if (session('success'))

    <div class="alert alert-success">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

    </div>

@endif


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger">

        @foreach ($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

    </div>

@endif


<!-- THÔNG TIN TỔNG QUAN YÊU CẦU -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <h4 class="fw-bold">

                    <i class="bi bi-clipboard-pulse me-2"></i>

                    Yêu cầu cấp cứu #{{ $yeuCau->ma_yeu_cau }}

                </h4>

                <span class="text-muted">

                    <i class="bi bi-clock me-1"></i>

                    Tiếp nhận lúc:
                    {{ $dinhDangNgay($yeuCau->thoi_gian_tiep_nhan) }}

                </span>

            </div>

            <div class="d-flex gap-2">

                <span class="badge fs-6 text-bg-{{ $mauUuTien[$yeuCau->muc_do_uu_tien] ?? 'secondary' }}">

                    {{ $mucDoUuTien[$yeuCau->muc_do_uu_tien]
                        ?? $yeuCau->muc_do_uu_tien }}

                </span>

                <span class="badge fs-6 text-bg-{{ $mauTrangThai[$yeuCau->trang_thai_yeu_cau] ?? 'secondary' }}">

                    {{ $trangThaiYeuCau[$yeuCau->trang_thai_yeu_cau]
                        ?? $yeuCau->trang_thai_yeu_cau }}

                </span>

            </div>

        </div>

    </div>

</div>


<div class="row">

    <!-- THÔNG TIN NGƯỜI LIÊN HỆ -->
    <div class="col-lg-6">

        <div class="card card-outline card-info">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="bi bi-telephone me-2"></i>

                    Thông tin người liên hệ

                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <tr>
                        <th style="width: 40%;">
                            Người liên hệ
                        </th>

                        <td>{{ $yeuCau->nguoi_lien_he }}</td>
                    </tr>

                    <tr>
                        <th>Số điện thoại</th>

                        <td>
                            <i class="bi bi-telephone me-1"></i>
                            {{ $yeuCau->sdt_lien_he }}
                        </td>
                    </tr>

                    <tr>
                        <th>Người cần hỗ trợ</th>

                        <td>
                            {{ $yeuCau->nguoi_can_ho_tro
                                ?? 'Chưa xác định' }}
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>


    <!-- THÔNG TIN TIẾP NHẬN -->
    <div class="col-lg-6">

        <div class="card card-outline card-primary">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="bi bi-headset me-2"></i>

                    Thông tin tiếp nhận

                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <tr>
                        <th style="width: 40%;">
                            Mã yêu cầu
                        </th>

                        <td>#{{ $yeuCau->ma_yeu_cau }}</td>
                    </tr>

                    <tr>
                        <th>Nhân viên tiếp nhận</th>

                        <td>
                            {{ $yeuCau->nhanVienDieuPhoi?->ho_ten
                                ?? 'Chưa xác định' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Thời gian tiếp nhận</th>

                        <td>
                            {{ $dinhDangNgay(
                                $yeuCau->thoi_gian_tiep_nhan
                            ) }}
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- THÔNG TIN YÊU CẦU CẤP CỨU -->
<div class="card card-outline card-danger">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-heart-pulse me-2"></i>

            Nội dung yêu cầu cấp cứu

        </h3>

    </div>

    <div class="card-body">

        <div class="mb-3">

            <strong>

                <i class="bi bi-geo-alt text-danger me-1"></i>

                Địa điểm đón

            </strong>

            <div class="border rounded p-3 mt-2">

                {{ $yeuCau->dia_diem_don }}

            </div>

        </div>

        <div class="mb-3">

            <strong>Tình trạng ban đầu</strong>

            <div class="border rounded p-3 mt-2"
                 style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $yeuCau->tinh_trang_ban_dau }}</div>

        </div>

        <div>

            <strong>Ghi chú bổ sung</strong>

            <div class="border rounded p-3 mt-2"
                 style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $yeuCau->ghi_chu ?? 'Không có ghi chú' }}</div>

        </div>

    </div>

</div>


<!-- THÔNG TIN CHUYẾN CẤP CỨU -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-truck me-2"></i>

            Thông tin chuyến cấp cứu

        </h3>

    </div>

    <div class="card-body">

        @if ($chuyen)

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <tr>

                        <th style="width: 35%;">
                            Mã chuyến cấp cứu
                        </th>

                        <td>#{{ $chuyen->ma_chuyen }}</td>

                    </tr>

                    <tr>

                        <th>Trạng thái chuyến</th>

                        <td>

                            <span class="badge text-bg-{{ $mauTrangThai[$chuyen->trang_thai_chuyen] ?? 'secondary' }}">

                                {{ $trangThaiChuyen[$chuyen->trang_thai_chuyen]
                                    ?? $chuyen->trang_thai_chuyen }}

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <th>Thời gian bắt đầu</th>

                        <td>
                            {{ $dinhDangNgay(
                                $chuyen->thoi_gian_bat_dau
                            ) }}
                        </td>

                    </tr>

                    <tr>

                        <th>Thời gian kết thúc</th>

                        <td>
                            {{ $dinhDangNgay(
                                $chuyen->thoi_gian_hoan_thanh
                            ) }}
                        </td>

                    </tr>

                    <tr>

                        <th>Ghi chú chuyến</th>

                        <td style="white-space: pre-wrap;">{{ $chuyen->ghi_chu ?? 'Không có ghi chú' }}</td>

                    </tr>

                </table>

            </div>

        @elseif ($yeuCau->trang_thai_yeu_cau === 'CHO_PHAN_CONG')

            <div class="text-center py-4">

                <i class="bi bi-hourglass-split text-warning"
                   style="font-size: 50px;"></i>

                <h5 class="mt-3">

                    Yêu cầu đang chờ phân công

                </h5>

                <p class="text-muted mb-0">

                    Chưa có chuyến cấp cứu được tạo.

                </p>

            </div>

        @elseif ($yeuCau->trang_thai_yeu_cau === 'DA_HUY')

            <div class="alert alert-secondary mb-0">

                Yêu cầu đã hủy và không có chuyến cấp cứu liên kết.

            </div>

        @else

            <div class="alert alert-warning mb-0">

                Không tìm thấy chuyến cấp cứu liên kết.
                Cần kiểm tra tính nhất quán dữ liệu.

            </div>

        @endif

    </div>

</div>


<!-- NGUỒN LỰC ĐƯỢC PHÂN CÔNG -->
<div class="card card-outline card-success">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-calendar-check me-2"></i>

            Nguồn lực và lịch sử phân công

        </h3>

    </div>

    <div class="card-body">

        @forelse ($danhSachPhanCong as $phanCong)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2">

                    <h5>

                        Lượt phân công #{{ $phanCong->ma_phan_cong }}

                    </h5>

                    <span class="badge text-bg-{{ $mauPhanCong[$phanCong->trang_thai_phan_cong] ?? 'secondary' }}">

                        {{ $trangThaiPhanCong[$phanCong->trang_thai_phan_cong]
                            ?? $phanCong->trang_thai_phan_cong }}

                    </span>

                </div>

                <p class="text-muted small">

                    Thời gian phân công:
                    {{ $dinhDangNgay(
                        $phanCong->thoi_gian_phan_cong
                    ) }}

                </p>

                <div class="row g-3">

                    <!-- XE CẤP CỨU -->
                    <div class="col-lg-4">

                        <div class="border rounded p-3 h-100">

                            <i class="bi bi-truck text-primary fs-2"></i>

                            <h6 class="mt-2">Xe cấp cứu</h6>

                            <h5>
                                {{ $phanCong->bien_so_xe
                                    ?? 'Không tìm thấy' }}
                            </h5>

                            <div class="text-muted">

                                {{ $phanCong->loai_xe ?? '' }}

                            </div>

                        </div>

                    </div>


                    <!-- TÀI XẾ -->
                    <div class="col-lg-4">

                        <div class="border rounded p-3 h-100">

                            <i class="bi bi-person-vcard text-warning fs-2"></i>

                            <h6 class="mt-2">Tài xế</h6>

                            <h5>
                                {{ $phanCong->ten_tai_xe
                                    ?? 'Không tìm thấy' }}
                            </h5>

                            <div class="text-muted">

                                {{ $phanCong->sdt_tai_xe ?? '' }}

                            </div>

                        </div>

                    </div>


                    <!-- NHÂN VIÊN Y TẾ -->
                    <div class="col-lg-4">

                        <div class="border rounded p-3 h-100">

                            <i class="bi bi-heart-pulse text-success fs-2"></i>

                            <h6 class="mt-2">Nhân viên y tế</h6>

                            <h5>
                                {{ $phanCong->ten_nhan_vien_y_te
                                    ?? 'Không tìm thấy' }}
                            </h5>

                            <div class="text-muted">

                                {{ $phanCong->chuyen_mon ?? '' }}

                            </div>

                        </div>

                    </div>

                </div>

                <div class="mt-3">

                    <strong>Người thực hiện phân công:</strong>

                    {{ $phanCong->ten_dieu_phoi
                        ?? 'Chưa xác định' }}

                </div>

                <div class="mt-2">

                    <strong>Ghi chú:</strong>

                    {{ $phanCong->ghi_chu ?? 'Không có' }}

                </div>

            </div>

        @empty

            <div class="text-center text-muted py-3">

                <i class="bi bi-people fs-2"></i>

                <p class="mt-2 mb-0">

                    Chưa có dữ liệu phân công nguồn lực.

                </p>

            </div>

        @endforelse

    </div>

</div>


<!-- LỊCH SỬ TRẠNG THÁI CHUYẾN -->
<div class="card card-outline card-info">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-clock-history me-2"></i>

            Tiến trình thực hiện chuyến cấp cứu

        </h3>

    </div>

    <div class="card-body">

        @forelse ($lichSuTrangThai as $lichSu)

            <div class="d-flex gap-3 mb-3 pb-3 border-bottom">

                <div>

                    <i class="bi bi-circle-fill text-{{ $mauTrangThai[$lichSu->trang_thai_moi] ?? 'secondary' }}"></i>

                </div>

                <div class="flex-grow-1">

                    <div class="d-flex justify-content-between
                                flex-wrap gap-2">

                        <strong>

                            @if ($lichSu->trang_thai_cu)

                                {{ $trangThaiChuyen[$lichSu->trang_thai_cu]
                                    ?? $lichSu->trang_thai_cu }}

                                <i class="bi bi-arrow-right mx-1"></i>

                            @endif

                            <span class="badge text-bg-{{ $mauTrangThai[$lichSu->trang_thai_moi] ?? 'secondary' }}">

                                {{ $trangThaiChuyen[$lichSu->trang_thai_moi]
                                    ?? $lichSu->trang_thai_moi }}

                            </span>

                        </strong>

                        <span class="text-muted small">

                            {{ $dinhDangNgay(
                                $lichSu->thoi_gian_cap_nhat
                            ) }}

                        </span>

                    </div>

                    <div class="small text-muted mt-2">

                        Người cập nhật:

                        {{ $lichSu->ten_dang_nhap
                            ?? 'Chưa xác định' }}

                    </div>

                    @if ($lichSu->noi_dung_ghi_chu)

                        <div class="mt-2"
                             style="white-space: pre-wrap;">{{ $lichSu->noi_dung_ghi_chu }}</div>

                    @endif

                </div>

            </div>

        @empty

            <div class="text-center text-muted py-3">

                <i class="bi bi-clock-history fs-2"></i>

                <p class="mt-2 mb-0">

                    Chưa có lịch sử trạng thái chuyến cấp cứu.

                </p>

            </div>

        @endforelse

    </div>

</div>


<!-- NÚT THAO TÁC -->
<div class="card">

    <div class="card-body d-flex justify-content-end
                gap-2 flex-wrap">

        <a href="{{ route('yeu-cau-cap-cuu.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Quay lại danh sách

        </a>

        @if (
            $yeuCau->trang_thai_yeu_cau === 'CHO_PHAN_CONG'
            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC'
        )

            <!-- Chỉnh sửa yêu cầu -->
            <a href="{{ route('yeu-cau-cap-cuu.edit', $yeuCau->ma_yeu_cau) }}"
            class="btn btn-warning">

                <i class="bi bi-pencil-square me-1"></i>

                Chỉnh sửa yêu cầu

            </a>

            <!-- Sẽ kích hoạt ở bước phân công -->
            <!-- Phân công chuyến cấp cứu -->
            <a href="{{ route('phan-cong.create', $yeuCau->ma_yeu_cau) }}"
            class="btn btn-success">

                <i class="bi bi-calendar-check me-1"></i>

                Phân công chuyến

            </a>
            <!-- Hủy yêu cầu cấp cứu -->
            <a href="{{ route('yeu-cau-cap-cuu.huy-form', $yeuCau->ma_yeu_cau) }}"
            class="btn btn-danger">

                <i class="bi bi-x-circle me-1"></i>

                Hủy yêu cầu

            </a>
        @endif

    </div>

</div>

@endsection