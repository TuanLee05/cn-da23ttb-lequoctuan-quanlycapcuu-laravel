@extends('layouts.app')

@section('title', 'Tiếp nhận yêu cầu cấp cứu')

@section('page-title', 'Tiếp nhận yêu cầu cấp cứu mới')

@section('content')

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


<form action="{{ route('yeu-cau-cap-cuu.store') }}"
      method="POST">

    @csrf

    <!-- THÔNG TIN HỆ THỐNG -->
    <div class="card card-outline card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-info-circle me-2"></i>

                Thông tin hệ thống

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Mã yêu cầu -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Mã yêu cầu
                    </label>

                    <input type="text"
                           class="form-control"
                           value="Tự động tạo"
                           readonly>

                </div>

                <!-- Người tiếp nhận -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Nhân viên tiếp nhận
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $dieuPhoi->ho_ten }}"
                           readonly>

                </div>

                <!-- Thời gian tiếp nhận -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Thời gian tiếp nhận
                    </label>

                    <input type="text"
                           class="form-control"
                           value="Tự động ghi nhận khi lưu"
                           readonly>

                </div>

                <!-- Trạng thái yêu cầu -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Trạng thái yêu cầu
                    </label>

                    <input type="text"
                           class="form-control text-warning"
                           value="Chờ phân công"
                           readonly>

                </div>

            </div>

        </div>

    </div>


    <!-- THÔNG TIN NGƯỜI LIÊN HỆ -->
    <div class="card card-outline card-info">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-telephone me-2"></i>

                Thông tin người liên hệ

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Người liên hệ -->
                <div class="col-md-4 mb-3">

                    <label class="form-label">

                        Họ tên người liên hệ
                        <span class="text-danger">*</span>

                    </label>

                    <input type="text"
                           name="nguoi_lien_he"
                           class="form-control"
                           value="{{ old('nguoi_lien_he') }}"
                           placeholder="Nhập họ tên người liên hệ"
                           maxlength="100"
                           required>

                </div>

                <!-- Số điện thoại -->
                <div class="col-md-4 mb-3">

                    <label class="form-label">

                        Số điện thoại liên hệ
                        <span class="text-danger">*</span>

                    </label>

                    <input type="tel"
                           name="sdt_lien_he"
                           class="form-control"
                           value="{{ old('sdt_lien_he') }}"
                           placeholder="Nhập số điện thoại"
                           maxlength="15"
                           required>

                </div>

                <!-- Người cần hỗ trợ -->
                <div class="col-md-4 mb-3">

                    <label class="form-label">

                        Người cần hỗ trợ

                    </label>

                    <input type="text"
                           name="nguoi_can_ho_tro"
                           class="form-control"
                           value="{{ old('nguoi_can_ho_tro') }}"
                           placeholder="Nhập họ tên nếu xác định được"
                           maxlength="100">

                </div>

            </div>

        </div>

    </div>


    <!-- THÔNG TIN YÊU CẦU CẤP CỨU -->
    <div class="card card-outline card-danger">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-heart-pulse me-2"></i>

                Thông tin yêu cầu cấp cứu

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Địa điểm đón -->
                <div class="col-md-8 mb-3">

                    <label class="form-label">

                        Địa điểm đón
                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-geo-alt text-danger"></i>

                        </span>

                        <input type="text"
                               name="dia_diem_don"
                               class="form-control"
                               value="{{ old('dia_diem_don') }}"
                               placeholder="Số nhà, đường, khu vực, địa điểm cụ thể..."
                               maxlength="255"
                               required>

                    </div>

                    <div class="form-text">

                        Ghi rõ địa điểm và thông tin nhận diện
                        để đội cấp cứu dễ dàng xác định vị trí.

                    </div>

                </div>


                <!-- Mức độ ưu tiên -->
                <div class="col-md-4 mb-3">

                    <label class="form-label">

                        Mức độ ưu tiên
                        <span class="text-danger">*</span>

                    </label>

                    <select name="muc_do_uu_tien"
                            class="form-select"
                            required>

                        <option value="">
                            Chọn mức độ ưu tiên
                        </option>

                        <option value="THAP"
                            @selected(old('muc_do_uu_tien') === 'THAP')>
                            Thấp
                        </option>

                        <option value="TRUNG_BINH"
                            @selected(old('muc_do_uu_tien') === 'TRUNG_BINH')>
                            Trung bình
                        </option>

                        <option value="CAO"
                            @selected(old('muc_do_uu_tien') === 'CAO')>
                            Cao
                        </option>

                        <option value="KHAN_CAP"
                            @selected(old('muc_do_uu_tien') === 'KHAN_CAP')>
                            Khẩn cấp
                        </option>

                    </select>

                </div>


                <!-- Tình trạng ban đầu -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">

                        Tình trạng ban đầu
                        <span class="text-danger">*</span>

                    </label>

                    <textarea name="tinh_trang_ban_dau"
                              class="form-control"
                              rows="4"
                              maxlength="2000"
                              placeholder="Ghi nhận tình trạng được người liên hệ cung cấp..."
                              required>{{ old('tinh_trang_ban_dau') }}</textarea>

                </div>


                <!-- Ghi chú -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">

                        Ghi chú bổ sung

                    </label>

                    <textarea name="ghi_chu"
                              class="form-control"
                              rows="3"
                              maxlength="2000"
                              placeholder="Đặc điểm địa điểm, hướng dẫn tiếp cận hoặc thông tin bổ sung...">{{ old('ghi_chu') }}</textarea>

                </div>

            </div>

        </div>

    </div>


    <!-- LƯU Ý NGHIỆP VỤ -->
    <div class="alert alert-info">

        <i class="bi bi-info-circle me-2"></i>

        Sau khi lưu, yêu cầu cấp cứu sẽ được chuyển
        vào danh sách chờ phân công.

        Hệ thống chưa thực hiện phân công xe,
        tài xế và nhân viên y tế ở bước này.

    </div>


    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end gap-2">

            <a href="{{ route('yeu-cau-cap-cuu.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                Quay lại

            </a>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-floppy me-1"></i>

                Lưu yêu cầu cấp cứu

            </button>

        </div>

    </div>

</form>

@endsection