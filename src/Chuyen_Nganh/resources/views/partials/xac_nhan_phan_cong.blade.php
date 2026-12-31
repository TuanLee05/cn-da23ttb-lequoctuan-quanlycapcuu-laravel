@php
    $vaiTroXacNhan = auth()->user()->vai_tro;

    $taiXeDaXacNhan =
        !empty($phanCong->thoi_gian_xac_nhan_tai_xe);

    $yTeDaXacNhan =
        !empty($phanCong->thoi_gian_xac_nhan_y_te);

    $caHaiDaXacNhan =
        $taiXeDaXacNhan && $yTeDaXacNhan;

    $laTaiXe = $vaiTroXacNhan === 'TAI_XE';

    $caNhanDaXacNhan = $laTaiXe
        ? $taiXeDaXacNhan
        : $yTeDaXacNhan;

    $routeXacNhan = $laTaiXe
        ? 'tai-xe-ca-nhan.xac-nhan-nhiem-vu'
        : 'nhan-vien-y-te-ca-nhan.xac-nhan-nhiem-vu';

    $coTheXacNhan =
        in_array($vaiTroXacNhan, [
            'TAI_XE',
            'NHAN_VIEN_Y_TE'
        ], true)
        && $phanCong->trang_thai_phan_cong === 'DANG_HIEU_LUC'
        && in_array($phanCong->trang_thai_chuyen, [
            'DA_PHAN_CONG',
            'DANG_DI_CHUYEN',
            'DA_DEN_NOI',
            'DANG_VAN_CHUYEN'
        ], true)
        && empty($phanCong->thoi_gian_tai_xe_bao_hoan_thanh);
@endphp

<div class="border rounded p-3 mb-3">

    <h6 class="fw-bold mb-3">
        <i class="bi bi-person-check-fill me-2"></i>
        Xác nhận tham gia nhiệm vụ
    </h6>

    <div class="row g-3 mb-3">

        <!-- Xác nhận của tài xế -->
        <div class="col-md-6">

            <div class="border rounded p-3 h-100">

                <div class="fw-semibold mb-2">
                    <i class="bi bi-person-vcard me-2"></i>
                    Tài xế
                </div>

                @if ($taiXeDaXacNhan)

                    <span class="badge text-bg-success">
                        Đã xác nhận
                    </span>

                    <div class="small text-secondary mt-2">
                        {{ $dinhDangNgay(
                            $phanCong->thoi_gian_xac_nhan_tai_xe
                        ) }}
                    </div>

                @else

                    <span class="badge text-bg-warning">
                        Chờ xác nhận
                    </span>

                @endif

            </div>

        </div>

        <!-- Xác nhận của nhân viên y tế -->
        <div class="col-md-6">

            <div class="border rounded p-3 h-100">

                <div class="fw-semibold mb-2">
                    <i class="bi bi-heart-pulse me-2"></i>
                    Nhân viên y tế
                </div>

                @if ($yTeDaXacNhan)

                    <span class="badge text-bg-success">
                        Đã xác nhận
                    </span>

                    <div class="small text-secondary mt-2">
                        {{ $dinhDangNgay(
                            $phanCong->thoi_gian_xac_nhan_y_te
                        ) }}
                    </div>

                @else

                    <span class="badge text-bg-warning">
                        Chờ xác nhận
                    </span>

                @endif

            </div>

        </div>

    </div>

    <!-- Trạng thái xác nhận -->
    @if ($phanCong->thoi_gian_tai_xe_bao_hoan_thanh)

        <div class="alert alert-info mb-0">
            Tài xế đã báo hoàn thành nhiệm vụ.
            Đang chờ nhân viên điều phối xác nhận.
        </div>

    @elseif ($caHaiDaXacNhan)

        <div class="alert alert-success mb-0">

            <i class="bi bi-check-circle-fill me-2"></i>

            Cả tài xế và nhân viên y tế đã xác nhận tham gia.

            @if ($phanCong->trang_thai_chuyen === 'DA_PHAN_CONG')
                Đang chờ nhân viên điều phối bắt đầu chuyến.
            @endif

        </div>

    @elseif ($caNhanDaXacNhan)

        <div class="alert alert-info mb-0">

            <i class="bi bi-hourglass-split me-2"></i>

            Bạn đã xác nhận tham gia nhiệm vụ.
            Đang chờ thành viên còn lại xác nhận.

        </div>

    @elseif ($coTheXacNhan)

        <form
            method="POST"
            action="{{ route(
                $routeXacNhan,
                $phanCong->ma_phan_cong
            ) }}"
            onsubmit="return confirm(
                'Bạn có đồng ý tham gia nhiệm vụ cấp cứu này không?'
            );"
        >

            @csrf
            @method('PATCH')

            <button type="submit" class="btn btn-success">

                <i class="bi bi-check-circle me-2"></i>

                Xác nhận tham gia nhiệm vụ

            </button>

        </form>

    @endif

</div>