@extends('layouts.app')

@section('title', 'Tìm kiếm xe cấp cứu')

@section('page-title', 'Tìm kiếm xe cấp cứu')

@section('content')

@php
    $mauTrangThai = [
        'SAN_SANG' => 'success',
        'DANG_THUC_HIEN' => 'primary',
        'BAO_TRI' => 'warning',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

    $mauKyThuat = [
        'BINH_THUONG' => 'success',
        'CAN_KIEM_TRA' => 'warning',
        'HU_HONG' => 'danger'
    ];
@endphp


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<!-- THỐNG KÊ XE CẤP CỨU -->
<div class="row">

    @foreach ([
        [$tongXe, 'Tổng số xe', 'primary', 'truck'],
        [$soXeKhaDung, 'Xe khả dụng', 'success', 'check-circle'],
        [$thongKe['DANG_THUC_HIEN'] ?? 0, 'Đang thực hiện', 'info', 'activity'],
        [$thongKe['BAO_TRI'] ?? 0, 'Đang bảo trì', 'warning', 'tools'],
        [$thongKe['NGUNG_HOAT_DONG'] ?? 0, 'Ngừng hoạt động', 'secondary', 'slash-circle']
    ] as $item)

        <div class="col mb-3" style="min-width: 170px;">

            <div class="small-box text-bg-{{ $item[2] }} mb-0">

                <div class="inner">
                    <h3>{{ $item[0] }}</h3>
                    <p>{{ $item[1] }}</p>
                </div>

                <i class="small-box-icon bi bi-{{ $item[3] }}"></i>

            </div>

        </div>

    @endforeach

</div>


<!-- DANH SÁCH XE -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">
            <i class="bi bi-search me-2"></i>
            Tra cứu thông tin xe cấp cứu
        </h3>

    </div>

    <div class="card-body">


        <!-- BỘ LỌC TÌM KIẾM -->
        <form action="{{ route('tim-kiem-xe.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <!-- TỪ KHÓA -->
            <div class="col-lg-4 col-md-6">

                <label for="tim_kiem" class="form-label">
                    Tìm kiếm
                </label>

                <input type="text"
                       name="tim_kiem"
                       id="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       value="{{ request('tim_kiem') }}"
                       placeholder="Mã xe, biển số, loại xe...">

            </div>


            <!-- TRẠNG THÁI XE -->
            <div class="col-lg-2 col-md-6">

                <label for="trang_thai" class="form-label">
                    Trạng thái xe
                </label>

                <select name="trang_thai"
                        id="trang_thai"
                        class="form-select">

                    <option value="">
                        Tất cả trạng thái
                    </option>

                    @foreach ($tenTrangThai as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('trang_thai') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>


            <!-- TÌNH TRẠNG KỸ THUẬT -->
            <div class="col-lg-3 col-md-6">

                <label for="ky_thuat" class="form-label">
                    Tình trạng kỹ thuật
                </label>

                <select name="ky_thuat"
                        id="ky_thuat"
                        class="form-select">

                    <option value="">
                        Tất cả tình trạng
                    </option>

                    @foreach ($tenKyThuat as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('ky_thuat') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>


            <!-- KHẢ NĂNG PHÂN CÔNG -->
            <div class="col-lg-3 col-md-6">

                <label for="kha_dung" class="form-label">
                    Khả năng phân công
                </label>

                <select name="kha_dung"
                        id="kha_dung"
                        class="form-select">

                    <option value="">Tất cả xe</option>

                    <option value="CO"
                        @selected(request('kha_dung') === 'CO')>

                        Có thể phân công

                    </option>

                    <option value="KHONG"
                        @selected(request('kha_dung') === 'KHONG')>

                        Không thể phân công

                    </option>

                </select>

            </div>


            <!-- NÚT TÌM KIẾM -->
            <div class="col-12 d-flex gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm

                </button>

                <a href="{{ route('tim-kiem-xe.index') }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Đặt lại

                </a>

            </div>

        </form>


        <!-- BẢNG DANH SÁCH XE -->
        <div class="table-responsive">

            <table class="table table-bordered
                          table-hover align-middle"
                   style="min-width: 1150px;">

                <thead>

                    <tr>
                        <th>Mã xe</th>
                        <th>Biển số xe</th>
                        <th>Loại xe</th>
                        <th>Tình trạng kỹ thuật</th>
                        <th>Trạng thái xe</th>
                        <th>Khả năng phân công</th>
                        <th>Chuyến hiện tại</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachXe as $xe)

                        @php
                            $soPhanCong =
                                (int) ($xe->so_phan_cong ?? 0);

                            $chuyenHopLe =
                                $soPhanCong === 1
                                && $xe->ma_chuyen !== null
                                && $xe->ma_yeu_cau !== null
                                && isset(
                                    $tenTrangThaiChuyen[
                                        $xe->trang_thai_chuyen
                                    ]
                                );

                            $duLieuBatNhat =
                                $soPhanCong > 1
                                || (
                                    $soPhanCong === 1
                                    && !$chuyenHopLe
                                )
                                || (
                                    $soPhanCong > 0
                                    && $xe->trang_thai_xe
                                        !== 'DANG_THUC_HIEN'
                                )
                                || (
                                    $soPhanCong === 0
                                    && $xe->trang_thai_xe
                                        === 'DANG_THUC_HIEN'
                                );
                        @endphp

                        <tr>

                            <!-- MÃ XE -->
                            <td>
                                #{{ $xe->ma_xe }}
                            </td>


                            <!-- BIỂN SỐ XE -->
                            <td>
                                <strong>
                                    {{ $xe->bien_so_xe }}
                                </strong>

                                <div class="small text-muted">
                                    {{ $xe->hang_xe ?? 'Chưa xác định' }}
                                </div>
                            </td>


                            <!-- LOẠI XE -->
                            <td>
                                {{ $xe->loai_xe }}
                            </td>


                            <!-- TÌNH TRẠNG KỸ THUẬT -->
                            <td>

                                <span class="badge text-bg-{{ $mauKyThuat[$xe->tinh_trang_ky_thuat] ?? 'secondary' }}">

                                    {{ $tenKyThuat[$xe->tinh_trang_ky_thuat]
                                        ?? $xe->tinh_trang_ky_thuat }}

                                </span>

                            </td>


                            <!-- TRẠNG THÁI XE -->
                            <td>

                                <span class="badge text-bg-{{ $mauTrangThai[$xe->trang_thai_xe] ?? 'secondary' }}">

                                    {{ $tenTrangThai[$xe->trang_thai_xe]
                                        ?? $xe->trang_thai_xe }}

                                </span>

                            </td>


                            <!-- KHẢ NĂNG PHÂN CÔNG -->
                            <td>

                                @if ($duLieuBatNhat)

                                    <span class="text-danger fw-semibold">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Cần kiểm tra dữ liệu
                                    </span>

                                @elseif ($xe->co_the_phan_cong)

                                    <span class="text-success fw-semibold">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Có thể phân công
                                    </span>

                                @else

                                    <span class="text-muted">
                                        <i class="bi bi-lock me-1"></i>
                                        Không khả dụng
                                    </span>

                                @endif

                            </td>


                            <!-- CHUYẾN HIỆN TẠI -->
                            <td>

                                @if ($duLieuBatNhat)

                                    <span class="text-danger small">
                                        Cần kiểm tra phân công
                                    </span>

                                @elseif ($chuyenHopLe)

                                    <strong>
                                        Chuyến #{{ $xe->ma_chuyen }}
                                    </strong>

                                    <div class="small text-info">

                                        {{ $tenTrangThaiChuyen[
                                            $xe->trang_thai_chuyen
                                        ] }}

                                    </div>

                                    <div class="small mt-1">

                                        TX: {{ $xe->ten_tai_xe
                                            ?? 'Chưa xác định' }}

                                    </div>

                                    <div class="small">

                                        YT: {{ $xe->ten_nhan_vien_y_te
                                            ?? 'Chưa xác định' }}

                                    </div>

                                @else

                                    <span class="text-muted">
                                        Không có chuyến
                                    </span>

                                @endif

                            </td>


                            <!-- THAO TÁC -->
                            <td>

                                <!-- NÚT XEM CHI TIẾT XE -->
                                <button type="button"
                                        class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#chiTietXe{{ $xe->ma_xe }}"
                                        title="Xem chi tiết xe">

                                    <i class="bi bi-eye"></i>

                                </button>

                                <!-- NÚT XEM CHUYẾN -->
                                @if ($chuyenHopLe && !$duLieuBatNhat)

                                    <a href="{{ route('yeu-cau-cap-cuu.show', $xe->ma_yeu_cau) }}"
                                       class="btn btn-primary btn-sm"
                                       title="Xem chuyến cấp cứu">

                                        <i class="bi bi-clipboard-pulse"></i>

                                    </a>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox fs-3"></i>

                                <p class="mt-2 mb-0">
                                    Không tìm thấy xe cấp cứu phù hợp.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PHÂN TRANG -->
        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <span class="text-muted">
                Tìm thấy {{ $danhSachXe->total() }} xe cấp cứu
            </span>

            <div>
                {{ $danhSachXe->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>


<!-- HỘP THOẠI CHI TIẾT XE -->
@foreach ($danhSachXe as $xe)

    <div class="modal fade"
         id="chiTietXe{{ $xe->ma_xe }}"
         tabindex="-1"
         aria-labelledby="tieuDeXe{{ $xe->ma_xe }}"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title"
                        id="tieuDeXe{{ $xe->ma_xe }}">

                        <i class="bi bi-truck me-2"></i>

                        Chi tiết xe {{ $xe->bien_so_xe }}

                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Đóng">
                    </button>

                </div>

                <div class="modal-body">

                    <table class="table table-bordered">

                        <tr>
                            <th style="width: 35%;">Mã xe</th>
                            <td>#{{ $xe->ma_xe }}</td>
                        </tr>

                        <tr>
                            <th>Biển số xe</th>
                            <td>{{ $xe->bien_so_xe }}</td>
                        </tr>

                        <tr>
                            <th>Loại xe</th>
                            <td>{{ $xe->loai_xe }}</td>
                        </tr>

                        <tr>
                            <th>Hãng xe</th>
                            <td>{{ $xe->hang_xe ?? 'Chưa cập nhật' }}</td>
                        </tr>

                        <tr>
                            <th>Năm sản xuất</th>
                            <td>
                                {{ $xe->nam_san_xuat ?? 'Chưa cập nhật' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tình trạng kỹ thuật</th>
                            <td>

                                <span class="badge text-bg-{{ $mauKyThuat[$xe->tinh_trang_ky_thuat] ?? 'secondary' }}">

                                    {{ $tenKyThuat[$xe->tinh_trang_ky_thuat]
                                        ?? $xe->tinh_trang_ky_thuat }}

                                </span>

                            </td>
                        </tr>

                        <tr>
                            <th>Trạng thái xe</th>
                            <td>

                                <span class="badge text-bg-{{ $mauTrangThai[$xe->trang_thai_xe] ?? 'secondary' }}">

                                    {{ $tenTrangThai[$xe->trang_thai_xe]
                                        ?? $xe->trang_thai_xe }}

                                </span>

                            </td>
                        </tr>

                        <tr>
                            <th>Khả năng phân công</th>
                            <td>

                                @if ($xe->co_the_phan_cong)

                                    <span class="text-success">
                                        Có thể phân công
                                    </span>

                                @else

                                    <span class="text-muted">
                                        Không khả dụng
                                    </span>

                                @endif

                            </td>
                        </tr>

                        <tr>
                            <th>Mô tả</th>

                            <td style="white-space: pre-wrap;">{{ $xe->mo_ta ?? 'Không có' }}</td>
                        </tr>

                    </table>

                    <div class="small text-muted">

                        Số lượt phân công đang hiệu lực:
                        {{ $xe->so_phan_cong ?? 0 }}

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Đóng

                    </button>

                </div>

            </div>

        </div>

    </div>

@endforeach

@endsection