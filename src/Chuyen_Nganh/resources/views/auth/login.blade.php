<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập - Hệ thống điều phối cấp cứu</title>

    @vite(['resources/js/app.js'])
</head>

<body class="login-page bg-body-secondary">

    <div class="login-box">

        <div class="text-center mb-4">
            <i class="bi bi-heart-pulse-fill text-danger"
               style="font-size: 65px;"></i>

            <h4 class="fw-bold mt-3">
                HỆ THỐNG ĐIỀU PHỐI CẤP CỨU
            </h4>

            <p class="text-muted">
                Quản lý xe cấp cứu và nhân sự
            </p>
        </div>

        <div class="card card-outline card-primary">

            <div class="card-body login-card-body">

                <h4 class="text-center mb-4">Đăng nhập</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Tên đăng nhập
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input type="text"
                                   name="ten_dang_nhap"
                                   class="form-control"
                                   value="{{ old('ten_dang_nhap') }}"
                                   placeholder="Nhập tên đăng nhập"
                                   autocomplete="username"
                                   required>

                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Mật khẩu
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                name="mat_khau"
                                id="mat_khau"
                                class="form-control"
                                placeholder="Nhập mật khẩu"
                                autocomplete="current-password"
                                required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    id="togglePassword"
                                    aria-label="Hiện mật khẩu">

                                <i class="bi bi-eye" id="eyeIcon"></i>

                            </button>

                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Đăng nhập

                    </button>

                </form>

            </div>

        </div>

        <p class="text-center text-muted mt-3">
            Hệ thống quản lý và điều phối xe cấp cứu
            &copy; 2026
        </p>

    </div>

</body>
<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('mat_khau');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        if (password.type === 'password') {

            password.type = 'text';

            eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            this.setAttribute('aria-label', 'Ẩn mật khẩu');

        } else {

            password.type = 'password';

            eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            this.setAttribute('aria-label', 'Hiện mật khẩu');

        }
    });
</script>
</html>