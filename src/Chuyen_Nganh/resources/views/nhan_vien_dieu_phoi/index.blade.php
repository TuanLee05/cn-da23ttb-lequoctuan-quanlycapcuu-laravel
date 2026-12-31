@extends('layouts.app')

@section('title', 'Quản lý nhân viên điều phối')

@section('page-title', 'Quản lý nhân viên điều phối')

@section('content')

@php

    $trangThai = [
        'DANG_TRUC' => 'Đang trực',
        'NGOAI_CA' => 'Ngoài ca',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauTrangThai = [
        'DANG_TRUC' => 'success',
        'NGOAI_CA' => 'info',
        'TAM_NGHI' => 'warning',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

@endphp

<!-- THÔNG BÁO THÀNH CÔNG -->
@if (session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif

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

<!-- THỐNG KÊ NHÂN VIÊN ĐIỀU PHỐI -->
<div class="row">

    @foreach ([
        [$tongNhanVien, 'Tổng nhân viên', 'primary', 'people'],
        [$nhanVienDangTruc, 'Đang trực', 'success', 'headset'],
        [$nhanVienNgoaiCa, 'Ngoài ca', 'info', 'clock'],
        [$nhanVienTamNghi, 'Tạm nghỉ', 'warning', 'pause-circle'],
        [$nhanVienNgungHoatDong, 'Ngừng hoạt động', 'secondary', 'slash-circle']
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

<!-- DANH SÁCH NHÂN VIÊN ĐIỀU PHỐI -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <div class="d-flex justify-content-between align-items-center">

            <h3 class="card-title">

                <i class="bi bi-headset me-2"></i>

                Danh sách nhân viên điều phối

            </h3>

            <a href="{{ route('nhan-vien-dieu-phoi.create') }}"
            class="btn btn-primary btn-sm">

                <i class="bi bi-plus-circle me-1"></i>

                Thêm nhân viên điều phối

            </a>

        </div>

    </div>

    <div class="card-body">

        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('nhan-vien-dieu-phoi.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <!-- Tìm kiếm -->
            <div class="col-md-5">

                <label class="form-label">

                    Tìm kiếm nhân viên điều phối

                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       placeholder="Nhập họ tên, SĐT hoặc ca trực..."
                       maxlength="100"
                       value="{{ request('tim_kiem') }}">

            </div>

            <!-- Lọc trạng thái -->
            <div class="col-md-4">

                <label class="form-label">

                    Trạng thái làm việc

                </label>

                <select name="trang_thai"
                        class="form-select">

                    <option value="">

                        Tất cả trạng thái

                    </option>

                    @foreach ($trangThai as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('trang_thai') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-md-3 d-flex align-items-end gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search"></i>

                    Tìm kiếm

                </button>

                <a href="{{ route('nhan-vien-dieu-phoi.index') }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-repeat"></i>

                    Đặt lại

                </a>

            </div>

        </form>

        <!-- BẢNG DANH SÁCH -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>

                    <tr>

                        <th>Mã NVĐP</th>
                        <th>Họ và tên</th>
                        <th>Tên đăng nhập</th>
                        <th>Số điện thoại</th>
                        <th>Ca trực</th>
                        <th>Trạng thái làm việc</th>
                        <th>Tài khoản</th>
                        <th>Thao tác</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachNhanVien as $nhanVien)

                        <tr>

                            <!-- Mã nhân viên -->
                            <td>

                                {{ $nhanVien->ma_nv_dieu_phoi }}

                            </td>

                            <!-- Họ và tên -->
                            <td>

                                <strong>
                                    {{ $nhanVien->ho_ten }}
                                </strong>

                            </td>

                            <!-- Tên đăng nhập -->
                            <td>

                                {{ $nhanVien->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}

                            </td>

                            <!-- Số điện thoại -->
                            <td>

                                {{ $nhanVien->so_dien_thoai }}

                            </td>

                            <!-- Ca trực -->
                            <td>

                                {{ $nhanVien->ca_truc ?? 'Chưa phân ca' }}

                            </td>

                            <!-- Trạng thái làm việc -->
                            <td>

                                <span class="badge text-bg-{{ $mauTrangThai[$nhanVien->trang_thai_lam_viec] ?? 'secondary' }}">

                                    {{ $trangThai[$nhanVien->trang_thai_lam_viec]
                                        ?? $nhanVien->trang_thai_lam_viec }}

                                </span>

                            </td>

                            <!-- Trạng thái tài khoản -->
                            <td>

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

                            </td>

                            <!-- CÁC NÚT THAO TÁC -->
                            <td>

                                <div class="d-flex gap-1">

                                    <!-- Xem chi tiết -->
                                    <a href="{{ route('nhan-vien-dieu-phoi.show', $nhanVien->ma_nv_dieu_phoi) }}"
                                    class="btn btn-info btn-sm"
                                    title="Xem chi tiết">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <!-- Chỉnh sửa -->
                                    <a href="{{ route('nhan-vien-dieu-phoi.edit', $nhanVien->ma_nv_dieu_phoi) }}"
                                    class="btn btn-warning btn-sm"
                                    title="Chỉnh sửa">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <!-- Lịch sử điều phối -->
                                    <a href="{{ route('nhan-vien-dieu-phoi.lich-su', $nhanVien->ma_nv_dieu_phoi) }}"
                                    class="btn btn-primary btn-sm"
                                    title="Xem lịch sử điều phối">

                                        <i class="bi bi-clock-history"></i>

                                    </a>

                                    @if ($nhanVien->trang_thai_lam_viec === 'NGUNG_HOAT_DONG')

                                        <!-- Kích hoạt lại nhân viên điều phối -->
                                        <form action="{{ route('nhan-vien-dieu-phoi.kich-hoat', $nhanVien->ma_nv_dieu_phoi) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn kích hoạt lại nhân viên điều phối và mở khóa tài khoản không?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    title="Kích hoạt lại">

                                                <i class="bi bi-arrow-clockwise"></i>

                                            </button>

                                        </form>

                                    @else

                                        <!-- Ngừng hoạt động nhân viên điều phối -->
                                        <form action="{{ route('nhan-vien-dieu-phoi.ngung-hoat-dong', $nhanVien->ma_nv_dieu_phoi) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn ngừng hoạt động nhân viên điều phối và khóa tài khoản không?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Ngừng hoạt động">

                                                <i class="bi bi-slash-circle"></i>

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox fs-3"></i>

                                <p class="mt-2 mb-0">

                                    Không tìm thấy nhân viên điều phối phù hợp.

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

                Hiển thị {{ $danhSachNhanVien->count() }}
                / {{ $danhSachNhanVien->total() }} nhân viên điều phối

            </span>

            {{ $danhSachNhanVien->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

@endsection