@extends('layouts.app')

@section('title', 'Thông báo')

@section('page-title', 'Thông báo nhiệm vụ')

@section('content')

@php
    $vaiTro = Auth::user()->vai_tro;

    $duongDan = match ($vaiTro) {

        'TAI_XE' =>
            route('tai-xe-ca-nhan.lich-phan-cong'),

        'NHAN_VIEN_Y_TE' =>
            route('nhan-vien-y-te-ca-nhan.lich-phan-cong'),

        default =>
            route('trang-thai-chuyen.index'),

    };
@endphp


<!-- THÔNG BÁO THÀNH CÔNG -->
@if (session('success'))

    <div class="alert alert-success">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}

    </div>

@endif


<!-- TIÊU ĐỀ VÀ THỐNG KÊ -->
<div class="row">

    <div class="col-md-4">

        <div class="small-box text-bg-primary">

            <div class="inner">

                <h3>{{ $soChuaDoc }}</h3>

                <p>Thông báo chưa đọc</p>

            </div>

            <i class="small-box-icon bi bi-bell"></i>

        </div>

    </div>

</div>


<!-- DANH SÁCH THÔNG BÁO -->
<div class="card card-outline card-primary">

    <div class="card-header">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

            <h3 class="card-title">

                <i class="bi bi-bell-fill me-2"></i>

                Danh sách thông báo

            </h3>


            <!-- CÁC NÚT THAO TÁC -->
            <div class="d-flex gap-2">

                <a href="{{ route('thong-bao.index', request()->only('loc')) }}"
                   class="btn btn-outline-primary btn-sm">

                    <i class="bi bi-arrow-clockwise"></i>

                    Tải lại

                </a>


                <form action="{{ route('thong-bao.doc-tat-ca') }}"
                      method="POST">

                    @csrf

                    <button type="submit"
                            class="btn btn-outline-secondary btn-sm"
                            @disabled($soChuaDoc === 0)>

                        <i class="bi bi-check2-all"></i>

                        Đánh dấu đã đọc tất cả

                    </button>

                </form>

            </div>

        </div>

    </div>


    <div class="card-body">

        <!-- BỘ LỌC THÔNG BÁO -->
        <div class="btn-group mb-4">

            <a href="{{ route('thong-bao.index') }}"
               class="btn {{ !request('loc')
                   ? 'btn-primary'
                   : 'btn-outline-primary' }}">

                Tất cả

            </a>

            <a href="{{ route('thong-bao.index', ['loc' => 'chua-doc']) }}"
               class="btn {{ request('loc') === 'chua-doc'
                   ? 'btn-primary'
                   : 'btn-outline-primary' }}">

                Chưa đọc

                <span class="badge text-bg-danger ms-1">

                    {{ $soChuaDoc }}

                </span>

            </a>

        </div>


        <!-- HIỂN THỊ TỪNG THÔNG BÁO -->
        @forelse ($danhSach as $tb)

            <div class="border rounded p-3 mb-3
                        {{ $tb->thoi_gian_doc === null
                            ? 'border-primary bg-primary-subtle'
                            : '' }}">

                <div class="d-flex justify-content-between
                            align-items-start flex-wrap gap-2">

                    <h5 class="fw-bold mb-1">

                        <i class="bi
                            {{ $tb->thoi_gian_doc === null
                                ? 'bi-bell-fill text-primary'
                                : 'bi-bell' }} me-2">
                        </i>

                        {{ $tb->tieu_de }}

                    </h5>

                    @if ($tb->thoi_gian_doc === null)

                        <span class="badge text-bg-primary">

                            Thông báo mới

                        </span>

                    @else

                        <span class="badge text-bg-secondary">

                            Đã đọc

                        </span>

                    @endif

                </div>


                <!-- THÔNG TIN THỜI GIAN -->
                <div class="text-muted small mb-2">

                    <i class="bi bi-clock me-1"></i>

                    {{ \Carbon\Carbon::parse(
                        $tb->thoi_gian_tao
                    )->format('d/m/Y H:i:s') }}

                    <span class="mx-2">|</span>

                    Chuyến cấp cứu #{{ $tb->ma_chuyen }}

                </div>


                <!-- NỘI DUNG THÔNG BÁO -->
                <p class="mb-3">

                    {{ $tb->noi_dung }}

                </p>


                <!-- CÁC NÚT THAO TÁC -->
                <div class="d-flex flex-wrap gap-2">

                    @if ($tb->trang_thai_phan_cong === 'DANG_HIEU_LUC')

                        <a href="{{ $duongDan }}"
                           class="btn btn-primary btn-sm">

                            <i class="bi bi-eye me-1"></i>

                            Xem nhiệm vụ

                        </a>

                    @else

                        <span class="badge text-bg-secondary
                                     align-self-center">

                            Lượt phân công đã kết thúc

                        </span>

                    @endif


                    @if ($tb->thoi_gian_doc === null)

                        <form action="{{ route(
                            'thong-bao.doc',
                            $tb->ma_thong_bao
                        ) }}"
                        method="POST">

                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-success btn-sm">

                                <i class="bi bi-check2 me-1"></i>

                                Đánh dấu đã đọc

                            </button>

                        </form>

                    @endif

                </div>

            </div>

        @empty

            <!-- CHƯA CÓ THÔNG BÁO -->
            <div class="text-center py-5 text-muted">

                <i class="bi bi-bell-slash fs-1"></i>

                <h5 class="mt-3">

                    Không có thông báo phù hợp

                </h5>

                <p class="mb-0">

                    Các thông báo mới sẽ xuất hiện tại đây.

                </p>

            </div>

        @endforelse


        <!-- PHÂN TRANG -->
        <div class="d-flex justify-content-between
                    align-items-center flex-wrap mt-4">

            <span class="text-muted">

                Tổng cộng {{ $danhSach->total() }} thông báo

            </span>

            {{ $danhSach->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

@endsection