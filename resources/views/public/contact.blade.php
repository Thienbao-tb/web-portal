<!-- resources/views/public/contact.blade.php -->
@extends('layouts.public')

@section('title', 'Liên hệ - Kim Đô')

@section('content')
<!-- Page Header -->
<section class="page-header bg-gradient-primary text-white py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8" data-aos="fade-right">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb text-white-50">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Trang chủ</a></li>
            <li class="breadcrumb-item active text-white">Liên hệ</li>
          </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-3">Liên hệ với chúng tôi</h1>
        <p class="lead mb-0">Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7</p>
      </div>
      <div class="col-lg-4 text-lg-end" data-aos="fade-left">
        <img src="{{ asset('images/logo.jpg') }}" 
             alt="Contact" 
             class="img-fluid rounded-circle shadow-lg">
      </div>
    </div>
  </div>
</section>

<!-- Contact Info Cards -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
          <div class="contact-icon mx-auto mb-3">
            <i class="fas fa-phone-alt fa-3x text-primary"></i>
          </div>
          <h5 class="fw-bold mb-3">Hotline 24/7</h5>
          <p class="text-muted mb-3">Liên hệ ngay với chúng tôi</p>
          <a href="tel:1900xxxx" class="h4 text-primary text-decoration-none fw-bold">
            1900 xxxx
          </a>
          <p class="text-muted small mt-2 mb-0">Miễn phí cuộc gọi</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
          <div class="contact-icon mx-auto mb-3">
            <i class="fas fa-envelope fa-3x text-success"></i>
          </div>
          <h5 class="fw-bold mb-3">Email hỗ trợ</h5>
          <p class="text-muted mb-3">Gửi email cho chúng tôi</p>
          <a href="mailto:support@Kim Đô.vn" class="text-success text-decoration-none fw-semibold">
            support@Kim Đô.vn
          </a>
          <p class="text-muted small mt-2 mb-0">Phản hồi trong 24h</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card border-0 shadow-sm h-100 card-hover text-center p-4">
          <div class="contact-icon mx-auto mb-3">
            <i class="fas fa-map-marker-alt fa-3x text-danger"></i>
          </div>
          <h5 class="fw-bold mb-3">Văn phòng</h5>
          <p class="text-muted mb-3">Địa chỉ trụ sở chính</p>
          <p class="mb-0 fw-semibold">
            123 Đường Nguyễn Huệ<br>
            Quận 1, TP. Hồ Chí Minh
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Form & Map -->
<section class="section-padding bg-light">
  <div class="container">
    <div class="row g-4">
      <!-- Contact Form -->
      <div class="col-lg-6" data-aos="fade-right">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h3 class="fw-bold mb-4">
              <i class="fas fa-paper-plane me-2 text-primary"></i>
              Gửi tin nhắn cho chúng tôi
            </h3>
            
            <form id="contactForm">
              <!-- Name -->
              <div class="mb-3">
                <label class="form-label fw-semibold">
                  Họ và tên <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white">
                    <i class="fas fa-user text-muted"></i>
                  </span>
                  <input type="text" class="form-control" placeholder="Nguyễn Văn A" required>
                </div>
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label class="form-label fw-semibold">
                  Email <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white">
                    <i class="fas fa-envelope text-muted"></i>
                  </span>
                  <input type="email" class="form-control" placeholder="email@example.com" required>
                </div>
              </div>

              <!-- Phone -->
              <div class="mb-3">
                <label class="form-label fw-semibold">
                  Số điện thoại <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text bg-white">
                    <i class="fas fa-phone text-muted"></i>
                  </span>
                  <input type="tel" class="form-control" placeholder="0987654321" required>
                </div>
              </div>

              <!-- Subject -->
              <div class="mb-3">
                <label class="form-label fw-semibold">
                  Chủ đề <span class="text-danger">*</span>
                </label>
                <select class="form-select" required>
                  <option value="">-- Chọn chủ đề --</option>
                  <option>Tư vấn sản phẩm</option>
                  <option>Đăng ký đối tác</option>
                  <option>Hỗ trợ kỹ thuật</option>
                  <option>Khiếu nại</option>
                  <option>Khác</option>
                </select>
              </div>

              <!-- Message -->
              <div class="mb-3">
                <label class="form-label fw-semibold">
                  Nội dung <span class="text-danger">*</span>
                </label>
                <textarea class="form-control" rows="5" placeholder="Nhập nội dung tin nhắn..." required></textarea>
              </div>

              <!-- Submit Button -->
              <button type="submit" class="btn btn-gradient w-100 py-3">
                <i class="fas fa-paper-plane me-2"></i>Gửi tin nhắn
              </button>

              <p class="text-muted text-center small mt-3 mb-0">
                <i class="fas fa-lock me-1"></i>
                Thông tin của bạn được bảo mật tuyệt đối
              </p>
            </form>
          </div>
        </div>
      </div>

      <!-- Map & Office Info -->
      <div class="col-lg-6" data-aos="fade-left">
        <!-- Map -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body p-0">
            <div class="map-container">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.325262663829!2d106.69976631533391!3d10.786834992314644!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4b3330bcc9%3A0x1a5e885b2e0e6e0!2zTmd1eeG7hW4gSHXhu4csIFF14bqtbiAxLCBUaMOgbmggcGjhu5EgSOG7kyBDaMOtIE1pbmgsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1234567890123!5m2!1svi!2s" 
                width="100%" 
                height="300" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
              </iframe>
            </div>
          </div>
        </div>

        <!-- Office Hours -->
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-4">
              <i class="fas fa-clock me-2 text-primary"></i>
              Giờ làm việc
            </h5>
            
            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
              <span class="text-muted">Thứ 2 - Thứ 6:</span>
              <span class="fw-semibold">8:00 - 18:00</span>
            </div>
            
            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
              <span class="text-muted">Thứ 7:</span>
              <span class="fw-semibold">8:00 - 12:00</span>
            </div>
            
            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
              <span class="text-muted">Chủ nhật:</span>
              <span class="fw-semibold text-danger">Nghỉ</span>
            </div>
            
            <div class="alert alert-info mb-0">
              <i class="fas fa-info-circle me-2"></i>
              <small>Hotline 24/7 luôn sẵn sàng hỗ trợ khẩn cấp</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Branch Network -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Hệ thống chi nhánh</h2>
      <p class="lead text-muted">Chúng tôi có mặt trên toàn quốc</p>
    </div>
    
    <div class="row g-4">
      @php
        $branches = [
          ['name' => 'Chi nhánh TP.HCM', 'address' => '123 Nguyễn Huệ, Q.1', 'phone' => '028 3822 xxxx', 'color' => 'primary'],
          ['name' => 'Chi nhánh Hà Nội', 'address' => '456 Hoàn Kiếm, Q.HK', 'phone' => '024 3826 xxxx', 'color' => 'success'],
          ['name' => 'Chi nhánh Đà Nẵng', 'address' => '789 Hải Châu, Q.HC', 'phone' => '0236 3654 xxxx', 'color' => 'warning'],
          ['name' => 'Chi nhánh Cần Thơ', 'address' => '321 Ninh Kiều, Q.NK', 'phone' => '0292 3831 xxxx', 'color' => 'info']
        ];
      @endphp

      @foreach($branches as $index => $branch)
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
        <div class="card border-0 shadow-sm h-100 card-hover">
          <div class="card-body p-4">
            <div class="branch-icon bg-{{ $branch['color'] }}-light mb-3">
              <i class="fas fa-map-marker-alt text-{{ $branch['color'] }}"></i>
            </div>
            <h5 class="fw-bold mb-3">{{ $branch['name'] }}</h5>
            <p class="text-muted small mb-2">
              <i class="fas fa-location-dot me-2"></i>
              {{ $branch['address'] }}
            </p>
            <p class="text-muted small mb-0">
              <i class="fas fa-phone me-2"></i>
              <a href="tel:{{ str_replace(' ', '', $branch['phone']) }}" class="text-decoration-none">
                {{ $branch['phone'] }}
              </a>
            </p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-padding bg-light">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold mb-3">Câu hỏi thường gặp</h2>
      <p class="lead text-muted">Giải đáp nhanh các thắc mắc phổ biến</p>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion" id="faqAccordion" data-aos="fade-up">
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                <i class="fas fa-question-circle text-primary me-2"></i>
                Làm thế nào để đăng ký tài khoản?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Bạn có thể liên hệ với đội ngũ phụ trách của công ty chúng tôi qua hotline hoặc email, 
                sau đó cung cấp đầy đủ thông tin và chúng tôi sẽ cấp tài khoản cho bạn.
              </div>
            </div>
          </div>

          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                <i class="fas fa-question-circle text-primary me-2"></i>
                Thời gian giao hàng là bao lâu?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Thời gian giao hàng phụ thuộc vào khu vực: Nội thành TP.HCM 24h, 
                các tỉnh thành khác 24-48h, vùng xa 3-5 ngày làm việc.
              </div>
            </div>
          </div>

          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                <i class="fas fa-question-circle text-primary me-2"></i>
                Làm thế nào để xem giá sản phẩm?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Để xem giá sản phẩm, bạn cần đăng nhập vào tài khoản. 
                Giá sẽ được hiển thị dựa trên loại hình kinh doanh và khối lượng đặt hàng của bạn.
              </div>
            </div>
          </div>


        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-padding bg-gradient-primary text-white">
  <div class="container text-center" data-aos="zoom-in">
    <h2 class="display-5 fw-bold mb-3">Bạn đã sẵn sàng?</h2>
    <p class="lead mb-4">Liên hệ ngay hôm nay để trở thành đối tác của chúng tôi</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      
      <a href="tel:1900xxxx" class="btn btn-outline-light btn-lg px-5">
        <i class="fas fa-phone me-2"></i>Gọi ngay: 1900 xxxx
      </a>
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

.contact-icon {
  width: 100px;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: rgba(102, 126, 234, 0.1);
  transition: all 0.3s ease;
}

.card-hover:hover .contact-icon {
  transform: scale(1.1);
}

.map-container {
  position: relative;
  overflow: hidden;
  border-radius: 12px;
}

.branch-icon {
  width: 60px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 12px;
  font-size: 1.5rem;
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

.bg-info-light {
  background: rgba(13, 202, 240, 0.1);
}

.accordion-button:not(.collapsed) {
  background-color: #e7f1ff;
  color: #0d6efd;
}

.accordion-button:focus {
  box-shadow: none;
}
</style>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  // Show loading
  const btn = this.querySelector('button[type="submit"]');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';
  btn.disabled = true;
  
  // Simulate form submission
  setTimeout(() => {
    alert('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
    this.reset();
    btn.innerHTML = originalText;
    btn.disabled = false;
  }, 2000);
});
</script>
@endsection