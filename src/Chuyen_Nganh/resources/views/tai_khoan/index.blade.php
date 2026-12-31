@extends('layouts.app')

@section('title', 'Quản lý tài khoản')

@section('page-title', 'Quản lý tài khoản')

@section('content')

@php

    $vaiTro = [
        'QUAN_TRI_VIEN' => 'Quản trị viên',
        'NHAN_VIEN_DIEU_PHOI' => 'Nhân viên điều phối',
        'TAI_XE' => 'Tài xế',
        'NHAN_VIEN_Y_TE' => 'Nhân viên y tế'
    ];

    $mauVaiTro = [
        'QUAN_TRI_VIEN' => 'danger',
        'NHAN_VIEN_DIEU_PHOI' => 'primary',
        'TAI_XE' => 'warning',
        'NHAN_VIEN_Y_TE' => 'success'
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


<!-- THỐNG KÊ TÀI KHOẢN -->
<div class="row">

    @foreach ([
        [$tongTaiKhoan, 'Tổng tài khoản', 'primary', 'people'],
        [$taiKhoanHoatDong, 'Đang hoạt động', 'success', 'person-check'],
        [$taiKhoanBiKhoa, 'Tài khoản bị khóa', 'danger', 'lock'],
        [$tongQuanTriVien, 'Quản trị viên', 'warning', 'shield-check']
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


<!-- DANH SÁCH TÀI KHOẢN -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <div class="d-flex justify-content-between align-items-center">

            <h3 class="card-title">

                <i class="bi bi-person-gear me-2"></i>

                Danh sách tài khoản

            </h3>



        </div>

    </div>


    <div class="card-body">

        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('tai-khoan.index') }}"
              method="GET"
              class="row g-3 mb-4">
    <!-- Giữ nguyên số lượng hiển thị -->
              <input type="hidden"
                    name="per_page"
                    value="{{ $perPage }}">
            <!-- Tìm kiếm -->
            <div class="col-md-4">

                <label class="form-label">
                    Tìm kiếm tài khoản
                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       placeholder="Tên đăng nhập, họ tên, email..."
                       value="{{ request('tim_kiem') }}">

            </div>

            <!-- Lọc theo vai trò -->
            <div class="col-md-3">

                <label class="form-label">
                    Vai trò
                </label>

                <select name="vai_tro"
                        class="form-select">

                    <option value="">
                        Tất cả vai trò
                    </option>

                    @foreach ($vaiTro as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('vai_tro') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Lọc theo trạng thái -->
            <div class="col-md-3">

                <label class="form-label">
                    Trạng thái tài khoản
                </label>

                <select name="trang_thai"
                        class="form-select">

                    <option value="">
                        Tất cả trạng thái
                    </option>

                    <option value="HOAT_DONG"
                        @selected(request('trang_thai') === 'HOAT_DONG')>

                        Hoạt động

                    </option>

                    <option value="BI_KHOA"
                        @selected(request('trang_thai') === 'BI_KHOA')>

                        Bị khóa

                    </option>

                </select>

            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-md-2 d-flex align-items-end gap-2">

                <button type="submit"
                        class="btn btn-primary"
                        title="Tìm kiếm">

                    <i class="bi bi-search"></i>

                </button>

                <a href="{{ route('tai-khoan.index') }}"
                   class="btn btn-secondary"
                   title="Đặt lại">

                    <i class="bi bi-arrow-repeat"></i>

                </a>

            </div>

        </form>


        <!-- BẢNG DANH SÁCH TÀI KHOẢN -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>

                    <tr>
                        <th>Mã TK</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachTaiKhoan as $taiKhoan)

                        <tr>

                            <!-- Mã tài khoản -->
                            <td>

                                {{ $taiKhoan->ma_tai_khoan }}

                            </td>

                            <!-- Tên đăng nhập -->
                            <td>

                                <strong>
                                    {{ $taiKhoan->ten_dang_nhap }}
                                </strong>

                                @if ($taiKhoan->ma_tai_khoan == Auth::id())

                                    <span class="badge text-bg-info">
                                        Bạn
                                    </span>

                                @endif

                            </td>

                            <!-- Họ và tên -->
                            <td>

                                @if ($taiKhoan->ho_ten)

                                    {{ $taiKhoan->ho_ten }}

                                @elseif ($taiKhoan->vai_tro === 'QUAN_TRI_VIEN')

                                    <span class="text-muted">
                                        Không có hồ sơ riêng
                                    </span>

                                @else

                                    <span class="text-warning">
                                        Chưa có hồ sơ
                                    </span>

                                @endif

                            </td>

                            <!-- Email -->
                            <td class="text-break">

                                {{ $taiKhoan->email ?? 'Chưa cập nhật' }}

                            </td>

                            <!-- Vai trò -->
                            <td>

                                <span class="badge text-bg-{{ $mauVaiTro[$taiKhoan->vai_tro] ?? 'secondary' }}">

                                    {{ $vaiTro[$taiKhoan->vai_tro]
                                        ?? $taiKhoan->vai_tro }}

                                </span>

                            </td>

                            <!-- Trạng thái tài khoản -->
                            <td>

                                @if ($taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG')

                                    <span class="badge text-bg-success">

                                        Hoạt động

                                    </span>

                                @else

                                    <span class="badge text-bg-danger">

                                        Bị khóa

                                    </span>

                                @endif

                            </td>

                            <!-- Ngày tạo -->
                            <td>

                                {{ $taiKhoan->ngay_tao
                                    ? \Carbon\Carbon::parse($taiKhoan->ngay_tao)->format('d/m/Y H:i')
                                    : 'Chưa cập nhật' }}

                            </td>

                            <!-- CÁC NÚT THAO TÁC -->
                            <td>

                                <div class="d-flex gap-1">

                                    
                                    <!-- Xem chi tiết -->
                                    <a href="{{ route('tai-khoan.show', $taiKhoan->ma_tai_khoan) }}"
                                    class="btn btn-info btn-sm"
                                    title="Xem chi tiết">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <!-- Chỉnh sửa -->
                                    <a href="{{ route('tai-khoan.edit', $taiKhoan->ma_tai_khoan) }}"
                                    class="btn btn-warning btn-sm"
                                    title="Chỉnh sửa">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                   
                                    <!-- Khóa hoặc mở khóa tài khoản -->

                                    @if (
                                        $taiKhoan->vai_tro === 'QUAN_TRI_VIEN'
                                        || $taiKhoan->ma_tai_khoan == Auth::id()
                                    )

                                        <!-- Bảo vệ tài khoản Admin -->
                                        <button type="button"
                                                class="btn btn-secondary btn-sm"
                                                title="Tài khoản quản trị được bảo vệ"
                                                disabled>

                                            <i class="bi bi-shield-lock"></i>

                                        </button>


                                    @elseif ($taiKhoan->trang_thai_tai_khoan === 'BI_KHOA')

                                        <!-- Mở khóa tài khoản -->
                                        <form action="{{ route('tai-khoan.mo-khoa', $taiKhoan->ma_tai_khoan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn mở khóa tài khoản này không?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    title="Mở khóa tài khoản">

                                                <i class="bi bi-unlock"></i>

                                            </button>

                                        </form>


                                    @else

                                        <!-- Khóa tài khoản -->
                                        <form action="{{ route('tai-khoan.khoa', $taiKhoan->ma_tai_khoan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn khóa tài khoản này không? Nhân viên sẽ không thể đăng nhập vào hệ thống.');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Khóa tài khoản">

                                                <i class="bi bi-lock"></i>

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
                                    Không tìm thấy tài khoản phù hợp.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PHÂN TRANG -->
        <!-- PHÂN TRANG VÀ SỐ LƯỢNG HIỂN THỊ -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <!-- TÙY CHỌN SỐ LƯỢNG HIỂN THỊ -->
            <form action="{{ route('tai-khoan.index') }}"
                method="GET"
                class="d-flex align-items-center gap-2 flex-wrap">

                <!-- Giữ nguyên nội dung tìm kiếm -->
                <input type="hidden"
                    name="tim_kiem"
                    value="{{ request('tim_kiem') }}">

                <!-- Giữ nguyên bộ lọc vai trò -->
                <input type="hidden"
                    name="vai_tro"
                    value="{{ request('vai_tro') }}">

                <!-- Giữ nguyên bộ lọc trạng thái -->
                <input type="hidden"
                    name="trang_thai"
                    value="{{ request('trang_thai') }}">

                <span>Hiển thị</span>

                <!-- Chọn số lượng tài khoản -->
                <select name="per_page"
                        class="form-select form-select-sm"
                        style="width: auto; min-width: 75px;"
                        aria-label="Số tài khoản mỗi trang"
                        onchange="this.form.submit()">

                    @foreach ([10, 20, 30, 50] as $soLuong)

                        <option value="{{ $soLuong }}"
                            @selected((string) $perPage === (string) $soLuong)>

                            {{ $soLuong }}

                        </option>

                    @endforeach

                    <option value="all"
                        @selected($perPage === 'all')>

                        Tất cả

                    </option>

                </select>

                <span>
                    trên {{ $danhSachTaiKhoan->total() }} tài khoản
                </span>

            </form>

            <!-- NÚT PHÂN TRANG -->
            <div>

                {{ $danhSachTaiKhoan->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

@endsection