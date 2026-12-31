@extends('layouts.app')

@section('title', 'Thêm xe cấp cứu')

@section('page-title', 'Thêm xe cấp cứu')

@section('content')

<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-truck me-2"></i>
            Thông tin xe cấp cứu
        </h3>
    </div>

    <form action="{{ route('xe-cap-cuu.store') }}" method="POST">

        @csrf

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">

                <!-- Biển số xe -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Biển số xe <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="bien_so_xe"
                           class="form-control"
                           placeholder="Ví dụ: 84A-100.06"
                           value="{{ old('bien_so_xe') }}"
                           maxlength="20"
                           required>

                </div>

                <!-- Loại xe -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Loại xe <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="loai_xe"
                           class="form-control"
                           placeholder="Nhập loại xe cấp cứu"
                           value="{{ old('loai_xe') }}"
                           maxlength="100"
                           required>

                </div>

                <!-- Hãng xe -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Hãng xe
                    </label>

                    <input type="text"
                           name="hang_xe"
                           class="form-control"
                           placeholder="Toyota, Ford, Hyundai..."
                           value="{{ old('hang_xe') }}"
                           maxlength="50">

                </div>

                <!-- Năm sản xuất -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Năm sản xuất
                    </label>

                    <input type="number"
                           name="nam_san_xuat"
                           class="form-control"
                           min="1901"
                           max="{{ date('Y') }}"
                           value="{{ old('nam_san_xuat') }}"
                           placeholder="Nhập năm sản xuất">

                </div>

                <!-- Tình trạng kỹ thuật -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tình trạng kỹ thuật
                        <span class="text-danger">*</span>
                    </label>

                    <select name="tinh_trang_ky_thuat"
                            class="form-select" required>

                        <option value="BINH_THUONG"
                            @selected(old('tinh_trang_ky_thuat', 'BINH_THUONG') === 'BINH_THUONG')>
                            Bình thường
                        </option>

                        <option value="CAN_KIEM_TRA"
                            @selected(old('tinh_trang_ky_thuat') === 'CAN_KIEM_TRA')>
                            Cần kiểm tra
                        </option>

                        <option value="HU_HONG"
                            @selected(old('tinh_trang_ky_thuat') === 'HU_HONG')>
                            Hư hỏng
                        </option>

                    </select>

                </div>

                <!-- Mô tả -->
                <div class="col-12 mb-3">

                    <label class="form-label">
                        Mô tả
                    </label>

                    <textarea name="mo_ta"
                              class="form-control"
                              rows="4"
                              placeholder="Nhập thông tin mô tả xe...">{{ old('mo_ta') }}</textarea>

                </div>

            </div>

        </div>

        <div class="card-footer d-flex justify-content-end gap-2">

            <a href="{{ route('xe-cap-cuu.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Quay lại

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-floppy me-1"></i>
                Lưu xe cấp cứu

            </button>

        </div>

    </form>

</div>

@endsection