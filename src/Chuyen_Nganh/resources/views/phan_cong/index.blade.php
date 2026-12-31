@extends('layouts.app')

@section('title', 'Phân công chuyến cấp cứu')

@section('page-title', 'Phân công chuyến cấp cứu')

@section('content')

@php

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


<!-- THÔNG TIN NHÂN VIÊN ĐIỀU PHỐI -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <h5 class="fw-bold mb-2">

                    <i class="bi bi-headset me-2"></i>

                    {{ $dieuPhoi->ho_ten }}

                </h5>

                <span class="text-muted">

                    Ca trực:
                    {{ $dieuPhoi->ca_truc ?? 'Chưa phân ca' }}

                </span>

            </div>

            @if ($dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC')

                <span class="badge text-bg-success fs-6">

                    Đang trực

                </span>

            @elseif ($dieuPhoi->trang_thai_lam_viec === 'TAM_NGHI')

                <span class="badge text-bg-warning fs-6">

                    Tạm nghỉ

                </span>

            @else

                <span class="badge text-bg-secondary fs-6">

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
        danh sách và thông tin nguồn lực.

    </div>

@endif


<!-- THỐNG KÊ YÊU CẦU CHỜ PHÂN CÔNG -->
<h5 class="mb-3">

    <i class="bi bi-clipboard-data me-2"></i>

    Yêu cầu chờ phân công

</h5>

<div class="row">

    @foreach ([
        [$tongChoPhanCong, 'Tổng đang chờ', 'primary', 'clipboard-pulse'],
        [$khanCap, 'Khẩn cấp', 'danger', 'exclamation-triangle'],
        [$cao, 'Cao', 'warning', 'arrow-up-circle'],
        [$trungBinh, 'Trung bình', 'info', 'dash-circle'],
        [$thap, 'Thấp', 'secondary', 'arrow-down-circle']
    ] as $item)

        <div class="col mb-3" style="min-width: 160px;">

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


<!-- CẢNH BÁO YÊU CẦU KHẨN CẤP -->
@if ($khanCap > 0)

    <div class="alert alert-danger">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                <strong>

                    Có {{ $khanCap }} yêu cầu khẩn cấp
                    đang chờ phân công!

                </strong>

            </div>

            <a href="{{ route('phan-cong.index', [
                    'muc_do_uu_tien' => 'KHAN_CAP',
                    'per_page' => $perPage
                ]) }}"
               class="btn btn-outline-danger btn-sm">

                Xem yêu cầu khẩn cấp

            </a>

        </div>

    </div>

@endif


<!-- THỐNG KÊ NGUỒN LỰC -->
<h5 class="mt-4 mb-3">

    <i class="bi bi-people me-2"></i>

    Nguồn lực khả dụng

</h5>

<div class="row">

    @foreach ([
        [$thongKeNguonLuc['xe'], 'Xe cấp cứu khả dụng', 'truck'],
        [$thongKeNguonLuc['tai_xe'], 'Tài xế khả dụng', 'person-vcard'],
        [$thongKeNguonLuc['nhan_vien_y_te'], 'Nhân viên y tế khả dụng', 'heart-pulse']
    ] as $item)

        <div class="col-md-4">

            <div class="small-box text-bg-{{ $item[0] > 0 ? 'success' : 'danger' }}">

                <div class="inner">

                    <h3>{{ $item[0] }}</h3>

                    <p>{{ $item[1] }}</p>

                </div>

                <i class="small-box-icon bi bi-{{ $item[2] }}"></i>

            </div>

        </div>

    @endforeach

</div>


