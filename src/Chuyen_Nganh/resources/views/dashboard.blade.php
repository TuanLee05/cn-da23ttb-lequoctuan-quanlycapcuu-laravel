@extends('layouts.app')

@section('title', 'Tổng quan hệ thống')

@section('page-title', 'Tổng quan hệ thống')

@section('content')

    <div class="card">

        <div class="card-header">
            <h5 class="card-title">
                Thông báo hệ thống
            </h5>
        </div>

        <div class="card-body">

            <h4>
                Chào mừng {{ Auth::user()->ten_dang_nhap }}!
            </h4>

            <p>
                Chào mừng đến với hệ thống quản lý
                và điều phối xe cấp cứu.
            </p>

        </div>

    </div>

@endsection