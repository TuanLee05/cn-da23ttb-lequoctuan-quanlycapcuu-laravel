<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">

        <!-- Nút đóng/mở Sidebar -->
        <a class="nav-link" data-lte-toggle="sidebar" href="#">
            <i class="bi bi-list fs-4"></i>
        </a>

        <!-- Tên hệ thống -->
        <span class="ms-3 fw-bold">
            HỆ THỐNG QUẢN LÝ ĐIỀU PHỐI CẤP CỨU
        </span>

        <!-- Thông tin tài khoản -->
        <div class="ms-auto d-flex align-items-center gap-3">

            <!-- Chuông thông báo -->
            @include('partials.chuong_thong_bao')

            <span>
                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->ten_dang_nhap }}
            </span>

            <!-- Nút đăng xuất -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    Đăng xuất
                </button>

            </form>

        </div>

    </div>
</nav>