@extends('layouts.app')

@section('title', 'Thống kê và báo cáo')
@section('page-title', 'Thống kê và báo cáo điều phối cấp cứu')

@section('content')

@php
    $dinhDangPhut = function ($giaTri) {
        return $giaTri === null
            ? 'Chưa có dữ liệu'
            : number_format((float) $giaTri, 1, ',', '.') . ' phút';
    };

    $mauYeuCau = [
        'CHO_PHAN_CONG' => 'warning',
        'DA_PHAN_CONG' => 'info',
        'DANG_THUC_HIEN' => 'primary',
        'HOAN_THANH' => 'success',
        'DA_HUY' => 'danger'
    ];

    $nhomNguonLuc = [
        ['Xe cấp cứu', 'Biển số xe', 'truck', $thongKeXe],
        ['Tài xế', 'Họ và tên', 'person-vcard', $thongKeTaiXe],
        ['Nhân viên y tế', 'Họ và tên', 'heart-pulse', $thongKeYTe]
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


<!-- 1. BỘ LỌC THỜI GIAN -->
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-funnel me-2"></i>
            Bộ lọc báo cáo
        </h3>
    </div>

    <div class="card-body">

        <form method="GET"
              action="{{ route('thong-ke-bao-cao.index') }}"
              class="row g-3 align-items-end">

            <div class="col-lg-3 col-md-6">

                <label for="tu_ngay" class="form-label">
                    Từ ngày tiếp nhận
                </label>

                <input type="date"
                       name="tu_ngay"
                       id="tu_ngay"
                       class="form-control"
                       value="{{ $tuNgay }}">

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="den_ngay" class="form-label">
                    Đến ngày tiếp nhận
                </label>

                <input type="date"
                       name="den_ngay"
                       id="den_ngay"
                       class="form-control"
                       value="{{ $denNgay }}">

            </div>

            <div class="col-lg-6 d-flex flex-wrap gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Thống kê
                </button>

                <a href="{{ route('thong-ke-bao-cao.index') }}"
                class="btn btn-secondary">

                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Đặt lại

                </a>

                <a href="{{ route('thong-ke-bao-cao.excel', [
                    'tu_ngay' => $tuNgay,
                    'den_ngay' => $denNgay
                ]) }}"
                class="btn btn-success">

                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Xuất Excel

                </a>

                <a href="{{ route('thong-ke-bao-cao.pdf', [
                    'tu_ngay' => $tuNgay,
                    'den_ngay' => $denNgay
                ]) }}"
                class="btn btn-danger">

                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Xuất PDF

                </a>

            </div>

        </form>

        <div class="text-muted small mt-3">

            Phạm vi thống kê:

            <strong>
                {{ $tuNgay
                    ? \Carbon\Carbon::parse($tuNgay)->format('d/m/Y')
                    : 'Không giới hạn từ ngày' }}

                đến

                {{ $denNgay
                    ? \Carbon\Carbon::parse($denNgay)->format('d/m/Y')
                    : 'Không giới hạn đến ngày' }}
            </strong>

        </div>

        <div class="text-muted small mt-1">
            Số liệu được tổng hợp theo ngày tiếp nhận yêu cầu
            và trạng thái hiện tại của yêu cầu, chuyến cấp cứu.
        </div>

    </div>

</div>


<!-- 2. THỐNG KÊ TỔNG QUAN -->
<h5 class="mb-3">Thống kê tổng quan</h5>

<div class="row">

    @foreach ([
        [$tongQuan->tong_yeu_cau, 'Tổng yêu cầu cấp cứu', 'primary', 'telephone'],
        [$tongQuan->tong_chuyen, 'Tổng chuyến cấp cứu', 'info', 'truck'],
        [$tongQuan->chuyen_hoan_thanh, 'Chuyến hoàn thành', 'success', 'check-circle'],
        [$tongQuan->yeu_cau_da_huy, 'Yêu cầu đã hủy', 'danger', 'x-circle']
    ] as $item)

        <div class="col-lg-3 col-sm-6">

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


<!-- 3. CHỈ SỐ HIỆU QUẢ -->
<h5 class="mb-3">Hiệu quả điều phối cấp cứu</h5>

