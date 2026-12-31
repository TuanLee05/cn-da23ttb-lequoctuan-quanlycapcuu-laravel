<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Hệ thống điều phối cấp cứu')</title>

    @vite(['resources/js/app.js'])

    <style>
        :root {
            --lte-sidebar-width: 280px;
        }

        .sidebar-menu .nav-link p {
            white-space: normal;
            overflow: visible;
            text-overflow: unset;
        }
    </style>

    @stack('styles')

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <!-- Thanh điều hướng -->
        @include('partials.header')

        <!-- Thanh menu -->
        @include('partials.sidebar')

        <!-- Nội dung chính -->
        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <h3>@yield('page-title')</h3>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    @yield('content')

                </div>
            </div>

        </main>

        <!-- Chân trang -->
        @include('partials.footer')

    </div>

    @stack('scripts')

</body>
</html>