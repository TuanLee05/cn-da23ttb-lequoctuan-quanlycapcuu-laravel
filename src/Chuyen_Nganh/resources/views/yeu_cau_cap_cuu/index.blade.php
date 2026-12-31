@extends('layouts.app')

@section('title', 'Quản lý yêu cầu cấp cứu')

@section('page-title', 'Quản lý yêu cầu cấp cứu')

@section('content')

@php

    // Màu mức độ ưu tiên
    $mauUuTien = [
        'KHAN_CAP' => 'danger',
        'CAO' => 'warning',
        'TRUNG_BINH' => 'info',
        'THAP' => 'secondary'
    ];

    // Màu trạng thái yêu cầu
    $mauTrangThai = [
        'CHO_PHAN_CONG' => 'warning',
        'DA_PHAN_CONG' => 'primary',
        'DANG_THUC_HIEN' => 'info',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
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

    <div class="alert alert-danger">

        @foreach ($errors->all() as $error)

            <div>
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ $error }}
            </div>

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

                    <i class="bi bi-check-circle me-1"></i>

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

        <i class="bi bi-info-circle me-2"></i>

        Bạn hiện không trong ca trực.
        Bạn có thể xem danh sách yêu cầu nhưng không
        được tiếp nhận hoặc phân công yêu cầu mới.

    </div>

@endif


<!-- THỐNG KÊ YÊU CẦU -->
<div class="row">

    @foreach ([
        [$tongYeuCau, 'Tổng yêu cầu', 'primary', 'clipboard-data'],
        [$choPhanCong, 'Chờ phân công', 'warning', 'hourglass-split'],
        [$daPhanCong, 'Đã phân công', 'primary', 'calendar-check'],
        [$dangThucHien, 'Đang thực hiện', 'info', 'truck'],
        [$hoanThanh, 'Hoàn thành', 'success', 'check-circle'],
        [$daHuy, 'Đã hủy', 'danger', 'x-circle']
    ] as $item)

        <div class="col-xl-2 col-md-4 col-6">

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


