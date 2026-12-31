@extends('layouts.app')

@section('title', 'Cập nhật trạng thái chuyến')

@section('page-title', 'Cập nhật trạng thái chuyến cấp cứu')

@section('content')

@php

    $mauTrangThai = [
        'DA_PHAN_CONG' => 'primary',
        'DANG_DI_CHUYEN' => 'info',
        'DA_DEN_NOI' => 'warning',
        'DANG_VAN_CHUYEN' => 'success'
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

    $tenThaoTac = [
        'DANG_DI_CHUYEN' => 'Bắt đầu di chuyển',
        'DA_DEN_NOI' => 'Xác nhận đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Bắt đầu vận chuyển'
    ];

    $dinhDangNgay = function ($ngay) {
        return $ngay
            ? \Carbon\Carbon::parse($ngay)->format('d/m/Y H:i')
            : 'Chưa ghi nhận';
    };

@endphp


<!-- THÔNG BÁO THÀNH CÔNG -->
@if (session('success'))

    <div class="alert alert-success">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

    </div>

@endif


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger">

        @foreach ($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

    </div>

@endif


<!-- THÔNG TIN ĐIỀU PHỐI VIÊN -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <h5 class="fw-bold mb-1">

                    <i class="bi bi-headset me-2"></i>

                    {{ $dieuPhoi->ho_ten }}

                </h5>

                <span class="text-muted">

                    Ca trực:
                    {{ $dieuPhoi->ca_truc ?? 'Chưa phân ca' }}

                </span>

            </div>

            @if ($dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC')

                <span class="badge text-bg-success">

                    Đang trực

                </span>

            @elseif ($dieuPhoi->trang_thai_lam_viec === 'TAM_NGHI')

                <span class="badge text-bg-warning">

                    Tạm nghỉ

                </span>

            @else

                <span class="badge text-bg-secondary">

                    Ngoài ca

                </span>

            @endif

        </div>

    </div>

</div>


<!-- CẢNH BÁO NGOÀI CA -->
@if ($dieuPhoi->trang_thai_lam_viec !== 'DANG_TRUC')

    <div class="alert alert-warning">

        <i class="bi bi-lock me-2"></i>

        Bạn không trong ca trực nên chỉ được xem
        thông tin chuyến cấp cứu.

    </div>

@endif


<!-- THỐNG KÊ CHUYẾN CẤP CỨU -->
<div class="row">

    @foreach ([
        ['DA_PHAN_CONG', 'primary', 'calendar-check'],
        ['DANG_DI_CHUYEN', 'info', 'truck'],
        ['DA_DEN_NOI', 'warning', 'geo-alt'],
        ['DANG_VAN_CHUYEN', 'success', 'heart-pulse']
    ] as $item)

        <div class="col-md-3 col-sm-6">

            <div class="small-box text-bg-{{ $item[1] }}">

                <div class="inner">

                    <h3>{{ $thongKe[$item[0]] ?? 0 }}</h3>

                    <p>{{ $tenTrangThai[$item[0]] }}</p>

                </div>

                <i class="small-box-icon bi bi-{{ $item[2] }}"></i>

            </div>

        </div>

    @endforeach

</div>


<!-- DANH SÁCH CHUYẾN -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-list-task me-2"></i>

            Danh sách chuyến cấp cứu đang hoạt động

        </h3>

    </div>

    <div class="card-body">


        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('trang-thai-chuyen.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <div class="col-md-6">

                <label class="form-label">

                    Tìm kiếm chuyến cấp cứu

                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       value="{{ request('tim_kiem') }}"
                       placeholder="Mã chuyến, mã YC, biển số, nhân sự...">

            </div>

            <div class="col-md-3">

                <label class="form-label">

                    Trạng thái chuyến

                </label>

                <select name="trang_thai"
                        class="form-select">

                    <option value="">

                        Tất cả trạng thái

                    </option>

                    @foreach ($trangThaiHoatDong as $key)

                        <option value="{{ $key }}"
                            @selected(request('trang_thai') === $key)>

                            {{ $tenTrangThai[$key] }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>

                    Tìm kiếm

                </button>

                <a href="{{ route('trang-thai-chuyen.index') }}"
                   class="btn btn-secondary">

                    Đặt lại

                </a>

            </div>

        </form>


        <!-- BẢNG DANH SÁCH CHUYẾN -->
        <div class="table-responsive">

            <table class="table table-bordered
                          table-hover align-middle"
                   style="min-width: 1300px;">

                <thead>

                    <tr>

                        <th>Mã chuyến</th>

                        <th>Mã YC</th>

                        <th>Địa điểm đón</th>

                        <th>Ưu tiên</th>

                        <th>Xe cấp cứu</th>

                        <th>Tài xế</th>

                        <th>Nhân viên y tế</th>

                        <th>Thời gian bắt đầu</th>

                        <th>Trạng thái</th>

                        <th style="min-width: 230px;">
                            Thao tác
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachChuyen as $chuyen)

                        @php

                            $trangThaiTiepTheo =
                                $chuyenTrangThai[
                                    $chuyen->trang_thai_chuyen
                                ] ?? null;

                            $trangThaiYeuCauMongMuon =
                                $chuyen->trang_thai_chuyen
                                    === 'DA_PHAN_CONG'
                                    ? 'DA_PHAN_CONG'
                                    : 'DANG_THUC_HIEN';

                            $duLieuHopLe =
                                (int) $chuyen->so_phan_cong === 1
                                && $chuyen->trang_thai_yeu_cau
                                    === $trangThaiYeuCauMongMuon
                                && $chuyen->thoi_gian_hoan_thanh === null
                                && (
                                    $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                                        ? $chuyen->thoi_gian_bat_dau === null
                                        : $chuyen->thoi_gian_bat_dau !== null
                                );
                            $taiXeDaXacNhan =
                                !empty($chuyen->thoi_gian_xac_nhan_tai_xe);

                            $yTeDaXacNhan =
                                !empty($chuyen->thoi_gian_xac_nhan_y_te);

                            $caHaiDaXacNhan =
                                $taiXeDaXacNhan && $yTeDaXacNhan;
                        @endphp

                        <tr>

                            <td>

                                <strong>
                                    #{{ $chuyen->ma_chuyen }}
                                </strong>

                            </td>

                            <td>

                                <a href="{{ route('yeu-cau-cap-cuu.show', $chuyen->ma_yeu_cau) }}">

                                    #{{ $chuyen->ma_yeu_cau }}

                                </a>

                            </td>

                            <td>

                                <i class="bi bi-geo-alt text-danger me-1"></i>

                                {{ $chuyen->dia_diem_don }}

                            </td>

                            <td>

                                <span class="badge text-bg-{{ $mauUuTien[$chuyen->muc_do_uu_tien] ?? 'secondary' }}">

                                    {{ $tenUuTien[$chuyen->muc_do_uu_tien]
                                        ?? $chuyen->muc_do_uu_tien }}

                                </span>

                            </td>

                            <td>

                                {{ $duLieuHopLe
                                    ? ($chuyen->bien_so_xe ?? 'Chưa xác định')
                                    : 'Cần kiểm tra' }}

                                @if ($duLieuHopLe)

                                    @if ($chuyen->tinh_trang_ky_thuat === 'CAN_KIEM_TRA')

                                        <div class="small text-warning fw-bold mt-1">

                                            <i class="bi bi-exclamation-triangle me-1"></i>

                                            Xe cần kiểm tra

                                        </div>

                                    @elseif ($chuyen->tinh_trang_ky_thuat === 'HU_HONG')

                                        <div class="small text-danger fw-bold mt-1">

                                            <i class="bi bi-x-circle me-1"></i>

                                            Xe bị hư hỏng

                                        </div>

                                    @elseif ($chuyen->tinh_trang_ky_thuat === null)

                                        <div class="small text-danger mt-1">
                                            Chưa xác định tình trạng kỹ thuật
                                        </div>

                                    @endif

                                @endif

                            </td>

                            <td>

                                {{ $duLieuHopLe
                                    ? ($chuyen->ten_tai_xe ?? 'Chưa xác định')
                                    : 'Cần kiểm tra' }}

                            </td>

                            <td>

                                {{ $duLieuHopLe
                                    ? ($chuyen->ten_nhan_vien_y_te ?? 'Chưa xác định')
                                    : 'Cần kiểm tra' }}

                            </td>

                            <td>

                                {{ $dinhDangNgay(
                                    $chuyen->thoi_gian_bat_dau
                                ) }}

                            </td>

                            <td>

                            
                                <span class="badge text-bg-{{ $mauTrangThai[$chuyen->trang_thai_chuyen] ?? 'secondary' }}">

                                    @if (
                                        $chuyen->thoi_gian_tai_xe_bao_hoan_thanh !== null
                                        && $chuyen->trang_thai_chuyen === 'DANG_VAN_CHUYEN'
                                    )

                                        Chờ xác nhận hoàn thành

                                    @else

                                        {{ $tenTrangThai[$chuyen->trang_thai_chuyen]
                                            ?? $chuyen->trang_thai_chuyen }}

                                    @endif

                                </span>
                                @if ($chuyen->thoi_gian_tai_xe_bao_hoan_thanh)

                                    <div class="small text-success mt-2">

                                        <i class="bi bi-check-circle-fill me-1"></i>

                                        Tài xế đã báo trở về

                                    </div>

                                    <div class="small text-secondary">

                                        {{ $dinhDangNgay(
                                            $chuyen->thoi_gian_tai_xe_bao_hoan_thanh
                                        ) }}

                                    </div>

                                @endif

                                
                                <div class="mt-2">

                                    <div class="mb-1">
                                        <span class="badge text-bg-{{ 
                                            $taiXeDaXacNhan ? 'success' : 'warning'
                                        }}">
                                            Tài xế:
                                            {{ $taiXeDaXacNhan
                                                ? 'Đã xác nhận'
                                                : 'Chờ xác nhận' }}
                                        </span>
                                    </div>

                                    <div>
                                        <span class="badge text-bg-{{
                                            $yTeDaXacNhan ? 'success' : 'warning'
                                        }}">
                                            Y tế:
                                            {{ $yTeDaXacNhan
                                                ? 'Đã xác nhận'
                                                : 'Chờ xác nhận' }}
                                        </span>
                                    </div>

                                </div>
                            </td>

                            <td>

                                <!-- Xem chi tiết -->
                                <a href="{{ route('yeu-cau-cap-cuu.show', $chuyen->ma_yeu_cau) }}"
                                   class="btn btn-info btn-sm mb-2">

                                    <i class="bi bi-eye me-1"></i>

                                    Xem chi tiết

                                </a>


                                @if (!$duLieuHopLe)

                                    <div class="small text-danger">

                                        Dữ liệu chuyến không nhất quán.

                                    </div>

                                @elseif ($dieuPhoi->trang_thai_lam_viec !== 'DANG_TRUC')

                                    <div class="small text-muted">

                                        <i class="bi bi-lock me-1"></i>

                                        Không trong ca trực

                                    </div>

                                @elseif (
                                    $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                                    && !$caHaiDaXacNhan
                                )

                                    <button type="button"
                                            class="btn btn-secondary btn-sm w-100"
                                            disabled>

                                        <i class="bi bi-lock me-1"></i>
                                        Chờ xác nhận

                                    </button>

                                    <div class="small text-warning mt-2">
                                        Chờ tài xế và nhân viên y tế xác nhận tham gia.
                                    </div>

                                @elseif (
                                    $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                                    && $chuyen->tinh_trang_ky_thuat !== 'BINH_THUONG'
                                )

                                    <div class="small text-danger">
                                        Xe chưa đủ điều kiện xuất phát.
                                    </div>

                                @elseif ($trangThaiTiepTheo)

                                    <!-- Biểu mẫu cập nhật trạng thái -->
                                    <form action="{{ route('trang-thai-chuyen.update', $chuyen->ma_yeu_cau) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn xác nhận cập nhật trạng thái chuyến này?');">

                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden"
                                            name="ma_phan_cong"
                                            value="{{ $chuyen->ma_phan_cong }}">
                                        <input type="hidden"
                                               name="trang_thai_hien_tai"
                                               value="{{ $chuyen->trang_thai_chuyen }}">

                                        <input type="hidden"
                                               name="trang_thai_moi"
                                               value="{{ $trangThaiTiepTheo }}">

                                        <textarea name="ghi_chu"
                                                  class="form-control form-control-sm mb-2"
                                                  rows="2"
                                                  maxlength="2000"
                                                  aria-label="Ghi chú cập nhật"
                                                  placeholder="Ghi chú cập nhật (nếu có)"></textarea>

                                        <button type="submit"
                                                class="btn btn-success btn-sm w-100">

                                            <i class="bi bi-arrow-right-circle me-1"></i>

                                            {{ $tenThaoTac[$trangThaiTiepTheo] }}

                                        </button>

                                    </form>

                                @elseif (
                                    $chuyen->trang_thai_chuyen === 'DANG_VAN_CHUYEN'
                                    && $caHaiDaXacNhan
                                    && $chuyen->thoi_gian_tai_xe_bao_hoan_thanh !== null
                                )

                                    <a href="{{ route(
                                        'trang-thai-chuyen.hoan-thanh-form',
                                        $chuyen->ma_yeu_cau
                                    ) }}"
                                    class="btn btn-success btn-sm">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Xác nhận hoàn thành

                                    </a>

                                @else

                                    <div class="small text-info">

                                        <i class="bi bi-hourglass-split me-1"></i>

                                        Đang chờ tài xế cập nhật tiến trình.

                                    </div>

                                @endif
                                <!-- ĐIỀU CHỈNH NGUỒN LỰC -->
                                @if (
                                    $duLieuHopLe
                                    && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC'
                                    && $chuyen->thoi_gian_tai_xe_bao_hoan_thanh === null
                                )

                                    <div class="d-flex flex-wrap gap-2 mt-2">

                                        <!-- Thay thế nguồn lực -->
                                        <a href="{{ route('trang-thai-chuyen.dieu-chinh', $chuyen->ma_yeu_cau) }}#thay-the-nguon-luc"
                                        class="btn btn-warning btn-sm">

                                            <i class="bi bi-arrow-left-right me-1"></i>

                                            Thay thế nguồn lực

                                        </a>

                                        <!-- Hủy chuyến chưa xuất phát -->
                                        @if (
                                            $chuyen->trang_thai_chuyen === 'DA_PHAN_CONG'
                                            && $chuyen->thoi_gian_bat_dau === null
                                        )

                                            <a href="{{ route('trang-thai-chuyen.dieu-chinh', $chuyen->ma_yeu_cau) }}#huy-chuyen"
                                            class="btn btn-danger btn-sm">

                                                <i class="bi bi-x-circle me-1"></i>

                                                Hủy chuyến

                                            </a>

                                        @endif

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox fs-3"></i>

                                <p class="mt-2 mb-0">

                                    Không có chuyến cấp cứu phù hợp.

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

                Tổng cộng {{ $danhSachChuyen->total() }}
                chuyến cấp cứu

            </span>

            <div>

                {{ $danhSachChuyen->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

@endsection