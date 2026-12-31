@php
    $vaiTro = Auth::user()->vai_tro;
@endphp

<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

    <!-- Logo và tên hệ thống -->
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <i class="bi bi-heart-pulse-fill text-danger me-2"></i>
            <span class="brand-text">Emergency System</span>
        </a>
    </div>

    <div class="sidebar-wrapper">

        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column">

                <!-- TỔNG QUAN -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Tổng quan</p>

                    </a>
                </li>

                <!-- QUẢN TRỊ VIÊN -->
                @if ($vaiTro === 'QUAN_TRI_VIEN')

                    <li class="nav-header">QUẢN LÝ NGUỒN LỰC</li>

                    <li class="nav-item">

                        <a href="{{ route('xe-cap-cuu.index') }}"
                        class="nav-link {{ request()->routeIs('xe-cap-cuu.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-truck"></i>

                            <p>Quản lý xe cấp cứu</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('tai-xe.index') }}"
                        class="nav-link {{ request()->routeIs('tai-xe.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-vcard"></i>

                            <p>Quản lý tài xế</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('nhan-vien-y-te.index') }}"
                        class="nav-link {{ request()->routeIs('nhan-vien-y-te.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-people"></i>

                            <p>Quản lý nhân viên y tế</p>

                        </a>

                    </li>
                    <!-- Quản lý nhân viên điều phối -->
                    <li class="nav-item">

                        <a href="{{ route('nhan-vien-dieu-phoi.index') }}"
                        class="nav-link {{ request()->routeIs('nhan-vien-dieu-phoi.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-headset"></i>

                            <p>Quản lý nhân viên điều phối</p>

                        </a>