<!-- KHẢ NĂNG ĐÁP ỨNG -->
<div class="card card-outline card-info">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-bar-chart me-2"></i>

            Khả năng bố trí nguồn lực

        </h3>

    </div>

    <div class="card-body">

        <div class="row text-center">

            <div class="col-md-4 mb-3">

                <h3 class="text-warning">

                    {{ $tongChoPhanCong }}

                </h3>

                <div>Yêu cầu đang chờ</div>

            </div>

            <div class="col-md-4 mb-3">

                <h3 class="text-success">

                    {{ $thongKeNguonLuc['so_toi_da'] }}

                </h3>

                <div>Bộ nguồn lực tối đa theo số lượng</div>

            </div>

            <div class="col-md-4 mb-3">

                <h3 class="text-danger">

                    {{ max(
                        0,
                        $tongChoPhanCong
                        - $thongKeNguonLuc['so_toi_da']
                    ) }}

                </h3>

                <div>Yêu cầu vượt khả năng hiện tại</div>

            </div>

        </div>

        <div class="text-muted small">

            <i class="bi bi-info-circle me-1"></i>

            Số liệu được tính theo mô hình một xe,
            một tài xế và một nhân viên y tế cho mỗi chuyến.

            Điều phối viên vẫn phải kiểm tra sự phù hợp
            của nguồn lực trước khi xác nhận phân công.

        </div>

    </div>

</div>


<!-- CẢNH BÁO THIẾU NGUỒN LỰC -->
@if (
    $tongChoPhanCong > 0
    && !$thongKeNguonLuc['du_nguon_luc']
)

    <div class="alert alert-danger">

        <strong>

            <i class="bi bi-exclamation-triangle me-2"></i>

            Chưa đủ nguồn lực để bố trí một chuyến cấp cứu.

        </strong>

        <ul class="mt-2 mb-0">

            @if ($thongKeNguonLuc['xe'] == 0)

                <li>Không có xe cấp cứu khả dụng.</li>

            @endif

            @if ($thongKeNguonLuc['tai_xe'] == 0)

                <li>Không có tài xế khả dụng.</li>

            @endif

            @if ($thongKeNguonLuc['nhan_vien_y_te'] == 0)

                <li>Không có nhân viên y tế khả dụng.</li>

            @endif

        </ul>

    </div>

@elseif (
    $tongChoPhanCong > $thongKeNguonLuc['so_toi_da']
)

    <div class="alert alert-warning">

        <i class="bi bi-info-circle me-2"></i>

        Số yêu cầu đang chờ vượt quá khả năng bố trí
        nguồn lực đồng thời hiện tại.

        Cần ưu tiên xử lý và xem xét phương án hỗ trợ phù hợp.

    </div>

@endif


