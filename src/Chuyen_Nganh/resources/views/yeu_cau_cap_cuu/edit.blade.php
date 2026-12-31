@extends('layouts.app')

@section('title', 'Chỉnh sửa yêu cầu cấp cứu')

@section('page-title', 'Chỉnh sửa yêu cầu cấp cứu')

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


<form action="{{ route('yeu-cau-cap-cuu.update', $yeuCau->ma_yeu_cau) }}"
      method="POST">

    @csrf
    @method('PUT')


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

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="#{{ $yeuCau->ma_yeu_cau }}"
                               readonly>

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                    </div>

                </div>


                <!-- Nhân viên tiếp nhận ban đầu -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Nhân viên tiếp nhận
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $yeuCau->nhanVienDieuPhoi?->ho_ten ?? 'Chưa xác định' }}"
                               readonly>

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                    </div>

                </div>


                <!-- Thời gian tiếp nhận -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Thời gian tiếp nhận
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control"
                               value="{{ $yeuCau->thoi_gian_tiep_nhan ? \Carbon\Carbon::parse($yeuCau->thoi_gian_tiep_nhan)->format('d/m/Y H:i') : 'Chưa ghi nhận' }}"
                               readonly>

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                    </div>

                </div>


                <!-- Trạng thái yêu cầu -->
                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Trạng thái yêu cầu
                    </label>

                    <div class="input-group">

                        <input type="text"
                               class="form-control text-warning"
                               value="Chờ phân công"
                               readonly>

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                    </div>

                </div>

            </div>

            <div class="text-muted small">

                <i class="bi bi-headset me-1"></i>

                Nhân viên đang chỉnh sửa:
                <strong>{{ $dieuPhoi->ho_ten }}</strong>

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

                    <label class="form-label" for="nguoi_lien_he">

                        Họ tên người liên hệ
                        <span class="text-danger">*</span>

                    </label>

                    <input type="text"
                           id="nguoi_lien_he"
                           name="nguoi_lien_he"
                           class="form-control"
                           value="{{ old('nguoi_lien_he', $yeuCau->nguoi_lien_he) }}"
                           maxlength="100"
                           required>

                </div>


                <!-- Số điện thoại -->
                <div class="col-md-4 mb-3">

                    <label class="form-label" for="sdt_lien_he">

                        Số điện thoại liên hệ
                        <span class="text-danger">*</span>

                    </label>

                    <input type="tel"
                           id="sdt_lien_he"
                           name="sdt_lien_he"
                           class="form-control"
                           value="{{ old('sdt_lien_he', $yeuCau->sdt_lien_he) }}"
                           maxlength="15"
                           required>

                </div>


                <!-- Người cần hỗ trợ -->
                <div class="col-md-4 mb-3">

                    <label class="form-label" for="nguoi_can_ho_tro">

                        Người cần hỗ trợ

                    </label>

                    <input type="text"
                           id="nguoi_can_ho_tro"
                           name="nguoi_can_ho_tro"
                           class="form-control"
                           value="{{ old('nguoi_can_ho_tro', $yeuCau->nguoi_can_ho_tro) }}"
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

                    <label class="form-label" for="dia_diem_don">

                        Địa điểm đón
                        <span class="text-danger">*</span>

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-geo-alt text-danger"></i>

                        </span>

                        <input type="text"
                               id="dia_diem_don"
                               name="dia_diem_don"
                               class="form-control"
                               value="{{ old('dia_diem_don', $yeuCau->dia_diem_don) }}"
                               maxlength="255"
                               required>

                    </div>

                </div>


                <!-- Mức độ ưu tiên -->
                <div class="col-md-4 mb-3">

                    <label class="form-label" for="muc_do_uu_tien">

                        Mức độ ưu tiên
                        <span class="text-danger">*</span>

                    </label>

                    <select name="muc_do_uu_tien"
                            id="muc_do_uu_tien"
                            class="form-select"
                            required>

                        @foreach ([
                            'KHAN_CAP' => 'Khẩn cấp',
                            'CAO' => 'Cao',
                            'TRUNG_BINH' => 'Trung bình',
                            'THAP' => 'Thấp'
                        ] as $key => $value)

                            <option value="{{ $key }}"
                                @selected(
                                    old('muc_do_uu_tien', $yeuCau->muc_do_uu_tien) === $key
                                )>

                                {{ $value }}

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- Tình trạng ban đầu -->
                <div class="col-md-12 mb-3">

                    <label class="form-label" for="tinh_trang_ban_dau">

                        Tình trạng ban đầu
                        <span class="text-danger">*</span>

                    </label>

                    <textarea name="tinh_trang_ban_dau"
                              id="tinh_trang_ban_dau"
                              class="form-control"
                              rows="4"
                              maxlength="2000"
                              required>{{ old('tinh_trang_ban_dau', $yeuCau->tinh_trang_ban_dau) }}</textarea>

                </div>


                <!-- Ghi chú bổ sung -->
                <div class="col-md-12 mb-3">

                    <label class="form-label" for="ghi_chu">

                        Ghi chú bổ sung

                    </label>

                    <textarea name="ghi_chu"
                              id="ghi_chu"
                              class="form-control"
                              rows="3"
                              maxlength="2000">{{ old('ghi_chu', $yeuCau->ghi_chu) }}</textarea>

                </div>

            </div>

        </div>

    </div>


    <!-- LƯU Ý NGHIỆP VỤ -->
    <div class="alert alert-warning">

        <i class="bi bi-exclamation-triangle me-2"></i>

        Chỉ được chỉnh sửa yêu cầu chưa phân công.

        Mã yêu cầu, người tiếp nhận ban đầu,
        thời gian tiếp nhận và trạng thái xử lý
        sẽ không thay đổi.

    </div>


    <!-- NÚT THAO TÁC -->
    <div class="card">

        <div class="card-body d-flex justify-content-end
                    gap-2 flex-wrap">

            <a href="{{ route('yeu-cau-cap-cuu.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                Quay lại danh sách

            </a>

            <a href="{{ route('yeu-cau-cap-cuu.show', $yeuCau->ma_yeu_cau) }}"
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