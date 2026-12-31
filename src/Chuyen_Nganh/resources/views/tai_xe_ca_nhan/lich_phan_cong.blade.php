@extends('layouts.app')

@section('title', 'Lịch phân công cá nhân')

@section('page-title', 'Lịch phân công cá nhân')

@section('content')

@php
    $tenTrangThai = [
        'SAN_SANG' => 'Sẵn sàng',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauTrangThai = [
        'SAN_SANG' => 'success',
        'DANG_THUC_HIEN' => 'primary',
        'TAM_NGHI' => 'warning',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

    $tenTrangThaiChuyen = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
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

    $tenKyThuat = [
        'BINH_THUONG' => 'Bình thường',
        'CAN_KIEM_TRA' => 'Cần kiểm tra',
        'HU_HONG' => 'Hư hỏng'
    ];

    $dinhDangNgay = function ($ngay) {
        return $ngay
            ? \Carbon\Carbon::parse($ngay)->format('d/m/Y H:i')
            : 'Chưa ghi nhận';
    };

    $soPhanCong = $danhSachPhanCong->count();
@endphp


<!-- THÔNG TIN TÀI XẾ -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>
                <h5 class="fw-bold mb-2">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ $taiXe->ho_ten }}
                </h5>

                <div class="text-muted">
                    Mã tài xế: #{{ $taiXe->ma_tai_xe }}
                </div>
            </div>

            <span class="badge fs-6 text-bg-{{ $mauTrangThai[$taiXe->trang_thai_lam_viec] ?? 'secondary' }}">

                {{ $tenTrangThai[$taiXe->trang_thai_lam_viec]
                    ?? $taiXe->trang_thai_lam_viec }}

            </span>

        </div>

    </div>

</div>


<!-- THỐNG KÊ -->
<div class="row">

    <div class="col-md-6">

        <div class="small-box text-bg-primary">

            <div class="inner">
                <h3>{{ $soPhanCong }}</h3>
                <p>Phân công đang hiệu lực</p>
            </div>

            <i class="small-box-icon bi bi-calendar-check"></i>

        </div>

    </div>

    <div class="col-md-6">

        <div class="small-box text-bg-{{ $soPhanCong === 0 && $taiXe->trang_thai_lam_viec === 'SAN_SANG' ? 'success' : 'secondary' }}">

            <div class="inner">

                <h3 class="fs-5">
                    {{ $soPhanCong === 0
                        && $taiXe->trang_thai_lam_viec === 'SAN_SANG'
                        ? 'Có thể nhận chuyến'
                        : 'Chưa thể nhận chuyến' }}
                </h3>

                <p>Khả năng nhận nhiệm vụ mới</p>

            </div>

            <i class="small-box-icon bi bi-truck"></i>

        </div>

    </div>

</div>


<!-- CẢNH BÁO DỮ LIỆU -->
@if (
    $soPhanCong > 1
    || (
        $soPhanCong > 0
        && $taiXe->trang_thai_lam_viec !== 'DANG_THUC_HIEN'
    )
    || (
        $soPhanCong === 0
        && $taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
    )
)

    <div class="alert alert-danger">

        <i class="bi bi-exclamation-triangle me-2"></i>

        Dữ liệu trạng thái hoặc phân công không nhất quán.
        Vui lòng liên hệ nhân viên điều phối để kiểm tra.

    </div>

@endif