</li>

                    <li class="nav-header">QUẢN LÝ HỆ THỐNG</li>
                    <li class="nav-item">

                        <a href="{{ route('tai-khoan.index') }}"
                        class="nav-link {{ request()->routeIs('tai-khoan.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-gear"></i>

                            <p>Quản lý tài khoản</p>

                        </a>

                    </li>

                    <!-- Lịch sử điều phối của Admin -->
                    <li class="nav-item">

                        <a href="{{ route('lich-su-dieu-phoi.index') }}"
                        class="nav-link {{ request()->routeIs('lich-su-dieu-phoi.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-clock-history"></i>

                            <p>Lịch sử điều phối</p>

                        </a>

                    </li>

                    <!-- Thống kê và báo cáo -->
                    <li class="nav-item">

                        <a href="{{ route('thong-ke-bao-cao.index') }}"
                        class="nav-link {{ request()->routeIs('thong-ke-bao-cao.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-bar-chart"></i>

                            <p>Thống kê và báo cáo</p>

                        </a>

                    </li>
                    

                @endif

                <!-- NHÂN VIÊN ĐIỀU PHỐI -->
                @if ($vaiTro === 'NHAN_VIEN_DIEU_PHOI')

                    <li class="nav-header">ĐIỀU PHỐI CẤP CỨU</li>

                    <li class="nav-item">

                        <a href="{{ route('yeu-cau-cap-cuu.index') }}"
                        class="nav-link {{ request()->routeIs('yeu-cau-cap-cuu.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-telephone"></i>

                            <p>Tiếp nhận yêu cầu</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('phan-cong.index') }}"
                        class="nav-link {{ request()->routeIs('phan-cong.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-calendar-check"></i>

                            <p>Phân công chuyến</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('trang-thai-chuyen.index') }}"
                        class="nav-link {{ request()->routeIs('trang-thai-chuyen.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-arrow-repeat"></i>

                            <p>Cập nhật trạng thái chuyến</p>

                        </a>

                    </li>

                    <!-- Tìm kiếm xe cấp cứu -->
                    <li class="nav-item">

                        <a href="{{ route('tim-kiem-xe.index') }}"
                        class="nav-link {{ request()->routeIs('tim-kiem-xe.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-search"></i>

                            <p>Tìm kiếm xe cấp cứu</p>

                        </a>

                    </li>

                    <!-- Lịch sử điều phối -->
                    <li class="nav-item">

                        <a href="{{ route('lich-su-dieu-phoi.index') }}"
                        class="nav-link {{ request()->routeIs('lich-su-dieu-phoi.*') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-clock-history"></i>

                            <p>Lịch sử điều phối</p>

                        </a>

                    </li>

                @endif

                <!-- TÀI XẾ VÀ NHÂN VIÊN Y TẾ -->
                <!-- TÀI XẾ -->
                @if ($vaiTro === 'TAI_XE')

                    <li class="nav-header">CÔNG VIỆC CÁ NHÂN</li>

                    <!-- Lịch phân công -->
                    <li class="nav-item">
                        <a href="{{ route('tai-xe-ca-nhan.lich-phan-cong') }}"
                        class="nav-link {{ request()->routeIs('tai-xe-ca-nhan.lich-phan-cong') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Lịch phân công</p>

                        </a>
                    </li>

                    <!-- Cập nhật trạng thái cá nhân -->
                    <li class="nav-item">
                        <a href="{{ route('tai-xe-ca-nhan.trang-thai') }}"
                        class="nav-link {{ request()->routeIs('tai-xe-ca-nhan.trang-thai') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-check"></i>
                            <p>Cập nhật trạng thái cá nhân</p>

                        </a>
                    </li>

                    <!-- Báo tình trạng xe -->
                    <!-- Báo tình trạng xe -->
                    <li class="nav-item">

                        <a href="{{ route('tai-xe-ca-nhan.tinh-trang-xe') }}"
                        class="nav-link {{ request()->routeIs('tai-xe-ca-nhan.tinh-trang-xe') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-tools"></i>

                            <p>Báo tình trạng xe</p>

                        </a>

                    </li>

                    <!-- Lịch sử chuyến cá nhân -->
                    <!-- Lịch sử chuyến cá nhân -->
                    <li class="nav-item">

                        <a href="{{ route('tai-xe-ca-nhan.lich-su') }}"
                        class="nav-link {{ request()->routeIs('tai-xe-ca-nhan.lich-su') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-clock-history"></i>

                            <p>Lịch sử chuyến của tôi</p>

                        </a>

                    </li>

                @endif


                <!-- NHÂN VIÊN Y TẾ -->
                @if ($vaiTro === 'NHAN_VIEN_Y_TE')

                    <li class="nav-header">CÔNG VIỆC CÁ NHÂN</li>

                    <!-- Lịch phân công -->
                    <!-- Lịch phân công -->
                    <li class="nav-item">
                        <a href="{{ route('nhan-vien-y-te-ca-nhan.lich-phan-cong') }}"
                        class="nav-link {{ request()->routeIs('nhan-vien-y-te-ca-nhan.lich-phan-cong') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Lịch phân công</p>

                        </a>
                    </li>

                    <!-- Cập nhật trạng thái cá nhân -->
                    <!-- Cập nhật trạng thái cá nhân -->
                    <li class="nav-item">

                        <a href="{{ route('nhan-vien-y-te-ca-nhan.trang-thai') }}"
                        class="nav-link {{ request()->routeIs('nhan-vien-y-te-ca-nhan.trang-thai') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-person-check"></i>

                            <p>Cập nhật trạng thái cá nhân</p>

                        </a>

</li>

                    <!-- Lịch sử chuyến cá nhân -->
                    <!-- Lịch sử chuyến cá nhân -->
                    <li class="nav-item">

                        <a href="{{ route('nhan-vien-y-te-ca-nhan.lich-su') }}"
                        class="nav-link {{ request()->routeIs('nhan-vien-y-te-ca-nhan.lich-su') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-clock-history"></i>

                            <p>Lịch sử chuyến của tôi</p>

                        </a>

                    </li>

                @endif

            </ul>

        </nav>

    </div>

</aside>