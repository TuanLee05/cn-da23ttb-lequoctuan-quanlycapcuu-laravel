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


<!-- THÔNG TIN NHÂN VIÊN Y TẾ -->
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
                    {{ $nhanVienYTe->ho_ten }}
                </h4>

                <span class="text-muted">
                    Mã nhân viên: #{{ $nhanVienYTe->ma_nv_y_te }}
                </span>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <tr>
                    <th style="width: 35%;">
                        Số điện thoại
                    </th>
                    <td>{{ $nhanVienYTe->so_dien_thoai }}</td>
                </tr>

                <tr>
                    <th>Chuyên môn</th>
                    <td>{{ $nhanVienYTe->chuyen_mon }}</td>
                </tr>

                <tr>
                    <th>Trạng thái hiện tại</th>

                    <td>
                        <span class="badge fs-6 text-bg-{{ $mauTrangThai[$nhanVienYTe->trang_thai_lam_viec] ?? 'secondary' }}">
                            {{ $tenTrangThai[$nhanVienYTe->trang_thai_lam_viec]
                                ?? $nhanVienYTe->trang_thai_lam_viec }}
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

            <form action="{{ route('nhan-vien-y-te-ca-nhan.cap-nhat-trang-thai') }}"
                  method="POST"
                  onsubmit="return confirm('Bạn xác nhận thay đổi trạng thái làm việc?');">

                @csrf
                @method('PATCH')

                <input type="hidden"
                       name="trang_thai_hien_tai"
                       value="{{ $nhanVienYTe->trang_thai_lam_viec }}">

                <div class="row g-3 mb-4">

                    @foreach ([
                        ['SAN_SANG', 'Sẵn sàng', 'success',
                            'Có thể tiếp nhận nhiệm vụ cấp cứu mới.'],

                        ['TAM_NGHI', 'Tạm nghỉ', 'warning',
                            'Không xuất hiện trong danh sách nhân viên y tế khả dụng.']
                    ] as $item)

                        <div class="col-md-6">

                            <label class="border border-{{ $item[2] }} rounded p-3 d-block h-100"
                                   style="cursor: pointer;">

                                <div class="form-check">

                                    <input type="radio"
                                           name="trang_thai_lam_viec"
                                           value="{{ $item[0] }}"
                                           class="form-check-input"
                                           @checked(
                                               old(
                                                   'trang_thai_lam_viec',
                                                   $nhanVienYTe->trang_thai_lam_viec
                                               ) === $item[0]
                                           )
                                           required>

                                    <span class="fw-bold text-{{ $item[2] }}">
                                        {{ $item[1] }}
                                    </span>

                                </div>

                                <div class="small text-muted mt-3">
                                    {{ $item[3] }}
                                </div>

                            </label>

                        </div>

                    @endforeach

                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Chỉ chuyển sang sẵn sàng khi bạn thực sự
                    đủ điều kiện tiếp nhận nhiệm vụ mới.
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
                Nếu không thể tiếp tục thực hiện nhiệm vụ,
                vui lòng liên hệ điều phối viên để xử lý
                thay thế nguồn lực.
            </p>

            <a href="{{ route('nhan-vien-y-te-ca-nhan.lich-phan-cong') }}"
               class="btn btn-primary">

                <i class="bi bi-calendar-check me-1"></i>
                Xem lịch phân công

            </a>

        @endif

    </div>

</div>

@endsection