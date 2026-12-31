@extends('layouts.app')

@section('title', 'Quản lý tài xế')

@section('page-title', 'Quản lý tài xế')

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

    <!-- THỐNG KÊ TÀI XẾ -->
    <div class="row">

        @foreach ([
            [$tongTaiXe, 'Tổng số tài xế', 'primary', 'people'],
            [$taiXeSanSang, 'Sẵn sàng', 'success', 'person-check'],
            [$taiXeDangThucHien, 'Đang thực hiện', 'warning', 'activity'],
            [$taiXeTamNghi, 'Tạm nghỉ', 'info', 'clock'],
            [$taiXeNgungHoatDong, 'Ngừng hoạt động', 'secondary', 'slash-circle']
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

    <!-- DANH SÁCH TÀI XẾ -->
    <div class="card card-outline card-primary">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <h3 class="card-title">
                    <i class="bi bi-people me-2"></i>
                    Danh sách tài xế
                </h3>

                <a href="{{ route('tai-xe.create') }}"
                class="btn btn-primary btn-sm">

                    <i class="bi bi-plus-circle me-1"></i>
                    Thêm tài xế

                </a>

            </div>

        </div>

        <div class="card-body">

            <!-- TÌM KIẾM VÀ LỌC -->
            <form action="{{ route('tai-xe.index') }}"
                  method="GET"
                  class="row g-3 mb-4">

                <div class="col-md-5">

                    <label class="form-label">
                        Tìm kiếm tài xế
                    </label>

                    <input type="text"
                           name="tim_kiem"
                           class="form-control"
                           placeholder="Nhập họ tên, SĐT hoặc số GPLX..."
                           value="{{ request('tim_kiem') }}">

                </div>

                <div class="col-md-4">

                    <label class="form-label">
                        Trạng thái làm việc
                    </label>

                    <select name="trang_thai" class="form-select">

                        <option value="">Tất cả trạng thái</option>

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

                    <a href="{{ route('tai-xe.index') }}"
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
                            <th>Mã tài xế</th>
                            <th>Họ và tên</th>
                            <th>Tên đăng nhập</th>
                            <th>Số điện thoại</th>
                            <th>Số GPLX</th>
                            <th>Hạng GPLX</th>
                            <th>Trạng thái làm việc</th>
                            <th>Tài khoản</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($danhSachTaiXe as $taiXe)

                            <tr>

                                <td>{{ $taiXe->ma_tai_xe }}</td>

                                <td>
                                    <strong>{{ $taiXe->ho_ten }}</strong>
                                </td>

                                <td>
                                    {{ $taiXe->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}
                                </td>

                                <td>{{ $taiXe->so_dien_thoai }}</td>

                                <td>{{ $taiXe->so_gplx }}</td>

                                <td>{{ $taiXe->hang_gplx }}</td>

                                <td>
                                    <span class="badge text-bg-{{ $mauTrangThai[$taiXe->trang_thai_lam_viec] ?? 'secondary' }}">

                                        {{ $trangThai[$taiXe->trang_thai_lam_viec]
                                            ?? $taiXe->trang_thai_lam_viec }}

                                    </span>
                                </td>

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

                                <td>

                                    <div class="d-flex gap-1">
                                    <a href="{{ route('tai-xe.show', $taiXe->ma_tai_xe) }}"
                                    class="btn btn-info btn-sm"
                                    title="Xem chi tiết">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    @if ($taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN')

                                        <button type="button"
                                                class="btn btn-warning btn-sm"
                                                title="Tài xế đang thực hiện chuyến"
                                                disabled>

                                            <i class="bi bi-pencil-square"></i>

                                        </button>

                                    @else

                                        <a href="{{ route('tai-xe.edit', $taiXe->ma_tai_xe) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Chỉnh sửa">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                    @endif

                                    @if ($taiXe->trang_thai_lam_viec === 'NGUNG_HOAT_DONG')

                                        <!-- Nút kích hoạt lại -->
                                        <form action="{{ route('tai-xe.kich-hoat', $taiXe->ma_tai_xe) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn kích hoạt lại tài xế và mở khóa tài khoản không?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    title="Kích hoạt lại">

                                                <i class="bi bi-arrow-clockwise"></i>

                                            </button>

                                        </form>

                                    @elseif ($taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN')

                                        <!-- Không cho phép ngừng tài xế đang thực hiện chuyến -->
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                title="Tài xế đang thực hiện chuyến"
                                                disabled>

                                            <i class="bi bi-slash-circle"></i>

                                        </button>

                                    @else
                                    <a href="{{ route('tai-xe.lich-su', $taiXe->ma_tai_xe) }}"
                                        class="btn btn-primary btn-sm"
                                        title="Xem lịch sử chuyến">

                                            <i class="bi bi-clock-history"></i>
                                    </a>

                                        <!-- Nút ngừng hoạt động -->
                                        <form action="{{ route('tai-xe.ngung-hoat-dong', $taiXe->ma_tai_xe) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn ngừng hoạt động tài xế và khóa tài khoản không?');">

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
                                <td colspan="9"
                                    class="text-center text-muted py-4">

                                    Không tìm thấy tài xế phù hợp.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PHÂN TRANG -->
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <span class="text-muted">

                    Hiển thị {{ $danhSachTaiXe->count() }}
                    / {{ $danhSachTaiXe->total() }} tài xế

                </span>

                {{ $danhSachTaiXe->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

@endsection