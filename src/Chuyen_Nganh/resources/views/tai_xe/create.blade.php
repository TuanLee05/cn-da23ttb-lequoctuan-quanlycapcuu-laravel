@extends('layouts.app')

@section('title', 'Thêm tài xế')

@section('page-title', 'Thêm tài xế')

@section('content')

<form action="{{ route('tai-xe.store') }}" method="POST">

    @csrf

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

    <!-- PHẦN 1: THÔNG TIN CÁ NHÂN -->
    <div class="card card-outline card-primary">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-person me-2"></i>
                Thông tin cá nhân
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- Họ và tên -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Họ và tên <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="ho_ten"
                           class="form-control"
                           value="{{ old('ho_ten') }}"
                           placeholder="Nhập họ và tên"
                           maxlength="100"
                           required>

                </div>

                <!-- Ngày sinh -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Ngày sinh</label>

                    <input type="date"
                           name="ngay_sinh"
                           class="form-control"
                           value="{{ old('ngay_sinh') }}">

                </div>

                <!-- Giới tính -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Giới tính</label>

                    <select name="gioi_tinh" class="form-select">

                        <option value="">Chọn giới tính</option>

                        <option value="NAM"
                            @selected(old('gioi_tinh') === 'NAM')>
                            Nam
                        </option>

                        <option value="NU"
                            @selected(old('gioi_tinh') === 'NU')>
                            Nữ
                        </option>

                        <option value="KHAC"
                            @selected(old('gioi_tinh') === 'KHAC')>
                            Khác
                        </option>

                    </select>

                </div>

                <!-- Số điện thoại -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Số điện thoại <span class="text-danger">*</span>
                    </label>

                    <input type="tel"
                           name="so_dien_thoai"
                           class="form-control"
                           value="{{ old('so_dien_thoai') }}"
                           placeholder="Nhập số điện thoại"
                           maxlength="15"
                           required>

                </div>

                <!-- Địa chỉ -->
                <div class="col-12 mb-3">

                    <label class="form-label">Địa chỉ</label>

                    <input type="text"
                           name="dia_chi"
                           class="form-control"
                           value="{{ old('dia_chi') }}"
                           placeholder="Nhập địa chỉ"
                           maxlength="255">

                </div>

            </div>

        </div>

    </div>

    <!-- PHẦN 2: THÔNG TIN NGHỀ NGHIỆP -->
    <div class="card card-outline card-success">

        <div class="card-header">

            <h3 class="card-title">
                <i class="bi bi-person-vcard me-2"></i>
                Thông tin nghề nghiệp
            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Số giấy phép lái xe -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Số giấy phép lái xe
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="so_gplx"
                           class="form-control"
                           value="{{ old('so_gplx') }}"
                           placeholder="Nhập số giấy phép lái xe"
                           maxlength="20"
                           required>

                </div>

                <!-- Hạng giấy phép lái xe -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Hạng giấy phép lái xe
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="hang_gplx"
                           class="form-control"
                           value="{{ old('hang_gplx') }}"
                           placeholder="Nhập hạng GPLX"
                           maxlength="10"
                           required>

                </div>

                <!-- Trạng thái làm việc -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Trạng thái làm việc
                    </label>

                    <select name="trang_thai_lam_viec"
                            class="form-select" required>

                        <option value="TAM_NGHI"
                            @selected(old('trang_thai_lam_viec', 'TAM_NGHI') === 'TAM_NGHI')>
                            Tạm nghỉ
                        </option>

                        <option value="SAN_SANG"
                            @selected(old('trang_thai_lam_viec') === 'SAN_SANG')>
                            Sẵn sàng
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </div>

    <!-- PHẦN 3: THÔNG TIN TÀI KHOẢN -->
    <div class="card card-outline card-warning">

        <div class="card-header">

            <h3 class="card-title">
                <i class="bi bi-shield-lock me-2"></i>
                Thông tin tài khoản đăng nhập
            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Tên đăng nhập -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tên đăng nhập
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="ten_dang_nhap"
                           class="form-control"
                           value="{{ old('ten_dang_nhap') }}"
                           placeholder="Ví dụ: taixe06"
                           maxlength="50"
                           autocomplete="off"
                           required>

                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Nhập email"
                           maxlength="100">

                </div>

                <!-- Mật khẩu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Mật khẩu <span class="text-danger">*</span>
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Ít nhất 8 ký tự"
                           minlength="8"
                           maxlength="72"
                           autocomplete="new-password"
                           required>

                </div>

                <!-- Xác nhận mật khẩu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Xác nhận mật khẩu
                        <span class="text-danger">*</span>
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Nhập lại mật khẩu"
                           autocomplete="new-password"
                           required>

                </div>

                <!-- Vai trò -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Vai trò</label>

                    <input type="text"
                           class="form-control"
                           value="Tài xế"
                           readonly>

                </div>

                <!-- Trạng thái tài khoản -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Trạng thái tài khoản
                    </label>

                    <input type="text"
                           class="form-control"
                           value="Hoạt động"
                           readonly>

                </div>

            </div>

        </div>

    </div>

    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end gap-2">

            <a href="{{ route('tai-xe.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Quay lại

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-floppy me-1"></i>
                Lưu tài xế

            </button>

        </div>

    </div>

</form>

@endsection