<!-- DANH SÁCH NHIỆM VỤ -->
@forelse ($danhSachPhanCong as $phanCong)

    <div class="card card-outline card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-calendar-check me-2"></i>

                Nhiệm vụ cấp cứu #{{ $phanCong->ma_chuyen }}

            </h3>

        </div>

        <div class="card-body">

            <div class="d-flex flex-wrap gap-2 mb-3">

                <span class="badge text-bg-info fs-6">

                    {{ $tenTrangThaiChuyen[$phanCong->trang_thai_chuyen]
                        ?? 'Cần kiểm tra' }}

                </span>

                <span class="badge text-bg-{{ $mauUuTien[$phanCong->muc_do_uu_tien] ?? 'secondary' }} fs-6">

                    {{ $tenUuTien[$phanCong->muc_do_uu_tien]
                        ?? 'Chưa xác định' }}

                </span>

            </div>

            <!-- CẢNH BÁO KỸ THUẬT -->
            @if ($phanCong->tinh_trang_ky_thuat !== 'BINH_THUONG')

                <div class="alert alert-warning">
                    Xe cần được kiểm tra hoặc xử lý kỹ thuật.
                    Vui lòng liên hệ điều phối viên.
                </div>

            @endif

            <!-- CẢNH BÁO TRẠNG THÁI CHUYẾN -->
            @if (
                !in_array($phanCong->trang_thai_chuyen, [
                    'DA_PHAN_CONG',
                    'DANG_DI_CHUYEN',
                    'DA_DEN_NOI',
                    'DANG_VAN_CHUYEN'
                ], true)
                || $phanCong->trang_thai_xe !== 'DANG_THUC_HIEN'
                || $phanCong->ma_yeu_cau === null
                || $phanCong->trang_thai_yeu_cau !== (
                    $phanCong->trang_thai_chuyen === 'DA_PHAN_CONG'
                        ? 'DA_PHAN_CONG'
                        : 'DANG_THUC_HIEN'
                )
            )

                <div class="alert alert-danger">
                    Thông tin chuyến hoặc xe không nhất quán.
                    Vui lòng liên hệ điều phối viên.
                </div>

            @endif
            
            @include('partials.xac_nhan_phan_cong')
            @include('partials.tien_trinh_tai_xe')
            <div class="row g-3">

                <!-- THÔNG TIN NHIỆM VỤ -->
                <div class="col-lg-6">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            <i class="bi bi-clipboard-pulse me-2"></i>
                            Thông tin nhiệm vụ
                        </h6>

                        <hr>

                        <p>
                            Mã yêu cầu:
                            #{{ $phanCong->ma_yeu_cau }}
                        </p>

                        <p>
                            <strong>Địa điểm đón:</strong><br>
                            {{ $phanCong->dia_diem_don }}
                        </p>

                        <p>
                            Người liên hệ:
                            {{ $phanCong->nguoi_lien_he }}
                        </p>

                        <p>
                            Số điện thoại:
                            {{ $phanCong->sdt_lien_he }}
                        </p>

                        <p>
                            Thời gian phân công:
                            {{ $dinhDangNgay(
                                $phanCong->thoi_gian_phan_cong
                            ) }}
                        </p>

                        <p class="mb-0">
                            Thời gian bắt đầu:
                            {{ $dinhDangNgay(
                                $phanCong->thoi_gian_bat_dau
                            ) }}
                        </p>

                    </div>

                </div>


                <!-- XE CẤP CỨU -->
                <div class="col-lg-6">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            <i class="bi bi-truck me-2"></i>
                            Xe được phân công
                        </h6>

                        <hr>

                        <p>
                            Biển số:
                            <strong>{{ $phanCong->bien_so_xe }}</strong>
                        </p>

                        <p>
                            Loại xe:
                            {{ $phanCong->loai_xe }}
                        </p>

                        <p>
                            Tình trạng kỹ thuật:
                            {{ $tenKyThuat[$phanCong->tinh_trang_ky_thuat]
                                ?? 'Chưa xác định' }}
                        </p>

                    </div>

                </div>


                <!-- NHÂN VIÊN Y TẾ -->
                <div class="col-lg-6">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            <i class="bi bi-heart-pulse me-2"></i>
                            Nhân viên y tế đi cùng
                        </h6>

                        <hr>

                        <p>
                            Họ tên:
                            {{ $phanCong->ten_nhan_vien_y_te }}
                        </p>

                        <p class="mb-0">
                            SĐT:
                            {{ $phanCong->sdt_nhan_vien_y_te }}
                        </p>

                    </div>

                </div>


                <!-- ĐIỀU PHỐI VIÊN -->
                <div class="col-lg-6">

                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            <i class="bi bi-headset me-2"></i>
                            Nhân viên thực hiện phân công
                        </h6>

                        <hr>

                        <p>
                            Họ tên:
                            {{ $phanCong->ten_dieu_phoi }}
                        </p>

                        <p class="mb-0">
                            SĐT:
                            {{ $phanCong->sdt_dieu_phoi }}
                        </p>

                    </div>

                </div>

            </div>

            <div class="mt-3">

                <strong>Ghi chú phân công:</strong>

                <div class="border rounded p-3 mt-2"
                     style="white-space: pre-wrap;">{{ $phanCong->ghi_chu_phan_cong ?? 'Không có ghi chú' }}</div>

            </div>

        </div>

    </div>

@empty

    <div class="card">

        <div class="card-body text-center py-5">

            <i class="bi bi-calendar-x fs-1 text-muted"></i>

            <h5 class="mt-3">
                Chưa có nhiệm vụ được phân công
            </h5>

            <p class="text-muted mb-0">
                Nhiệm vụ mới sẽ được hiển thị tại đây
                sau khi điều phối viên thực hiện phân công.
            </p>

        </div>

    </div>

@endforelse

@endsection