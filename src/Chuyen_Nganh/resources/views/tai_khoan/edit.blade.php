@extends('layouts.app')

@section('title', 'Chỉnh sửa tài khoản')

@section('page-title', 'Chỉnh sửa tài khoản')

@section('content')

@php

    $tenVaiTro = [
        'QUAN_TRI_VIEN' => 'Quản trị viên',
        'NHAN_VIEN_DIEU_PHOI' => 'Nhân viên điều phối',
        'TAI_XE' => 'Tài xế',
        'NHAN_VIEN_Y_TE' => 'Nhân viên y tế'
    ];

    $laAdmin = $taiKhoan->vai_tro === 'QUAN_TRI_VIEN';

@endphp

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


<!-- THÔNG BÁO BẢO VỆ ADMIN -->
@if ($laAdmin)

    <div class="alert alert-info">

        <i class="bi bi-shield-lock-fill me-2"></i>

        <strong>Tài khoản quản trị hệ thống.</strong>

        Không được phép thay đổi vai trò,
        khóa hoặc xóa tài khoản này.

    </div>

@endif


<form action="{{ route('tai-khoan.update', $taiKhoan->ma_tai_khoan) }}"
      method="POST">

    @csrf
    @method('PUT')


    <!-- THÔNG TIN TÀI KHOẢN -->
    <div class="card card-outline card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="bi bi-person-gear me-2"></i>

                Thông tin tài khoản

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Mã tài khoản -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Mã tài khoản
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $taiKhoan->ma_tai_khoan }}"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                </div>


                <!-- Tên đăng nhập -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tên đăng nhập
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $taiKhoan->ten_dang_nhap }}"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                </div>


                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label" for="email">
                        Email
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $taiKhoan->email) }}"
                           placeholder="Nhập địa chỉ email"
                           maxlength="100">

                    @error('email')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                    <div class="form-text">

                        Email không được trùng với tài khoản khác.

                    </div>

                </div>


                <!-- Vai trò -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Vai trò
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $tenVaiTro[$taiKhoan->vai_tro] ?? $taiKhoan->vai_tro }}"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                </div>


                <!-- Trạng thái tài khoản -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Trạng thái tài khoản
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $taiKhoan->trang_thai_tai_khoan === 'HOAT_DONG' ? 'Hoạt động' : 'Bị khóa' }}"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                    <div class="form-text">

                        Trạng thái được quản lý tại chức năng
                        khóa và mở khóa tài khoản.

                    </div>

                </div>


                <!-- Ngày tạo -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Ngày tạo tài khoản
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $taiKhoan->ngay_tao ? \Carbon\Carbon::parse($taiKhoan->ngay_tao)->format('d/m/Y H:i') : 'Chưa cập nhật' }}"
                               readonly>

                        <span class="input-group-text">

                            <i class="bi bi-lock"></i>

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- LƯU Ý -->
    <div class="alert alert-warning">

        <i class="bi bi-info-circle me-2"></i>

        Chức năng này chỉ cho phép chỉnh sửa email.
        Các thông tin định danh và quyền hạn của tài khoản
        được giữ nguyên.

    </div>


    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end gap-2 flex-wrap">

            <a href="{{ route('tai-khoan.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                Quay lại

            </a>

            <a href="{{ route('tai-khoan.show', $taiKhoan->ma_tai_khoan) }}"
               class="btn btn-info">

                <i class="bi bi-eye me-1"></i>

                Xem chi tiết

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