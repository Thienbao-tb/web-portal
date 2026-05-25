<footer class="bg-white border-top mt-auto">
    <div class="container-fluid px-4">
        <div class="row py-4">
            <!-- Company Info -->
            <div class="col-lg-4 mb-3 mb-lg-0">
                <div class="d-flex align-items-center mb-3">
                    <div style="display: flex; justify-content: center" class="image-wrap">
                        <img style="width: 50%" src="{{ asset('images/kimdo.png') }}" alt="Logo Kim Đô">
                    </div>
                </div>
                <p class="text-muted mb-2 text-center">
                    Nền tảng phân phối dược phẩm chuyên nghiệp, kết nối nhà phân phối với các cơ sở y tế trên toàn quốc.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-circle"
                        style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-info rounded-circle"
                        style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-danger rounded-circle"
                        style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-6 mb-3 mb-lg-0">
                <h6 class="fw-bold mb-3 text-capitalize">Liên Kết Nhanh</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ url('/') }}" class="text-muted">Trang chủ</a></li>
                    <li><a href="{{ url('/products') }}" class="text-muted">Sản phẩm</a></li>
                    <li><a href="{{ url('/about') }}" class="text-muted">Về chúng tôi</a></li>
                    <li><a href="{{ url('/contact') }}" class="text-muted">Liên hệ</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-lg-2 col-6 mb-3 mb-lg-0">
                <h6 class="fw-bold mb-3 text-capitalize">Hỗ trợ</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="https://erp.kimdopharma.com/support/khach-hang" class="text-muted">Trung tâm trợ
                            giúp</a></li>
                    <li><a href="{{ url('/faq') }}" class="text-muted">Câu hỏi thường gặp</a></li>
                    <li><a href="{{ url('/terms') }}" class="text-muted">Điều khoản sử dụng</a></li>
                    <li><a href="https://erp.kimdopharma.com/chinh-sach/khach-hang" class="text-muted">Chính sách bảo
                            mật</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-4">
                <h6 class="fw-bold mb-3 text-capitalize">Liên hệ với chúng tôi</h6>
                <div class="d-flex align-items-start mb-2">
                    <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                    <div class="text-muted">Địa chỉ: 31/3-31/5 Phạm Phú Thứ, Phường Bảy Hiền, Thành phố Hồ Chí Minh,
                        Việt Nam</div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-phone text-primary me-2"></i>
                    <div class="text-muted">Hotline: <a href="tel:02838151929" class="text-decoration-none">028.3815
                            1929</a></div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-envelope text-primary me-2"></i>
                    <div class="text-muted">Email: <a href="mailto: dpkimdo@gmail.com" class="text-decoration-none">
                            dpkimdo@gmail.com</a></div>
                </div>
                <div class="d-flex align-items-start">
                    <i class="fas fa-clock text-primary me-2 mt-1"></i>
                    <div class="text-muted">
                        Thứ 2 - Thứ 6: 7h30 - 17h30<br>
                        Thứ 7: 7h30 - 11h30
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        {{-- Tôi muốn canh giữa nội dung --}}
        <div class="border-top py-3">
            <div class="row align-items-center">
                <div class="col-md-12 text-center mb-2 mb-md-0">
                    <small class="text-muted">
                        © 2026 <strong>CÔNG TY TNHH DƯỢC KIM ĐÔ</strong>. All rights reserved.

                    </small>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-links li {
        margin-bottom: 0.5rem;
    }

    .footer-links a {
        text-decoration: none;
        transition: all 0.3s ease;
    }

    /* .footer-links a:hover {
        color: #667eea !important;
        padding-left: 5px;
    } */

    footer a {
        transition: color 0.3s ease;
    }
</style>
