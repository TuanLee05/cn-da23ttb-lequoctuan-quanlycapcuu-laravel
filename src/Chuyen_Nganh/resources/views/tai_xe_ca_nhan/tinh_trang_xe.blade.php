@extends('layouts.app')

@section('title', 'Báo tình trạng xe')

@section('page-title', 'Báo tình trạng xe cấp cứu')

@section('content')

@php
    $tenKyThuat = [
        'BINH_THUONG' => 'Bình thường',
        'CAN_KIEM_TRA' => 'Cần kiểm tra',
        'HU_HONG' => 'Hư hỏng'
    ];

    $mauKyThuat = [
        'BINH_THUONG' => 'success',
        'CAN_KIEM_TRA' => 'warning',
        'HU_HONG' => 'danger'
    ];

    $mucDo = [
        'BINH_THUONG' => 0,
        'CAN_KIEM_TRA' => 1,
        'HU_HONG' => 2
    ];

    $tenTrangThaiChuyen = [
        'DA_PHAN_CONG' => 'Đã phân công',
        'DANG_DI_CHUYEN' => 'Đang di chuyển',
        'DA_DEN_NOI' => 'Đã đến nơi',
        'DANG_VAN_CHUYEN' => 'Đang vận chuyển'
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

    <div class="card-body">

        <div class="d-flex align-items-center gap-3">

            <i class="bi bi-person-circle fs-1 text-primary"></i>

            <div>
                <h5 class="fw-bold mb-1">
                    {{ $taiXe->ho_ten }}
                </h5>

                <span class="text-muted">
                    Mã tài xế: #{{ $taiXe->ma_tai_xe }}
                </span>
            </div>

        </div>

    </div>

</div>


@if ($phanCong)

    <!-- THÔNG TIN XE -->
    <div class="card card-outline card-info">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-truck me-2"></i>

                Xe cấp cứu đang được phân công

            </h3>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <tr>
                        <th style="width: 35%;">Mã xe</th>
                        <td>#{{ $phanCong->ma_xe }}</td>
                    </tr>

                    <tr>
                        <th>Biển số xe</th>
                        <td class="fw-bold">
                            {{ $phanCong->bien_so_xe }}
                        </td>
                    </tr>

                    <tr>
                        <th>Loại xe</th>
                        <td>{{ $phanCong->loai_xe }}</td>
                    </tr>

                    <tr>
                        <th>Hãng xe</th>
                        <td>
                            {{ $phanCong->hang_xe ?? 'Chưa cập nhật' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Mã chuyến cấp cứu</th>
                        <td>#{{ $phanCong->ma_chuyen }}</td>
                    </tr>

                    <tr>
                        <th>Trạng thái chuyến</th>
                        <td>

                            <span class="badge text-bg-info">

                                {{ $tenTrangThaiChuyen[
                                    $phanCong->trang_thai_chuyen
                                ] ?? 'Cần kiểm tra' }}

                            </span>

                        </td>
                    </tr>

                    <tr>
                        <th>Trạng thái xe</th>
                        <td>

                            @if ($phanCong->trang_thai_xe === 'DANG_THUC_HIEN')
                                <span class="badge text-bg-primary">
                                    Đang thực hiện
                                </span>
                            @else
                                <span class="text-danger">
                                    Cần kiểm tra dữ liệu
                                </span>
                            @endif

                        </td>
                    </tr>

                    <tr>
                        <th>Tình trạng kỹ thuật</th>

                        <td>

                            <span class="badge fs-6 text-bg-{{ $mauKyThuat[$phanCong->tinh_trang_ky_thuat] ?? 'secondary' }}">

                                {{ $tenKyThuat[$phanCong->tinh_trang_ky_thuat]
                                    ?? 'Chưa xác định' }}

                            </span>

                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>


    <!-- BIỂU MẪU BÁO CÁO -->
    <div class="card card-outline card-warning">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-tools me-2"></i>

                Báo cáo tình trạng kỹ thuật

            </h3>

        </div>

        <div class="card-body">

            @if ($coTheBaoCao)

                <form method="POST"
                      action="{{ route('tai-xe-ca-nhan.bao-tinh-trang-xe') }}"
                      onsubmit="return confirm('Bạn xác nhận gửi báo cáo tình trạng xe?');">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="ma_phan_cong"
                           value="{{ $phanCong->ma_phan_cong }}">

                    <input type="hidden"
                           name="tinh_trang_hien_tai"
                           value="{{ $phanCong->tinh_trang_ky_thuat }}">

                    <div class="row g-3 mb-4">

                        @foreach ([
                            ['BINH_THUONG', 'Bình thường', 'success', 'check-circle', 'Không phát hiện sự cố kỹ thuật.'],
                            ['CAN_KIEM_TRA', 'Cần kiểm tra', 'warning', 'exclamation-triangle', 'Xe có dấu hiệu bất thường cần kiểm tra.'],
                            ['HU_HONG', 'Hư hỏng', 'danger', 'x-circle', 'Xe gặp sự cố kỹ thuật.']
                        ] as $item)

                            @php
                                $biKhoa =
                                    $mucDo[$item[0]]
                                    < $mucDo[$phanCong->tinh_trang_ky_thuat];
                            @endphp

                            <div class="col-lg-4">

                                <label class="border border-{{ $item[2] }} rounded p-3 d-block h-100"
                                       style="cursor: pointer;">

                                    <div class="form-check">

                                        <input type="radio"
                                               name="tinh_trang_ky_thuat"
                                               value="{{ $item[0] }}"
                                               class="form-check-input"
                                               @disabled($biKhoa)
                                               @checked(
                                                   !$biKhoa
                                                   && old(
                                                       'tinh_trang_ky_thuat',
                                                       $phanCong->tinh_trang_ky_thuat
                                                   ) === $item[0]
                                               )
                                               required>

                                        <span class="fw-bold text-{{ $item[2] }}">

                                            <i class="bi bi-{{ $item[3] }} me-1"></i>

                                            {{ $item[1] }}

                                        </span>

                                    </div>

                                    <div class="small text-muted mt-2">
                                        {{ $item[4] }}
                                    </div>

                                    @if ($biKhoa)

                                        <div class="small text-danger mt-2">
                                            Cần xác nhận kiểm tra kỹ thuật.
                                        </div>

                                    @endif

                                </label>

                            </div>

                        @endforeach

                    </div>


                    <!-- NỘI DUNG BÁO CÁO -->
                    <div class="mb-3">

                        <label for="noi_dung_bao_cao"
                               class="form-label fw-bold">

                            Nội dung báo cáo

                            <span class="text-danger">*</span>

                        </label>

                        <textarea name="noi_dung_bao_cao"
                                  id="noi_dung_bao_cao"
                                  class="form-control"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Mô tả tình trạng xe hoặc sự cố phát hiện được..."
                                  required>{{ old('noi_dung_bao_cao') }}</textarea>

                    </div>


                    <div class="alert alert-warning">

                        <i class="bi bi-exclamation-triangle me-2"></i>

                        Báo cáo kỹ thuật không làm kết thúc chuyến
                        hoặc giải phóng xe cấp cứu.

                        Nếu xe gặp sự cố, hãy ưu tiên an toàn và
                        liên hệ ngay với nhân viên điều phối.

                    </div>


                    <div class="text-end">

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="bi bi-send me-1"></i>

                            Gửi báo cáo

                        </button>

                    </div>

                </form>

            @else

                <div class="alert alert-danger mb-0">

                    Dữ liệu phân công hoặc trạng thái nguồn lực
                    không hợp lệ. Vui lòng liên hệ điều phối viên.

                </div>

            @endif

        </div>

    </div>


    <!-- GHI CHÚ VÀ CÁC BÁO CÁO ĐÃ LƯU -->
    <div class="card card-outline card-secondary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-clock-history me-2"></i>

                Ghi chú phân công và báo cáo đã lưu

            </h3>

        </div>

        <div class="card-body"
             style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $phanCong->ghi_chu ?? 'Chưa có ghi chú hoặc báo cáo.' }}</div>

    </div>

@else

    <div class="card">

        <div class="card-body text-center py-5">

            <i class="bi bi-truck fs-1 text-muted"></i>

            @if (
                $danhSach->isNotEmpty()
                || $taiXe->trang_thai_lam_viec === 'DANG_THUC_HIEN'
            )

                <h5 class="mt-3 text-danger">
                    Dữ liệu phân công không nhất quán
                </h5>

                <p>Vui lòng liên hệ điều phối viên để kiểm tra.</p>

            @else

                <h5 class="mt-3">
                    Bạn chưa được phân công xe cấp cứu
                </h5>

                <p class="text-muted">
                    Chức năng báo tình trạng xe chỉ sử dụng
                    khi bạn đang có phân công hiệu lực.
                </p>

            @endif

            <a href="{{ route('tai-xe-ca-nhan.lich-phan-cong') }}"
               class="btn btn-primary">

                <i class="bi bi-calendar-check me-1"></i>

                Xem lịch phân công

            </a>

        </div>

    </div>

@endif

@endsection