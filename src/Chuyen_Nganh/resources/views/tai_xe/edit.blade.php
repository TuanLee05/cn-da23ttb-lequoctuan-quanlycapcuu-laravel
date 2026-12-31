@extends('layouts.app')

@section('title', 'Chỉnh sửa tài xế')

@section('page-title', 'Chỉnh sửa tài xế')

@section('content')

<form action="{{ route('tai-xe.update', $taiXe->ma_tai_xe) }}"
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

                <!-- Mã tài xế -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Mã tài xế</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $taiXe->ma_tai_xe }}"
                           readonly>

                </div>

                <!-- Họ và tên -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Họ và tên <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="ho_ten"
                           class="form-control"
                           value="{{ old('ho_ten', $taiXe->ho_ten) }}"
                           maxlength="100"
                           required>

                </div>

                <!-- Ngày sinh -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Ngày sinh</label>

                    <input type="date"
                           name="ngay_sinh"
                           class="form-control"
                           value="{{ old('ngay_sinh', $taiXe->ngay_sinh ? \Carbon\Carbon::parse($taiXe->ngay_sinh)->format('Y-m-d') : '') }}">

                </div>

                <!-- Giới tính -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Giới tính</label>

                    <select name="gioi_tinh" class="form-select">

                        <option value="">Chọn giới tính</option>

                        @foreach ([
                            'NAM' => 'Nam',
                            'NU' => 'Nữ',
                            'KHAC' => 'Khác'
                        ] as $key => $value)

                            <option value="{{ $key }}"
                                @selected(old('gioi_tinh', $taiXe->gioi_tinh) === $key)>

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
                           value="{{ old('so_dien_thoai', $taiXe->so_dien_thoai) }}"
                           maxlength="15"
                           required>

                </div>

                <!-- Địa chỉ -->
                <div class="col-12 mb-3">

                    <label class="form-label">Địa chỉ</label>

                    <input type="text"
                           name="dia_chi"
                           class="form-control"
                           value="{{ old('dia_chi', $taiXe->dia_chi) }}"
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
                           value="{{ old('so_gplx', $taiXe->so_gplx) }}"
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
                           value="{{ old('hang_gplx', $taiXe->hang_gplx) }}"
                           maxlength="10"
                           required>

                </div>

                <!-- Trạng thái làm việc -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Trạng thái làm việc
                    </label>

                    @if ($taiXe->trang_thai_lam_viec === 'NGUNG_HOAT_DONG')

                        <input type="text"
                               class="form-control"
                               value="Ngừng hoạt động"
                               readonly>

                    @else

                        <select name="trang_thai_lam_viec"
                                class="form-select"
                                required>

                            <option value="SAN_SANG"
                                @selected(old('trang_thai_lam_viec', $taiXe->trang_thai_lam_viec) === 'SAN_SANG')>

                                Sẵn sàng

                            </option>

                            <option value="TAM_NGHI"
                                @selected(old('trang_thai_lam_viec', $taiXe->trang_thai_lam_viec) === 'TAM_NGHI')>

                                Tạm nghỉ

                            </option>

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

            @if ($taiXe->taiKhoan && $taiXe->taiKhoan->vai_tro === 'TAI_XE')

                <div class="row">

                    <!-- Tên đăng nhập -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">Tên đăng nhập</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $taiXe->taiKhoan->ten_dang_nhap }}"
                               readonly>

                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $taiXe->taiKhoan->email) }}"
                               maxlength="100">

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
                               value="{{ $taiXe->taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG' ? 'Hoạt động' : 'Bị khóa' }}"
                               readonly>

                    </div>

                </div>

            @else

                <div class="alert alert-warning mb-0">
                    Tài xế chưa có tài khoản liên kết hợp lệ.
                </div>

            @endif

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

            <button type="submit"
                    class="btn btn-warning">

                <i class="bi bi-floppy me-1"></i>
                Lưu thay đổi

            </button>

        </div>

    </div>

</form>

@endsection