<!-- DANH SÁCH YÊU CẦU CẤP CỨU -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

            <h3 class="card-title">

                <i class="bi bi-clipboard-pulse me-2"></i>

                Danh sách yêu cầu cấp cứu

            </h3>

            <!-- Tiếp nhận yêu cầu mới -->
            @if ($dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC')

                <a href="{{ route('yeu-cau-cap-cuu.create') }}"
                class="btn btn-primary btn-sm">

                    <i class="bi bi-plus-circle me-1"></i>

                    Tiếp nhận yêu cầu mới

                </a>

            @else

                <button type="button"
                        class="btn btn-secondary btn-sm"
                        title="Bạn không trong ca trực"
                        disabled>

                    <i class="bi bi-lock me-1"></i>

                    Tiếp nhận yêu cầu mới

                </button>

            @endif

        </div>

    </div>


    <div class="card-body">

        <!-- TÌM KIẾM VÀ LỌC -->
        <form action="{{ route('yeu-cau-cap-cuu.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <input type="hidden"
                   name="per_page"
                   value="{{ $perPage }}">


            <!-- Tìm kiếm -->
            <div class="col-md-6">

                <label class="form-label">

                    Tìm kiếm yêu cầu

                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       value="{{ request('tim_kiem') }}"
                       placeholder="Mã yêu cầu, người liên hệ, SĐT, địa điểm...">

            </div>


            <!-- Mức độ ưu tiên -->
            <div class="col-md-3">

                <label class="form-label">

                    Mức độ ưu tiên

                </label>

                <select name="muc_do_uu_tien"
                        class="form-select">

                    <option value="">

                        Tất cả mức độ

                    </option>

                    @foreach ($mucDoUuTien as $key => $value)

                        <option value="{{ $key }}"
                            @selected(request('muc_do_uu_tien') === $key)>

                            {{ $value }}

                        </option>

                    @endforeach

                </select>

            </div>


            <!-- Trạng thái -->
            <div class="col-md-3">

                <label class="form-label">

                    Trạng thái yêu cầu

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


            <!-- Từ ngày -->
            <div class="col-md-4">

                <label class="form-label">

                    Từ ngày

                </label>

                <input type="date"
                       name="tu_ngay"
                       class="form-control"
                       value="{{ request('tu_ngay') }}">

            </div>


            <!-- Đến ngày -->
            <div class="col-md-4">

                <label class="form-label">

                    Đến ngày

                </label>

                <input type="date"
                       name="den_ngay"
                       class="form-control"
                       value="{{ request('den_ngay') }}">

            </div>


            <!-- Nút tìm kiếm và đặt lại -->
            <div class="col-md-4 d-flex
                        align-items-end gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>

                    Tìm kiếm

                </button>

                <a href="{{ route('yeu-cau-cap-cuu.index', [
                        'per_page' => $perPage
                    ]) }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-repeat me-1"></i>

                    Đặt lại

                </a>

            </div>

        </form>


        <!-- HƯỚNG DẪN THỨ TỰ HIỂN THỊ -->
        <div class="text-muted small mb-3">

            <i class="bi bi-sort-down me-1"></i>

            Danh sách được sắp xếp theo trạng thái xử lý:
            Chờ phân công, Đã phân công, Đang thực hiện,
            Đã hủy và Hoàn thành.

            Yêu cầu chờ phân công được ưu tiên theo mức độ
            khẩn cấp và thời gian tiếp nhận.

        </div>


        <!-- BẢNG DANH SÁCH -->
        <div class="table-responsive">

            <table class="table table-bordered
                          table-hover align-middle"
                   style="min-width: 1200px;">

                <thead>

                    <tr>

                        <th>Mã YC</th>

                        <th>Người liên hệ</th>

                        <th>Người cần hỗ trợ</th>

                        <th>Địa điểm đón</th>

                        <th>Mức độ ưu tiên</th>

                        <th>Thời gian tiếp nhận</th>

                        <th>Người tiếp nhận</th>

                        <th>Trạng thái</th>

                        <th>Thao tác</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($danhSachYeuCau as $yeuCau)

                        <tr>

                            <!-- Mã yêu cầu -->
                            <td>

                                <strong>

                                    #{{ $yeuCau->ma_yeu_cau }}

                                </strong>

                            </td>


                            <!-- Người liên hệ -->
                            <td>

                                <strong>

                                    {{ $yeuCau->nguoi_lien_he }}

                                </strong>

                                <div class="small text-muted">

                                    <i class="bi bi-telephone me-1"></i>

                                    {{ $yeuCau->sdt_lien_he }}

                                </div>

                            </td>


                            <!-- Người cần hỗ trợ -->
                            <td>

                                {{ $yeuCau->nguoi_can_ho_tro
                                    ?? 'Chưa xác định' }}

                            </td>


                            <!-- Địa điểm đón -->
                            <td style="min-width: 180px;">

                                <i class="bi bi-geo-alt me-1 text-danger"></i>

                                {{ $yeuCau->dia_diem_don }}

                            </td>


                            <!-- Mức độ ưu tiên -->
                            <td>

                                <span class="badge text-bg-{{ $mauUuTien[$yeuCau->muc_do_uu_tien] ?? 'secondary' }}">

                                    {{ $mucDoUuTien[$yeuCau->muc_do_uu_tien]
                                        ?? $yeuCau->muc_do_uu_tien }}

                                </span>

                            </td>


                            <!-- Thời gian tiếp nhận -->
                            <td>

                                {{ $yeuCau->thoi_gian_tiep_nhan
                                    ? \Carbon\Carbon::parse(
                                        $yeuCau->thoi_gian_tiep_nhan
                                    )->format('d/m/Y H:i')
                                    : 'Chưa cập nhật' }}

                            </td>


                            <!-- Người tiếp nhận -->
                            <td>

                                {{ $yeuCau->ten_dieu_phoi
                                    ?? 'Chưa xác định' }}

                            </td>


                            <!-- Trạng thái -->
                            <td>

                                <span class="badge text-bg-{{ $mauTrangThai[$yeuCau->trang_thai_yeu_cau] ?? 'secondary' }}">

                                    {{ $trangThai[$yeuCau->trang_thai_yeu_cau]
                                        ?? $yeuCau->trang_thai_yeu_cau }}

                                </span>

                            </td>


                            <!-- THAO TÁC -->
                            <td>

                                <div class="d-flex gap-1">

                                    <!-- Xem chi tiết -->
                                        <!-- Xem chi tiết -->
                                    <a href="{{ route('yeu-cau-cap-cuu.show', $yeuCau->ma_yeu_cau) }}"
                                    class="btn btn-info btn-sm"
                                    title="Xem chi tiết">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    @if ($yeuCau->trang_thai_yeu_cau === 'CHO_PHAN_CONG')

                                        <!-- Chỉnh sửa yêu cầu -->
                                        @if (
                                            $yeuCau->trang_thai_yeu_cau === 'CHO_PHAN_CONG'
                                            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC'
                                        )

                                            <a href="{{ route('yeu-cau-cap-cuu.edit', $yeuCau->ma_yeu_cau) }}"
                                            class="btn btn-warning btn-sm"
                                            title="Chỉnh sửa yêu cầu">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                        @else

                                            <button type="button"
                                                    class="btn btn-secondary btn-sm"
                                                    title="Không đủ điều kiện chỉnh sửa"
                                                    disabled>

                                                <i class="bi bi-pencil-square"></i>

                                            </button>

                                        @endif


                                        <!-- Phân công -->
                                        <!-- Phân công chuyến -->
                                        @if (
                                            $yeuCau->trang_thai_yeu_cau === 'CHO_PHAN_CONG'
                                            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC'
                                        )

                                            <a href="{{ route('phan-cong.create', $yeuCau->ma_yeu_cau) }}"
                                            class="btn btn-success btn-sm"
                                            title="Phân công chuyến">

                                                <i class="bi bi-calendar-check"></i>

                                            </a>

                                        @else

                                            <button type="button"
                                                    class="btn btn-secondary btn-sm"
                                                    title="Không đủ điều kiện phân công"
                                                    disabled>

                                                <i class="bi bi-calendar-check"></i>

                                            </button>

                                        @endif


                                        <!-- Hủy yêu cầu -->
                                        <!-- Hủy yêu cầu -->
                                        @if (
                                            $yeuCau->trang_thai_yeu_cau === 'CHO_PHAN_CONG'
                                            && $dieuPhoi->trang_thai_lam_viec === 'DANG_TRUC'
                                        )

                                            <a href="{{ route('yeu-cau-cap-cuu.huy-form', $yeuCau->ma_yeu_cau) }}"
                                            class="btn btn-danger btn-sm"
                                            title="Hủy yêu cầu">

                                                <i class="bi bi-x-circle"></i>

                                            </a>

                                        @else

                                            <button type="button"
                                                    class="btn btn-secondary btn-sm"
                                                    title="Không đủ điều kiện hủy yêu cầu"
                                                    disabled>

                                                <i class="bi bi-x-circle"></i>

                                            </button>

                                        @endif

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center text-muted py-4">

                                <i class="bi bi-inbox fs-3"></i>

                                <p class="mt-2 mb-0">

                                    Không tìm thấy yêu cầu cấp cứu phù hợp.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PHÂN TRANG VÀ SỐ LƯỢNG HIỂN THỊ -->
        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <form action="{{ route('yeu-cau-cap-cuu.index') }}"
                  method="GET"
                  class="d-flex align-items-center gap-2 flex-wrap">

                <!-- Giữ lại các bộ lọc -->
                <input type="hidden"
                       name="tim_kiem"
                       value="{{ request('tim_kiem') }}">

                <input type="hidden"
                       name="muc_do_uu_tien"
                       value="{{ request('muc_do_uu_tien') }}">

                <input type="hidden"
                       name="trang_thai"
                       value="{{ request('trang_thai') }}">

                <input type="hidden"
                       name="tu_ngay"
                       value="{{ request('tu_ngay') }}">

                <input type="hidden"
                       name="den_ngay"
                       value="{{ request('den_ngay') }}">

                <span>Hiển thị</span>

                <select name="per_page"
                        class="form-select form-select-sm"
                        style="width: auto; min-width: 75px;"
                        aria-label="Số yêu cầu mỗi trang"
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

                    trên {{ $danhSachYeuCau->total() }}
                    yêu cầu

                </span>

            </form>

            <div>

                {{ $danhSachYeuCau->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

@endsection