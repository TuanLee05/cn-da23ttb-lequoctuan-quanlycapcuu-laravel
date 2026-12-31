@extends('layouts.app')

@section('title', 'Lịch sử điều phối')

@section('page-title', 'Lịch sử làm việc của nhân viên điều phối')

@section('content')

@php

    // Trạng thái nhân viên
    $trangThaiNhanVien = [
        'DANG_TRUC' => 'Đang trực',
        'NGOAI_CA' => 'Ngoài ca',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauNhanVien = [
        'DANG_TRUC' => 'success',
        'NGOAI_CA' => 'info',
        'TAM_NGHI' => 'warning',
        'NGUNG_HOAT_DONG' => 'secondary'
    ];

    // Trạng thái yêu cầu cấp cứu
    $trangThaiYeuCau = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    // Trạng thái phân công
    $trangThaiPhanCong = [
        'DANG_HIEU_LUC' => 'Đang hiệu lực',
        'DA_THAY_THE' => 'Đã thay thế',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    // Trạng thái chuyến
    $trangThaiChuyen = [
        'CHO_PHAN_CONG' => 'Chờ phân công',
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
        'HOAN_THANH' => 'Hoàn thành',
        'DA_HUY' => 'Đã hủy'
    ];

    // Màu trạng thái
    $mauTrangThai = [
        'CHO_PHAN_CONG' => 'secondary',
        'DA_PHAN_CONG' => 'primary',
        'DANG_THUC_HIEN' => 'warning',
        'DANG_HIEU_LUC' => 'primary',
        'DA_THAY_THE' => 'secondary',
        'DANG_DI_CHUYEN' => 'warning',
        'DA_DEN_NOI' => 'info',
        'DANG_VAN_CHUYEN' => 'warning',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    // Mức độ ưu tiên
    $mucDoUuTien = [
        'THAP' => 'Thấp',
        'TRUNG_BINH' => 'Trung bình',
        'CAO' => 'Cao',
        'KHAN_CAP' => 'Khẩn cấp'
    ];

    $mauUuTien = [
        'THAP' => 'secondary',
        'TRUNG_BINH' => 'info',
        'CAO' => 'warning',
        'KHAN_CAP' => 'danger'
    ];

    // Định dạng thời gian
    $dinhDangNgay = function ($ngay) {
        return $ngay
            ? \Carbon\Carbon::parse($ngay)->format('d/m/Y H:i')
            : 'Chưa cập nhật';
    };

    // Danh sách tab
    $danhSachTab = [
        'tiep_nhan' => [
            'Lịch sử tiếp nhận',
            'telephone',
            $tongYeuCau
        ],
        'phan_cong' => [
            'Lịch sử phân công',
            'calendar-check',
            $tongPhanCong
        ],
        'nhat_ky' => [
            'Nhật ký điều phối',
            'clock-history',
            $tongDieuPhoi
        ]
    ];

@endphp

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


<!-- THÔNG TIN NHÂN VIÊN ĐIỀU PHỐI -->
<div class="card card-outline card-primary">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-2 text-center">

                <i class="bi bi-person-circle text-primary"
                   style="font-size: 90px;"></i>

            </div>

            <div class="col-md-5">

                <h4 class="fw-bold">
                    {{ $nhanVien->ho_ten }}
                </h4>

                <p class="mb-2">

                    <strong>Mã nhân viên:</strong>
                    {{ $nhanVien->ma_nv_dieu_phoi }}

                </p>

                <p class="mb-2">

                    <strong>Ca trực:</strong>
                    {{ $nhanVien->ca_truc ?? 'Chưa phân ca' }}

                </p>

                <p class="mb-2">

                    <strong>Số điện thoại:</strong>
                    {{ $nhanVien->so_dien_thoai }}

                </p>

            </div>

            <div class="col-md-5">

                <p class="mb-2">

                    <strong>Tên đăng nhập:</strong>

                    {{ $nhanVien->taiKhoan?->ten_dang_nhap ?? 'Chưa có' }}

                </p>

                <p class="mb-2">

                    <strong>Trạng thái làm việc:</strong>

                    <span class="badge text-bg-{{ $mauNhanVien[$nhanVien->trang_thai_lam_viec] ?? 'secondary' }}">

                        {{ $trangThaiNhanVien[$nhanVien->trang_thai_lam_viec]
                            ?? $nhanVien->trang_thai_lam_viec }}

                    </span>

                </p>

                <p class="mb-2">

                    <strong>Trạng thái tài khoản:</strong>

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

                </p>

            </div>

        </div>

    </div>

</div>


<!-- THỐNG KÊ NGHIỆP VỤ -->
<div class="row">

    @foreach ([
        [$tongYeuCau, 'Yêu cầu đã tiếp nhận', 'primary', 'telephone'],
        [$tongPhanCong, 'Tổng lượt phân công', 'success', 'calendar-check'],
        [$phanCongHieuLuc, 'Phân công đang hiệu lực', 'warning', 'activity'],
        [$tongDieuPhoi, 'Tổng lượt điều phối', 'info', 'clock-history']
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


<!-- LỊCH SỬ LÀM VIỆC -->
<div class="card card-outline card-primary">

    <!-- DANH SÁCH TAB -->
    <div class="card-header">

        <ul class="nav nav-tabs card-header-tabs flex-wrap">

            @foreach ($danhSachTab as $key => $item)

                <li class="nav-item">

                    <a href="{{ route('nhan-vien-dieu-phoi.lich-su', [
                        'id' => $nhanVien->ma_nv_dieu_phoi,
                        'tab' => $key
                    ]) }}"

                       class="nav-link {{ $tab === $key ? 'active' : '' }}">

                        <i class="bi bi-{{ $item[1] }} me-1"></i>

                        {{ $item[0] }}

                        <span class="badge text-bg-secondary ms-1">

                            {{ $item[2] }}

                        </span>

                    </a>

                </li>

            @endforeach

        </ul>

    </div>


    <div class="card-body">

        <!-- BỘ LỌC TÌM KIẾM -->
        <form action="{{ route('nhan-vien-dieu-phoi.lich-su', $nhanVien->ma_nv_dieu_phoi) }}"
              method="GET"
              class="row g-3 mb-4">

            <!-- Giữ tab hiện tại -->
            <input type="hidden"
                   name="tab"
                   value="{{ $tab }}">

            <!-- Tìm kiếm -->
            <div class="{{ empty($trangThaiLoc) ? 'col-md-12' : 'col-md-8' }}">

                <label class="form-label">
                    Tìm kiếm lịch sử
                </label>

                <input type="text"
                       name="tim_kiem"
                       class="form-control"
                       maxlength="100"
                       value="{{ request('tim_kiem') }}"
                       placeholder="{{ match($tab) {
                           'tiep_nhan' => 'Mã yêu cầu, người liên hệ, địa điểm...',
                           'phan_cong' => 'Mã chuyến, biển số xe, tài xế, nhân viên y tế...',
                           default => 'Mã chuyến, nội dung điều phối, ghi chú...'
                       } }}">

            </div>

            <!-- Lọc trạng thái -->
            @if (!empty($trangThaiLoc))

                <div class="col-md-4">

                    <label class="form-label">
                        Trạng thái
                    </label>

                    <select name="trang_thai"
                            class="form-select">

                        <option value="">
                            Tất cả trạng thái
                        </option>

                        @foreach ($trangThaiLoc as $key => $value)

                            <option value="{{ $key }}"
                                @selected(request('trang_thai') === $key)>

                                {{ $value }}

                            </option>

                        @endforeach

                    </select>

                </div>

            @endif

            <!-- Từ ngày -->
            <div class="col-md-4">

                <label class="form-label">Từ ngày</label>

                <input type="date"
                       name="tu_ngay"
                       class="form-control"
                       value="{{ request('tu_ngay') }}">

            </div>

            <!-- Đến ngày -->
            <div class="col-md-4">

                <label class="form-label">Đến ngày</label>

                <input type="date"
                       name="den_ngay"
                       class="form-control"
                       value="{{ request('den_ngay') }}">

            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-md-4 d-flex align-items-end gap-2">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm

                </button>

                <a href="{{ route('nhan-vien-dieu-phoi.lich-su', [
                    'id' => $nhanVien->ma_nv_dieu_phoi,
                    'tab' => $tab
                ]) }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-repeat me-1"></i>
                    Đặt lại

                </a>

            </div>

        </form>


        <!-- ================================= -->
        <!-- TAB 1: LỊCH SỬ TIẾP NHẬN          -->
        <!-- ================================= -->

        @if ($tab === 'tiep_nhan')

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       style="min-width: 1100px;">

                    <thead>

                        <tr>
                            <th>Mã yêu cầu</th>
                            <th>Người liên hệ</th>
                            <th>Người cần hỗ trợ</th>
                            <th>Địa điểm đón</th>
                            <th>Mức độ ưu tiên</th>
                            <th>Thời gian tiếp nhận</th>
                            <th>Trạng thái</th>
                            <th>Ghi chú</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($lichSu as $item)

                            <tr>

                                <td>#{{ $item->ma_yeu_cau }}</td>

                                <td>{{ $item->nguoi_lien_he }}</td>

                                <td>
                                    {{ $item->nguoi_can_ho_tro ?? 'Chưa cập nhật' }}
                                </td>

                                <td>{{ $item->dia_diem_don }}</td>

                                <td>

                                    <span class="badge text-bg-{{ $mauUuTien[$item->muc_do_uu_tien] ?? 'secondary' }}">

                                        {{ $mucDoUuTien[$item->muc_do_uu_tien]
                                            ?? $item->muc_do_uu_tien }}

                                    </span>

                                </td>

                                <td>
                                    {{ $dinhDangNgay($item->thoi_gian_tiep_nhan) }}
                                </td>

                                <td>

                                    <span class="badge text-bg-{{ $mauTrangThai[$item->trang_thai_yeu_cau] ?? 'secondary' }}">

                                        {{ $trangThaiYeuCau[$item->trang_thai_yeu_cau]
                                            ?? $item->trang_thai_yeu_cau }}

                                    </span>

                                </td>

                                <td>
                                    {{ $item->ghi_chu ?? 'Không có' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center text-muted py-4">

                                    <i class="bi bi-inbox fs-3"></i>

                                    <p class="mt-2 mb-0">
                                        Không tìm thấy lịch sử tiếp nhận yêu cầu.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


        <!-- ================================= -->
        <!-- TAB 2: LỊCH SỬ PHÂN CÔNG          -->
        <!-- ================================= -->

        @elseif ($tab === 'phan_cong')

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       style="min-width: 1300px;">

                    <thead>

                        <tr>
                            <th>Mã phân công</th>
                            <th>Mã chuyến</th>
                            <th>Biển số xe</th>
                            <th>Tài xế</th>
                            <th>Nhân viên y tế</th>
                            <th>Địa điểm đón</th>
                            <th>Thời gian phân công</th>
                            <th>Trạng thái chuyến</th>
                            <th>Trạng thái phân công</th>
                            <th>Ghi chú</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($lichSu as $item)

                            <tr>

                                <td>#{{ $item->ma_phan_cong }}</td>

                                <td>
                                    <strong>
                                        #{{ $item->ma_chuyen }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $item->bien_so_xe ?? 'Chưa có' }}
                                </td>

                                <td>
                                    {{ $item->ten_tai_xe ?? 'Chưa có' }}
                                </td>

                                <td>
                                    {{ $item->ten_nhan_vien_y_te ?? 'Chưa có' }}
                                </td>

                                <td>
                                    {{ $item->dia_diem_don }}
                                </td>

                                <td>
                                    {{ $dinhDangNgay($item->thoi_gian_phan_cong) }}
                                </td>

                                <td>

                                    <span class="badge text-bg-{{ $mauTrangThai[$item->trang_thai_chuyen] ?? 'secondary' }}">

                                        {{ $trangThaiChuyen[$item->trang_thai_chuyen]
                                            ?? $item->trang_thai_chuyen }}

                                    </span>

                                </td>

                                <td>

                                    <span class="badge text-bg-{{ $mauTrangThai[$item->trang_thai_phan_cong] ?? 'secondary' }}">

                                        {{ $trangThaiPhanCong[$item->trang_thai_phan_cong]
                                            ?? $item->trang_thai_phan_cong }}

                                    </span>

                                </td>

                                <td>
                                    {{ $item->ghi_chu ?? 'Không có' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10"
                                    class="text-center text-muted py-4">

                                    <i class="bi bi-inbox fs-3"></i>

                                    <p class="mt-2 mb-0">
                                        Không tìm thấy lịch sử phân công.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


        <!-- ================================= -->
        <!-- TAB 3: NHẬT KÝ ĐIỀU PHỐI          -->
        <!-- ================================= -->

        @else

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       style="min-width: 900px;">

                    <thead>

                        <tr>
                            <th>Mã lịch sử</th>
                            <th>Mã chuyến</th>
                            <th>Mã phân công</th>
                            <th>Thời gian điều phối</th>
                            <th>Nội dung điều phối</th>
                            <th>Ghi chú</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($lichSu as $item)

                            <tr>

                                <td>
                                    #{{ $item->ma_lich_su_dp }}
                                </td>

                                <td>

                                    {{ $item->ma_chuyen
                                        ? '#' . $item->ma_chuyen
                                        : 'Không có' }}

                                </td>

                                <td>

                                    {{ $item->ma_phan_cong
                                        ? '#' . $item->ma_phan_cong
                                        : 'Không có' }}

                                </td>

                                <td>

                                    {{ $dinhDangNgay($item->thoi_gian_dieu_phoi) }}

                                </td>

                                <td style="min-width: 250px;"
                                    class="text-break">

                                    {{ $item->noi_dung_dieu_phoi }}

                                </td>

                                <td>

                                    {{ $item->ghi_chu ?? 'Không có' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    <i class="bi bi-inbox fs-3"></i>

                                    <p class="mt-2 mb-0">
                                        Không tìm thấy nhật ký điều phối.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @endif


        <!-- PHÂN TRANG -->
        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <span class="text-muted">

                Hiển thị {{ $lichSu->count() }}
                / {{ $lichSu->total() }} bản ghi

            </span>

            {{ $lichSu->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>


<!-- NÚT QUAY LẠI -->
<div class="card">

    <div class="card-body d-flex justify-content-end gap-2 flex-wrap">

        <a href="{{ route('nhan-vien-dieu-phoi.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Quay lại danh sách

        </a>

        <a href="{{ route('nhan-vien-dieu-phoi.show', $nhanVien->ma_nv_dieu_phoi) }}"
           class="btn btn-info">

            <i class="bi bi-person-vcard me-1"></i>
            Xem thông tin nhân viên

        </a>

    </div>

</div>

@endsection