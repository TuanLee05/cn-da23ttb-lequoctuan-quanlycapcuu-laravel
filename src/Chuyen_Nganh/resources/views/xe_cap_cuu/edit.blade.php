@extends('layouts.app')

@section('title', 'Chỉnh sửa xe cấp cứu')

@section('page-title', 'Chỉnh sửa xe cấp cứu')

@section('content')

<div class="card card-outline card-warning">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-pencil-square me-2"></i>
            Chỉnh sửa xe {{ $xe->bien_so_xe }}
        </h3>
    </div>

    <form action="{{ route('xe-cap-cuu.update', $xe->ma_xe) }}"
          method="POST">

        @csrf
        @method('PUT')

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

                <!-- Mã xe -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mã xe</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $xe->ma_xe }}"
                           readonly>
                </div>

                <!-- Biển số xe -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Biển số xe <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="bien_so_xe"
                           class="form-control"
                           value="{{ old('bien_so_xe', $xe->bien_so_xe) }}"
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
                           value="{{ old('loai_xe', $xe->loai_xe) }}"
                           maxlength="100"
                           required>
                </div>

                <!-- Hãng xe -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hãng xe</label>

                    <input type="text"
                           name="hang_xe"
                           class="form-control"
                           value="{{ old('hang_xe', $xe->hang_xe) }}"
                           maxlength="50">
                </div>

                <!-- Năm sản xuất -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Năm sản xuất</label>

                    <input type="number"
                           name="nam_san_xuat"
                           class="form-control"
                           value="{{ old('nam_san_xuat', $xe->nam_san_xuat) }}"
                           min="1901"
                           max="{{ date('Y') }}">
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
                            @selected(old('tinh_trang_ky_thuat', $xe->tinh_trang_ky_thuat) === 'BINH_THUONG')>
                            Bình thường
                        </option>

                        <option value="CAN_KIEM_TRA"
                            @selected(old('tinh_trang_ky_thuat', $xe->tinh_trang_ky_thuat) === 'CAN_KIEM_TRA')>
                            Cần kiểm tra
                        </option>

                        <option value="HU_HONG"
                            @selected(old('tinh_trang_ky_thuat', $xe->tinh_trang_ky_thuat) === 'HU_HONG')>
                            Hư hỏng
                        </option>

                    </select>

                </div>

                <!-- Trạng thái hoạt động -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Trạng thái hoạt động
                    </label>

                    @if ($xe->trang_thai_xe === 'NGUNG_HOAT_DONG')

                        <input type="text"
                               class="form-control"
                               value="Ngừng hoạt động"
                               readonly>

                    @else

                        <select name="trang_thai_xe"
                                class="form-select" required>

                            <option value="SAN_SANG"
                                @selected(old('trang_thai_xe', $xe->trang_thai_xe) === 'SAN_SANG')>
                                Sẵn sàng
                            </option>

                            <option value="BAO_TRI"
                                @selected(old('trang_thai_xe', $xe->trang_thai_xe) === 'BAO_TRI')>
                                Bảo trì
                            </option>

                        </select>

                    @endif

                </div>

                <!-- Mô tả -->
                <div class="col-12 mb-3">

                    <label class="form-label">Mô tả</label>

                    <textarea name="mo_ta"
                              class="form-control"
                              rows="4">{{ old('mo_ta', $xe->mo_ta) }}</textarea>

                </div>

            </div>

        </div>

        <div class="card-footer d-flex justify-content-end gap-2">

            <a href="{{ route('xe-cap-cuu.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Quay lại

            </a>

            <button type="submit" class="btn btn-warning">

                <i class="bi bi-floppy me-1"></i>
                Lưu thay đổi

            </button>

        </div>

    </form>

</div>

@endsection