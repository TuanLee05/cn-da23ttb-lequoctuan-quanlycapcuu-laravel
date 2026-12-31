@extends('layouts.app')

@section('title', 'Dashboard tài xế')

@section('page-title', 'Tổng quan công việc tài xế')

@section('content')

    @php
        $trangThaiLamViec = [
            'SAN_SANG' => 'Sẵn sàng',
            'DANG_THUC_HIEN' => 'Đang thực hiện',
            'TAM_NGHI' => 'Tạm nghỉ',
            'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
        ];

        $trangThaiChuyen = [
            'CHO_PHAN_CONG' => 'Chờ phân công',
            'DA_PHAN_CONG' => 'Đã phân công',
            'DANG_DI_CHUYEN' => 'Đang di chuyển',
            'DA_DEN_NOI' => 'Đã đến nơi',
            'DANG_VAN_CHUYEN' => 'Đang vận chuyển',
            'HOAN_THANH' => 'Hoàn thành',
            'DA_HUY' => 'Đã hủy'
        ];
    @endphp

    <!-- THÔNG TIN CHÀO MỪNG -->
    <div class="alert alert-primary">
        <h5>
            <i class="bi bi-person-circle me-2"></i>
            Xin chào, {{ $taiXe->ho_ten }}!
        </h5>

        <div>Bạn đang đăng nhập với vai trò Tài xế.</div>
    </div>

    <!-- THỐNG KÊ CÁ NHÂN -->
    <h5 class="mb-3">Thống kê công việc cá nhân</h5>

    <div class="row">

        <!-- Trạng thái làm việc -->
        <div class="col-lg-3 col-md-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h4>
                        {{ $trangThaiLamViec[$taiXe->trang_thai_lam_viec]
                            ?? $taiXe->trang_thai_lam_viec }}
                    </h4>

                    <p>Trạng thái làm việc</p>
                </div>

                <i class="small-box-icon bi bi-person-check"></i>
            </div>
        </div>

        <!-- Tổng số chuyến -->
        <div class="col-lg-3 col-md-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $tongChuyen }}</h3>
                    <p>Tổng chuyến được phân công</p>
                </div>

                <i class="small-box-icon bi bi-calendar-check"></i>
            </div>
        </div>

        <!-- Chuyến hoàn thành -->
        <div class="col-lg-3 col-md-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $chuyenHoanThanh }}</h3>
                    <p>Chuyến đã hoàn thành</p>
                </div>

                <i class="small-box-icon bi bi-check-circle"></i>
            </div>
        </div>

        <!-- Chuyến đang được phân công -->
        <div class="col-lg-3 col-md-6">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>{{ $chuyenDangThucHien }}</h3>
                    <p>Phân công đang hiệu lực</p>
                </div>

                <i class="small-box-icon bi bi-truck"></i>
            </div>
        </div>

    </div>

    <!-- CHUYẾN CẤP CỨU HIỆN TẠI -->
    <div class="card card-outline card-primary mt-3">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-truck me-2"></i>
                Chuyến cấp cứu hiện tại
            </h3>
        </div>

        <div class="card-body">

            @if ($chuyenHienTai)

                <div class="row">

                    <div class="col-md-6">

                        <p>
                            <strong>Mã chuyến:</strong>
                            #{{ $chuyenHienTai->ma_chuyen }}
                        </p>

                        <p>
                            <strong>Biển số xe:</strong>
                            {{ $chuyenHienTai->bien_so_xe }}
                        </p>

                        <p>
                            <strong>Loại xe:</strong>
                            {{ $chuyenHienTai->loai_xe }}
                        </p>

                        <p>
                            <strong>Địa điểm đón:</strong>
                            {{ $chuyenHienTai->dia_diem_don }}
                        </p>

                    </div>

                    <div class="col-md-6">

                        <p>
                            <strong>Nhân viên y tế:</strong>
                            {{ $chuyenHienTai->ten_nv_y_te }}
                        </p>

                        <p>
                            <strong>Thời gian phân công:</strong>

                            {{ \Carbon\Carbon::parse(
                                $chuyenHienTai->thoi_gian_phan_cong
                            )->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            <strong>Trạng thái:</strong>

                            <span class="badge text-bg-primary">
                                {{ $trangThaiChuyen[$chuyenHienTai->trang_thai_chuyen]
                                    ?? $chuyenHienTai->trang_thai_chuyen }}
                            </span>
                        </p>

                    </div>

                </div>

            @else

                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Hiện tại bạn chưa được phân công chuyến cấp cứu nào.
                </div>

            @endif

        </div>

    </div>

    <!-- LỊCH SỬ CHUYẾN -->
    <div class="card mt-3">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-clock-history me-2"></i>
                Lịch sử chuyến gần đây
            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>Mã chuyến</th>
                        <th>Biển số xe</th>
                        <th>Địa điểm đón</th>
                        <th>Thời gian phân công</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($lichSuChuyen as $chuyen)

                        <tr>
                            <td>#{{ $chuyen->ma_chuyen }}</td>

                            <td>{{ $chuyen->bien_so_xe }}</td>

                            <td>{{ $chuyen->dia_diem_don }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $chuyen->thoi_gian_phan_cong
                                )->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if ($chuyen->trang_thai_chuyen === 'HOAN_THANH')

                                    <span class="badge text-bg-success">
                                        Hoàn thành
                                    </span>

                                @elseif ($chuyen->trang_thai_chuyen === 'DA_HUY')

                                    <span class="badge text-bg-danger">
                                        Đã hủy
                                    </span>

                                @else

                                    <span class="badge text-bg-secondary">
                                        {{ $trangThaiChuyen[$chuyen->trang_thai_chuyen]
                                            ?? $chuyen->trang_thai_chuyen }}
                                    </span>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Chưa có lịch sử chuyến cấp cứu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection