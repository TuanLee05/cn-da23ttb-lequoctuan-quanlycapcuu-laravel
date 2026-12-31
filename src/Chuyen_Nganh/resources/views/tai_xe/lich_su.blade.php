@extends('layouts.app')

@section('title', 'Lịch sử chuyến cấp cứu')

@section('page-title', 'Lịch sử chuyến cấp cứu của tài xế')

@section('content')

@php

    $trangThaiPhanCong = [
        'DANG_HIEU_LUC' => 'Đang hiệu lực',
        'DA_THAY_THE' => 'Đã thay thế',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    $mauPhanCong = [
        'DANG_HIEU_LUC' => 'warning',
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

    $mauTrangThaiChuyen = [
        'CHO_PHAN_CONG' => 'secondary',
        'DA_PHAN_CONG' => 'primary',
        'DANG_DI_CHUYEN' => 'info',
        'DA_DEN_NOI' => 'info',
        'DANG_VAN_CHUYEN' => 'warning',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    $trangThaiTaiXe = [
        'SAN_SANG' => 'Sẵn sàng',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

@endphp

<!-- THÔNG TIN TÀI XẾ -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-person-circle text-primary"
               style="font-size: 65px;"></i>

            <div>

                <h4 class="fw-bold mb-1">
                    {{ $taiXe->ho_ten }}
                </h4>

                <p class="mb-1 text-muted">
                    Mã tài xế: {{ $taiXe->ma_tai_xe }}
                    |
                    Tài khoản:
                    {{ $taiXe->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}
                </p>

                <p class="mb-0">
                    Trạng thái:
                    <strong>
                        {{ $trangThaiTaiXe[$taiXe->trang_thai_lam_viec]
                            ?? $taiXe->trang_thai_lam_viec }}
                    </strong>
                </p>

            </div>

        </div>

    </div>

</div>

<!-- THỐNG KÊ LƯỢT PHÂN CÔNG -->
<div class="row">

    @foreach ([
        [$tongLuot, 'Tổng lượt phân công', 'primary', 'truck'],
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
            Danh sách lịch sử phân công

        </h3>

    </div>

    <div class="card-body">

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

        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('tai-xe.lich-su', $taiXe->ma_tai_xe) }}"
              method="GET"
              class="row g-3 mb-4">

            <!-- Tìm kiếm -->
            <div class="col-lg-4 col-md-6">

                <label class="form-label">
                    Tìm kiếm
                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       placeholder="Mã chuyến, biển số xe, nhân viên..."
                       value="{{ request('tim_kiem') }}">

            </div>

            <!-- Trạng thái phân công -->
            <div class="col-lg-4 col-md-6">

                <label class="form-label">
                    Trạng thái phân công
                </label>

                <select name="trang_thai"
                        class="form-select">

                    <option value="">Tất cả trạng thái</option>

                    @foreach ($trangThaiPhanCong as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('trang_thai') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Từ ngày -->
            <div class="col-lg-2 col-md-6">

                <label class="form-label">
                    Từ ngày
                </label>

                <input type="date"
                       name="tu_ngay"
                       class="form-control"
                       value="{{ request('tu_ngay') }}">

            </div>

            <!-- Đến ngày -->
            <div class="col-lg-2 col-md-6">

                <label class="form-label">
                    Đến ngày
                </label>

                <input type="date"
                       name="den_ngay"
                       class="form-control"
                       value="{{ request('den_ngay') }}">

            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-12 d-flex justify-content-end gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm

                </button>

                <a href="{{ route('tai-xe.lich-su', $taiXe->ma_tai_xe) }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-repeat me-1"></i>
                    Đặt lại

                </a>

            </div>

        </form>

        <p class="text-muted small">
            Khoảng thời gian tìm kiếm được tính
            theo ngày phân công chuyến cấp cứu.
        </p>

        <!-- BẢNG LỊCH SỬ -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>Mã phân công</th>
                        <th>Mã chuyến</th>
                        <th>Biển số xe</th>
                        <th>Nhân viên y tế</th>
                        <th>Điều phối viên</th>
                        <th>Địa điểm đón</th>
                        <th>Thời gian phân công</th>
                        <th>Thời gian bắt đầu chuyến</th>
                        <th>Thời gian hoàn thành chuyến</th>
                        <th>Trạng thái chuyến</th>
                        <th>Trạng thái phân công</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($lichSuChuyen as $chuyen)

                        <tr>

                            <td>
                                {{ $chuyen->ma_phan_cong }}
                            </td>

                            <td>
                                <strong>
                                    #{{ $chuyen->ma_chuyen }}
                                </strong>
                            </td>

                            <td>
                                {{ $chuyen->bien_so_xe ?? 'Chưa có' }}
                            </td>

                            <td>
                                {{ $chuyen->ten_nhan_vien_y_te ?? 'Chưa có' }}
                            </td>

                            <td>
                                {{ $chuyen->ten_dieu_phoi_vien ?? 'Chưa có' }}
                            </td>

                            <td style="min-width: 180px;">
                                {{ $chuyen->dia_diem_don ?? 'Chưa cập nhật' }}
                            </td>

                            <td class="text-nowrap">

                                {{ $chuyen->thoi_gian_phan_cong
                                    ? \Carbon\Carbon::parse(
                                        $chuyen->thoi_gian_phan_cong
                                    )->format('d/m/Y H:i')
                                    : 'Chưa cập nhật' }}

                            </td>

                            <td class="text-nowrap">

                                {{ $chuyen->thoi_gian_bat_dau
                                    ? \Carbon\Carbon::parse(
                                        $chuyen->thoi_gian_bat_dau
                                    )->format('d/m/Y H:i')
                                    : 'Chưa bắt đầu' }}

                            </td>

                            <td class="text-nowrap">

                                {{ $chuyen->thoi_gian_hoan_thanh
                                    ? \Carbon\Carbon::parse(
                                        $chuyen->thoi_gian_hoan_thanh
                                    )->format('d/m/Y H:i')
                                    : 'Chưa ghi nhận' }}

                            </td>

                            <!-- Trạng thái chuyến -->
                            <td>

                                <span class="badge text-bg-{{ $mauTrangThaiChuyen[$chuyen->trang_thai_chuyen] ?? 'secondary' }}">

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

                            <td style="min-width: 120px;">
                                {{ $chuyen->ghi_chu_phan_cong ?? 'Không có' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="12"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox"
                                   style="font-size: 40px;"></i>

                                <p class="mt-2 mb-0">
                                    Không tìm thấy lịch sử phân công phù hợp.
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

    <!-- NÚT QUAY LẠI -->
    <div class="card-footer d-flex justify-content-end gap-2">

        <a href="{{ route('tai-xe.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-list-ul me-1"></i>
            Danh sách tài xế

        </a>

        <a href="{{ route('tai-xe.show', $taiXe->ma_tai_xe) }}"
           class="btn btn-primary">

            <i class="bi bi-arrow-left me-1"></i>
            Quay lại chi tiết tài xế

        </a>

    </div>

</div>

@endsection