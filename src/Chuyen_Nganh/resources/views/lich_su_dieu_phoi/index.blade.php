@extends('layouts.app')

@section('title', 'Lịch sử điều phối')
@section('page-title', 'Lịch sử điều phối')

@section('content')

@php
    $boLoc = [
        ['ma_xe', 'Xe cấp cứu', $danhSachXe, 'bien_so_xe'],
        ['ma_tai_xe', 'Tài xế', $danhSachTaiXe, 'ho_ten'],
        ['ma_nv_y_te', 'Nhân viên y tế', $danhSachYTe, 'ho_ten'],
        ['ma_nv_dieu_phoi', 'Điều phối viên', $danhSachDieuPhoi, 'ho_ten']
    ];
@endphp

<!-- THÔNG BÁO LỖI -->
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<!-- THỐNG KÊ -->
<div class="row">

    @foreach ([
        [$tongLichSu, 'Tổng nhật ký điều phối', 'primary', 'clock-history'],
        [$tongChuyen, 'Chuyến có nhật ký', 'info', 'truck'],
        [$tongThayThe, 'Lượt phân công bị thay thế', 'warning', 'arrow-left-right'],
        [$tongHoanThanh, 'Chuyến hoàn thành', 'success', 'check-circle']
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
            Nhật ký điều phối cấp cứu
        </h3>
    </div>

    <div class="card-body">

        <!-- BỘ LỌC -->
        <form action="{{ route('lich-su-dieu-phoi.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <div class="col-lg-6">

                <label for="tim_kiem" class="form-label">
                    Tìm kiếm
                </label>

                <input type="text"
                       name="tim_kiem"
                       id="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       value="{{ request('tim_kiem') }}"
                       placeholder="Mã chuyến, mã yêu cầu, biển số, họ tên...">

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="tu_ngay" class="form-label">
                    Từ ngày
                </label>

                <input type="date"
                       name="tu_ngay"
                       id="tu_ngay"
                       class="form-control"
                       value="{{ request('tu_ngay') }}">

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="den_ngay" class="form-label">
                    Đến ngày
                </label>

                <input type="date"
                       name="den_ngay"
                       id="den_ngay"
                       class="form-control"
                       value="{{ request('den_ngay') }}">

            </div>

            <!-- LỌC NGUỒN LỰC -->
            @foreach ($boLoc as [$key, $nhan, $danhSach, $cotTen])

                <div class="col-lg-3 col-md-6">

                    <label for="{{ $key }}" class="form-label">
                        {{ $nhan }}
                    </label>

                    <select name="{{ $key }}"
                            id="{{ $key }}"
                            class="form-select">

                        <option value="">Tất cả</option>

                        @foreach ($danhSach as $nguonLuc)

                            <option value="{{ $nguonLuc->{$key} }}"
                                @selected(
                                    (string) request($key)
                                    === (string) $nguonLuc->{$key}
                                )>

                                {{ $nguonLuc->{$cotTen} }}

                            </option>

                        @endforeach

                    </select>

                </div>

            @endforeach

            <div class="col-12 d-flex align-items-center
                        justify-content-between flex-wrap gap-2">

                <!-- Nút tìm kiếm và đặt lại -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Tìm kiếm
                    </button>

                    <a href="{{ route('lich-su-dieu-phoi.index') }}"
                    class="btn btn-secondary">

                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Đặt lại

                    </a>

                </div>

                <!-- Số lượng bản ghi hiển thị -->
                <div class="d-flex align-items-center gap-2">

                    <label for="per_page" class="mb-0">
                        Hiển thị:
                    </label>

                    <select name="per_page"
                            id="per_page"
                            class="form-select form-select-sm"
                            style="width: 85px;"
                            onchange="this.form.submit()">

                        @foreach ([10, 30, 50] as $soLuong)

                            <option value="{{ $soLuong }}"
                                @selected((int) request('per_page', 10) === $soLuong)>

                                {{ $soLuong }}

                            </option>

                        @endforeach

                    </select>

                    <span>bản ghi/trang</span>

                </div>

            </div>

        </form>

        <!-- BẢNG NHẬT KÝ -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle"
                   style="min-width: 1250px;">

                <thead>
                    <tr>
                        <th>Mã nhật ký</th>
                        <th>Mã chuyến</th>
                        <th>Xe cấp cứu</th>
                        <th>Tài xế</th>
                        <th>Nhân viên y tế</th>
                        <th>Điều phối viên</th>
                        <th>Nội dung điều phối</th>
                        <th>Thời gian</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($danhSachLichSu as $item)

                        <tr>

                            <td>#{{ $item->ma_lich_su_dp }}</td>

                            <td>
                                <strong>
                                    #{{ $item->ma_chuyen }}
                                </strong>

                                <div class="small text-muted">
                                    YC #{{ $item->ma_yeu_cau }}
                                </div>

                                <div class="small text-info">
                                    {{ $tenTrangThaiChuyen[
                                        $item->trang_thai_chuyen
                                    ] ?? $item->trang_thai_chuyen }}
                                </div>
                            </td>

                            <td>
                                {{ $item->bien_so_xe ?? 'Không có' }}
                            </td>

                            <td>
                                {{ $item->ten_tai_xe ?? 'Không có' }}
                            </td>

                            <td>
                                {{ $item->ten_nhan_vien_y_te ?? 'Không có' }}
                            </td>

                            <td>
                                {{ $item->ten_dieu_phoi ?? 'Chưa xác định' }}
                            </td>

                            <td style="max-width: 300px;">

                                <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ \Illuminate\Support\Str::limit($item->noi_dung_dieu_phoi, 160) }}</div>

                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $item->thoi_gian_dieu_phoi
                                )->format('d/m/Y H:i:s') }}
                            </td>

                            <td>

                                <a href="{{ route('lich-su-dieu-phoi.show', $item->ma_chuyen) }}"
                                   class="btn btn-info btn-sm"
                                   title="Xem toàn bộ lịch sử chuyến">

                                    <i class="bi bi-eye"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9"
                                class="text-center text-muted py-5">

                                <i class="bi bi-inbox fs-2"></i>

                                <p class="mt-2 mb-0">
                                    Không tìm thấy lịch sử điều phối phù hợp.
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
                Tìm thấy {{ $danhSachLichSu->total() }} nhật ký
            </span>

            <div>
                {{ $danhSachLichSu->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection