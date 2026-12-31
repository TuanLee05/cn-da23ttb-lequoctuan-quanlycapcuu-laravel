@extends('layouts.app')

@section('title', 'Quản lý nhân viên y tế')

@section('page-title', 'Quản lý nhân viên y tế')

@section('content')

@if ($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <i class="bi bi-exclamation-triangle me-2"></i>

        @foreach ($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif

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

@endphp

<!-- THỐNG KÊ NHÂN VIÊN Y TẾ -->
<div class="row">

    @foreach ([
        [$tongNhanVien, 'Tổng nhân viên y tế', 'primary', 'people'],
        [$nhanVienSanSang, 'Sẵn sàng', 'success', 'person-check'],
        [$nhanVienDangThucHien, 'Đang thực hiện', 'warning', 'activity'],
        [$nhanVienTamNghi, 'Tạm nghỉ', 'info', 'clock'],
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

<!-- DANH SÁCH NHÂN VIÊN Y TẾ -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <div class="d-flex justify-content-between align-items-center">

            <h3 class="card-title">

                <i class="bi bi-people me-2"></i>
                Danh sách nhân viên y tế

            </h3>

        <a href="{{ route('nhan-vien-y-te.create') }}"
        class="btn btn-primary btn-sm">

            <i class="bi bi-plus-circle me-1"></i>
            Thêm nhân viên y tế

        </a>

        </div>

    </div>

    <div class="card-body">

        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('nhan-vien-y-te.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <div class="col-md-5">

                <label class="form-label">
                    Tìm kiếm nhân viên y tế
                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       placeholder="Nhập họ tên, SĐT hoặc chuyên môn..."
                       value="{{ request('tim_kiem') }}">

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Trạng thái làm việc
                </label>

                <select name="trang_thai" class="form-select">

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

            <div class="col-md-3 d-flex align-items-end gap-2">

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-search"></i>
                    Tìm kiếm

                </button>

                <a href="{{ route('nhan-vien-y-te.index') }}"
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

                        <th>Mã NVYT</th>
                        <th>Họ và tên</th>
                        <th>Tên đăng nhập</th>
                        <th>Số điện thoại</th>
                        <th>Chuyên môn</th>
                        <th>Trạng thái làm việc</th>
                        <th>Tài khoản</th>
                        <th>Thao tác</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachNhanVien as $nhanVien)

                        <tr>

                            <td>
                                {{ $nhanVien->ma_nv_y_te }}
                            </td>

                            <td>
                                <strong>
                                    {{ $nhanVien->ho_ten }}
                                </strong>
                            </td>

                            <td>
                                {{ $nhanVien->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}
                            </td>

                            <td>
                                {{ $nhanVien->so_dien_thoai }}
                            </td>

                            <td>
                                {{ $nhanVien->chuyen_mon }}
                            </td>

                            <!-- TRẠNG THÁI LÀM VIỆC -->
                            <td>

                                <span class="badge text-bg-{{ $mauTrangThai[$nhanVien->trang_thai_lam_viec] ?? 'secondary' }}">

                                    {{ $trangThai[$nhanVien->trang_thai_lam_viec]
                                        ?? $nhanVien->trang_thai_lam_viec }}

                                </span>

                            </td>

                            <!-- TRẠNG THÁI TÀI KHOẢN -->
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

                                    <a href="{{ route('nhan-vien-y-te.show', $nhanVien->ma_nv_y_te) }}"
                                    class="btn btn-info btn-sm"
                                    title="Xem chi tiết">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    @if ($nhanVien->trang_thai_lam_viec === 'DANG_THUC_HIEN')

                                        <button type="button"
                                                class="btn btn-warning btn-sm"
                                                title="Nhân viên đang thực hiện chuyến"
                                                disabled>

                                            <i class="bi bi-pencil-square"></i>

                                        </button>

                                    @else

                                        <a href="{{ route('nhan-vien-y-te.edit', $nhanVien->ma_nv_y_te) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Chỉnh sửa">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                    @endif

                                    <a href="{{ route('nhan-vien-y-te.lich-su', $nhanVien->ma_nv_y_te) }}"
                                    class="btn btn-primary btn-sm"
                                    title="Xem lịch sử chuyến">

                                        <i class="bi bi-clock-history"></i>

                                    </a>

                                    @if ($nhanVien->trang_thai_lam_viec === 'NGUNG_HOAT_DONG')

                                        <!-- Nút kích hoạt lại -->
                                        <form action="{{ route('nhan-vien-y-te.kich-hoat', $nhanVien->ma_nv_y_te) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn kích hoạt lại nhân viên y tế và mở khóa tài khoản không?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    title="Kích hoạt lại">

                                                <i class="bi bi-arrow-clockwise"></i>

                                            </button>

                                        </form>

                                    @elseif ($nhanVien->trang_thai_lam_viec === 'DANG_THUC_HIEN')

                                        <!-- Không cho phép ngừng nhân viên đang thực hiện chuyến -->
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                title="Nhân viên đang thực hiện chuyến"
                                                disabled>

                                            <i class="bi bi-slash-circle"></i>

                                        </button>

                                    @else

                                        <!-- Nút ngừng hoạt động -->
                                        <form action="{{ route('nhan-vien-y-te.ngung-hoat-dong', $nhanVien->ma_nv_y_te) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn ngừng hoạt động nhân viên y tế và khóa tài khoản không?');">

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

                                Không tìm thấy nhân viên y tế phù hợp.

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
                / {{ $danhSachNhanVien->total() }} nhân viên y tế

            </span>

            {{ $danhSachNhanVien->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

@endsection