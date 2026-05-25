<!-- resources/views/public/home.blade.php -->
@extends('layouts.public')

@section('title', 'Trang chủ - Kim Đô')

@section('content')

    <div class="carousel-wrapper container-fluid px-0 px-lg-4"
        style="margin-top: 0; margin-bottom: 0; padding-top: 20px; padding-bottom: 20px;">
        <div class="owl-carousel owl-theme"
            style="box-shadow: rgba(0, 0, 0, 0.16) 0px 10px 36px 0px, rgba(0, 0, 0, 0.06) 0px 0px 0px 1px; margin-bottom: 0 !important; padding-bottom: 0 !important;">
            <div class="item">
                <div style="height: 550px;">
                    <img style="width: 100%; height: 100%; object-fit: cover;" src="{{ asset('images/slider/img1.png') }}"
                        class="card-img-top">
                </div>
            </div>
            <div class="item">
                <div style=" height: 550px;">
                    <img style="width: 100%; height: 100%; object-fit: cover;" src="{{ asset('images/slider/img2.jpg') }}"
                        class="card-img-top">
                </div>
            </div>
            <div class="item">
                <div style=" height: 550px;">
                    <img style="width: 100%; height: 100%; object-fit: cover;" src="{{ asset('images/slider/img3.jpg') }}"
                        class="card-img-top">
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section -->
    {{-- <section class="hero-section position-relative overflow-hidden">
        <div class="hero-background"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-3 fw-bold mb-4">
                        Hệ thống phân phối <span class="text-gradient">dược phẩm</span> hàng đầu
                    </h1>
                    <p class="lead text-muted mb-4">
                        Kết nối trực tiếp giữa nhà phân phối và các cơ sở y tế.
                        Đặt hàng nhanh chóng, giao hàng đúng hẹn, giá cả cạnh tranh.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">

                        <a href="{{ url('/products') }}" class="btn btn-outline-primary btn-lg px-5 py-3">
                            <i class="fas fa-search me-2"></i>Xem sản phẩm
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="row mt-5">
                        <div class="col-4">
                            <h3 class="fw-bold text-gradient mb-0">1000+</h3>
                            <small class="text-muted">Sản phẩm</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold text-gradient mb-0">500+</h3>
                            <small class="text-muted">Đối tác</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold text-gradient mb-0">24/7</h3>
                            <small class="text-muted">Hỗ trợ</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Hero" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>

        <!-- Floating elements -->
        <div class="floating-element element-1"></div>
        <div class="floating-element element-2"></div>
        <div class="floating-element element-3"></div>
    </section> --}}

    <!-- Features Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold mb-3">Tại sao chọn <span class="text-gradient">Kim Đô?</span></h2>
                <p class="lead text-muted">Giải pháp toàn diện cho hoạt động mua bán dược phẩm</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-shipping-fast fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Giao hàng nhanh</h5>
                        <p class="text-muted mb-0">Giao hàng trong 24-48h trên toàn quốc, đảm bảo đúng hẹn</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-shield-alt fa-3x text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-3">100% chính hãng</h5>
                        <p class="text-muted mb-0">Cam kết sản phẩm chính hãng, có đầy đủ giấy tờ nguồn gốc</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-tags fa-3x text-warning"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Giá cạnh tranh</h5>
                        <p class="text-muted mb-0">Giá tốt nhất thị trường với nhiều chương trình ưu đãi hấp dẫn</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="fas fa-headset fa-3x text-info"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Hỗ trợ 24/7</h5>
                        <p class="text-muted mb-0">Đội ngũ chăm sóc khách hàng chuyên nghiệp, sẵn sàng hỗ trợ</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold mb-3">Quy trình <span class="text-gradient">đặt hàng</span></h2>
                <p class="lead text-muted">Đơn giản, nhanh chóng chỉ với 4 bước</p>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="process-card text-center">
                        <div class="process-number">1</div>
                        <div class="process-icon mb-3">
                            <i class="fas fa-user-plus fa-3x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Liên hệ với chúng tôi</h5>
                        <p class="text-muted small mb-0">Tạo tài khoản và hoàn tất xác thực</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="process-card text-center">
                        <div class="process-number">2</div>
                        <div class="process-icon mb-3">
                            <i class="fas fa-search fa-3x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Tìm sản phẩm</h5>
                        <p class="text-muted small mb-0">Tìm kiếm và chọn sản phẩm cần mua</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="process-card text-center">
                        <div class="process-number">3</div>
                        <div class="process-icon mb-3">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Đặt hàng</h5>
                        <p class="text-muted small mb-0">Xác nhận đơn hàng và thanh toán</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="process-card text-center">
                        <div class="process-number">4</div>
                        <div class="process-icon mb-3">
                            <i class="fas fa-truck fa-3x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Nhận hàng</h5>
                        <p class="text-muted small mb-0">Giao hàng tận nơi trong 24-48h</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Types -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold mb-3">Chúng tôi phục vụ</h2>
                <p class="lead text-muted">Đáp ứng mọi loại hình kinh doanh dược phẩm</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <div class="customer-type-icon mb-3 bg-primary-light">
                                <i class="fas fa-store fa-3x text-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Nhà thuốc lẻ</h5>
                            <p class="text-muted mb-0">Phục vụ trực tiếp người tiêu dùng</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <div class="customer-type-icon mb-3 bg-success-light">
                                <i class="fas fa-building fa-3x text-success"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Nhà thuốc sỉ</h5>
                            <p class="text-muted mb-0">Phân phối cho các cửa hàng</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="300">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <div class="customer-type-icon mb-3 bg-warning-light">
                                <i class="fas fa-shopping-cart fa-3x text-warning"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Nhà thuốc lớn</h5>
                            <p class="text-muted mb-0">Chuỗi nhà thuốc, hệ thống lớn</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="flip-left" data-aos-delay="400">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <div class="card-body text-center p-4">
                            <div class="customer-type-icon mb-3 bg-danger-light">
                                <i class="fas fa-hospital fa-3x text-danger"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Bệnh viện</h5>
                            <p class="text-muted mb-0">Cơ sở y tế chuyên nghiệp</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    {{-- <section class="section-padding bg-gradient-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h2 class="display-5 fw-bold mb-3">Sẵn sàng bắt đầu?</h2>
                    <p class="lead mb-0">Liên hệ chúng tôi ngay hôm nay để trải nghiệm dịch vụ phân phối dược phẩm chuyên
                        nghiệp</p>
                </div>

            </div>
        </div>
    </section> --}}

    <style>
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.1;
            background-image: radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.3) 0%, transparent 50%);
        }

        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            animation: float 6s ease-in-out infinite;
        }

        .element-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }

        .element-2 {
            width: 200px;
            height: 200px;
            bottom: 20%;
            left: 5%;
            animation-delay: 2s;
        }

        .element-3 {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 30%;
            animation-delay: 4s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .process-card {
            position: relative;
            padding: 2rem;
            transition: all 0.3s ease;
        }

        .process-number {
            position: absolute;
            top: 0;
            right: 1rem;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .process-icon {
            color: #667eea;
            transition: all 0.3s ease;
        }

        .process-card:hover .process-icon {
            transform: scale(1.1);
        }

        .customer-type-icon {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            margin: 0 auto;
        }

        .bg-primary-light {
            background: rgba(102, 126, 234, 0.1);
        }

        .bg-success-light {
            background: rgba(40, 167, 69, 0.1);
        }

        .bg-warning-light {
            background: rgba(255, 193, 7, 0.1);
        }

        .bg-danger-light {
            background: rgba(220, 53, 69, 0.1);
        }

        @media (max-width: 768px) {
            .hero-section {
                min-height: auto !important;
            }

            .floating-element {
                display: none;
            }
        }
    </style>


@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 1,
                loop: true,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 4000, // thời gian giữa các slide
                autoplaySpeed: 1000, // tốc độ chuyển slide
                smartSpeed: 1000, // tốc độ animation
                // autoplayHoverPause: true, // hover chuột thì dừng
                animateOut: 'fadeOut', // hiệu ứng fade khi chuyển
                mouseDrag: true,
                touchDrag: true,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ]
            });
        });
    </script>
@endpush
