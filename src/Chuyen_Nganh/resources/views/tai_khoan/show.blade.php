@extends('layouts.app')

@section('title', 'Chi tiết tài khoản')

@section('page-title', 'Chi tiết tài khoản')

@section('content')

@php

    // Tên vai trò
    $tenVaiTro = [
        'QUAN_TRI_VIEN' => 'Quản trị viên',
        'NHAN_VIEN_DIEU_PHOI' => 'Nhân viên điều phối',
        'TAI_XE' => 'Tài xế',
        'NHAN_VIEN_Y_TE' => 'Nhân viên y tế'
    ];

    // Màu sắc vai trò
    $mauVaiTro = [
        'QUAN_TRI_VIEN' => 'danger',
        'NHAN_VIEN_DIEU_PHOI' => 'primary',
        'TAI_XE' => 'warning',
        'NHAN_VIEN_Y_TE' => 'success'
    ];

    // Trạng thái làm việc
    $trangThaiLamViec = [
        'SAN_SANG' => 'Sẵn sàng',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'DANG_TRUC' => 'Đang trực',
        'NGOAI_CA' => 'Ngoài ca',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauTrangThai = [
        'SAN_SANG' => 'success',
        'DANG_THUC_HIEN' => 'warning',
        'DANG_TRUC' => 'success',
        'NGOAI_CA' => 'info',
        'TAM_NGHI' => 'warning',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

    $laAdmin = $taiKhoan->vai_tro === 'QUAN_TRI_VIEN';

    $dangHoatDong =
        $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG';

@endphp


<!-- THÔNG BÁO TÀI KHOẢN QUẢN TRỊ VIÊN -->
@if ($laAdmin)

    <div class="alert alert-info">

        <i class="bi bi-shield-lock-fill me-2"></i>

        <strong>Tài khoản quản trị hệ thống.</strong>

        Tài khoản này được bảo vệ, không được phép
        khóa, xóa hoặc thay đổi vai trò.

    </div>

@endif


<!-- THÔNG BÁO TÀI KHOẢN BỊ KHÓA -->
@if (!$dangHoatDong)

    <div class="alert alert-danger">

        <i class="bi bi-lock-fill me-2"></i>

        Tài khoản hiện đang bị khóa
        và không được phép đăng nhập vào hệ thống.

    </div>

@endif


<div class="row">

    <!-- CỘT TRÁI -->
    <div class="col-lg-4">

        <!-- THÔNG TIN TỔNG QUAN -->
        <div class="card card-outline card-primary">

            <div class="card-body text-center">

                @if ($laAdmin)

                    <i class="bi bi-shield-check text-danger"
                       style="font-size: 100px;"></i>

                @else

                    <i class="bi bi-person-circle text-primary"
                       style="font-size: 100px;"></i>

                @endif

                <h4 class="fw-bold mt-3">

                    {{ $taiKhoan->ten_dang_nhap }}

                </h4>

                @if ($hoSo)

                    <p class="text-muted">

                        {{ $hoSo->ho_ten }}

                    </p>

                @endif

                <span class="badge text-bg-{{ $mauVaiTro[$taiKhoan->vai_tro] ?? 'secondary' }}">

                    {{ $tenVaiTro[$taiKhoan->vai_tro]
                        ?? $taiKhoan->vai_tro }}

                </span>

                @if ($taiKhoan->ma_tai_khoan == Auth::id())

                    <span class="badge text-bg-info">

                        Tài khoản của bạn

                    </span>

                @endif

                <hr>

                <p class="mb-2">

                    <strong>Trạng thái tài khoản</strong>

                </p>

                @if ($dangHoatDong)

                    <span class="badge text-bg-success">

                        <i class="bi bi-check-circle me-1"></i>

                        Hoạt động

                    </span>

                @else

                    <span class="badge text-bg-danger">

                        <i class="bi bi-lock me-1"></i>

                        Bị khóa

                    </span>

                @endif

                <hr>

                @if ($laAdmin)

                    <div class="text-muted">

                        <i class="bi bi-shield-lock me-1"></i>

                        Tài khoản quản trị được bảo vệ

                    </div>

                @else

                    <div class="text-muted">

                        Tài khoản nhân viên

                    </div>

                @endif

            </div>

        </div>


        <!-- QUYỀN TRUY CẬP -->
        <div class="card card-outline card-warning">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="bi bi-shield-check me-2"></i>

                    Quyền truy cập theo vai trò

                </h3>

            </div>

            <div class="card-body">

                <div class="list-group list-group-flush">

                    @forelse ($quyenTruyCap as $quyen)

                        <div class="list-group-item px-0">

                            <i class="bi bi-check-circle text-success me-2"></i>

                            {{ $quyen }}

                        </div>

                    @empty

                        <p class="text-muted mb-0">

                            Chưa xác định quyền truy cập.

                        </p>

                    @endforelse

                </div>

                <div class="form-text mt-3">

                    Danh sách chức năng được thiết kế
                    cho vai trò này.

                </div>

                @if (!$dangHoatDong)

                    <div class="alert alert-warning mt-3 mb-0">

                        Tài khoản đang bị khóa nên
                        không thể sử dụng các quyền trên.

                    </div>

                @endif

            </div>

        </div>

    </div>


    <!-- CỘT PHẢI -->
    <div class="col-lg-8">

        <!-- THÔNG TIN TÀI KHOẢN -->
        <div class="card card-outline card-primary">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="bi bi-person-vcard me-2"></i>

                    Thông tin tài khoản

                </h3>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <tr>

                            <th style="width: 35%;">
                                Mã tài khoản
                            </th>

                            <td>

                                {{ $taiKhoan->ma_tai_khoan }}

                            </td>

                        </tr>

                        <tr>

                            <th>Tên đăng nhập</th>

                            <td>

                                {{ $taiKhoan->ten_dang_nhap }}

                            </td>

                        </tr>

                        <tr>

                            <th>Email</th>

                            <td class="text-break">

                                {{ $taiKhoan->email ?? 'Chưa cập nhật' }}

                            </td>

                        </tr>

                        <tr>

                            <th>Vai trò</th>

                            <td>

                                <span class="badge text-bg-{{ $mauVaiTro[$taiKhoan->vai_tro] ?? 'secondary' }}">

                                    {{ $tenVaiTro[$taiKhoan->vai_tro]
                                        ?? $taiKhoan->vai_tro }}

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <th>Trạng thái tài khoản</th>

                            <td>

                                @if ($dangHoatDong)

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

                                {{ $taiKhoan->ngay_tao
                                    ? \Carbon\Carbon::parse($taiKhoan->ngay_tao)->format('d/m/Y H:i')
                                    : 'Chưa cập nhật' }}

                            </td>

                        </tr>

                        <tr>

                            <th>Mật khẩu</th>

                            <td>

                                <i class="bi bi-lock me-1"></i>

                                <span class="text-muted">

                                    Được bảo mật

                                </span>

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>


        <!-- HỒ SƠ NHÂN VIÊN LIÊN KẾT -->
        <div class="card card-outline card-success">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="bi bi-person-badge me-2"></i>

                    Hồ sơ nhân viên liên kết

                </h3>

            </div>

            <div class="card-body">

                @if ($laAdmin)

                    <!-- Tài khoản quản trị viên -->
                    <div class="text-center py-4">

                        <i class="bi bi-shield-check text-primary"
                           style="font-size: 65px;"></i>

                        <h5 class="mt-3">

                            Tài khoản quản trị hệ thống

                        </h5>

                        <p class="text-muted mb-0">

                            Quản trị viên không cần
                            hồ sơ nhân viên riêng.

                        </p>

                    </div>

                @elseif ($hoSo)

                    <!-- Tài khoản có hồ sơ nhân viên -->
                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <tr>

                                <th style="width: 35%;">
                                    Loại hồ sơ
                                </th>

                                <td>{{ $tenLoaiHoSo }}</td>

                            </tr>

                            <tr>

                                <th>Mã nhân viên</th>

                                <td>{{ $maNhanVien }}</td>

                            </tr>

                            <tr>

                                <th>Họ và tên</th>

                                <td>{{ $hoSo->ho_ten }}</td>

                            </tr>

                            <tr>

                                <th>Số điện thoại</th>

                                <td>{{ $hoSo->so_dien_thoai }}</td>

                            </tr>

                            <tr>

                                <th>Địa chỉ</th>

                                <td>

                                    {{ $hoSo->dia_chi ?? 'Chưa cập nhật' }}

                                </td>

                            </tr>

                            <tr>

                                <th>Trạng thái làm việc</th>

                                <td>

                                    <span class="badge text-bg-{{ $mauTrangThai[$hoSo->trang_thai_lam_viec] ?? 'secondary' }}">

                                        {{ $trangThaiLamViec[$hoSo->trang_thai_lam_viec]
                                            ?? $hoSo->trang_thai_lam_viec }}

                                    </span>

                                </td>

                            </tr>


                            <!-- Thông tin riêng của tài xế -->
                            @if ($taiKhoan->vai_tro === 'TAI_XE')

                                <tr>

                                    <th>Số giấy phép lái xe</th>

                                    <td>{{ $hoSo->so_gplx }}</td>

                                </tr>

                                <tr>

                                    <th>Hạng giấy phép</th>

                                    <td>{{ $hoSo->hang_gplx }}</td>

                                </tr>

                            @endif


                            <!-- Thông tin riêng của NVYT -->
                            @if ($taiKhoan->vai_tro === 'NHAN_VIEN_Y_TE')

                                <tr>

                                    <th>Chuyên môn</th>

                                    <td>{{ $hoSo->chuyen_mon }}</td>

                                </tr>

                            @endif


                            <!-- Thông tin riêng của điều phối -->
                            @if ($taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI')

                                <tr>

                                    <th>Ca trực</th>

                                    <td>

                                        {{ $hoSo->ca_truc ?? 'Chưa phân ca' }}

                                    </td>

                                </tr>

                            @endif

                        </table>

                    </div>

                    <!-- Nút xem hồ sơ -->
                    @if ($routeHoSo && $maNhanVien)

                        <a href="{{ route($routeHoSo, $maNhanVien) }}"
                           class="btn btn-success">

                            <i class="bi bi-person-vcard me-1"></i>

                            Xem chi tiết hồ sơ nhân viên

                        </a>

                    @endif

                @else

                    <!-- Tài khoản chưa có hồ sơ -->
                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        Không tìm thấy hồ sơ nhân viên
                        phù hợp với vai trò của tài khoản.

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>


<!-- NÚT THAO TÁC -->
<div class="card">

    <div class="card-body d-flex justify-content-end gap-2 flex-wrap">

        <a href="{{ route('tai-khoan.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Quay lại danh sách

        </a>

        <a href="{{ route('tai-khoan.edit', $taiKhoan->ma_tai_khoan) }}"
        class="btn btn-warning">

            <i class="bi bi-pencil-square me-1"></i>

            Chỉnh sửa tài khoản

        </a>

    </div>

</div>

@endsection