@if (in_array(Auth::user()->vai_tro, [
    'NHAN_VIEN_DIEU_PHOI',
    'TAI_XE',
    'NHAN_VIEN_Y_TE'
], true))

    <!-- CHUÔNG THÔNG BÁO -->
    <a href="{{ route('thong-bao.index') }}"
       class="btn btn-outline-primary btn-sm position-relative"
       id="chuong-thong-bao"
       title="Thông báo nhiệm vụ"
       aria-label="Thông báo nhiệm vụ"
       data-url="{{ route('thong-bao.so-chua-doc') }}">

        <i class="bi bi-bell-fill"></i>

        <span class="d-none d-md-inline ms-1">
            Thông báo
        </span>

        <!-- SỐ THÔNG BÁO CHƯA ĐỌC -->
        <span id="so-thong-bao"
              class="position-absolute top-0 start-100
                     translate-middle badge rounded-pill
                     text-bg-danger d-none">

            0

        </span>

    </a>


    <!-- THÔNG BÁO MỚI -->
    <div id="tin-thong-bao-moi"
         class="position-fixed bottom-0 end-0 m-3
                alert alert-primary shadow d-none"
         role="status"
         style="z-index: 1100; max-width: 320px;">

        <strong>

            <i class="bi bi-bell-fill me-1"></i>

            Bạn có thông báo mới

        </strong>

        <p class="small mt-2 mb-2">

            Vui lòng kiểm tra thông báo để xem
            nhiệm vụ hoặc tiến trình mới.

        </p>

        <a href="{{ route('thong-bao.index') }}"
           class="btn btn-primary btn-sm">

            Xem thông báo

        </a>

        <button type="button"
                id="dong-tin-thong-bao"
                class="btn btn-outline-secondary btn-sm">

            Đóng

        </button>

    </div>


    <!-- JAVASCRIPT CẬP NHẬT THÔNG BÁO -->
    @push('scripts')

        <script>

            (() => {

                const chuong =
                    document.getElementById(
                        'chuong-thong-bao'
                    );

                const soThongBao =
                    document.getElementById(
                        'so-thong-bao'
                    );

                const tinMoi =
                    document.getElementById(
                        'tin-thong-bao-moi'
                    );

                let soLuongCu = null;

                let dangTai = false;


                async function capNhatThongBao() {

                    if (dangTai || document.hidden) {

                        return;

                    }

                    dangTai = true;

                    try {

                        const response = await fetch(
                            chuong.dataset.url,
                            {
                                headers: {
                                    'Accept': 'application/json'
                                },

                                credentials: 'same-origin',

                                cache: 'no-store'
                            }
                        );

                        if (!response.ok || response.redirected) {
                            return;
                        }

                        const data = await response.json();

                        const soLuong =
                            Number(data.so_chua_doc);

                        if (!Number.isInteger(soLuong)
                            || soLuong < 0) {
                            return;
                        }

                        // Cập nhật số thông báo
                        soThongBao.textContent =
                            soLuong > 99 ? '99+' : soLuong;

                        soThongBao.classList.toggle(
                            'd-none',
                            soLuong === 0
                        );

                        // Hiển thị thông báo khi số lượng tăng
                        if (
                            soLuongCu !== null
                            && soLuong > soLuongCu
                        ) {

                            tinMoi.classList.remove('d-none');

                        }

                        if (soLuong === 0) {

                            tinMoi.classList.add('d-none');

                        }

                        soLuongCu = soLuong;

                    } catch (error) {

                        console.error(
                            'Không thể tải thông báo:',
                            error
                        );

                    } finally {

                        dangTai = false;

                    }

                }


                // Tải thông báo ngay khi mở trang
                capNhatThongBao();


                // Cập nhật mỗi 10 giây
                setInterval(
                    capNhatThongBao,
                    10000
                );


                // Kiểm tra lại khi quay về tab
                document.addEventListener(
                    'visibilitychange',
                    capNhatThongBao
                );


                // Đóng thông báo nổi
                document.getElementById(
                    'dong-tin-thong-bao'
                ).addEventListener('click', function () {

                    tinMoi.classList.add('d-none');

                });

            })();

        </script>

    @endpush

@endif