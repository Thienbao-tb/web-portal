@extends('layouts.main')

@section('title', 'Hỗ trợ khách hàng')

@section('content')
    <div class="container-fluid p-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1 text-capitalize">Trung tâm hỗ trợ</h2>
                <p class="text-muted mb-0">
                    <i class="fas fa-headset me-1"></i>
                    Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7
                </p>
            </div>

        </div>

        <!-- Quick Support Cards -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 support-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-primary-subtle mb-3 mx-auto">
                            <i class="fas fa-phone-alt text-primary fa-2x"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Hotline 24/7</h6>
                        <a href="tel:0301171961" class="text-primary fw-bold text-decoration-none">
                            <h4 class="text-primary fw-bold mb-2">0301 171 961</h4>
                        </a>
                        <p class="text-muted small mb-0">Miễn phí cuộc gọi</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 support-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-success-subtle mb-3 mx-auto">
                            <i class="fas fa-envelope text-success fa-2x"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Email hỗ trợ</h6>
                        <a href="mailto:dpkimdo@gmail.com" class="text-success fw-semibold text-decoration-none">
                            dpkimdo@gmail.com
                        </a>
                        <p class="text-muted small mb-0 mt-2">Phản hồi trong 24h</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 support-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-info-subtle mb-3 mx-auto">
                            <i class="fas fa-fax text-info fa-2x"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Fax</h6>
                        <h4 class="text-info fw-bold mb-2">028 3971 6224</h4>
                        <p class="text-muted small mb-0">Gửi tài liệu hỗ trợ</p>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 support-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-warning-subtle mb-3 mx-auto">
                            <i class="fas fa-book text-warning fa-2x"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Tài liệu hướng dẫn</h6>
                        <a href="#faq" class="btn btn-warning btn-sm">
                            <i class="fas fa-question-circle me-1"></i> Xem FAQ
                        </a>
                        <p class="text-muted small mb-0 mt-2 text-capitalize">Câu hỏi thường gặp</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Support Tickets Section -->
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-8 d-flex">

                <!-- FAQ Section -->
                <div class="card border-0 shadow-sm w-100" id="faq">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-question-circle me-2"></i>Câu hỏi thường gặp
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="faqAccordion">
                            <!-- FAQ 1 -->
                            <div class="accordion-item border-0 mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-light" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq1">
                                        <i class="fas fa-shopping-cart text-primary me-2"></i>
                                        Làm thế nào để đặt hàng?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Để đặt hàng, bạn thực hiện các bước sau:</p>
                                        <ol>
                                            <li>Đăng nhập vào tài khoản của bạn</li>
                                            <li>Tìm kiếm sản phẩm cần mua</li>
                                            <li>Thêm sản phẩm vào giỏ hàng</li>
                                            <li>Kiểm tra giỏ hàng và xác nhận đơn hàng</li>
                                            <li>Chọn phương thức thanh toán và hoàn tất</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 2 -->
                            <div class="accordion-item border-0 mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-light" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq2">
                                        <i class="fas fa-credit-card text-success me-2"></i>
                                        Các phương thức thanh toán được hỗ trợ?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Chúng tôi hỗ trợ các phương thức thanh toán sau:</p>
                                        <ul>
                                            <li><strong>Chuyển khoản ngân hàng:</strong> Chuyển khoản qua các ngân hàng liên
                                                kết</li>
                                            <li><strong>Tiền mặt:</strong> Thanh toán khi giao hàng (COD)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 3 -->
                            <div class="accordion-item border-0 mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-light" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq3">
                                        <i class="fas fa-truck text-info me-2"></i>
                                        Thời gian giao hàng là bao lâu?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Thời gian giao hàng phụ thuộc vào khu vực:</p>
                                        <ul>
                                            <li><strong>Nội thành TP.HCM:</strong> 1-2 ngày làm việc</li>
                                            <li><strong>Các tỉnh thành khác:</strong> 2-5 ngày làm việc</li>
                                            <li><strong>Vùng sâu vùng xa:</strong> 5-7 ngày làm việc</li>
                                        </ul>
                                        <p class="mb-0">Đối với đơn hàng khẩn cấp, vui lòng liên hệ hotline để được hỗ
                                            trợ giao hàng nhanh.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 4 -->
                            <div class="accordion-item border-0 mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-light" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq4">
                                        <i class="fas fa-exchange-alt text-warning me-2"></i>
                                        Chính sách đổi trả hàng như thế nào?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p><strong>Điều kiện đổi trả:</strong></p>
                                        <ul>
                                            <li>Sản phẩm còn nguyên seal, chưa qua sử dụng</li>
                                            <li>Trong vòng 7 ngày kể từ ngày nhận hàng</li>
                                            <li>Có hóa đơn mua hàng đầy đủ</li>
                                            <li>Sản phẩm bị lỗi do nhà sản xuất</li>
                                        </ul>
                                        <p class="mb-0"><strong>Lưu ý:</strong> Một số sản phẩm đặc biệt không áp dụng
                                            đổi trả. Vui lòng liên hệ bộ phận CSKH để biết thêm chi tiết.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 5 -->
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-light" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq5">
                                        <i class="fas fa-shield-alt text-danger me-2"></i>
                                        Làm thế nào để đảm bảo sản phẩm chính hãng?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Chúng tôi cam kết 100% sản phẩm chính hãng thông qua:</p>
                                        <ul>
                                            <li>Nhập khẩu trực tiếp từ các nhà sản xuất uy tín</li>
                                            <li>Có đầy đủ giấy tờ chứng nhận nguồn gốc xuất xứ</li>
                                            <li>Hệ thống kiểm tra chất lượng nghiêm ngặt</li>
                                            <li>Mã vạch và tem chống hàng giả trên mỗi sản phẩm</li>
                                        </ul>
                                        <p class="mb-0">Nếu phát hiện hàng giả, chúng tôi sẽ bồi thường 200% giá trị đơn
                                            hàng.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Sidebar -->
            <div class="col-lg-4 d-flex flex-column">
                <!-- Support Hours -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-bold text-capitalize">
                            <i class="fas fa-clock me-2"></i>Giờ làm việc
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Thứ 2 - Thứ 6:</span>
                            <span class="fw-semibold">8:00 - 18:00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Thứ 7:</span>
                            <span class="fw-semibold">8:00 - 12:00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Chủ nhật:</span>
                            <span class="fw-semibold">Nghỉ</span>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <small>Hotline 24/7 luôn sẵn sàng hỗ trợ khẩn cấp</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="card border-0 shadow-sm flex-grow-1">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="mb-0 fw-bold text-capitalize">
                            <i class="fas fa-link me-2"></i>Liên kết hữu ích
                        </h6>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-file-alt text-primary me-2"></i>Hướng dẫn sử dụng
                        </a>
                        <a href="#" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-shield-alt text-success me-2"></i>Chính sách bảo mật
                        </a>
                        <a href="#" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-gavel text-warning me-2"></i>Điều khoản sử dụng
                        </a>
                        <a href="#" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-exchange-alt text-info me-2"></i>Chính sách đổi trả
                        </a>
                        <a href="#" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-video text-danger me-2"></i>Video hướng dẫn
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Ticket Modal -->
    <div class="modal fade" id="createTicketModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-ticket-alt me-2"></i>Tạo yêu cầu hỗ trợ mới
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createTicketForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Loại yêu cầu <span class="text-danger">*</span></label>
                                <select class="form-select" id="ticketCategory" required>
                                    <option value="">-- Chọn loại --</option>
                                    <option value="order">Vấn đề về đơn hàng</option>
                                    <option value="payment">Vấn đề thanh toán</option>
                                    <option value="product">Thông tin sản phẩm</option>
                                    <option value="account">Tài khoản</option>
                                    <option value="technical">Lỗi kỹ thuật</option>
                                    <option value="policy">Chính sách</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mức độ ưu tiên <span class="text-danger">*</span></label>
                                <select class="form-select" id="ticketPriority" required>
                                    <option value="low">Thấp</option>
                                    <option value="medium" selected>Trung bình</option>
                                    <option value="high">Cao</option>
                                    <option value="urgent">Khẩn cấp</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="ticketSubject"
                                    placeholder="Nhập tiêu đề ngắn gọn..." required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Mô tả chi tiết <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="ticketDescription" rows="5" placeholder="Mô tả chi tiết vấn đề của bạn..."
                                    required></textarea>
                                <small class="text-muted">Vui lòng mô tả chi tiết để chúng tôi hỗ trợ bạn tốt hơn</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Đính kèm file (nếu có)</label>
                                <input type="file" class="form-control" id="ticketAttachment" multiple
                                    accept="image/*,.pdf,.doc,.docx">
                                <small class="text-muted">Hỗ trợ: JPG, PNG, PDF, DOC. Tối đa 5MB/file</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email liên hệ</label>
                                <input type="email" class="form-control" id="ticketEmail"
                                    placeholder="email@example.com">
                                <small class="text-muted">Để nhận thông báo cập nhật qua email</small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn btn-primary" onclick="submitTicket()">
                        <i class="fas fa-paper-plane me-1"></i>Gửi yêu cầu
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Ticket Detail Modal -->
    <div class="modal fade" id="ticketDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <div>
                        <h5 class="modal-title fw-bold mb-1" id="ticketDetailTitle">Vấn đề với đơn hàng
                            #KDCT-20251108-0001</h5>
                        <p class="text-muted small mb-0">
                            <span class="me-3">
                                <i class="fas fa-ticket-alt me-1"></i>#TK-00125
                            </span>
                            <span class="me-3">
                                <i class="fas fa-clock me-1"></i>08/11/2025 10:30
                            </span>
                            <span class="badge bg-warning" id="ticketDetailStatus">Đang xử lý</span>
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Ticket Info -->
                    <div class="alert alert-light border">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Loại yêu cầu</small>
                                <span class="badge bg-warning-subtle text-warning">
                                    <i class="fas fa-tag me-1"></i>Đơn hàng
                                </span>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Mức độ ưu tiên</small>
                                <span class="badge bg-warning">Trung bình</span>
                            </div>
                        </div>
                    </div>

                    <!-- Conversation Thread -->
                    <div class="ticket-conversation" style="max-height: 400px; overflow-y: auto;">
                        <!-- Original Message -->
                        <div class="message-item mb-3">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <div
                                        class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                        NT
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between mb-2">
                                        <h6 class="mb-0 fw-semibold">Bạn</h6>
                                        <small class="text-muted">08/11/2025 10:30</small>
                                    </div>
                                    <div class="card bg-light border-0">
                                        <div class="card-body p-3">
                                            <p class="mb-0">
                                                Tôi đã đặt đơn hàng từ 3 ngày trước nhưng chưa nhận được hàng.
                                                Vui lòng kiểm tra giúp tôi. Mã đơn hàng: #KDCT-20251108-0001
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Support Reply -->
                        <div class="message-item mb-3">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <div
                                        class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div>
                                            <h6 class="mb-0 fw-semibold">Nguyễn Văn A</h6>
                                            <small class="text-muted">Nhân viên hỗ trợ</small>
                                        </div>
                                        <small class="text-muted">08/11/2025 11:15</small>
                                    </div>
                                    <div class="card bg-success bg-opacity-10 border-success border-opacity-25">
                                        <div class="card-body p-3">
                                            <p class="mb-0">
                                                Xin chào! Cảm ơn bạn đã liên hệ.
                                                Chúng tôi đã kiểm tra và thấy đơn hàng của bạn đang trong quá trình vận
                                                chuyển.
                                                Dự kiến giao hàng trong ngày hôm nay.
                                                Chúng tôi sẽ cập nhật thêm thông tin cho bạn.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Reply -->
                        <div class="message-item mb-3">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <div
                                        class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-center">
                                        NT
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between mb-2">
                                        <h6 class="mb-0 fw-semibold">Bạn</h6>
                                        <small class="text-muted">08/11/2025 14:20</small>
                                    </div>
                                    <div class="card bg-light border-0">
                                        <div class="card-body p-3">
                                            <p class="mb-0">
                                                Cảm ơn bạn đã phản hồi. Tôi sẽ đợi thêm.
                                                Vui lòng thông báo cho tôi khi hàng được giao nhé.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reply Form -->
                    <div class="border-top pt-3 mt-3">
                        <h6 class="fw-semibold mb-3">Phản hồi</h6>
                        <div class="mb-3">
                            <textarea class="form-control" id="replyMessage" rows="3" placeholder="Nhập nội dung phản hồi..."></textarea>
                        </div>
                        <div class="mb-3">
                            <input type="file" class="form-control" id="replyAttachment" multiple>
                            <small class="text-muted">Đính kèm file (nếu cần)</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" onclick="sendReply()">
                                <i class="fas fa-paper-plane me-1"></i>Gửi phản hồi
                            </button>
                            <button class="btn btn-success" onclick="markAsResolved()">
                                <i class="fas fa-check me-1"></i>Đánh dấu đã giải quyết
                            </button>
                            <button class="btn btn-secondary" onclick="closeTicketFromDetail()">
                                <i class="fas fa-times me-1"></i>Đóng ticket
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <style>
        .support-card {
            transition: all 0.3s ease;
        }

        .support-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ticket-item {
            transition: background-color 0.2s ease;
        }

        .ticket-item:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .ticket-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .avatar-sm {
            width: 35px;
            height: 35px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .message-item {
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Live Chat Widget */
        .live-chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .chat-toggle-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .chat-toggle-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
        }

        .chat-notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .chat-box {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 350px;
            height: 500px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .chat-message {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            animation: slideIn 0.3s ease;
        }

        .bot-message {
            justify-content: flex-start;
        }

        .user-message {
            justify-content: flex-end;
        }

        .message-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }

        .user-message .message-avatar {
            background: #0d6efd;
        }

        .message-bubble {
            background: white;
            padding: 10px 15px;
            border-radius: 15px;
            max-width: 70%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .user-message .message-bubble {
            background: #0d6efd;
            color: white;
        }

        .chat-input {
            padding: 15px;
            background: white;
            border-top: 1px solid #dee2e6;
            display: flex;
            gap: 10px;
        }

        .chat-input input {
            flex: 1;
            border-radius: 20px;
            border: 1px solid #dee2e6;
            padding: 8px 15px;
        }

        .chat-input button {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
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
        // Mock ticket data
        let tickets = [{
                id: 1,
                subject: 'Vấn đề với đơn hàng #KDCT-20251108-0001',
                category: 'order',
                priority: 'medium',
                status: 'open',
                created_at: '08/11/2025 10:30'
            },
            {
                id: 2,
                subject: 'Hỏi về chính sách đổi trả hàng',
                category: 'policy',
                priority: 'low',
                status: 'resolved',
                created_at: '07/11/2025 14:20'
            },
            {
                id: 3,
                subject: 'Lỗi thanh toán khi đặt hàng',
                category: 'technical',
                priority: 'high',
                status: 'open',
                created_at: '06/11/2025 09:15'
            },
            {
                id: 4,
                subject: 'Yêu cầu cập nhật thông tin tài khoản',
                category: 'account',
                priority: 'low',
                status: 'closed',
                created_at: '05/11/2025 16:45'
            }
        ];

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
        });

        function setupEventListeners() {
            // Quick message form
            document.getElementById('quickMessageForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                submitQuickMessage();
            });

            // Chat input enter key
            document.getElementById('chatInput')?.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendChatMessage();
                }
            });
        }

        // Filter tickets
        function filterTickets(status) {
            // Implementation for filtering tickets
            showToast(`Đang lọc ticket theo: ${status}`, 'info');
        }

        // Submit new ticket
        async function submitTicket() {
            const category = document.getElementById('ticketCategory').value;
            const priority = document.getElementById('ticketPriority').value;
            const subject = document.getElementById('ticketSubject').value;
            const description = document.getElementById('ticketDescription').value;

            if (!category || !subject || !description) {
                showToast('Vui lòng điền đầy đủ thông tin!', 'error');
                return;
            }

            try {
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('createTicketModal'));
                modal.hide();

                // Reset form
                document.getElementById('createTicketForm').reset();

                showToast('Tạo yêu cầu hỗ trợ thành công! Chúng tôi sẽ phản hồi sớm nhất.', 'success');

                // Reload tickets (in real app)
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } catch (error) {
                showToast('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
            }
        }

        // View ticket detail
        function viewTicketDetail(ticketId) {
            const modal = new bootstrap.Modal(document.getElementById('ticketDetailModal'));
            modal.show();
        }

        // Reply to ticket
        function replyTicket(ticketId) {
            viewTicketDetail(ticketId);
            setTimeout(() => {
                document.getElementById('replyMessage')?.focus();
            }, 500);
        }

        // Send reply
        async function sendReply() {
            const message = document.getElementById('replyMessage').value;

            if (!message) {
                showToast('Vui lòng nhập nội dung phản hồi!', 'error');
                return;
            }

            try {
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));

                // Add message to conversation
                const messagesContainer = document.querySelector('.ticket-conversation');
                const newMessage = `
            <div class="message-item mb-3">
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                            NT
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="mb-0 fw-semibold">Bạn</h6>
                            <small class="text-muted">Vừa xong</small>
                        </div>
                        <div class="card bg-light border-0">
                            <div class="card-body p-3">
                                <p class="mb-0">${message}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
                messagesContainer.insertAdjacentHTML('beforeend', newMessage);

                // Clear form
                document.getElementById('replyMessage').value = '';

                // Scroll to bottom
                messagesContainer.scrollTop = messagesContainer.scrollHeight;

                showToast('Gửi phản hồi thành công!', 'success');
            } catch (error) {
                showToast('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
            }
        }

        // Mark as resolved
        async function markAsResolved() {
            if (!confirm('Xác nhận đánh dấu ticket này đã được giải quyết?')) {
                return;
            }

            try {
                await new Promise(resolve => setTimeout(resolve, 1000));

                document.getElementById('ticketDetailStatus').className = 'badge bg-success';
                document.getElementById('ticketDetailStatus').textContent = 'Đã giải quyết';

                showToast('Đã đánh dấu ticket đã giải quyết!', 'success');
            } catch (error) {
                showToast('Có lỗi xảy ra!', 'error');
            }
        }

        // Close ticket
        async function closeTicket(ticketId) {
            if (!confirm('Bạn có chắc chắn muốn đóng ticket này?')) {
                return;
            }

            try {
                await new Promise(resolve => setTimeout(resolve, 1000));
                showToast('Đóng ticket thành công!', 'success');
                setTimeout(() => location.reload(), 1500);
            } catch (error) {
                showToast('Có lỗi xảy ra!', 'error');
            }
        }

        function closeTicketFromDetail() {
            closeTicket(1);
        }

        // Submit quick message
        async function submitQuickMessage() {
            try {
                await new Promise(resolve => setTimeout(resolve, 1000));
                document.getElementById('quickMessageForm').reset();
                showToast('Gửi tin nhắn thành công! Chúng tôi sẽ phản hồi sớm.', 'success');
            } catch (error) {
                showToast('Có lỗi xảy ra!', 'error');
            }
        }

        // Live chat functions
        function toggleChat() {
            const chatBox = document.querySelector('.chat-box');
            chatBox.classList.toggle('d-none');
        }

        function openLiveChat() {
            toggleChat();
        }

        async function sendChatMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();

            if (!message) return;

            const messagesContainer = document.getElementById('chatMessages');

            // Add user message
            const userMessage = `
        <div class="chat-message user-message">
            <div class="message-bubble">${message}</div>
            <div class="message-avatar">U</div>
        </div>
    `;
            messagesContainer.insertAdjacentHTML('beforeend', userMessage);

            // Clear input
            input.value = '';

            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            // Show typing indicator
            const typingIndicator = `
        <div class="chat-message bot-message typing-indicator">
            <div class="message-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="message-bubble">
                <div class="typing-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    `;
            messagesContainer.insertAdjacentHTML('beforeend', typingIndicator);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            try {
                // Call n8n webhook API
                const response = await fetch('https://demo.vnlawai.com/webhook/luongtuvan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        message: message,
                        user_id: '{{ auth()->id() ?? 'guest' }}', // Laravel auth user ID
                        session_id: getSessionId(),
                        timestamp: new Date().toISOString()
                    })
                });

                // Remove typing indicator
                document.querySelector('.typing-indicator')?.remove();

                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }

                const data = await response.json();

                // Parse message if it's JSON stringified
                let responseMessage = data.message || data.reply ||
                    'Cảm ơn bạn đã liên hệ! Chúng tôi đang xử lý yêu cầu của bạn.';

                // If message contains JSON.stringify output, try to parse it
                if (typeof responseMessage === 'string' && responseMessage.includes('JSON.stringify')) {
                    // Extract the actual message if it's wrapped in JSON.stringify
                    try {
                        const match = responseMessage.match(/JSON\.stringify\(\$\('OpenAI'\)\.item\.json\.output\)/);
                        if (match) {
                            responseMessage = 'Đã nhận được phản hồi từ AI. Vui lòng kiểm tra lại cấu hình n8n.';
                        }
                    } catch (e) {
                        console.error('Error parsing message:', e);
                    }
                }

                // Format message with line breaks
                const formattedMessage = responseMessage.replace(/\n/g, '<br>');

                // Add bot response from n8n
                const botMessage = `
            <div class="chat-message bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-bubble">
                    ${formattedMessage}
                </div>
            </div>
        `;
                messagesContainer.insertAdjacentHTML('beforeend', botMessage);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;

                // Handle additional actions if needed
                if (data.action) {
                    handleChatAction(data.action, data.actionData);
                }

                // Log response for debugging
                console.log('n8n Response:', data);

            } catch (error) {
                // Remove typing indicator
                document.querySelector('.typing-indicator')?.remove();

                console.error('Chat API Error:', error);

                // Show error message
                const errorMessage = `
            <div class="chat-message bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-bubble bg-danger bg-opacity-10 border border-danger">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    Xin lỗi, có lỗi xảy ra. Vui lòng thử lại sau hoặc liên hệ hotline: 1900 xxxx
                </div>
            </div>
        `;
                messagesContainer.insertAdjacentHTML('beforeend', errorMessage);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        }

        // Get or create session ID for chat
        function getSessionId() {
            let sessionId = sessionStorage.getItem('chat_session_id');
            if (!sessionId) {
                sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                sessionStorage.setItem('chat_session_id', sessionId);
            }
            return sessionId;
        }

        // Handle special actions from n8n response
        function handleChatAction(action, data) {
            switch (action) {
                case 'create_ticket':
                    // Auto-fill ticket form with data
                    if (data.subject) {
                        document.getElementById('ticketSubject').value = data.subject;
                    }
                    if (data.description) {
                        document.getElementById('ticketDescription').value = data.description;
                    }
                    if (data.category) {
                        document.getElementById('ticketCategory').value = data.category;
                    }
                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('createTicketModal'));
                    modal.show();
                    break;

                case 'show_order':
                    // Redirect to order detail
                    if (data.order_id) {
                        window.location.href = `/orders/${data.order_id}`;
                    }
                    break;

                case 'show_product':
                    // Redirect to product detail
                    if (data.product_id) {
                        window.location.href = `/products/${data.product_id}`;
                    }
                    break;

                default:
                    console.log('Unknown action:', action);
            }
        }
        // Toast notification
        function showToast(message, type = 'info') {
            const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

            let container = document.getElementById('toastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toastContainer';
                container.className = 'toast-container position-fixed top-0 end-0 p-3';
                container.style.zIndex = '9999';
                document.body.appendChild(container);
            }

            const div = document.createElement('div');
            div.innerHTML = toastHtml;
            const toastElement = div.firstElementChild;
            container.appendChild(toastElement);

            const toast = new bootstrap.Toast(toastElement, {
                autohide: true,
                delay: 3000
            });
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }
    </script>

@endsection
