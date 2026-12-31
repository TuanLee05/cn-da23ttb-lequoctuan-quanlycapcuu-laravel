@extends('layouts.app')

@section('title', 'Chỉnh sửa nhân viên điều phối')

@section('page-title', 'Chỉnh sửa nhân viên điều phối')

@section('content')

<form action="{{ route('nhan-vien-dieu-phoi.update', $nhanVien->ma_nv_dieu_phoi) }}"
      method="POST">

    @csrf
    @method('PUT')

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

                <!-- Mã nhân viên -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Mã nhân viên điều phối
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $nhanVien->ma_nv_dieu_phoi }}"
                           readonly>

                </div>

                <!-- Họ và tên -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Họ và tên
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="ho_ten"
                           class="form-control"
                           value="{{ old('ho_ten', $nhanVien->ho_ten) }}"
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
                           value="{{ old('ngay_sinh', $nhanVien->ngay_sinh ? \Carbon\Carbon::parse($nhanVien->ngay_sinh)->format('Y-m-d') : '') }}">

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
                                @selected(old('gioi_tinh', $nhanVien->gioi_tinh) === $key)>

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
                           value="{{ old('so_dien_thoai', $nhanVien->so_dien_thoai) }}"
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
                           value="{{ old('dia_chi', $nhanVien->dia_chi) }}"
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
                           value="{{ old('ca_truc', $nhanVien->ca_truc) }}"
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
                    </label>

                    @if ($nhanVien->trang_thai_lam_viec === 'NGUNG_HOAT_DONG')

                        <input type="text"
                               class="form-control"
                               value="Ngừng hoạt động"
                               readonly>

                        <div class="form-text">
                            Cần kích hoạt lại nhân viên trước khi
                            thay đổi trạng thái làm việc.
                        </div>

                    @else

                        <select name="trang_thai_lam_viec"
                                id="trang_thai_lam_viec"
                                class="form-select"
                                required>

                            @foreach ([
                                'DANG_TRUC' => 'Đang trực',
                                'NGOAI_CA' => 'Ngoài ca',
                                'TAM_NGHI' => 'Tạm nghỉ'
                            ] as $key => $value)

                                <option value="{{ $key }}"
                                    @selected(old('trang_thai_lam_viec', $nhanVien->trang_thai_lam_viec) === $key)>

                                    {{ $value }}

                                </option>

                            @endforeach

                        </select>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <!-- PHẦN 3: THÔNG TIN TÀI KHOẢN -->
    <div class="card card-outline card-warning">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-shield-lock me-2"></i>

                Thông tin tài khoản

            </h3>

        </div>

        <div class="card-body">

            @if ($nhanVien->taiKhoan && $nhanVien->taiKhoan->vai_tro === 'NHAN_VIEN_DIEU_PHOI')

                <div class="row">

                    <!-- Mã tài khoản -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Mã tài khoản
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $nhanVien->taiKhoan->ma_tai_khoan }}"
                               readonly>

                    </div>

                    <!-- Tên đăng nhập -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tên đăng nhập
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $nhanVien->taiKhoan->ten_dang_nhap }}"
                               readonly>

                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $nhanVien->taiKhoan->email) }}"
                               maxlength="100">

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
                               value="{{ $nhanVien->taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG' ? 'Hoạt động' : 'Bị khóa' }}"
                               readonly>

                    </div>

                </div>

            @else

                <div class="alert alert-warning mb-0">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    Nhân viên điều phối chưa có tài khoản
                    liên kết hợp lệ.

                </div>

            @endif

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
                    class="btn btn-warning">

                <i class="bi bi-floppy me-1"></i>

                Lưu thay đổi

            </button>

        </div>

    </div>

</form>

@endsection


@push('scripts')

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const trangThai = document.getElementById(
            'trang_thai_lam_viec'
        );

        const caTruc = document.getElementById('ca_truc');

        const dauBatBuoc = document.getElementById(
            'caTrucRequired'
        );

        // Không xử lý nếu nhân viên đã ngừng hoạt động
        if (!trangThai || !caTruc || !dauBatBuoc) {
            return;
        }

        function capNhatCaTruc() {

            const dangTruc =
                trangThai.value === 'DANG_TRUC';

            caTruc.required = dangTruc;

            dauBatBuoc.classList.toggle(
                'd-none',
                !dangTruc
            );

        }

        trangThai.addEventListener(
            'change',
            capNhatCaTruc
        );

        capNhatCaTruc();

    });

</script>

@endpush