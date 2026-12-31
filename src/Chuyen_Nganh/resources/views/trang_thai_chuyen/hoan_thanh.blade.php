@extends('layouts.app')

@section('title', 'Hoàn thành chuyến cấp cứu')

@section('page-title', 'Hoàn thành chuyến cấp cứu')

@section('content')

@php

    $tenKyThuat = [
        'BINH_THUONG' => 'Bình thường',
        'CAN_KIEM_TRA' => 'Cần kiểm tra',
        'HU_HONG' => 'Hư hỏng'
    ];

@endphp


<!-- THÔNG BÁO LỖI -->
@if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<!-- THÔNG TIN CHUYẾN -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="bi bi-truck me-2"></i>

            Thông tin chuyến cấp cứu

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <tr>
                    <th style="width: 30%;">Mã chuyến</th>
                    <td>#{{ $chuyen->ma_chuyen }}</td>
                </tr>

                <tr>
                    <th>Mã yêu cầu</th>
                    <td>#{{ $yeuCau->ma_yeu_cau }}</td>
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
                    <th>Thời gian bắt đầu</th>

                    <td>
                        {{ \Carbon\Carbon::parse(
                            $chuyen->thoi_gian_bat_dau
                        )->format('d/m/Y H:i:s') }}
                    </td>
                </tr>

                <tr>
                    <th>Tài xế báo hoàn thành</th>

                    <td>

                        <span class="badge text-bg-success mb-2">
                            <i class="bi bi-check-circle me-1"></i>
                            Đã báo hoàn thành
                        </span>

                        <div>
                            {{ \Carbon\Carbon::parse(
                                $phanCong->thoi_gian_tai_xe_bao_hoan_thanh
                            )->format('d/m/Y H:i:s') }}
                        </div>

                    </td>
                </tr>

                <tr>
                    <th>Nhân viên điều phối xác nhận</th>

                    <td class="text-muted">
                        Tự động ghi nhận khi hoàn thành chuyến
                    </td>
                </tr>

                <tr>
                    <th>Trạng thái hiện tại</th>

                    <td>
                        <span class="badge text-bg-warning">

                            <i class="bi bi-hourglass-split me-1"></i>

                            Chờ xác nhận hoàn thành

                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Nhân viên xác nhận</th>
                    <td>{{ $dieuPhoi->ho_ten }}</td>
                </tr>

            </table>

        </div>

    </div>

</div>


<!-- BIỂU MẪU HOÀN THÀNH -->
<form action="{{ route('trang-thai-chuyen.hoan-thanh', $yeuCau->ma_yeu_cau) }}"
      method="POST"
      onsubmit="return confirm('Bạn có chắc chắn muốn hoàn thành chuyến cấp cứu này không?');">

    @csrf
    @method('PATCH')

    <input type="hidden"
           name="ma_phan_cong_cu"
           value="{{ $phanCong->ma_phan_cong }}">

    <input type="hidden"
           name="trang_thai_hien_tai"
           value="{{ $chuyen->trang_thai_chuyen }}">


    <!-- TÌNH TRẠNG NGUỒN LỰC -->
    <div class="card card-outline card-success">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-people me-2"></i>

                Tình trạng nguồn lực sau chuyến

            </h3>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <!-- XE CẤP CỨU -->
                <div class="col-lg-4">

                    <div class="border rounded p-3 h-100">

                        <i class="bi bi-truck text-primary fs-2"></i>

                        <h6 class="mt-2">Xe cấp cứu</h6>

                        <h5>{{ $xe->bien_so_xe }}</h5>

                        <div class="text-muted mb-2">

                            {{ $xe->loai_xe }}

                        </div>

                        <p class="small">

                            Tình trạng kỹ thuật:

                            <strong>

                                {{ $tenKyThuat[$xe->tinh_trang_ky_thuat]
                                    ?? $xe->tinh_trang_ky_thuat }}

                            </strong>

                        </p>

                        <label for="trang_thai_xe"
                               class="form-label fw-bold">

                            Trạng thái sau chuyến

                        </label>

                        <select name="trang_thai_xe"
                                id="trang_thai_xe"
                                class="form-select"
                                required>

                            <option value="SAN_SANG"
                                @disabled(!$xeCoTheSanSang)
                                @selected(
                                    $xeCoTheSanSang
                                    && old('trang_thai_xe') === 'SAN_SANG'
                                )>

                                Sẵn sàng

                            </option>

                            <option value="BAO_TRI"
                                @selected(
                                    !$xeCoTheSanSang
                                    || old('trang_thai_xe', 'BAO_TRI') === 'BAO_TRI'
                                )>

                                Bảo trì / Chờ chuẩn bị

                            </option>

                        </select>

                        @if (!$xeCoTheSanSang)

                            <div class="small text-danger mt-2">

                                Xe chưa đủ điều kiện kỹ thuật
                                để nhận chuyến mới.

                            </div>

                        @endif

                    </div>

                </div>


                <!-- TÀI XẾ -->
                <div class="col-lg-4">

                    <div class="border rounded p-3 h-100">

                        <i class="bi bi-person-vcard text-warning fs-2"></i>

                        <h6 class="mt-2">Tài xế</h6>

                        <h5>{{ $taiXe->ho_ten }}</h5>

                        <div class="text-muted mb-2">

                            SĐT: {{ $taiXe->so_dien_thoai }}

                        </div>

                        <p class="small">

                            Hạng GPLX:

                            {{ $taiXe->hang_gplx }}

                        </p>

                        <label for="trang_thai_tai_xe"
                               class="form-label fw-bold">

                            Trạng thái sau chuyến

                        </label>

                        <select name="trang_thai_tai_xe"
                                id="trang_thai_tai_xe"
                                class="form-select"
                                required>

                            <option value="SAN_SANG"
                                @disabled(!$taiXeCoTheSanSang)
                                @selected(
                                    $taiXeCoTheSanSang
                                    && old('trang_thai_tai_xe') === 'SAN_SANG'
                                )>

                                Sẵn sàng

                            </option>

                            <option value="TAM_NGHI"
                                @selected(
                                    !$taiXeCoTheSanSang
                                    || old('trang_thai_tai_xe', 'TAM_NGHI') === 'TAM_NGHI'
                                )>

                                Tạm nghỉ

                            </option>

                        </select>

                        @if (!$taiXeCoTheSanSang)

                            <div class="small text-danger mt-2">

                                Tài khoản không đủ điều kiện
                                nhận nhiệm vụ mới.

                            </div>

                        @endif

                    </div>

                </div>


                <!-- NHÂN VIÊN Y TẾ -->
                <div class="col-lg-4">

                    <div class="border rounded p-3 h-100">

                        <i class="bi bi-heart-pulse text-success fs-2"></i>

                        <h6 class="mt-2">Nhân viên y tế</h6>

                        <h5>{{ $nhanVienYTe->ho_ten }}</h5>

                        <div class="text-muted mb-2">

                            SĐT: {{ $nhanVienYTe->so_dien_thoai }}

                        </div>

                        <p class="small">

                            Chuyên môn:

                            {{ $nhanVienYTe->chuyen_mon }}

                        </p>

                        <label for="trang_thai_y_te"
                               class="form-label fw-bold">

                            Trạng thái sau chuyến

                        </label>

                        <select name="trang_thai_y_te"
                                id="trang_thai_y_te"
                                class="form-select"
                                required>

                            <option value="SAN_SANG"
                                @disabled(!$yTeCoTheSanSang)
                                @selected(
                                    $yTeCoTheSanSang
                                    && old('trang_thai_y_te') === 'SAN_SANG'
                                )>

                                Sẵn sàng

                            </option>

                            <option value="TAM_NGHI"
                                @selected(
                                    !$yTeCoTheSanSang
                                    || old('trang_thai_y_te', 'TAM_NGHI') === 'TAM_NGHI'
                                )>

                                Tạm nghỉ

                            </option>

                        </select>

                        @if (!$yTeCoTheSanSang)

                            <div class="small text-danger mt-2">

                                Tài khoản không đủ điều kiện
                                nhận nhiệm vụ mới.

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- THÔNG TIN KẾT THÚC CHUYẾN -->
    <div class="card card-outline card-info">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-clipboard-check me-2"></i>

                Xác nhận kết thúc chuyến

            </h3>

        </div>

        <div class="card-body">

            <div class="mb-3">

                <label for="ghi_chu"
                       class="form-label">

                    Ghi chú kết thúc chuyến

                </label>

                <textarea name="ghi_chu"
                          id="ghi_chu"
                          class="form-control"
                          rows="4"
                          maxlength="2000"
                          placeholder="Nhập thông tin kết thúc nhiệm vụ...">{{ old('ghi_chu') }}</textarea>

            </div>

            <div class="form-check">

                <input type="checkbox"
                       name="xac_nhan_hoan_thanh"
                       id="xac_nhan_hoan_thanh"
                       value="1"
                       class="form-check-input"
                       required>

                <label for="xac_nhan_hoan_thanh"
                       class="form-check-label">

                    Tôi xác nhận nhiệm vụ đã kết thúc,
                    việc bàn giao đã hoàn tất và tình trạng
                    nguồn lực đã được kiểm tra.

                </label>

            </div>

        </div>

    </div>


    <!-- LƯU Ý NGHIỆP VỤ -->
    <div class="alert alert-warning">

        <i class="bi bi-exclamation-triangle me-2"></i>

        Sau khi xác nhận, chuyến sẽ chuyển sang trạng thái
        Hoàn thành. Các nguồn lực được cập nhật theo
        trạng thái đã lựa chọn.

        Không thể tiếp tục thay thế nguồn lực hoặc hủy
        chuyến bằng các chức năng hiện tại.

    </div>


    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end
                    gap-2 flex-wrap">

            <a href="{{ route('trang-thai-chuyen.index') }}"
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
                    class="btn btn-success">

                <i class="bi bi-check-circle me-1"></i>

                Xác nhận hoàn thành chuyến

            </button>

        </div>

    </div>

</form>

@endsection