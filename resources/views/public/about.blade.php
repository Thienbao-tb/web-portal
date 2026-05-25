<!-- resources/views/public/about.blade.php -->
@extends('layouts.public')

@section('title', 'Về chúng tôi - Kim Đô')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8" data-aos="fade-right">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb text-white-50">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Trang chủ</a></li>
            <li class="breadcrumb-item active text-white">Về chúng tôi</li>
          </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-3">Về Kim Đô</h1>
        <p class="lead mb-0">Đối tác tin cậy trong phân phối dược phẩm</p>
      </div>
      <div class="col-lg-4 text-lg-end" data-aos="fade-left">
        <img src="{{ asset('images/logo.jpg') }}"  
             alt="About" 
             class="img-fluid rounded-circle shadow-lg">
      </div>
    </div>
  </div>
</section>

<!-- Company Overview -->
<section class="section-padding">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
        <img src="{{ asset('images/logo.jpg') }}" 
             alt="Company" 
             class="img-fluid rounded-4 shadow-lg">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="badge bg-primary-subtle text-primary mb-3">Về chúng tôi</span>
        <h2 class="display-5 fw-bold mb-4">
          Hệ thống phân phối <span class="text-gradient">dược phẩm hàng đầu</span>
        </h2>
        <p class="text-muted mb-4">
          Kim Đô là nền tảng phân phối dược phẩm B2B hàng đầu Việt Nam, 
          kết nối trực tiếp giữa nhà phân phối và các cơ sở y tế trên toàn quốc.
        </p>
        <p class="text-muted mb-4">
          Với hơn 10 năm kinh nghiệm trong ngành dược, chúng tôi cam kết mang đến 
          giải pháp phân phối chuyên nghiệp, nhanh chóng và đáng tin cậy cho 
          hơn 500+ đối tác trên toàn quốc.
        </p>
        <div class="row g-4 mt-3">
          <div class="col-6">
            <div class="d-flex align-items-start">
              <i class="fas fa-check-circle text-success fa-2x me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">100%</h5>
                <p class="text-muted mb-0">Sản phẩm chính hãng</p>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="d-flex align-items-start">
              <i class="fas fa-shipping-fast text-primary fa-2x me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">24-48h</h5>
                <p class="text-muted mb-0">Giao hàng toàn quốc</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="section-padding bg-light">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Sứ mệnh & Tầm nhìn</h2>
      <p class="lead text-muted">Định hướng phát triển của chúng tôi</p>
    </div>
    
    <div class="row g-4">
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card border-0 shadow-sm h-100 card-hover">
          <div class="card-body p-5">
            <div class="icon-wrapper bg-primary-light mb-4">
              <i class="fas fa-bullseye fa-3x text-primary"></i>
            </div>
            <h3 class="fw-bold mb-3">Sứ mệnh</h3>
            <p class="text-muted mb-0">
              Mang đến giải pháp phân phối dược phẩm toàn diện, chuyên nghiệp, 
              giúp các cơ sở y tế dễ dàng tiếp cận nguồn hàng chất lượng với 
              giá cả cạnh tranh nhất. Chúng tôi cam kết đồng hành cùng sự phát triển 
              của ngành y tế Việt Nam.
            </p>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card border-0 shadow-sm h-100 card-hover">
          <div class="card-body p-5">
            <div class="icon-wrapper bg-success-light mb-4">
              <i class="fas fa-eye fa-3x text-success"></i>
            </div>
            <h3 class="fw-bold mb-3">Tầm nhìn</h3>
            <p class="text-muted mb-0">
              Trở thành nền tảng phân phối dược phẩm số 1 Việt Nam, được tin tưởng 
              bởi hơn 10,000 đối tác trên toàn quốc. Xây dựng hệ sinh thái y tế 
              số toàn diện, góp phần nâng cao chất lượng chăm sóc sức khỏe cộng đồng.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Core Values -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Giá trị cốt lõi</h2>
      <p class="lead text-muted">Những giá trị chúng tôi luôn theo đuổi</p>
    </div>
    
    <div class="row g-4">
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-center">
          <div class="value-icon mx-auto mb-3">
            <i class="fas fa-shield-alt fa-3x text-primary"></i>
          </div>
          <h5 class="fw-bold mb-2">Uy tín</h5>
          <p class="text-muted small mb-0">
            Đảm bảo 100% sản phẩm chính hãng, có nguồn gốc rõ ràng
          </p>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-center">
          <div class="value-icon mx-auto mb-3">
            <i class="fas fa-heart fa-3x text-danger"></i>
          </div>
          <h5 class="fw-bold mb-2">Tận tâm</h5>
          <p class="text-muted small mb-0">
            Luôn đặt lợi ích khách hàng lên hàng đầu
          </p>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="text-center">
          <div class="value-icon mx-auto mb-3">
            <i class="fas fa-rocket fa-3x text-warning"></i>
          </div>
          <h5 class="fw-bold mb-2">Đổi mới</h5>
          <p class="text-muted small mb-0">
            Không ngừng cải tiến công nghệ và quy trình
          </p>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
        <div class="text-center">
          <div class="value-icon mx-auto mb-3">
            <i class="fas fa-users fa-3x text-success"></i>
          </div>
          <h5 class="fw-bold mb-2">Hợp tác</h5>
          <p class="text-muted small mb-0">
            Xây dựng mối quan hệ bền vững với đối tác
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Statistics -->
<section class="section-padding bg-gradient-primary text-white">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-item">
          <i class="fas fa-box-open fa-3x mb-3 opacity-75"></i>
          <h2 class="display-4 fw-bold mb-2">1,000+</h2>
          <p class="mb-0">Sản phẩm</p>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-item">
          <i class="fas fa-handshake fa-3x mb-3 opacity-75"></i>
          <h2 class="display-4 fw-bold mb-2">500+</h2>
          <p class="mb-0">Đối tác</p>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-item">
          <i class="fas fa-map-marker-alt fa-3x mb-3 opacity-75"></i>
          <h2 class="display-4 fw-bold mb-2">63</h2>
          <p class="mb-0">Tỉnh thành</p>
        </div>
      </div>
      
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="stat-item">
          <i class="fas fa-star fa-3x mb-3 opacity-75"></i>
          <h2 class="display-4 fw-bold mb-2">10+</h2>
          <p class="mb-0">Năm kinh nghiệm</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Đội ngũ của chúng tôi</h2>
      <p class="lead text-muted">Những con người tạo nên Kim Đô</p>
    </div>
    
    <div class="row g-4">
      @for($i = 1; $i <= 4; $i++)
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
        <div class="card border-0 shadow-sm card-hover text-center">
          <div class="card-body p-4">
            <div class="team-avatar mx-auto mb-3">
              <img src="{{ asset('images/logo.jpg') }}" 
                   alt="Team Member" 
                   class="img-fluid rounded-circle">
            </div>
            <h5 class="fw-bold mb-1">Nguyễn Văn {{ chr(64 + $i) }}</h5>
            <p class="text-primary small mb-3">
              @if($i == 1) Giám đốc điều hành
              @elseif($i == 2) Giám đốc Kinh doanh
              @elseif($i == 3) Giám đốc Công nghệ
              @else Giám đốc Vận hành
              @endif
            </p>
            <div class="social-links">
              <a href="#" class="btn btn-sm btn-outline-primary rounded-circle me-1">
                <i class="fab fa-linkedin-in"></i>
              </a>
              <a href="#" class="btn btn-sm btn-outline-primary rounded-circle">
                <i class="fas fa-envelope"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endfor
    </div>
  </div>