<!-- DANH SÁCH YÊU CẦU CHỜ PHÂN CÔNG -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-list-task me-2"></i>

            Danh sách yêu cầu chờ phân công

        </h3>

    </div>

    <div class="card-body">

        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('phan-cong.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <input type="hidden"
                   name="per_page"
                   value="{{ $perPage }}">

            <div class="col-md-6">

                <label class="form-label">
                    Tìm kiếm yêu cầu
                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       value="{{ request('tim_kiem') }}"
                       placeholder="Mã YC, người liên hệ, SĐT, địa điểm...">

            </div>

            <div class="col-md-3">

                <label class="form-label">
                    Mức độ ưu tiên
                </label>

                <select name="muc_do_uu_tien"
                        class="form-select">

                    <option value="">
                        Tất cả mức độ
                    </option>

                    @foreach ($tenUuTien as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('muc_do_uu_tien') === $key)>

                            {{ $value }}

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

                <a href="{{ route('phan-cong.index', [
                        'per_page' => $perPage
                    ]) }}"
                   class="btn btn-secondary">

                    Đặt lại

                </a>

            </div>

        </form>


        <!-- HƯỚNG DẪN SẮP XẾP -->
        <div class="small text-muted mb-3">

            <i class="bi bi-sort-down me-1"></i>

            Khẩn cấp, cao, trung bình, thấp.
            Cùng mức độ ưu tiên, yêu cầu tiếp nhận trước
            được hiển thị trước.

        </div>


        <!-- BẢNG DANH SÁCH -->
        <div class="table-responsive">

            <table class="table table-bordered
                          table-hover align-middle"
                   style="min-width: 1100px;">

                <thead>

                    <tr>

                        <th>Mã YC</th>

                        <th>Người liên hệ</th>

                        <th>Người cần hỗ trợ</th>

                        <th>Địa điểm đón</th>

                        <th>Mức độ ưu tiên</th>

                        <th>Thời gian tiếp nhận</th>

                        <th>Người tiếp nhận</th>

                        <th>Thao tác</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($danhSachYeuCau as $yeuCau)

                        <tr>

                            <td>

                                <strong>
                                    #{{ $yeuCau->ma_yeu_cau }}
                                </strong>

                            </td>

                            <td>

                                {{ $yeuCau->nguoi_lien_he }}

                                <div class="small text-muted">

                                    <i class="bi bi-telephone me-1"></i>

                                    {{ $yeuCau->sdt_lien_he }}

                                </div>

                            </td>

                            <td>

                                {{ $yeuCau->nguoi_can_ho_tro
                                    ?? 'Chưa xác định' }}

                            </td>

                            <td style="min-width: 180px;">

                                <i class="bi bi-geo-alt text-danger me-1"></i>

                                {{ $yeuCau->dia_diem_don }}

                            </td>

                            <td>

                                <span class="badge text-bg-{{ $mauUuTien[$yeuCau->muc_do_uu_tien] ?? 'secondary' }}">

                                    {{ $tenUuTien[$yeuCau->muc_do_uu_tien]
                                        ?? $yeuCau->muc_do_uu_tien }}

                                </span>

                            </td>

                            <td>

                                {{ $yeuCau->thoi_gian_tiep_nhan
                                    ? \Carbon\Carbon::parse(
                                        $yeuCau->thoi_gian_tiep_nhan
                                    )->format('d/m/Y H:i')
                                    : 'Chưa ghi nhận' }}

                            </td>

                            <td>

                                {{ $yeuCau->ten_dieu_phoi
                                    ?? 'Chưa xác định' }}

                            </td>

                            <td>

                                <div class="d-flex gap-1">

                                    <!-- Xem chi tiết -->
                                    <a href="{{ route('yeu-cau-cap-cuu.show', $yeuCau->ma_yeu_cau) }}"
                                       class="btn btn-info btn-sm"
                                       title="Xem chi tiết">

                                        <i class="bi bi-eye"></i>

                                    </a>


                                    @if (!$yeuCau->co_the_phan_cong)

                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                title="Dữ liệu chuyến không nhất quán"
                                                disabled>

                                            <i class="bi bi-exclamation-triangle"></i>

                                        </button>

                                    @elseif (
                                        !$thongKeNguonLuc['du_nguon_luc']
                                        || $dieuPhoi->trang_thai_lam_viec !== 'DANG_TRUC'
                                    )

                                        <button type="button"
                                                class="btn btn-secondary btn-sm"
                                                title="Chưa đủ điều kiện phân công"
                                                disabled>

                                            <i class="bi bi-lock"></i>

                                        </button>

                                    @else

                                        <!-- Phân công chuyến cấp cứu -->
                                        <a href="{{ route('phan-cong.create', $yeuCau->ma_yeu_cau) }}"
                                        class="btn btn-success btn-sm"
                                        title="Phân công chuyến cấp cứu">

                                            <i class="bi bi-calendar-check me-1"></i>

                                            Phân công

                                        </a>

                                    @endif

                                </div>

                                @if (!$yeuCau->co_the_phan_cong)

                                    <div class="small text-danger mt-2">

                                        Cần kiểm tra dữ liệu chuyến

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox fs-3"></i>

                                <p class="mt-2 mb-0">

                                    Không có yêu cầu chờ phân công phù hợp.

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

            <form action="{{ route('phan-cong.index') }}"
                  method="GET"
                  class="d-flex align-items-center gap-2">

                <input type="hidden"
                       name="tim_kiem"
                       value="{{ request('tim_kiem') }}">

                <input type="hidden"
                       name="muc_do_uu_tien"
                       value="{{ request('muc_do_uu_tien') }}">

                <span>Hiển thị</span>

                <select name="per_page"
                        class="form-select form-select-sm"
                        style="width: auto;"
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

                    trên {{ $danhSachYeuCau->total() }} yêu cầu

                </span>

            </form>

            <div>

                {{ $danhSachYeuCau->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

@endsection