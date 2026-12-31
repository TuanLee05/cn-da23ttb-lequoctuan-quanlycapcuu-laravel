@php

    $trangThaiTienTrinh = $phanCong->trang_thai_chuyen;

    $daBaoHoanThanh =
        !empty($phanCong->thoi_gian_tai_xe_bao_hoan_thanh);

    $duXacNhanTienTrinh =
        !empty($phanCong->thoi_gian_xac_nhan_tai_xe)
        && !empty($phanCong->thoi_gian_xac_nhan_y_te);

    $coTheCapNhatTienTrinh =
        $duXacNhanTienTrinh
        && !$daBaoHoanThanh
        && $phanCong->trang_thai_phan_cong === 'DANG_HIEU_LUC'
        && $phanCong->trang_thai_yeu_cau === 'DANG_THUC_HIEN'
        && !empty($phanCong->thoi_gian_bat_dau);

    $cacBuocTienTrinh = [

        'DANG_DI_CHUYEN' => [
            'thao_tac' => 'DEN_NOI',
            'ten' => 'Xác nhận đã đến địa điểm đón',
            'icon' => 'bi-geo-alt-fill',
            'mau' => 'primary',
            'xac_nhan' =>
                'Bạn xác nhận xe đã đến địa điểm đón?'
        ],

        'DA_DEN_NOI' => [
            'thao_tac' => 'VAN_CHUYEN',
            'ten' => 'Bắt đầu vận chuyển',
            'icon' => 'bi-truck',
            'mau' => 'info',
            'xac_nhan' =>
                'Bạn xác nhận bắt đầu vận chuyển?'
        ],

        'DANG_VAN_CHUYEN' => [
            'thao_tac' => 'BAO_HOAN_THANH',
            'ten' => 'Báo hoàn thành nhiệm vụ',
            'icon' => 'bi-check-circle-fill',
            'mau' => 'success',
            'xac_nhan' =>
                'Bạn xác nhận đã hoàn thành nhiệm vụ và trở về đơn vị?'
        ],

    ];

    $buocHienTai =
        $cacBuocTienTrinh[$trangThaiTienTrinh] ?? null;

@endphp

<div class="border rounded p-3 mb-3">

    <h6 class="fw-bold mb-3">

        <i class="bi bi-arrow-repeat me-2"></i>

        Cập nhật tiến trình chuyến cấp cứu

    </h6>

    @if ($daBaoHoanThanh)

        <div class="alert alert-success mb-0">

            <i class="bi bi-check-circle-fill me-2"></i>

            <strong>Đã báo hoàn thành nhiệm vụ</strong>

            <div class="small mt-2">

                Thời gian báo hoàn thành:

                {{ $dinhDangNgay(
                    $phanCong->thoi_gian_tai_xe_bao_hoan_thanh
                ) }}

            </div>

            <div class="mt-2">
                Đang chờ nhân viên điều phối xác nhận
                và hoàn trả nguồn lực.
            </div>

        </div>

    @elseif ($trangThaiTienTrinh === 'DA_PHAN_CONG')

        <div class="alert alert-warning mb-0">

            <i class="bi bi-hourglass-split me-2"></i>

            Chờ nhân viên điều phối bắt đầu chuyến.

        </div>

    @elseif ($coTheCapNhatTienTrinh && $buocHienTai)

        @if (
            $trangThaiTienTrinh === 'DANG_VAN_CHUYEN'
        )

            <div class="alert alert-info">

                Chỉ báo hoàn thành sau khi đã thực hiện
                xong nhiệm vụ và trở về đơn vị.

            </div>

        @endif

        <form
            method="POST"
            action="{{ route(
                'tai-xe-ca-nhan.tien-trinh',
                $phanCong->ma_phan_cong
            ) }}"
            onsubmit="return confirm(
                '{{ $buocHienTai['xac_nhan'] }}'
            );"
        >

            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="trang_thai_hien_tai"
                value="{{ $trangThaiTienTrinh }}"
            >

            <input
                type="hidden"
                name="thao_tac"
                value="{{ $buocHienTai['thao_tac'] }}"
            >

            <button
                type="submit"
                class="btn btn-{{ $buocHienTai['mau'] }}"
            >

                <i class="bi {{ $buocHienTai['icon'] }} me-2"></i>

                {{ $buocHienTai['ten'] }}

            </button>

        </form>

    @else

        <div class="alert alert-warning mb-0">

            Chuyến chưa đủ điều kiện cập nhật tiến trình.

        </div>

    @endif

</div>