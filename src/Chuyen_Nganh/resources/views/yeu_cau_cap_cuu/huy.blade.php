@extends('layouts.app')

@section('title', 'Hủy yêu cầu cấp cứu')

@section('page-title', 'Hủy yêu cầu cấp cứu')

@section('content')

@php

    $mucDoUuTien = [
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


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger">

        @foreach ($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

    </div>

@endif


<!-- THÔNG TIN YÊU CẦU -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-clipboard-pulse me-2"></i>

            Thông tin yêu cầu cấp cứu

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <tr>

                    <th style="width: 30%;">
                        Mã yêu cầu
                    </th>

                    <td>

                        #{{ $yeuCau->ma_yeu_cau }}

                    </td>

                </tr>

                <tr>

                    <th>Người liên hệ</th>

                    <td>{{ $yeuCau->nguoi_lien_he }}</td>

                </tr>

                <tr>

                    <th>Số điện thoại liên hệ</th>

                    <td>{{ $yeuCau->sdt_lien_he }}</td>

                </tr>

                <tr>

                    <th>Người cần hỗ trợ</th>

                    <td>

                        {{ $yeuCau->nguoi_can_ho_tro
                            ?? 'Chưa xác định' }}

                    </td>

                </tr>

                <tr>

                    <th>Địa điểm đón</th>

                    <td>{{ $yeuCau->dia_diem_don }}</td>

                </tr>

                <tr>

                    <th>Tình trạng ban đầu</th>

                    <td style="white-space: pre-wrap;">{{ $yeuCau->tinh_trang_ban_dau }}</td>

                </tr>

                <tr>

                    <th>Mức độ ưu tiên</th>

                    <td>

                        <span class="badge text-bg-{{ $mauUuTien[$yeuCau->muc_do_uu_tien] ?? 'secondary' }}">

                            {{ $mucDoUuTien[$yeuCau->muc_do_uu_tien]
                                ?? $yeuCau->muc_do_uu_tien }}

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>Thời gian tiếp nhận</th>

                    <td>

                        {{ $yeuCau->thoi_gian_tiep_nhan
                            ? \Carbon\Carbon::parse(
                                $yeuCau->thoi_gian_tiep_nhan
                            )->format('d/m/Y H:i')
                            : 'Chưa ghi nhận' }}

                    </td>

                </tr>

                <tr>

                    <th>Nhân viên tiếp nhận</th>

                    <td>

                        {{ $yeuCau->nhanVienDieuPhoi?->ho_ten
                            ?? 'Chưa xác định' }}

                    </td>

                </tr>

                <tr>

                    <th>Trạng thái hiện tại</th>

                    <td>

                        <span class="badge text-bg-warning">

                            Chờ phân công

                        </span>

                    </td>

                </tr>

            </table>

        </div>

    </div>

</div>


<!-- BIỂU MẪU HỦY YÊU CẦU -->
<form action="{{ route('yeu-cau-cap-cuu.huy', $yeuCau->ma_yeu_cau) }}"
      method="POST"
      onsubmit="return confirm('Bạn có chắc chắn muốn hủy yêu cầu cấp cứu này không?');">

    @csrf
    @method('PATCH')

    <div class="card card-outline card-danger">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-x-circle me-2"></i>

                Thông tin hủy yêu cầu

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Người thực hiện hủy -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Nhân viên thực hiện hủy

                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $dieuPhoi->ho_ten }}"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                </div>


                <!-- Thời gian hủy -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Thời gian hủy

                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="Tự động ghi nhận khi xác nhận"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                </div>


                <!-- Lý do hủy -->
                <div class="col-md-12 mb-3">

                    <label for="ly_do_huy" class="form-label">

                        Lý do hủy yêu cầu

                        <span class="text-danger">*</span>

                    </label>

                    <textarea name="ly_do_huy"
                              id="ly_do_huy"
                              class="form-control @error('ly_do_huy') is-invalid @enderror"
                              rows="4"
                              maxlength="1000"
                              placeholder="Nhập lý do hủy yêu cầu cấp cứu..."
                              required>{{ old('ly_do_huy') }}</textarea>

                    @error('ly_do_huy')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                    <div class="form-text">

                        Lý do hủy sẽ được lưu lại
                        để phục vụ kiểm tra và truy vết.

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- CẢNH BÁO TRƯỚC KHI HỦY -->
    <div class="alert alert-danger">

        <h5>

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            Lưu ý trước khi xác nhận

        </h5>

        <ul class="mb-0">

            <li>
                Yêu cầu sẽ chuyển sang trạng thái Đã hủy.
            </li>

            <li>
                Không thể tiếp tục chỉnh sửa hoặc phân công yêu cầu.
            </li>

            <li>
                Thông tin yêu cầu vẫn được lưu trong hệ thống.
            </li>

            <li>
                Không thể khôi phục yêu cầu bằng chức năng hiện tại.
            </li>

        </ul>

    </div>


    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end
                    gap-2 flex-wrap">

            <a href="{{ route('yeu-cau-cap-cuu.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                Quay lại danh sách

            </a>

            <a href="{{ route('yeu-cau-cap-cuu.show', $yeuCau->ma_yeu_cau) }}"
               class="btn btn-info">

                <i class="bi bi-eye me-1"></i>

                Xem chi tiết

            </a>

            <button type="submit"
                    class="btn btn-danger">

                <i class="bi bi-x-circle me-1"></i>

                Xác nhận hủy yêu cầu

            </button>

        </div>

    </div>

</form>

@endsection