@extends('layouts.app')

@section('title', 'Cập nhật trạng thái cá nhân')

@section('page-title', 'Cập nhật trạng thái cá nhân')

@section('content')

@php

    $tenTrangThai = [
        'SAN_SANG' => 'Sẵn sàng',
        'DANG_THUC_HIEN' => 'Đang thực hiện',
        'TAM_NGHI' => 'Tạm nghỉ',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
    ];

    $mauTrangThai = [
        'SAN_SANG' => 'success',
        'DANG_THUC_HIEN' => 'primary',
        'TAM_NGHI' => 'warning',
        'NGUNG_HOAT_DONG' => 'secondary'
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


<!-- THÔNG TIN TÀI XẾ -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-person-vcard me-2"></i>

            Thông tin cá nhân

        </h3>

    </div>

    <div class="card-body">

        <div class="d-flex align-items-center gap-3 mb-4">

            <i class="bi bi-person-circle fs-1 text-primary"></i>

            <div>

                <h4 class="fw-bold mb-1">
                    {{ $taiXe->ho_ten }}
                </h4>

                <span class="text-muted">
                    Mã tài xế: #{{ $taiXe->ma_tai_xe }}
                </span>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <tr>
                    <th style="width: 35%;">Số điện thoại</th>
                    <td>{{ $taiXe->so_dien_thoai }}</td>
                </tr>

                <tr>
                    <th>Số giấy phép lái xe</th>
                    <td>{{ $taiXe->so_gplx }}</td>
                </tr>

                <tr>
                    <th>Hạng giấy phép</th>
                    <td>{{ $taiXe->hang_gplx }}</td>
                </tr>

                <tr>
                    <th>Trạng thái hiện tại</th>

                    <td>

                        <span class="badge fs-6 text-bg-{{ $mauTrangThai[$taiXe->trang_thai_lam_viec] ?? 'secondary' }}">

                            {{ $tenTrangThai[$taiXe->trang_thai_lam_viec]
                                ?? $taiXe->trang_thai_lam_viec }}

                        </span>

                    </td>

                </tr>

                <tr>
                    <th>Nhiệm vụ đang hiệu lực</th>

                    <td>

                        @if ($coPhanCong)

                            <span class="text-primary fw-semibold">
                                Đang có nhiệm vụ
                            </span>

                        @else

                            <span class="text-muted">
                                Không có nhiệm vụ
                            </span>

                        @endif

                    </td>

                </tr>

            </table>

        </div>

    </div>

</div>


<!-- CẬP NHẬT TRẠNG THÁI -->
<div class="card card-outline card-success">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-arrow-repeat me-2"></i>

            Cập nhật trạng thái làm việc

        </h3>

    </div>

    <div class="card-body">

        @if ($coTheCapNhat)

            <form action="{{ route('tai-xe-ca-nhan.cap-nhat-trang-thai') }}"
                  method="POST"
                  onsubmit="return confirm('Bạn xác nhận thay đổi trạng thái làm việc?');">

                @csrf
                @method('PATCH')

                <input type="hidden"
                       name="trang_thai_hien_tai"
                       value="{{ $taiXe->trang_thai_lam_viec }}">

                <div class="row g-3 mb-4">

                    <!-- TRẠNG THÁI SẴN SÀNG -->
                    <div class="col-md-6">

                        <label for="san_sang"
                               class="border border-success rounded p-3 d-block h-100"
                               style="cursor: pointer;">

                            <div class="form-check">

                                <input type="radio"
                                       name="trang_thai_lam_viec"
                                       id="san_sang"
                                       value="SAN_SANG"
                                       class="form-check-input"
                                       @checked(old(
                                           'trang_thai_lam_viec',
                                           $taiXe->trang_thai_lam_viec
                                       ) === 'SAN_SANG')
                                       required>

                                <span class="fw-bold text-success">
                                    Sẵn sàng
                                </span>

                            </div>

                            <div class="text-muted small mt-3">

                                Bạn có thể tiếp nhận nhiệm vụ mới
                                từ nhân viên điều phối.

                            </div>

                        </label>

                    </div>


                    <!-- TRẠNG THÁI TẠM NGHỈ -->
                    <div class="col-md-6">

                        <label for="tam_nghi"
                               class="border border-warning rounded p-3 d-block h-100"
                               style="cursor: pointer;">

                            <div class="form-check">

                                <input type="radio"
                                       name="trang_thai_lam_viec"
                                       id="tam_nghi"
                                       value="TAM_NGHI"
                                       class="form-check-input"
                                       @checked(old(
                                           'trang_thai_lam_viec',
                                           $taiXe->trang_thai_lam_viec
                                       ) === 'TAM_NGHI')
                                       required>

                                <span class="fw-bold text-warning">
                                    Tạm nghỉ
                                </span>

                            </div>

                            <div class="text-muted small mt-3">

                                Bạn sẽ không xuất hiện trong danh sách
                                tài xế khả dụng để phân công.

                            </div>

                        </label>

                    </div>

                </div>


                <div class="alert alert-info">

                    <i class="bi bi-info-circle me-2"></i>

                    Chỉ chuyển sang sẵn sàng khi bạn thực sự
                    đủ điều kiện tiếp nhận nhiệm vụ cấp cứu mới.

                </div>


                <div class="text-end">

                    <button type="submit"
                            class="btn btn-success">

                        <i class="bi bi-check-circle me-1"></i>

                        Lưu trạng thái

                    </button>

                </div>

            </form>

        @else

            <div class="alert alert-warning">

                <i class="bi bi-lock me-2"></i>

                Bạn không thể tự cập nhật trạng thái cá nhân
                khi đang có nhiệm vụ hoặc trạng thái hiện tại
                không cho phép thay đổi.

            </div>

            <p class="text-muted">

                Nếu cần tạm nghỉ trong quá trình thực hiện
                chuyến cấp cứu, vui lòng liên hệ điều phối viên
                để xử lý thay thế nguồn lực.

            </p>

            <a href="{{ route('tai-xe-ca-nhan.lich-phan-cong') }}"
               class="btn btn-primary">

                <i class="bi bi-calendar-check me-1"></i>

                Xem lịch phân công

            </a>

        @endif

    </div>

</div>

@endsection