@extends('layouts.app')

@section('title', 'Chi tiết lịch sử điều phối')
@section('page-title', 'Chi tiết lịch sử điều phối')

@section('content')

@php
    $tenPhanCong = [
        'DANG_HIEU_LUC' => 'Đang hiệu lực',
        'DA_THAY_THE' => 'Đã thay thế',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    $mauPhanCong = [
        'DANG_HIEU_LUC' => 'primary',
        'DA_THAY_THE' => 'warning',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    $tenUuTien = [
        'KHAN_CAP' => 'Khẩn cấp',
        'CAO' => 'Cao',
        'TRUNG_BINH' => 'Trung bình',
        'THAP' => 'Thấp'
    ];

    $tenYeuCau = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    $dinhDangNgay = function ($ngay) {
        return $ngay
            ? \Carbon\Carbon::parse($ngay)->format('d/m/Y H:i:s')
            : 'Chưa ghi nhận';
    };
@endphp

<!-- NÚT QUAY LẠI -->
<div class="mb-3">

    <a href="{{ route('lich-su-dieu-phoi.index') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Quay lại lịch sử điều phối

    </a>

</div>

<!-- 1. THÔNG TIN CHUYẾN -->
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-truck me-2"></i>
            Thông tin chuyến cấp cứu #{{ $chuyen->ma_chuyen }}
        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                @foreach ([
                    'Mã chuyến' => '#' . $chuyen->ma_chuyen,
                    'Mã yêu cầu' => '#' . $chuyen->ma_yeu_cau,
                    'Địa điểm đón' => $chuyen->dia_diem_don,
                    'Mức độ ưu tiên' => $tenUuTien[$chuyen->muc_do_uu_tien] ?? $chuyen->muc_do_uu_tien,
                    'Thời gian tiếp nhận' => $dinhDangNgay($chuyen->thoi_gian_tiep_nhan),
                    'Thời gian bắt đầu' => $dinhDangNgay($chuyen->thoi_gian_bat_dau),
                    'Thời gian hoàn thành' => $dinhDangNgay($chuyen->thoi_gian_hoan_thanh),
                    'Trạng thái yêu cầu' => $tenYeuCau[$chuyen->trang_thai_yeu_cau] ?? $chuyen->trang_thai_yeu_cau
                ] as $nhan => $giaTri)

                    <tr>
                        <th style="width: 35%;">
                            {{ $nhan }}
                        </th>

                        <td>{{ $giaTri ?? 'Chưa xác định' }}</td>
                    </tr>

                @endforeach

                <tr>
                    <th>Trạng thái chuyến</th>
                    <td>

                        <span class="badge fs-6 text-bg-{{
                            $chuyen->trang_thai_chuyen === 'HOAN_THANH'
                                ? 'success'
                                : ($chuyen->trang_thai_chuyen === 'DA_HUY'
                                    ? 'danger'
                                    : 'info')
                        }}">

                            {{ $tenTrangThaiChuyen[$chuyen->trang_thai_chuyen]
                                ?? $chuyen->trang_thai_chuyen }}

                        </span>

                    </td>
                </tr>

                <tr>
                    <th>Ghi chú chuyến</th>
                    <td style="white-space: pre-wrap;">{{ $chuyen->ghi_chu ?? 'Không có' }}</td>
                </tr>

            </table>

        </div>

    </div>

</div>

<!-- 2. LỊCH SỬ PHÂN CÔNG NGUỒN LỰC -->
<div class="card card-outline card-info">

    <div class="card-header">
        <h3 class="card-title">

            <i class="bi bi-people me-2"></i>

            Lịch sử phân công nguồn lực
            ({{ $danhSachPhanCong->count() }} lượt)

        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>Mã phân công</th>
                        <th>Xe cấp cứu</th>
                        <th>Tài xế</th>
                        <th>Nhân viên y tế</th>
                        <th>Điều phối viên</th>
                        <th>Thời gian phân công</th>
                        <th>Trạng thái phân công</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($danhSachPhanCong as $pc)

                        <tr>

                            <td>#{{ $pc->ma_phan_cong }}</td>

                            <td>{{ $pc->bien_so_xe ?? 'Chưa xác định' }}</td>

                            <td>{{ $pc->ten_tai_xe ?? 'Chưa xác định' }}</td>

                            <td>{{ $pc->ten_nhan_vien_y_te ?? 'Chưa xác định' }}</td>

                            <td>{{ $pc->ten_dieu_phoi ?? 'Chưa xác định' }}</td>

                            <td>
                                {{ $dinhDangNgay(
                                    $pc->thoi_gian_phan_cong
                                ) }}
                            </td>

                            <td>

                                <span class="badge text-bg-{{ $mauPhanCong[$pc->trang_thai_phan_cong] ?? 'secondary' }}">

                                    {{ $tenPhanCong[$pc->trang_thai_phan_cong]
                                        ?? $pc->trang_thai_phan_cong }}

                                </span>

                            </td>

                        </tr>

                        <tr>
                            <td colspan="7" class="small">

                                <strong>Ghi chú phân công #{{ $pc->ma_phan_cong }}:</strong>

                                <div class="mt-1"
                                     style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $pc->ghi_chu ?? 'Không có ghi chú' }}</div>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Chưa có dữ liệu phân công.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- 3. NHẬT KÝ ĐIỀU PHỐI -->
<div class="card card-outline card-warning">

    <div class="card-header">
        <h3 class="card-title">

            <i class="bi bi-clock-history me-2"></i>

            Nhật ký điều phối
            ({{ $lichSuDieuPhoi->count() }} bản ghi)

        </h3>
    </div>

    <div class="card-body">

        @forelse ($lichSuDieuPhoi as $ls)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2 mb-2">

                    <strong>
                        <i class="bi bi-headset me-1"></i>

                        {{ $ls->ten_dieu_phoi ?? 'Chưa xác định' }}
                    </strong>

                    <span class="small text-muted">

                        <i class="bi bi-clock me-1"></i>

                        {{ $dinhDangNgay(
                            $ls->thoi_gian_dieu_phoi
                        ) }}

                    </span>

                </div>

                <div class="small text-muted mb-2">

                    Nhật ký #{{ $ls->ma_lich_su_dp }}

                    @if ($ls->ma_phan_cong)
                        | Phân công #{{ $ls->ma_phan_cong }}
                    @endif

                </div>

                <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $ls->noi_dung_dieu_phoi }}</div>

                @if ($ls->ghi_chu)

                    <hr>

                    <div class="small">

                        <strong>Ghi chú:</strong>

                        <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $ls->ghi_chu }}</div>

                    </div>

                @endif

            </div>

        @empty

            <div class="text-center text-muted py-4">
                Chưa có nhật ký điều phối.
            </div>

        @endforelse

    </div>

</div>

<!-- 4. LỊCH SỬ TRẠNG THÁI CHUYẾN -->
<div class="card card-outline card-success">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-list-check me-2"></i>

            Tiến trình trạng thái chuyến

        </h3>

    </div>

    <div class="card-body">

        @forelse ($lichSuTrangThai as $ls)

            <div class="border-start border-primary border-3
                        ps-3 pb-4">

                <div class="small text-muted mb-2">

                    <i class="bi bi-clock me-1"></i>

                    {{ $dinhDangNgay($ls->thoi_gian_cap_nhat) }}

                </div>

                <div class="d-flex align-items-center
                            flex-wrap gap-2 mb-2">

                    <span class="badge text-bg-secondary">

                        {{ $tenTrangThaiChuyen[$ls->trang_thai_cu]
                            ?? ($ls->trang_thai_cu ?? 'Khởi tạo') }}

                    </span>

                    <i class="bi bi-arrow-right"></i>

                    <span class="badge text-bg-{{
                        $ls->trang_thai_moi === 'HOAN_THANH'
                            ? 'success'
                            : ($ls->trang_thai_moi === 'DA_HUY'
                                ? 'danger'
                                : 'primary')
                    }}">

                        {{ $tenTrangThaiChuyen[$ls->trang_thai_moi]
                            ?? $ls->trang_thai_moi }}

                    </span>

                </div>

                <div class="small mb-2">
                    Người cập nhật:
                    <strong>
                        {{ $ls->ten_dang_nhap ?? 'Chưa xác định' }}
                    </strong>
                </div>

                @if ($ls->noi_dung_ghi_chu)

                    <div class="border rounded p-2 small"
                         style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $ls->noi_dung_ghi_chu }}</div>

                @endif

            </div>

        @empty

            <div class="text-center text-muted py-4">
                Chưa có lịch sử thay đổi trạng thái.
            </div>

        @endforelse

    </div>

</div>

<!-- NÚT QUAY LẠI -->
<div class="text-end mb-3">

    <a href="{{ route('lich-su-dieu-phoi.index') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Quay lại danh sách

    </a>

</div>

@endsection