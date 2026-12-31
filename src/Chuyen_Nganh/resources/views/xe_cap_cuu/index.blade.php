@extends('layouts.app')

@section('title', 'Quản lý xe cấp cứu')

@section('page-title', 'Quản lý xe cấp cứu')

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
            'BAO_TRI' => 'Bảo trì',
            'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
        ];

        $mauTrangThai = [
            'SAN_SANG' => 'success',
            'DANG_THUC_HIEN' => 'warning',
            'BAO_TRI' => 'danger',
            'NGUNG_HOAT_DONG' => 'secondary'
        ];

        $tinhTrangKyThuat = [
            'BINH_THUONG' => 'Bình thường',
            'CAN_KIEM_TRA' => 'Cần kiểm tra',
            'HU_HONG' => 'Hư hỏng'
        ];

        $mauKyThuat = [
            'BINH_THUONG' => 'success',
            'CAN_KIEM_TRA' => 'warning',
            'HU_HONG' => 'danger'
        ];
    @endphp

    <!-- THỐNG KÊ XE CẤP CỨU -->
    <div class="row">

        @foreach ([
            [$tongXe, 'Tổng số xe', 'primary', 'truck'],
            [$xeSanSang, 'Xe sẵn sàng', 'success', 'check-circle'],
            [$xeDangThucHien, 'Đang thực hiện', 'warning', 'activity'],
            [$xeBaoTri, 'Đang bảo trì', 'danger', 'tools'],
            [$xeNgungHoatDong, 'Ngừng hoạt động', 'secondary', 'slash-circle']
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

    <!-- DANH SÁCH XE CẤP CỨU -->
    <div class="card card-outline card-primary">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <h3 class="card-title">
                    <i class="bi bi-list-ul me-2"></i>
                    Danh sách xe cấp cứu
                </h3>

                <a href="{{ route('xe-cap-cuu.create') }}"
                class="btn btn-primary btn-sm">

                    <i class="bi bi-plus-circle me-1"></i>
                    Thêm xe cấp cứu

                </a>

            </div>

        </div>

        <div class="card-body">

            <!-- TÌM KIẾM VÀ LỌC -->
            <form action="{{ route('xe-cap-cuu.index') }}"
                  method="GET"
                  class="row g-3 mb-4">

                <div class="col-md-5">

                    <label class="form-label">
                        Tìm kiếm biển số xe
                    </label>

                    <input type="text"
                           name="tim_kiem"
                           class="form-control"
                           placeholder="Nhập biển số xe..."
                           value="{{ request('tim_kiem') }}">

                </div>

                <div class="col-md-4">

                    <label class="form-label">
                        Trạng thái hoạt động
                    </label>

                    <select name="trang_thai" class="form-select">

                        <option value="">
                            Tất cả trạng thái
                        </option>

                        @foreach ($trangThai as $key => $value)

                            <option value="{{ $key }}"
                                {{ request('trang_thai') === $key ? 'selected' : '' }}>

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

                    <a href="{{ route('xe-cap-cuu.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-repeat"></i>
                        Đặt lại

                    </a>

                </div>

            </form>

            <!-- BẢNG DỮ LIỆU -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>
                            <th>Mã xe</th>
                            <th>Biển số xe</th>
                            <th>Loại xe</th>
                            <th>Hãng xe</th>
                            <th>Năm sản xuất</th>
                            <th>Tình trạng kỹ thuật</th>
                            <th>Trạng thái hoạt động</th>
                            <th>Thao tác</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($danhSachXe as $xe)

                            <tr>

                                <td>{{ $xe->ma_xe }}</td>

                                <td>
                                    <strong>{{ $xe->bien_so_xe }}</strong>
                                </td>

                                <td>{{ $xe->loai_xe }}</td>

                                <td>{{ $xe->hang_xe ?? 'Chưa cập nhật' }}</td>

                                <td>{{ $xe->nam_san_xuat ?? 'Chưa cập nhật' }}</td>

                                <td>

                                    <span class="badge text-bg-{{ $mauKyThuat[$xe->tinh_trang_ky_thuat] ?? 'secondary' }}">

                                        {{ $tinhTrangKyThuat[$xe->tinh_trang_ky_thuat]
                                            ?? $xe->tinh_trang_ky_thuat }}

                                    </span>

                                </td>

                                <td>

                                    <span class="badge text-bg-{{ $mauTrangThai[$xe->trang_thai_xe] ?? 'secondary' }}">

                                        {{ $trangThai[$xe->trang_thai_xe]
                                            ?? $xe->trang_thai_xe }}

                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex gap-1">

  
                                        <a href="{{ route('xe-cap-cuu.show', $xe->ma_xe) }}"
                                        class="btn btn-info btn-sm"
                                        title="Xem chi tiết">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        @if ($xe->trang_thai_xe === 'DANG_THUC_HIEN')

                                            <button type="button"
                                                    class="btn btn-warning btn-sm"
                                                    title="Xe đang thực hiện chuyến"
                                                    disabled>

                                                <i class="bi bi-pencil-square"></i>

                                            </button>

                                        @else

                                            <a href="{{ route('xe-cap-cuu.edit', $xe->ma_xe) }}"
                                            class="btn btn-warning btn-sm"
                                            title="Chỉnh sửa">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                        @endif

                                        @if ($xe->trang_thai_xe === 'NGUNG_HOAT_DONG')

                                            <!-- Nút kích hoạt lại -->
                                            <form action="{{ route('xe-cap-cuu.kich-hoat', $xe->ma_xe) }}"
                                                method="POST"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn kích hoạt lại xe này không?');">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-success btn-sm"
                                                        title="Kích hoạt lại">

                                                    <i class="bi bi-arrow-clockwise"></i>

                                                </button>

                                            </form>

                                        @elseif ($xe->trang_thai_xe === 'DANG_THUC_HIEN')

                                            <!-- Không cho phép ngừng xe đang thực hiện -->
                                            <button type="button"
                                                    class="btn btn-danger btn-sm"
                                                    title="Xe đang thực hiện chuyến"
                                                    disabled>

                                                <i class="bi bi-slash-circle"></i>

                                            </button>

                                        @else

                                            <!-- Nút ngừng hoạt động -->
                                            <form action="{{ route('xe-cap-cuu.ngung-hoat-dong', $xe->ma_xe) }}"
                                                method="POST"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn ngừng hoạt động xe này không?');">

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

                                <td colspan="8" class="text-center text-muted py-4">

                                    Không tìm thấy xe cấp cứu phù hợp.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PHÂN TRANG -->
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <span class="text-muted">

                    Hiển thị {{ $danhSachXe->count() }}
                    / {{ $danhSachXe->total() }} xe cấp cứu

                </span>

                {{ $danhSachXe->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

@endsection