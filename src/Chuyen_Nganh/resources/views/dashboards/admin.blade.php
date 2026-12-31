@extends('layouts.app')

@section('title', 'Dashboard quản trị viên')

@section('page-title', 'Tổng quan hệ thống')

@section('content')

    <!-- Thông tin chào mừng -->
    <div class="alert alert-primary">
        <h5>
            <i class="bi bi-person-circle me-2"></i>
            Xin chào, {{ Auth::user()->ten_dang_nhap }}!
        </h5>

        <div>
            Bạn đang đăng nhập với vai trò Quản trị viên.
        </div>
    </div>

    <!-- THỐNG KÊ XE CẤP CỨU -->
    <h5 class="mb-3">Thống kê xe cấp cứu</h5>

    <div class="row">

        <!-- Tổng số xe -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $tongXe }}</h3>
                    <p>Tổng số xe cấp cứu</p>
                </div>

                <i class="small-box-icon bi bi-truck"></i>
            </div>
        </div>

        <!-- Xe sẵn sàng -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $xeSanSang }}</h3>
                    <p>Xe sẵn sàng</p>
                </div>

                <i class="small-box-icon bi bi-check-circle"></i>
            </div>
        </div>

        <!-- Xe đang thực hiện -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $xeDangThucHien }}</h3>
                    <p>Xe đang thực hiện</p>
                </div>

                <i class="small-box-icon bi bi-activity"></i>
            </div>
        </div>

        <!-- Xe bảo trì -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ $xeBaoTri }}</h3>
                    <p>Xe đang bảo trì</p>
                </div>

                <i class="small-box-icon bi bi-tools"></i>
            </div>
        </div>

    </div>

    <!-- THỐNG KÊ NHÂN SỰ VÀ CHUYẾN CẤP CỨU -->
    <h5 class="mb-3 mt-3">
        Thống kê nhân sự và hoạt động cấp cứu
    </h5>

    <div class="row">

        <!-- Tổng tài xế -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>{{ $tongTaiXe }}</h3>
                    <p>Tổng số tài xế</p>
                </div>

                <i class="small-box-icon bi bi-person-vcard"></i>
            </div>
        </div>

        <!-- Tổng nhân viên y tế -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $tongNhanVienYTe }}</h3>
                    <p>Nhân viên y tế</p>
                </div>

                <i class="small-box-icon bi bi-people"></i>
            </div>
        </div>

        <!-- Tổng yêu cầu -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-secondary">
                <div class="inner">
                    <h3>{{ $tongYeuCau }}</h3>
                    <p>Yêu cầu cấp cứu</p>
                </div>

                <i class="small-box-icon bi bi-telephone"></i>
            </div>
        </div>

        <!-- Chuyến hoàn thành -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $chuyenHoanThanh }}</h3>
                    <p>Chuyến đã hoàn thành</p>
                </div>

                <i class="small-box-icon bi bi-clipboard-check"></i>
            </div>
        </div>

    </div>
<!-- BIỂU ĐỒ THỐNG KÊ -->
<h5 class="mb-3 mt-3">Biểu đồ thống kê</h5>

<div class="row">

    <!-- Biểu đồ trạng thái xe -->
    <div class="col-lg-5 col-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Trạng thái xe cấp cứu
                </h3>
            </div>

            <div class="card-body">

                <div style="height: 300px;">
                    <canvas id="chartXe"></canvas>
                </div>

            </div>

        </div>

    </div>

    <!-- Biểu đồ trạng thái yêu cầu -->
    <div class="col-lg-7 col-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Trạng thái yêu cầu cấp cứu
                </h3>
            </div>

            <div class="card-body">

                <div style="height: 300px;">
                    <canvas id="chartYeuCau"></canvas>
                </div>

            </div>

        </div>

    </div>

    <!-- Biểu đồ theo tháng -->
    <div class="col-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Thống kê yêu cầu cấp cứu theo tháng
                </h3>
            </div>

            <div class="card-body">

                <div style="height: 300px;">
                    <canvas id="chartThang"></canvas>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Màu chữ phù hợp với giao diện
    const mauChu = getComputedStyle(document.body).color;

    Chart.defaults.color = mauChu;

    // BIỂU ĐỒ 1: TRẠNG THÁI XE
    new Chart(document.getElementById('chartXe'), {

        type: 'doughnut',

        data: {
            labels: [
                'Sẵn sàng',
                'Đang thực hiện',
                'Bảo trì',
                'Ngừng hoạt động'
            ],

            datasets: [{
                data: {{ Illuminate\Support\Js::from($duLieuXe) }},

                backgroundColor: [
                    '#198754',
                    '#ffc107',
                    '#dc3545',
                    '#6c757d'
                ],

                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // BIỂU ĐỒ 2: TRẠNG THÁI YÊU CẦU
    new Chart(document.getElementById('chartYeuCau'), {

        type: 'bar',

        data: {
            labels: [
                'Chờ phân công',
                'Đã phân công',
                'Đang thực hiện',
                'Hoàn thành',
                'Đã hủy'
            ],

            datasets: [{
                label: 'Số yêu cầu',

                data: {{ Illuminate\Support\Js::from($duLieuYeuCau) }},

                backgroundColor: [
                    '#ffc107',
                    '#0dcaf0',
                    '#0d6efd',
                    '#198754',
                    '#dc3545'
                ],

                borderRadius: 5
            }]
        },

        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                x: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    grid: {
                        color: 'rgba(150,150,150,0.15)'
                    }
                },

                y: {
                    grid: {
                        display: false
                    }
                }
            },

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // BIỂU ĐỒ 3: THỐNG KÊ THEO THÁNG
    new Chart(document.getElementById('chartThang'), {

        type: 'bar',

        data: {
            labels: {{ Illuminate\Support\Js::from($nhanThang) }},

            datasets: [{
                label: 'Số yêu cầu cấp cứu',

                data: {{ Illuminate\Support\Js::from($duLieuThang) }},

                backgroundColor: '#0d6efd',
                borderRadius: 5,
                maxBarThickness: 80
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    grid: {
                        color: 'rgba(150,150,150,0.15)'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
</script>

@endpush