<div class="row">

    <div class="col-lg-4">

        <div class="card card-outline card-success h-100">

            <div class="card-body">

                <div class="text-muted">
                    Tỷ lệ hoàn thành yêu cầu
                </div>

                <h3 class="text-success mt-2">

                    {{ $tyLeHoanThanh === null
                        ? 'Chưa có dữ liệu'
                        : number_format($tyLeHoanThanh, 2, ',', '.') . '%' }}

                </h3>

                <div class="progress mb-3" style="height: 10px;">

                    <div class="progress-bar bg-success"
                         style="width: {{ $tyLeHoanThanh ?? 0 }}%;">
                    </div>

                </div>

                <div class="small text-muted">

                    {{ $tongQuan->yeu_cau_hoan_thanh }}

                    /

                    {{ $tongQuan->tong_yeu_cau }}

                    yêu cầu hoàn thành

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card card-outline card-warning h-100">

            <div class="card-body">

                <div class="text-muted">
                    Thời gian phân công trung bình
                </div>

                <h3 class="text-warning mt-2">
                    {{ $dinhDangPhut($thoiGianPhanCong->trung_binh) }}
                </h3>

                <div class="small text-muted">
                    Từ lúc tiếp nhận đến lần phân công đầu tiên.
                </div>

                <div class="small mt-2">
                    Số mẫu hợp lệ: {{ $thoiGianPhanCong->so_mau }} chuyến
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card card-outline card-info h-100">

            <div class="card-body">

                <div class="text-muted">
                    Thời gian thực hiện trung bình
                </div>

                <h3 class="text-info mt-2">
                    {{ $dinhDangPhut($thoiGianThucHien->trung_binh) }}
                </h3>

                <div class="small text-muted">
                    Từ lúc bắt đầu đến lúc hoàn thành chuyến.
                </div>

                <div class="small mt-2">
                    Số mẫu hợp lệ: {{ $thoiGianThucHien->so_mau }} chuyến
                </div>

            </div>

        </div>

    </div>

</div>


<!-- 4. BIỂU ĐỒ THỐNG KÊ -->
<h5 class="mt-4 mb-3">Biểu đồ thống kê</h5>

<div class="row">

    <!-- BIỂU ĐỒ TRẠNG THÁI YÊU CẦU -->
    <div class="col-lg-6">

        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    Yêu cầu theo trạng thái
                </h3>
            </div>

            <div class="card-body">

                @if ($tongQuan->tong_yeu_cau > 0)

                    <div style="height: 300px;">
                        <canvas id="bieuDoTrangThai"></canvas>
                    </div>

                @else

                    <div class="text-center text-muted py-5">
                        Không có dữ liệu thống kê.
                    </div>

                @endif

            </div>

        </div>

    </div>

    <!-- BIỂU ĐỒ MỨC ĐỘ ƯU TIÊN -->
    <div class="col-lg-6">

        <div class="card card-outline card-warning">

            <div class="card-header">
                <h3 class="card-title">
                    Yêu cầu theo mức độ ưu tiên
                </h3>
            </div>

            <div class="card-body">

                @if ($tongQuan->tong_yeu_cau > 0)

                    <div style="height: 300px;">
                        <canvas id="bieuDoUuTien"></canvas>
                    </div>

                @else

                    <div class="text-center text-muted py-5">
                        Không có dữ liệu thống kê.
                    </div>

                @endif

            </div>

        </div>

    </div>

</div>


<!-- 5. BIỂU ĐỒ THEO THÁNG -->
<div class="card card-outline card-info">

    <div class="card-header">
        <h3 class="card-title">
            Thống kê theo tháng tiếp nhận
        </h3>
    </div>

    <div class="card-body">

        @if ($thongKeThang->isNotEmpty())

            <div style="height: 320px;">
                <canvas id="bieuDoThang"></canvas>
            </div>

        @else

            <div class="text-center text-muted py-5">
                Không có dữ liệu thống kê theo tháng.
            </div>

        @endif

    </div>

</div>


<!-- 6. THỐNG KÊ CHI TIẾT -->
<div class="row">

    <!-- TRẠNG THÁI YÊU CẦU -->
    <div class="col-lg-6">

        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    Chi tiết trạng thái yêu cầu
                </h3>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th>Số lượng</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($tenTrangThaiYeuCau as $ma => $ten)

                            <tr>

                                <td>
                                    <span class="badge text-bg-{{ $mauYeuCau[$ma] }}">
                                        {{ $ten }}
                                    </span>
                                </td>

                                <td>{{ $thongKeYeuCau[$ma] ?? 0 }}</td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- TRẠNG THÁI CHUYẾN -->
    <div class="col-lg-6">

        <div class="card card-outline card-info">

            <div class="card-header">
                <h3 class="card-title">
                    Chi tiết trạng thái chuyến
                </h3>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th>Số lượng</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($tenTrangThaiChuyen as $ma => $ten)

                            <tr>
                                <td>{{ $ten }}</td>
                                <td>{{ $thongKeChuyen[$ma] ?? 0 }}</td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- 7. THỐNG KÊ NGUỒN LỰC -->
