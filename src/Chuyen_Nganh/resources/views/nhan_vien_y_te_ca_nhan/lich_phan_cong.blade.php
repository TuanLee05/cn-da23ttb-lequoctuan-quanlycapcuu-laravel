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
------------------------------
@if (session('success'))

    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>

@endif

@if ($errors->any())

    <div class="alert alert-danger">

        @foreach ($errors->all() as $error)

            <div>
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $error }}
            </div>

        @endforeach

    </div>

@endif
-----------------------


<!-- THÔNG TIN NHÂN VIÊN Y TẾ -->
<div class="card card-outline card-primary">
    <div class="card-body">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ $nhanVienYTe->ho_ten }}
                </h5>

                <div class="text-muted">
                    Mã nhân viên: #{{ $nhanVienYTe->ma_nv_y_te }}
                </div>

                <div class="text-muted">
                    Chuyên môn: {{ $nhanVienYTe->chuyen_mon }}
                </div>
            </div>

            <span class="badge fs-6 text-bg-{{ $mauTrangThai[$nhanVienYTe->trang_thai_lam_viec] ?? 'secondary' }}">
                {{ $tenTrangThai[$nhanVienYTe->trang_thai_lam_viec]
                    ?? $nhanVienYTe->trang_thai_lam_viec }}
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
        <div class="small-box text-bg-{{ $soPhanCong === 0 && $nhanVienYTe->trang_thai_lam_viec === 'SAN_SANG' ? 'success' : 'secondary' }}">

            <div class="inner">
                <h3 class="fs-5">
                    {{ $soPhanCong === 0
                        && $nhanVienYTe->trang_thai_lam_viec === 'SAN_SANG'
                        ? 'Có thể nhận chuyến'
                        : 'Chưa thể nhận chuyến' }}
                </h3>

                <p>Khả năng nhận nhiệm vụ mới</p>
            </div>

            <i class="small-box-icon bi bi-heart-pulse"></i>

        </div>
    </div>

</div>


<!-- CẢNH BÁO DỮ LIỆU -->
@if (
    $soPhanCong > 1
    || (
        $soPhanCong > 0
        && $nhanVienYTe->trang_thai_lam_viec !== 'DANG_THUC_HIEN'
    )
    || (
        $soPhanCong === 0
        && $nhanVienYTe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
    )
)
    <div class="alert alert-danger">
        Dữ liệu phân công hoặc trạng thái không nhất quán.
        Vui lòng liên hệ nhân viên điều phối.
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

                <span class="badge fs-6 text-bg-{{ $mauUuTien[$phanCong->muc_do_uu_tien] ?? 'secondary' }}">
                    {{ $tenUuTien[$phanCong->muc_do_uu_tien]
                        ?? 'Chưa xác định' }}
                </span>

            </div>

            @if (
                !isset($tenTrangThaiChuyen[$phanCong->trang_thai_chuyen])
                || $phanCong->trang_thai_xe !== 'DANG_THUC_HIEN'
                || $phanCong->trang_thai_yeu_cau !== (
                    $phanCong->trang_thai_chuyen === 'DA_PHAN_CONG'
                        ? 'DA_PHAN_CONG'
                        : 'DANG_THUC_HIEN'
                )
            )
                <div class="alert alert-danger">
                    Dữ liệu chuyến chưa nhất quán.
                    Vui lòng liên hệ điều phối viên.
                </div>
            @endif

            @if ($phanCong->tinh_trang_ky_thuat !== 'BINH_THUONG')
                <div class="alert alert-warning">
                    Xe có vấn đề kỹ thuật hoặc chưa xác định được
                    tình trạng. Vui lòng liên hệ điều phối viên.
                </div>
            @endif

            @include('partials.xac_nhan_phan_cong')
            <div class="row g-3">

                <!-- THÔNG TIN NGƯỜI CẦN HỖ TRỢ -->
                <div class="col-lg-6">
                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold text-primary">
                            <i class="bi bi-heart-pulse me-2"></i>
                            Thông tin người cần hỗ trợ
                        </h6>

                        <hr>

                        <p>
                            Họ tên:
                            <strong>
                                {{ $phanCong->nguoi_can_ho_tro
                                    ?? 'Chưa xác định' }}
                            </strong>
                        </p>

                        <p>
                            <strong>Tình trạng ban đầu:</strong>
                        </p>

                        <div class="border rounded p-2 mb-3"
                             style="white-space: pre-wrap;">{{ $phanCong->tinh_trang_ban_dau }}</div>

                        <p>
                            Người liên hệ:
                            {{ $phanCong->nguoi_lien_he }}
                        </p>

                        <p class="mb-0">
                            SĐT: {{ $phanCong->sdt_lien_he }}
                        </p>

                    </div>
                </div>


                <!-- THÔNG TIN NHIỆM VỤ -->
                <div class="col-lg-6">
                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold text-primary">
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
                            Thời gian phân công:
                            {{ $dinhDangNgay(
                                $phanCong->thoi_gian_phan_cong
                            ) }}
                        </p>

                        <p>
                            Thời gian bắt đầu:
                            {{ $dinhDangNgay(
                                $phanCong->thoi_gian_bat_dau
                            ) }}
                        </p>

                        <p class="mb-0">
                            Ghi chú yêu cầu:
                            {{ $phanCong->ghi_chu_yeu_cau
                                ?? 'Không có' }}
                        </p>

                    </div>
                </div>


                <!-- XE VÀ TÀI XẾ -->
                <div class="col-lg-6">
                    <div class="border rounded p-3 h-100">

                        <h6 class="fw-bold">
                            <i class="bi bi-truck me-2"></i>
                            Xe cấp cứu và tài xế đi cùng
                        </h6>

                        <hr>

                        <p>
                            Biển số:
                            <strong>
                                {{ $phanCong->bien_so_xe }}
                            </strong>
                        </p>

                        <p>Loại xe: {{ $phanCong->loai_xe }}</p>

                        <p>
                            Tình trạng kỹ thuật:
                            {{ $tenKyThuat[$phanCong->tinh_trang_ky_thuat]
                                ?? 'Chưa xác định' }}
                        </p>

                        <p>
                            Tài xế: {{ $phanCong->ten_tai_xe }}
                        </p>

                        <p class="mb-0">
                            SĐT: {{ $phanCong->sdt_tai_xe }}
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
                            Họ tên: {{ $phanCong->ten_dieu_phoi }}
                        </p>

                        <p>
                            SĐT: {{ $phanCong->sdt_dieu_phoi }}
                        </p>

                    </div>
                </div>

            </div>

            <div class="mt-3">
                <strong>Ghi chú phân công:</strong>

                <div class="border rounded p-3 mt-2"
                     style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $phanCong->ghi_chu_phan_cong ?? 'Không có ghi chú' }}</div>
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
                Nhiệm vụ mới sẽ xuất hiện tại đây sau khi
                điều phối viên thực hiện phân công.
            </p>

        </div>
    </div>

@endforelse

@endsection