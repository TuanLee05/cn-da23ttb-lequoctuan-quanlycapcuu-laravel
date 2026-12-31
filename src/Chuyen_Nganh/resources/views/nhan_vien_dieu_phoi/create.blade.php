@extends('layouts.app')

@section('title', 'Thêm nhân viên điều phối')

@section('page-title', 'Thêm nhân viên điều phối')

@section('content')

<form action="{{ route('nhan-vien-dieu-phoi.store') }}"
      method="POST">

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
                        Họ và tên
                        <span class="text-danger">*</span>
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

                    <label class="form-label">
                        Ngày sinh
                    </label>

                    <input type="date"
                           name="ngay_sinh"
                           class="form-control"
                           value="{{ old('ngay_sinh') }}">

                </div>

                <!-- Giới tính -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Giới tính
                    </label>

                    <select name="gioi_tinh"
                            class="form-select">

                        <option value="">
                            Chọn giới tính
                        </option>

                        @foreach ([
                            'NAM' => 'Nam',
                            'NU' => 'Nữ',
                            'KHAC' => 'Khác'
                        ] as $key => $value)

                            <option value="{{ $key }}"
                                @selected(old('gioi_tinh') === $key)>

                                {{ $value }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Số điện thoại -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Số điện thoại
                        <span class="text-danger">*</span>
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

                    <label class="form-label">
                        Địa chỉ
                    </label>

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

    <!-- PHẦN 2: THÔNG TIN CÔNG VIỆC -->
    <div class="card card-outline card-success">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-headset me-2"></i>
                Thông tin công việc

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Ca trực -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Ca trực
                        <span id="caTrucRequired"
                              class="text-danger d-none">*</span>
                    </label>

                    <input type="text"
                           id="ca_truc"
                           name="ca_truc"
                           class="form-control"
                           value="{{ old('ca_truc') }}"
                           placeholder="Ví dụ: Ca sáng (06:00 - 14:00)"
                           maxlength="50">

                    <div class="form-text">
                        Bắt buộc nhập khi chọn trạng thái đang trực.
                    </div>

                </div>

                <!-- Trạng thái làm việc -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Trạng thái làm việc
                        <span class="text-danger">*</span>
                    </label>

                    <select name="trang_thai_lam_viec"
                            id="trang_thai_lam_viec"
                            class="form-select"
                            required>

                        <option value="NGOAI_CA"
                            @selected(old('trang_thai_lam_viec', 'NGOAI_CA') === 'NGOAI_CA')>

                            Ngoài ca

                        </option>

                        <option value="DANG_TRUC"
                            @selected(old('trang_thai_lam_viec') === 'DANG_TRUC')>

                            Đang trực

                        </option>

                        <option value="TAM_NGHI"
                            @selected(old('trang_thai_lam_viec') === 'TAM_NGHI')>

                            Tạm nghỉ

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
                           placeholder="Ví dụ: dieuphoi03"
                           maxlength="50"
                           autocomplete="off"
                           required>

                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Nhập email"
                           maxlength="100">

                </div>

                <!-- Mật khẩu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label" for="password">

                        Mật khẩu
                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Ít nhất 8 ký tự"
                               minlength="8"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                aria-label="Hiện mật khẩu"
                                onclick="togglePassword('password', this)">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>

                <!-- Xác nhận mật khẩu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label"
                           for="password_confirmation">

                        Xác nhận mật khẩu
                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Nhập lại mật khẩu"
                               minlength="8"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                aria-label="Hiện mật khẩu"
                                onclick="togglePassword('password_confirmation', this)">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>

                <!-- Vai trò -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Vai trò
                    </label>

                    <input type="text"
                           class="form-control"
                           value="Nhân viên điều phối"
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

            <a href="{{ route('nhan-vien-dieu-phoi.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Quay lại

            </a>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-floppy me-1"></i>
                Lưu nhân viên điều phối

            </button>

        </div>

    </div>

</form>

@endsection


@push('scripts')

<script>

    // Hiện và ẩn mật khẩu
    function togglePassword(id, button) {

        const input = document.getElementById(id);
        const icon = button.querySelector('i');

        if (input.type === 'password') {

            input.type = 'text';

            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');

            button.setAttribute('aria-label', 'Ẩn mật khẩu');

        } else {

            input.type = 'password';

            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');

            button.setAttribute('aria-label', 'Hiện mật khẩu');

        }

    }


    // Kiểm tra trạng thái làm việc và ca trực
    document.addEventListener('DOMContentLoaded', function () {

        const trangThai = document.getElementById(
            'trang_thai_lam_viec'
        );

        const caTruc = document.getElementById('ca_truc');

        const dauBatBuoc = document.getElementById(
            'caTrucRequired'
        );

        function capNhatCaTruc() {

            const dangTruc = trangThai.value === 'DANG_TRUC';

            caTruc.required = dangTruc;

            dauBatBuoc.classList.toggle(
                'd-none',
                !dangTruc
            );

        }

        trangThai.addEventListener('change', capNhatCaTruc);

        capNhatCaTruc();

    });

</script>

@endpush