</section>

<!-- Certifications -->
<section class="section-padding bg-light">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Chứng nhận & Đối tác</h2>
      <p class="lead text-muted">Được tin tưởng bởi các tổ chức uy tín</p>
    </div>
    
    <div class="row g-4 align-items-center justify-content-center">
      @for($i = 1; $i <= 6; $i++)
      <div class="col-lg-2 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="{{ $i * 50 }}">
        <div class="cert-logo text-center p-3">
          <img src="{{ asset('images/logo.jpg') }}" 
               alt="Partner" 
               class="img-fluid">
        </div>
      </div>
      @endfor
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-padding">
  <div class="container">
    <div class="card border-0 shadow-lg overflow-hidden" data-aos="zoom-in">
      <div class="row g-0">
        <div class="col-lg-6">
          <img src="{{ asset('images/logo.jpg') }}" 
               alt="Join" 
               class="img-fluid h-100 object-fit-cover">
        </div>
        <div class="col-lg-6">
          <div class="p-5 d-flex flex-column justify-content-center h-100">
            <h2 class="fw-bold mb-3">Tham gia cùng chúng tôi</h2>
            <p class="text-muted mb-4">
              Liên hệ ngay hôm nay để trở thành đối tác của Kim Đô và 
              trải nghiệm dịch vụ phân phối dược phẩm chuyên nghiệp nhất.
            </p>
            <div class="d-flex gap-3">
              
              <a href="{{ url('/contact') }}" class="btn btn-outline-primary px-4">
                <i class="fas fa-phone me-2"></i>Liên hệ
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.breadcrumb-item + .breadcrumb-item::before {
  color: rgba(255, 255, 255, 0.5);
}

.breadcrumb-item a {
  text-decoration: none;
}

.icon-wrapper {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 20px;
}

.bg-primary-light {
  background: rgba(102, 126, 234, 0.1);
}

.bg-success-light {
  background: rgba(40, 167, 69, 0.1);
}

.value-icon {
  width: 100px;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: rgba(102, 126, 234, 0.1);
  transition: all 0.3s ease;
}

.value-icon:hover {
  transform: scale(1.1);
}

.stat-item {
  padding: 2rem;
  transition: transform 0.3s ease;
}

.stat-item:hover {
  transform: translateY(-10px);
}

.team-avatar {
  width: 150px;
  height: 150px;
  padding: 5px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
}

.team-avatar img {
  border: 3px solid white;
}

.social-links .btn {
  width: 35px;
  height: 35px;
  padding: 0;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.cert-logo {
  transition: all 0.3s ease;
  border-radius: 12px;
}

.cert-logo:hover {
  background: white;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>
@endsection