<h5 class="mt-3 mb-3">
    Thống kê nguồn lực được phân công
</h5>

<div class="text-muted small mb-3">
    Số chuyến được tính không trùng mã chuyến.
    Số lượt phân công bao gồm cả lượt thay thế và đã hủy.
</div>

@foreach ($nhomNguonLuc as [$tieuDe, $tenCot, $bieuTuong, $danhSach])

    <div class="card card-outline card-primary">

        <div class="card-header">
            <h3 class="card-title">

                <i class="bi bi-{{ $bieuTuong }} me-2"></i>

                Thống kê {{ $tieuDe }}

            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>STT</th>
                        <th>{{ $tenCot }}</th>
                        <th>Số chuyến</th>
                        <th>Số lượt phân công</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($danhSach as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->ten_nguon_luc }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $item->so_chuyen }}
                                </span>
                            </td>

                            <td>{{ $item->so_luot_phan_cong }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="text-center text-muted py-4">

                                Chưa có dữ liệu phân công.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endforeach

@endsection


@push('scripts')

<script>
window.addEventListener('load', function () {

    if (typeof window.Chart === 'undefined') {
        console.error('Chart.js chưa được tải.');
        return;
    }

    const mauChu = getComputedStyle(document.body).color;

    const mauLuoi = 'rgba(128, 128, 128, 0.2)';

    // 1. Biểu đồ trạng thái yêu cầu
    const trangThai = document.getElementById('bieuDoTrangThai');

    if (trangThai) {

        new window.Chart(trangThai, {
            type: 'doughnut',

            data: {
                labels: {{ \Illuminate\Support\Js::from(array_values($tenTrangThaiYeuCau)) }},

                datasets: [{
                    data: {{ \Illuminate\Support\Js::from($duLieuTrangThai) }},

                    backgroundColor: [
                        '#ffc107',
                        '#0dcaf0',
                        '#0d6efd',
                        '#198754',
                        '#dc3545'
                    ],

                    borderWidth: 1
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: mauChu
                        }
                    }
                }
            }
        });

    }

    // 2. Biểu đồ mức độ ưu tiên
    const uuTien = document.getElementById('bieuDoUuTien');

    if (uuTien) {

        new window.Chart(uuTien, {
            type: 'bar',

            data: {
                labels: {{ \Illuminate\Support\Js::from(array_values($tenUuTien)) }},

                datasets: [{
                    label: 'Số yêu cầu',

                    data: {{ \Illuminate\Support\Js::from($duLieuUuTien) }},

                    backgroundColor: [
                        '#6c757d',
                        '#0dcaf0',
                        '#ffc107',
                        '#dc3545'
                    ],

                    borderRadius: 4
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: mauChu
                        },
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: mauChu,
                            precision: 0
                        },
                        grid: {
                            color: mauLuoi
                        }
                    }
                }
            }
        });

    }

    // 3. Biểu đồ theo tháng
    const thang = document.getElementById('bieuDoThang');

    const duLieuThang =
        {{ \Illuminate\Support\Js::from($thongKeThang) }};

    if (thang) {

        new window.Chart(thang, {
            type: 'bar',

            data: {
                labels: duLieuThang.map(item => {
                    const [nam, thang] = item.thang.split('-');
                    return thang + '/' + nam;
                }),

                datasets: [
                    {
                        label: 'Tổng yêu cầu',
                        data: duLieuThang.map(
                            item => Number(item.tong_yeu_cau)
                        ),
                        backgroundColor: '#0d6efd',
                        borderRadius: 4
                    },
                    {
                        label: 'Yêu cầu hoàn thành',
                        data: duLieuThang.map(
                            item => Number(item.hoan_thanh)
                        ),
                        backgroundColor: '#198754',
                        borderRadius: 4
                    },
                    {
                        label: 'Yêu cầu đã hủy',
                        data: duLieuThang.map(
                            item => Number(item.da_huy)
                        ),
                        backgroundColor: '#dc3545',
                        borderRadius: 4
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: mauChu
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: mauChu
                        },
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: mauChu,
                            precision: 0
                        },
                        grid: {
                            color: mauLuoi
                        }
                    }
                }
            }
        });

    }

});
</script>

@endpush