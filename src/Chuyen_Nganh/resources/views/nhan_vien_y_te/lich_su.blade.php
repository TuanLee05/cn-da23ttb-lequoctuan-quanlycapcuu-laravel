@extends('layouts.app')

@section('title', 'Lịch sử chuyến cấp cứu')

@section('page-title', 'Lịch sử chuyến cấp cứu của nhân viên y tế')

@section('content')

@php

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

    $trangThaiChuyen = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    $mauChuyen = [
        'CHO_PHAN_CONG' => 'secondary',
        'DA_PHAN_CONG' => 'primary',
        'DANG_DI_CHUYEN' => 'warning',
        'DA_DEN_NOI' => 'info',
        'DANG_VAN_CHUYEN' => 'warning',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    $trangThaiNhanVien = [
        'SAN_SANG' => 'Sẵn sàng',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauNhanVien = [
        'SAN_SANG' => 'success',
        'DANG_THUC_HIEN' => 'warning',
        'TAM_NGHI' => 'info',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

@endphp

<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        @foreach ($errors->all() as $error)

            <div>
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ $error }}
            </div>

        @endforeach

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif

<!-- THÔNG TIN NHÂN VIÊN Y TẾ -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-2 text-center">

                <i class="bi bi-person-circle text-primary"
                   style="font-size: 90px;"></i>

            </div>

            <div class="col-md-5">

                <h4 class="fw-bold">

                    {{ $nhanVien->ho_ten }}

                </h4>

                <p class="mb-2">

                    <strong>Mã nhân viên:</strong>
                    {{ $nhanVien->ma_nv_y_te }}

                </p>

                <p class="mb-2">

                    <strong>Chuyên môn:</strong>
                    {{ $nhanVien->chuyen_mon }}

                </p>

                <p class="mb-2">

                    <strong>Số điện thoại:</strong>
                    {{ $nhanVien->so_dien_thoai }}

                </p>

            </div>

            <div class="col-md-5">

                <p class="mb-2">

                    <strong>Tên đăng nhập:</strong>

                    {{ $nhanVien->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}

                </p>

                <p class="mb-2">

                    <strong>Trạng thái làm việc:</strong>

                    <span class="badge text-bg-{{ $mauNhanVien[$nhanVien->trang_thai_lam_viec] ?? 'secondary' }}">

                        {{ $trangThaiNhanVien[$nhanVien->trang_thai_lam_viec]
                            ?? $nhanVien->trang_thai_lam_viec }}

                    </span>

                </p>

                <p class="mb-2">

                    <strong>Trạng thái tài khoản:</strong>

                    @if (!$nhanVien->taiKhoan)

                        <span class="badge text-bg-secondary">
                            Chưa có tài khoản
                        </span>

                    @elseif ($nhanVien->taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG')

                        <span class="badge text-bg-success">
                            Hoạt động
                        </span>

                    @else

                        <span class="badge text-bg-danger">
                            Bị khóa
                        </span>

                    @endif

                </p>

            </div>

        </div>

    </div>

</div>

<!-- THỐNG KÊ LƯỢT PHÂN CÔNG -->
<div class="row">

    @foreach ([
        [$tongLuot, 'Tổng lượt phân công', 'primary', 'clipboard-data'],
        [$luotHoanThanh, 'Hoàn thành', 'success', 'check-circle'],
        [$luotHieuLuc, 'Đang hiệu lực', 'warning', 'activity'],
        [$luotDaHuy, 'Đã hủy', 'danger', 'x-circle'],
        [$luotThayThe, 'Đã thay thế', 'secondary', 'arrow-repeat']
    ] as $item)

        <div class="col-lg col-md-4 col-6">

            <div class="small-box text-bg-{{ $item[2] }}">

                <div class="inner">

                    <h3>{{ $item[0] }}</h3>

                    <p>{{ $item[1] }}</p>

                </div>

                <i class="small-box-icon bi bi-{{ $item[3] }}"></i>

            </div>

        </div>

    @endforeach

</div>

<!-- DANH SÁCH LỊCH SỬ -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-clock-history me-2"></i>

            Lịch sử chuyến cấp cứu

        </h3>

    </div>

    <div class="card-body">

        <!-- BỘ LỌC TÌM KIẾM -->
        <form action="{{ route('nhan-vien-y-te.lich-su', $nhanVien->ma_nv_y_te) }}"
              method="GET"
              class="row g-3 mb-4">

            <!-- Tìm kiếm -->
            <div class="col-md-6">

                <label class="form-label">
                    Tìm kiếm lịch sử
                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       value="{{ request('tim_kiem') }}"
                       placeholder="Mã chuyến, biển số xe, tài xế, điều phối viên, địa điểm...">

            </div>

            <!-- Trạng thái phân công -->
            <div class="col-md-6">

                <label class="form-label">
                    Trạng thái phân công
                </label>

                <select name="trang_thai"
                        class="form-select">

                    <option value="">
                        Tất cả trạng thái
                    </option>

                    @foreach ($trangThaiPhanCong as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('trang_thai') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Từ ngày -->
            <div class="col-md-4">

                <label class="form-label">
                    Từ ngày
                </label>

                <input type="date"
                       name="tu_ngay"
                       class="form-control"
                       value="{{ request('tu_ngay') }}">

            </div>

            <!-- Đến ngày -->
            <div class="col-md-4">

                <label class="form-label">
                    Đến ngày
                </label>

                <input type="date"
                       name="den_ngay"
                       class="form-control"
                       value="{{ request('den_ngay') }}">

            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-md-4 d-flex align-items-end gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm

                </button>

                <a href="{{ route('nhan-vien-y-te.lich-su', $nhanVien->ma_nv_y_te) }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-repeat me-1"></i>
                    Đặt lại

                </a>

            </div>

        </form>

        <!-- BẢNG LỊCH SỬ CHUYẾN -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle"
                   style="min-width: 1500px;">

                <thead>

                    <tr>

                        <th>Mã phân công</th>
                        <th>Mã chuyến</th>
                        <th>Biển số xe</th>
                        <th>Tài xế</th>
                        <th>Điều phối viên</th>
                        <th>Địa điểm đón</th>
                        <th>Thời gian phân công</th>
                        <th>Thời gian bắt đầu</th>
                        <th>Thời gian hoàn thành</th>
                        <th>Trạng thái chuyến</th>
                        <th>Trạng thái phân công</th>
                        <th>Ghi chú</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($lichSuChuyen as $chuyen)

                        <tr>

                            <!-- Mã phân công -->
                            <td>

                                #{{ $chuyen->ma_phan_cong }}

                            </td>

                            <!-- Mã chuyến -->
                            <td>

                                <strong>
                                    #{{ $chuyen->ma_chuyen }}
                                </strong>

                            </td>

                            <!-- Biển số xe -->
                            <td>

                                {{ $chuyen->bien_so_xe ?? 'Chưa có' }}

                            </td>

                            <!-- Tài xế -->
                            <td>

                                {{ $chuyen->ten_tai_xe ?? 'Chưa có' }}

                            </td>

                            <!-- Điều phối viên -->
                            <td>

                                {{ $chuyen->ten_dieu_phoi_vien ?? 'Chưa có' }}

                            </td>

                            <!-- Địa điểm đón -->
                            <td>

                                {{ $chuyen->dia_diem_don }}

                            </td>

                            <!-- Thời gian phân công -->
                            <td>

                                {{ $chuyen->thoi_gian_phan_cong
                                    ? \Carbon\Carbon::parse($chuyen->thoi_gian_phan_cong)->format('d/m/Y H:i')
                                    : 'Chưa cập nhật' }}

                            </td>

                            <!-- Thời gian bắt đầu -->
                            <td>

                                {{ $chuyen->thoi_gian_bat_dau
                                    ? \Carbon\Carbon::parse($chuyen->thoi_gian_bat_dau)->format('d/m/Y H:i')
                                    : 'Chưa bắt đầu' }}

                            </td>

                            <!-- Thời gian hoàn thành -->
                            <td>

                                {{ $chuyen->thoi_gian_hoan_thanh
                                    ? \Carbon\Carbon::parse($chuyen->thoi_gian_hoan_thanh)->format('d/m/Y H:i')
                                    : 'Chưa hoàn thành' }}

                            </td>

                            <!-- Trạng thái chuyến -->
                            <td>

                                <span class="badge text-bg-{{ $mauChuyen[$chuyen->trang_thai_chuyen] ?? 'secondary' }}">

                                    {{ $trangThaiChuyen[$chuyen->trang_thai_chuyen]
                                        ?? $chuyen->trang_thai_chuyen }}

                                </span>

                            </td>

                            <!-- Trạng thái phân công -->
                            <td>

                                <span class="badge text-bg-{{ $mauPhanCong[$chuyen->trang_thai_phan_cong] ?? 'secondary' }}">

                                    {{ $trangThaiPhanCong[$chuyen->trang_thai_phan_cong]
                                        ?? $chuyen->trang_thai_phan_cong }}

                                </span>

                            </td>

                            <!-- Ghi chú -->
                            <td>

                                {{ $chuyen->ghi_chu_phan_cong ?? 'Không có' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="12"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox fs-3"></i>

                                <p class="mt-2 mb-0">

                                    Không tìm thấy lịch sử chuyến cấp cứu phù hợp.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PHÂN TRANG -->
        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <span class="text-muted">

                Hiển thị {{ $lichSuChuyen->count() }}
                / {{ $lichSuChuyen->total() }} lượt phân công

            </span>

            {{ $lichSuChuyen->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

<!-- NÚT QUAY LẠI -->
<div class="card">

    <div class="card-body d-flex justify-content-end gap-2 flex-wrap">

        <a href="{{ route('nhan-vien-y-te.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Quay lại danh sách

        </a>

        <a href="{{ route('nhan-vien-y-te.show', $nhanVien->ma_nv_y_te) }}"
           class="btn btn-info">

            <i class="bi bi-person-vcard me-1"></i>

            Xem thông tin nhân viên

        </a>

    </div>

</div>

@endsection