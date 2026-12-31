@extends('layouts.app')

@section('title', 'Chi tiết tài xế')

@section('page-title', 'Chi tiết tài xế')

@section('content')

@php

    $trangThai = [
        'SAN_SANG' => 'Sẵn sàng',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauTrangThai = [
        'SAN_SANG' => 'success',
        'DANG_THUC_HIEN' => 'warning',
        'TAM_NGHI' => 'info',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

    $gioiTinh = [
        'NAM' => 'Nam',
        'NU' => 'Nữ',
        'KHAC' => 'Khác'
    ];

@endphp

<!-- THỐNG KÊ CHUYẾN CẤP CỨU -->
<div class="row">

    @foreach ([
        [$tongChuyen, 'Tổng số chuyến', 'primary', 'truck'],
        [$chuyenHoanThanh, 'Hoàn thành', 'success', 'check-circle'],
        [$chuyenDangThucHien, 'Đang thực hiện / đã phân công', 'warning', 'activity'],
        [$chuyenDaHuy, 'Đã hủy', 'danger', 'x-circle']
    ] as $item)

        <div class="col-lg-3 col-6">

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

<div class="row">

    <!-- HỒ SƠ TÀI XẾ -->
    <div class="col-lg-4">

        <div class="card card-primary card-outline">

            <div class="card-body text-center">

                <i class="bi bi-person-circle text-primary"
                   style="font-size: 100px;"></i>

                <h4 class="fw-bold mt-3">

                    {{ $taiXe->ho_ten }}

                </h4>

                <p class="text-muted">
                    Tài xế xe cấp cứu
                </p>

                <span class="badge text-bg-{{ $mauTrangThai[$taiXe->trang_thai_lam_viec] ?? 'secondary' }}">

                    {{ $trangThai[$taiXe->trang_thai_lam_viec]
                        ?? $taiXe->trang_thai_lam_viec }}

                </span>

                <hr>

                <table class="table table-bordered text-start">

                    <tr>
                        <th>Mã tài xế</th>
                        <td>{{ $taiXe->ma_tai_xe }}</td>
                    </tr>

                    <tr>
                        <th>Số điện thoại</th>
                        <td>{{ $taiXe->so_dien_thoai }}</td>
                    </tr>

                    <tr>
                        <th>Hạng GPLX</th>
                        <td>{{ $taiXe->hang_gplx }}</td>
                    </tr>

                </table>

            </div>

        </div>

        <!-- THÔNG TIN TÀI KHOẢN -->
        <div class="card card-outline card-warning">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-shield-lock me-2"></i>
                    Thông tin tài khoản
                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <tr>
                        <th>Mã tài khoản</th>
                        <td>
                            {{ $taiXe->taiKhoan?->ma_tai_khoan ?? 'Chưa có' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tên đăng nhập</th>
                        <td>
                            {{ $taiXe->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td class="text-break">
                            {{ $taiXe->taiKhoan?->email ?? 'Chưa cập nhật' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Vai trò</th>
                        <td>Tài xế</td>
                    </tr>

                    <tr>

                        <th>Trạng thái</th>

                        <td>

                            @if (!$taiXe->taiKhoan)

                                <span class="badge text-bg-secondary">
                                    Chưa có tài khoản
                                </span>

                            @elseif ($taiXe->taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG')

                                <span class="badge text-bg-success">
                                    Hoạt động
                                </span>

                            @else

                                <span class="badge text-bg-danger">
                                    Bị khóa
                                </span>

                            @endif

                        </td>

                    </tr>

                    <tr>

                        <th>Ngày tạo</th>

                        <td>
                            {{ $taiXe->taiKhoan?->ngay_tao
                                ? \Carbon\Carbon::parse($taiXe->taiKhoan->ngay_tao)->format('d/m/Y H:i')
                                : 'Chưa cập nhật' }}
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <!-- THÔNG TIN CHI TIẾT -->
    <div class="col-lg-8">

        <!-- THÔNG TIN CÁ NHÂN -->
        <div class="card card-outline card-primary">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-person-vcard me-2"></i>
                    Thông tin cá nhân
                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <tr>
                        <th style="width: 30%;">Họ và tên</th>
                        <td>{{ $taiXe->ho_ten }}</td>
                    </tr>

                    <tr>
                        <th>Ngày sinh</th>
                        <td>
                            {{ $taiXe->ngay_sinh
                                ? \Carbon\Carbon::parse($taiXe->ngay_sinh)->format('d/m/Y')
                                : 'Chưa cập nhật' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Giới tính</th>
                        <td>
                            {{ $gioiTinh[$taiXe->gioi_tinh] ?? 'Chưa cập nhật' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Số điện thoại</th>
                        <td>{{ $taiXe->so_dien_thoai }}</td>
                    </tr>

                    <tr>
                        <th>Địa chỉ</th>
                        <td>{{ $taiXe->dia_chi ?? 'Chưa cập nhật' }}</td>
                    </tr>

                </table>

            </div>

        </div>

        <!-- THÔNG TIN NGHỀ NGHIỆP -->
        <div class="card card-outline card-success">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-car-front me-2"></i>
                    Thông tin nghề nghiệp
                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <tr>
                        <th style="width: 30%;">Số GPLX</th>
                        <td>{{ $taiXe->so_gplx }}</td>
                    </tr>

                    <tr>
                        <th>Hạng GPLX</th>
                        <td>{{ $taiXe->hang_gplx }}</td>
                    </tr>

                    <tr>
                        <th>Trạng thái làm việc</th>
                        <td>

                            <span class="badge text-bg-{{ $mauTrangThai[$taiXe->trang_thai_lam_viec] ?? 'secondary' }}">

                                {{ $trangThai[$taiXe->trang_thai_lam_viec]
                                    ?? $taiXe->trang_thai_lam_viec }}

                            </span>

                        </td>
                    </tr>

                    <tr>
                        <th>Tổng số chuyến</th>
                        <td>{{ $tongChuyen }} chuyến</td>
                    </tr>

                    <tr>
                        <th>Chuyến hoàn thành</th>
                        <td>{{ $chuyenHoanThanh }} chuyến</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- NÚT THAO TÁC -->
<div class="card">

    <div class="card-body d-flex justify-content-end gap-2">

        <a href="{{ route('tai-xe.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Quay lại danh sách

        </a>

        @if ($taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN')

            <button type="button"
                    class="btn btn-warning"
                    title="Tài xế đang thực hiện chuyến"
                    disabled>

                <i class="bi bi-pencil-square me-1"></i>
                Chỉnh sửa thông tin

            </button>

        @else

            <a href="{{ route('tai-xe.edit', $taiXe->ma_tai_xe) }}"
            class="btn btn-warning">

                <i class="bi bi-pencil-square me-1"></i>
                Chỉnh sửa thông tin

            </a>

        @endif

        <a href="{{ route('tai-xe.lich-su', $taiXe->ma_tai_xe) }}"
        class="btn btn-primary">

            <i class="bi bi-clock-history me-1"></i>
            Xem lịch sử chuyến

        </a>

    </div>

</div>

@endsection