@extends('layouts.app')

@section('title', 'Chi tiết xe cấp cứu')

@section('page-title', 'Chi tiết xe cấp cứu')

@section('content')

    @php
        $trangThai = [
            'SAN_SANG' => 'Sẵn sàng',
            'DANG_THUC_HIEN' => 'Đang thực hiện',
            'BAO_TRI' => 'Bảo trì',
            'NGUNG_HOAT_DONG' => 'Ngừng hoạt động'
        ];

        $mauTrangThai = [
            'SAN_SANG' => 'success',
            'DANG_THUC_HIEN' => 'warning',
            'BAO_TRI' => 'danger',
            'NGUNG_HOAT_DONG' => 'secondary'
        ];

        $tinhTrangKyThuat = [
            'BINH_THUONG' => 'Bình thường',
            'CAN_KIEM_TRA' => 'Cần kiểm tra',
            'HU_HONG' => 'Hư hỏng'
        ];

        $mauKyThuat = [
            'BINH_THUONG' => 'success',
            'CAN_KIEM_TRA' => 'warning',
            'HU_HONG' => 'danger'
        ];
    @endphp

    <div class="card card-outline card-primary">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-truck me-2"></i>
                Thông tin chi tiết xe cấp cứu
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- Biểu tượng xe -->
                <div class="col-md-3 text-center mb-4">

                    <i class="bi bi-truck text-primary"
                       style="font-size: 100px;"></i>

                    <h4 class="fw-bold mt-3">
                        {{ $xe->bien_so_xe }}
                    </h4>

                    <span class="badge text-bg-{{ $mauTrangThai[$xe->trang_thai_xe] ?? 'secondary' }}">

                        {{ $trangThai[$xe->trang_thai_xe] ?? $xe->trang_thai_xe }}

                    </span>

                </div>

                <!-- Thông tin xe -->
                <div class="col-md-9">

                    <table class="table table-bordered align-middle">

                        <tr>
                            <th style="width: 30%;">Mã xe</th>
                            <td>{{ $xe->ma_xe }}</td>
                        </tr>

                        <tr>
                            <th>Biển số xe</th>
                            <td>{{ $xe->bien_so_xe }}</td>
                        </tr>

                        <tr>
                            <th>Loại xe</th>
                            <td>{{ $xe->loai_xe }}</td>
                        </tr>

                        <tr>
                            <th>Hãng xe</th>
                            <td>{{ $xe->hang_xe ?? 'Chưa cập nhật' }}</td>
                        </tr>

                        <tr>
                            <th>Năm sản xuất</th>
                            <td>{{ $xe->nam_san_xuat ?? 'Chưa cập nhật' }}</td>
                        </tr>

                        <tr>
                            <th>Tình trạng kỹ thuật</th>
                            <td>
                                <span class="badge text-bg-{{ $mauKyThuat[$xe->tinh_trang_ky_thuat] ?? 'secondary' }}">

                                    {{ $tinhTrangKyThuat[$xe->tinh_trang_ky_thuat] ?? $xe->tinh_trang_ky_thuat }}

                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Trạng thái hoạt động</th>
                            <td>
                                <span class="badge text-bg-{{ $mauTrangThai[$xe->trang_thai_xe] ?? 'secondary' }}">

                                    {{ $trangThai[$xe->trang_thai_xe] ?? $xe->trang_thai_xe }}

                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Mô tả</th>
                            <td>{{ $xe->mo_ta ?? 'Chưa có mô tả' }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        <div class="card-footer d-flex justify-content-end">

            <a href="{{ route('xe-cap-cuu.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Quay lại danh sách

            </a>

        </div>

    </div>

@endsection