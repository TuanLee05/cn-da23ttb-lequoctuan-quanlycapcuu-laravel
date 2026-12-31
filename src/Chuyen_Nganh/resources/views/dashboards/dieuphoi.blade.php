@extends('layouts.app')

@section('title', 'Dashboard nhân viên điều phối')

@section('page-title', 'Tổng quan điều phối cấp cứu')

@section('content')

    <!-- Thông tin chào mừng -->
    <div class="alert alert-primary">
        <h5>
            <i class="bi bi-person-circle me-2"></i>
            Xin chào, {{ Auth::user()->ten_dang_nhap }}!
        </h5>

        <div>
            Bạn đang đăng nhập với vai trò Nhân viên điều phối.
        </div>
    </div>

    <!-- THỐNG KÊ NGUỒN LỰC -->
    <h5 class="mb-3">Tình trạng nguồn lực</h5>

    <div class="row">

        <!-- Xe sẵn sàng -->
        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $xeSanSang }}</h3>
                    <p>Xe cấp cứu sẵn sàng</p>
                </div>
                <i class="small-box-icon bi bi-truck"></i>
            </div>
        </div>

        <!-- Tài xế sẵn sàng -->
        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $taiXeSanSang }}</h3>
                    <p>Tài xế sẵn sàng</p>
                </div>
                <i class="small-box-icon bi bi-person-vcard"></i>
            </div>
        </div>

        <!-- Nhân viên y tế sẵn sàng -->
        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $yTeSanSang }}</h3>
                    <p>Nhân viên y tế sẵn sàng</p>
                </div>
                <i class="small-box-icon bi bi-people"></i>
            </div>
        </div>

    </div>

    <!-- THỐNG KÊ YÊU CẦU -->
    <h5 class="mb-3 mt-3">Tình trạng yêu cầu cấp cứu</h5>

    <div class="row">

        <!-- Chờ phân công -->
        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $choPhanCong }}</h3>
                    <p>Yêu cầu chờ phân công</p>
                </div>
                <i class="small-box-icon bi bi-clock"></i>
            </div>
        </div>

        <!-- Đã phân công -->
        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $daPhanCong }}</h3>
                    <p>Yêu cầu đã phân công</p>
                </div>
                <i class="small-box-icon bi bi-calendar-check"></i>
            </div>
        </div>

        <!-- Đang thực hiện -->
        <div class="col-lg-4 col-12">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>{{ $dangThucHien }}</h3>
                    <p>Yêu cầu đang thực hiện</p>
                </div>
                <i class="small-box-icon bi bi-activity"></i>
            </div>
        </div>

    </div>

    <!-- DANH SÁCH YÊU CẦU ĐANG CHỜ -->
    <div class="card card-outline card-warning mt-3">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-clock-history me-2"></i>
                Yêu cầu cấp cứu đang chờ phân công
            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>Mã yêu cầu</th>
                        <th>Người liên hệ</th>
                        <th>Số điện thoại</th>
                        <th>Địa điểm đón</th>
                        <th>Tình trạng ban đầu</th>
                        <th>Mức độ ưu tiên</th>
                        <th>Thời gian tiếp nhận</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($danhSachCho as $yc)

                        <tr>
                            <td>{{ $yc->ma_yeu_cau }}</td>

                            <td>{{ $yc->nguoi_lien_he }}</td>

                            <td>{{ $yc->sdt_lien_he }}</td>

                            <td>{{ $yc->dia_diem_don }}</td>

                            <td>{{ $yc->tinh_trang_ban_dau }}</td>

                            <td>
                                @switch($yc->muc_do_uu_tien)

                                    @case('KHAN_CAP')
                                        <span class="badge text-bg-danger">
                                            Khẩn cấp
                                        </span>
                                        @break

                                    @case('CAO')
                                        <span class="badge text-bg-warning">
                                            Cao
                                        </span>
                                        @break

                                    @case('TRUNG_BINH')
                                        <span class="badge text-bg-primary">
                                            Trung bình
                                        </span>
                                        @break

                                    @case('THAP')
                                        <span class="badge text-bg-secondary">
                                            Thấp
                                        </span>
                                        @break

                                    @default
                                        {{ $yc->muc_do_uu_tien }}

                                @endswitch
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $yc->thoi_gian_tiep_nhan
                                )->format('d/m/Y H:i') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Không có yêu cầu đang chờ phân công.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection