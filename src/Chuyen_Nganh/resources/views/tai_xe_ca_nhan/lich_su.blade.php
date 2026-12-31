@extends('layouts.app')

@section('title', 'Lịch sử chuyến cá nhân')

@section('page-title', 'Lịch sử chuyến cá nhân')

@section('content')

@php

    $mauTrangThai = [
        'HOAN_THANH' => 'success',
        'DA_THAY_THE' => 'warning',
        'DA_HUY' => 'danger'
    ];

    $tenUuTien = [
        'KHAN_CAP' => 'Khẩn cấp',
        'CAO' => 'Cao',
        'TRUNG_BINH' => 'Trung bình',
        'THAP' => 'Thấp'
    ];

    $dinhDangNgay = function ($ngay) {
        return $ngay
            ? \Carbon\Carbon::parse($ngay)->format('d/m/Y H:i')
            : 'Chưa ghi nhận';
    };

@endphp


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger">

        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif


<!-- THÔNG TIN TÀI XẾ -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-person-circle fs-1 text-primary"></i>

            <div>

                <h5 class="fw-bold mb-1">
                    {{ $taiXe->ho_ten }}
                </h5>

                <span class="text-muted">
                    Mã tài xế: #{{ $taiXe->ma_tai_xe }}
                </span>

            </div>

        </div>

    </div>

</div>


<!-- THỐNG KÊ LỊCH SỬ -->
<div class="row">

    @foreach ([
        [$tongLuot, 'Tổng lượt trong lịch sử', 'primary', 'clipboard-data'],
        [$thongKe['HOAN_THANH'] ?? 0, 'Hoàn thành', 'success', 'check-circle'],
        [$thongKe['DA_THAY_THE'] ?? 0, 'Đã thay thế', 'warning', 'arrow-left-right'],
        [$thongKe['DA_HUY'] ?? 0, 'Đã hủy', 'danger', 'x-circle']
    ] as $item)

        <div class="col-lg-3 col-sm-6">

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


<!-- DANH SÁCH LỊCH SỬ -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-clock-history me-2"></i>

            Danh sách lịch sử phân công cá nhân

        </h3>

    </div>

    <div class="card-body">

        <!-- BỘ LỌC -->
        <form action="{{ route('tai-xe-ca-nhan.lich-su') }}"
              method="GET"
              class="row g-3 mb-4">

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
                       placeholder="Mã chuyến, biển số xe...">

            </div>

            <div class="col-lg-2 col-md-6">

                <label for="trang_thai" class="form-label">
                    Kết quả phân công
                </label>

                <select name="trang_thai"
                        id="trang_thai"
                        class="form-select">

                    <option value="">
                        Tất cả
                    </option>

                    @foreach ($tenTrangThai as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('trang_thai') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="tu_ngay" class="form-label">
                    Phân công từ ngày
                </label>

                <input type="date"
                       name="tu_ngay"
                       id="tu_ngay"
                       class="form-control"
                       value="{{ request('tu_ngay') }}">

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="den_ngay" class="form-label">
                    Phân công đến ngày
                </label>

                <input type="date"
                       name="den_ngay"
                       id="den_ngay"
                       class="form-control"
                       value="{{ request('den_ngay') }}">

            </div>

            <div class="col-12 d-flex gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm

                </button>

                <a href="{{ route('tai-xe-ca-nhan.lich-su') }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Đặt lại

                </a>

            </div>

        </form>


        <!-- BẢNG LỊCH SỬ -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle"
                   style="min-width: 1150px;">

                <thead>

                    <tr>
                        <th>Mã chuyến</th>
                        <th>Xe cấp cứu</th>
                        <th>Địa điểm đón</th>
                        <th>Nhân viên y tế</th>
                        <th>Thời gian phân công</th>
                        <th>Kết quả phân công</th>
                        <th>Trạng thái chuyến</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachLichSu as $item)

                        <tr>

                            <td>

                                <strong>
                                    #{{ $item->ma_chuyen }}
                                </strong>

                                <div class="small text-muted">
                                    PC #{{ $item->ma_phan_cong }}
                                </div>

                            </td>

                            <td>

                                <strong>
                                    {{ $item->bien_so_xe ?? 'Chưa xác định' }}
                                </strong>

                            </td>

                            <td>{{ $item->dia_diem_don }}</td>

                            <td>

                                {{ $item->ten_nhan_vien_y_te
                                    ?? 'Chưa xác định' }}

                            </td>

                            <td>

                                {{ $dinhDangNgay(
                                    $item->thoi_gian_phan_cong
                                ) }}

                            </td>

                            <td>

                                <span class="badge text-bg-{{ $mauTrangThai[$item->trang_thai_phan_cong] ?? 'secondary' }}">

                                    {{ $tenTrangThai[$item->trang_thai_phan_cong]
                                        ?? $item->trang_thai_phan_cong }}

                                </span>

                            </td>

                            <td>

                                {{ $tenTrangThaiChuyen[$item->trang_thai_chuyen]
                                    ?? $item->trang_thai_chuyen }}

                            </td>

                            <td>

                                <button type="button"
                                        class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#lichSu{{ $item->ma_phan_cong }}"
                                        title="Xem chi tiết"
                                        aria-label="Xem chi tiết">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-5">

                                <i class="bi bi-inbox fs-2"></i>

                                <p class="mt-2 mb-0">

                                    Không tìm thấy lịch sử phân công phù hợp.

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

                Tìm thấy {{ $danhSachLichSu->total() }}
                lượt phân công

            </span>

            <div>

                {{ $danhSachLichSu->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>


<!-- MODAL XEM CHI TIẾT -->
@foreach ($danhSachLichSu as $item)

    <div class="modal fade"
         id="lichSu{{ $item->ma_phan_cong }}"
         tabindex="-1"
         aria-labelledby="tieuDe{{ $item->ma_phan_cong }}"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered
                    modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title"
                        id="tieuDe{{ $item->ma_phan_cong }}">

                        <i class="bi bi-clock-history me-2"></i>

                        Chi tiết phân công #{{ $item->ma_phan_cong }}

                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Đóng">

                    </button>

                </div>

                <div class="modal-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <tr>
                                <th>Mã chuyến</th>
                                <td>#{{ $item->ma_chuyen }}</td>
                            </tr>

                            <tr>
                                <th>Mã yêu cầu</th>
                                <td>#{{ $item->ma_yeu_cau }}</td>
                            </tr>

                            <tr>
                                <th>Địa điểm đón</th>
                                <td>{{ $item->dia_diem_don }}</td>
                            </tr>

                            <tr>
                                <th>Mức độ ưu tiên</th>
                                <td>
                                    {{ $tenUuTien[$item->muc_do_uu_tien]
                                        ?? $item->muc_do_uu_tien }}
                                </td>
                            </tr>

                            <tr>
                                <th>Xe cấp cứu</th>
                                <td>
                                    {{ $item->bien_so_xe
                                        ?? 'Chưa xác định' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Loại xe</th>
                                <td>
                                    {{ $item->loai_xe
                                        ?? 'Chưa xác định' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Nhân viên y tế</th>
                                <td>
                                    {{ $item->ten_nhan_vien_y_te
                                        ?? 'Chưa xác định' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Người phân công</th>
                                <td>
                                    {{ $item->ten_dieu_phoi
                                        ?? 'Chưa xác định' }}
                                </td>
                            </tr>

                            <tr>
                                <th>Thời gian phân công</th>
                                <td>
                                    {{ $dinhDangNgay(
                                        $item->thoi_gian_phan_cong
                                    ) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Thời gian bắt đầu chuyến</th>
                                <td>
                                    {{ $dinhDangNgay(
                                        $item->thoi_gian_bat_dau
                                    ) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Thời gian hoàn thành chuyến</th>
                                <td>
                                    {{ $dinhDangNgay(
                                        $item->thoi_gian_hoan_thanh
                                    ) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Kết quả phân công cá nhân</th>

                                <td>

                                    <span class="badge text-bg-{{ $mauTrangThai[$item->trang_thai_phan_cong] ?? 'secondary' }}">

                                        {{ $tenTrangThai[$item->trang_thai_phan_cong]
                                            ?? $item->trang_thai_phan_cong }}

                                    </span>

                                </td>
                            </tr>

                            <tr>
                                <th>Trạng thái chuyến hiện tại</th>
                                <td>
                                    {{ $tenTrangThaiChuyen[$item->trang_thai_chuyen]
                                        ?? $item->trang_thai_chuyen }}
                                </td>
                            </tr>

                        </table>

                    </div>

                    <h6 class="fw-bold mt-3">
                        Ghi chú phân công và báo cáo đã lưu
                    </h6>

                    <div class="border rounded p-3"
                         style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $item->ghi_chu_phan_cong ?? 'Không có ghi chú' }}</div>

                    @if ($item->trang_thai_phan_cong === 'DA_THAY_THE')

                        <div class="alert alert-warning mt-3 mb-0">

                            Lượt phân công này đã được thay thế.

                            Thời gian bắt đầu và hoàn thành bên trên
                            là thời gian của toàn bộ chuyến,
                            không phải thời gian tham gia riêng của bạn.

                        </div>

                    @endif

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