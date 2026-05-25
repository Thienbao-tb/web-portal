<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom navbar-main-fixed">
    <div class="container-fluid px-4">

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Sidebar Toggle -->
            <div class="d-none d-lg-block">
                <button class="btn btn-link text-decoration-none sidebar-toggle-btn" id="sidebarToggle" type="button">
                    <i class="fas fa-chevron-left" id="toggleIcon"></i>
                </button>
            </div>

            <!-- Right Menu -->
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <!-- Notifications -->
                <li class="nav-item dropdown me-2">
                    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown"
                        id="notificationDropdown">
                        <i class="fas fa-bell fs-5 text-muted"></i>
                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none"
                            style="font-size: 0.6rem;" id="notificationBadge">
                            0
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0"
                        style="width: 380px; max-width: 90vw;" id="notificationDropdownMenu">
                        <!-- Header - Fixed -->
                        <li class="px-3 py-2 border-bottom bg-white" style="position: sticky; top: 0; z-index: 1050;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold">Thông báo</h6>
                                <div class="dropdown notification-settings-dropdown" onclick="event.stopPropagation();">
                                    <button class="btn btn-link text-muted p-0" type="button"
                                        id="notificationSettingsBtn" data-bs-toggle="dropdown" aria-expanded="false"
                                        onclick="event.stopPropagation();">
                                        <i class="fas fa-cog fs-5"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                        aria-labelledby="notificationSettingsBtn" onclick="event.stopPropagation();"
                                        style="z-index: 1060;">
                                        <li><a class="dropdown-item" href="#" id="markAllReadBtn">
                                                <i class="fas fa-check-double me-2 text-success"></i>Đánh dấu tất cả đã
                                                đọc
                                            </a></li>
                                        <li><a class="dropdown-item" href="#" id="deleteAllReadBtn">
                                                <i class="fas fa-trash me-2 text-danger"></i>Xóa tất cả đã đọc
                                            </a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#" id="enableNotificationBtn">
                                                <i class="fas fa-bell me-2 text-primary"></i>Bật thông báo đẩy
                                            </a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>

                        <!-- Scrollable Content Container -->
                        <div class="notification-scroll-container">
                            <!-- Loading -->
                            <li class="text-center py-4" id="notificationLoading">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="small text-muted mt-2">Đang tải...</div>
                            </li>

                            <!-- Empty State -->
                            <li class="text-center py-4 d-none" id="notificationEmpty">
                                <i class="fas fa-bell-slash text-muted mb-2" style="font-size: 2rem;"></i>
                                <div class="small text-muted">Không có thông báo mới</div>
                            </li>

                            <!-- Notifications List -->
                            <div id="notificationList"></div>
                        </div>

                    </ul>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center" href="#" role="button"
                        data-bs-toggle="dropdown">
                        <div class="d-flex align-items-center">
                            @php
                                $user = Auth::user();
                                $name = '';
                                $email = '';
                                $pharmacyName = '';
                                $userType = '';

                                if ($user->isCustomer() && $user->customerProfile) {
                                    $name = $user->customerProfile->name ?? 'Khách hàng';
                                    $email = $user->customerProfile->email ?? '';
                                    $pharmacyName =
                                        $user->customerProfile->pharmacy_name ??
                                        ($user->customerProfile->name ?? 'Nhà thuốc');
                                    $userType = 'Khách hàng';
                                } elseif ($user->isAdmin() && $user->adminProfile) {
                                    $name = $user->adminProfile->name ?? 'Quản trị viên';
                                    $email = $user->adminProfile->email ?? '';
                                    $pharmacyName = 'Kim Đô';
                                    $userType = 'Quản trị viên';
                                } else {
                                    $name = $user->username ?? 'User';
                                    $email = '';
                                    $pharmacyName = 'Kim Đô';
                                    $userType = 'Người dùng';
                                }

                                $initials = mb_strtoupper(mb_substr($name, 0, 2));
                            @endphp

                            <div style="background-color:var(--primary-color) !important;"
                                class="avatar-circle bg-primary text-white me-2">
                                <span class="fw-bold">{{ $initials }}</span>
                            </div>
                            <div class="d-none d-lg-block text-start me-2">
                                <div class="fw-semibold small">{{ Str::limit($pharmacyName, 25) }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $userType }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-muted small"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold">{{ $name }}</div>
                            @if ($email)
                                <small class="text-muted">{{ $email }}</small>
                            @else
                                <small class="text-muted">{{ $user->username }}</small>
                            @endif
                        </li>

                        @if ($user->isCustomer())
                            <li><a class="dropdown-item py-2" href="{{ route('customer.profile.index') }}">
                                    <i class="fas fa-user-circle me-2 text-primary"></i> Hồ sơ của tôi
                                </a></li>
                            <li>
                                <a class="dropdown-item py-2" href="#" data-bs-toggle="modal"
                                    data-bs-target="#changePasswordModal">
                                    <i class="fas fa-key me-2 text-info"></i> Đổi mật khẩu
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('customer.support.index') }}">
                                    <i class="fas fa-question-circle me-2 text-info"></i> Trợ giúp
                                </a>
                            </li>
                        @elseif($user->isAdmin())
                            <li><a class="dropdown-item py-2" href="{{ url('/admin/profile') }}">
                                    <i class="fas fa-user-circle me-2 text-primary"></i> Hồ sơ của tôi
                                </a></li>
                            <li><a class="dropdown-item py-2" href="{{ url('/admin/settings') }}">
                                    <i class="fas fa-cog me-2 text-secondary"></i> Cài đặt
                                </a></li>
                        @endif

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Navbar fixed styling */
    .navbar-main-fixed {
        transition: all 0.3s ease;
    }

    /* Add shadow when scrolled */
    .navbar-main-fixed.scrolled {
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
    }

    .sidebar-toggle-btn {
        color: #6c757d;
        padding: 8px 12px;
        transition: all 0.3s ease;
        font-size: 18px;
    }

    .sidebar-toggle-btn:hover {
        color: #667eea;
        transform: scale(1.1);
    }

    .sidebar-toggle-btn i {
        transition: transform 0.3s ease;
    }

    /* Notification Dropdown Styles */
    .notification-scroll-container {
        max-height: 400px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Custom Scrollbar for Notification Container */
    .notification-scroll-container::-webkit-scrollbar {
        width: 6px;
    }

    .notification-scroll-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .notification-scroll-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }

    .notification-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Notification Item Styles */
    .notification-item-wrapper {
        position: relative;
    }

    .notification-item-wrapper.bg-light {
        background-color: #f0f7ff !important;
        border-left: 3px solid var(--primary-color, #2563EB);
    }

    .notification-item-content {
        white-space: normal;
        padding: 0.75rem 1rem;
        display: block;
        width: 100%;
    }

    .notification-item-content:hover {
        background-color: #f8f9fa;
    }

    /* Notification Item Menu (3 dots) */
    .notification-item-menu button {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: background-color 0.2s;
    }

    .notification-item-menu button:hover {
        background-color: #e9ecef !important;
    }

    .notification-dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        min-width: 180px;
        z-index: 1000;
        overflow: hidden;
    }

    .notification-dropdown-menu a {
        display: block;
        padding: 8px 12px;
        color: #212529;
        text-decoration: none;
        font-size: 0.875rem;
        transition: background-color 0.2s;
    }

    .notification-dropdown-menu a:hover {
        background-color: #f8f9fa;
    }

    .notification-dropdown-menu a i {
        width: 16px;
        font-size: 0.85rem;
    }

    /* Settings dropdown in notification header */
    .notification-settings-dropdown .dropdown-menu {
        z-index: 1100 !important;
    }

    /* Badge dot for unread notifications */
    .unread-indicator {
        position: absolute;
        transform: translateY(-50%);
        width: 8px;
        top: 22px;
        right: 38px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--bs-primary, #0d6efd);
        z-index: 1;
    }

    .badge-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--bs-primary, #0d6efd);
    }

    .badge-dot-indicator {
        position: absolute;
        top: 0;
        right: 0;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--bs-primary, #0d6efd);
        border: 2px solid white;
    }

    #notificationList .dropdown-item {
        white-space: normal;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #e9ecef;
    }

    #notificationList .dropdown-item:last-child {
        border-bottom: none;
    }

    #notificationList .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    #notificationList .dropdown-item.bg-light {
        background-color: #f0f7ff !important;
        border-left: 3px solid var(--primary-color, #2563EB);
    }

    .dropdown-menu {
        animation: slideDown 0.2s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Fix modal z-index to appear above everything */
    .modal-backdrop {
        z-index: 1050 !important;
    }

    .modal {
        z-index: 1055 !important;
    }

    #notificationModal {
        z-index: 1055 !important;
    }

    #changePasswordModal {
        z-index: 1060 !important;
    }

    #changePasswordModal .modal-backdrop {
        z-index: 1059 !important;
    }
</style>

<script>
    // Add scrolled class to navbar on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar-main-fixed');
        const mainContent = document.querySelector('.main-content');

        if (navbar && mainContent) {
            mainContent.addEventListener('scroll', function() {
                if (mainContent.scrollTop > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Also listen to window scroll for fallback
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        }

        // Sidebar toggle functionality
        const sidebar = document.getElementById('customerSidebar');
        const sidebarWrapper = document.getElementById('sidebarWrapper');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const toggleIcon = document.getElementById('toggleIcon');

        if (sidebar && sidebarWrapper && sidebarToggle) {
            // Load saved state
            const savedState = localStorage.getItem('customerSidebarCollapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
                sidebarWrapper.classList.add('collapsed');
                toggleIcon.className = 'fas fa-bars';
            }

            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                sidebarWrapper.classList.toggle('collapsed');

                if (sidebar.classList.contains('collapsed')) {
                    toggleIcon.className = 'fas fa-bars';
                    localStorage.setItem('customerSidebarCollapsed', 'true');
                } else {
                    toggleIcon.className = 'fas fa-chevron-left';
                    localStorage.setItem('customerSidebarCollapsed', 'false');
                }
            });
        }

        // ========================================
        // NOTIFICATION MANAGEMENT
        // ========================================
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

        // Load unread count and show badge
        async function updateNotificationBadge() {
            try {
                const response = await fetch('/customer/notifications/unread-count', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success) {
                    const badge = document.getElementById('notificationBadge');
                    if (result.count > 0) {
                        badge.textContent = result.count > 99 ? '99+' : result.count;
                        badge.classList.remove('d-none');
                    } else {
                        badge.classList.add('d-none');
                    }
                }
            } catch (error) {
                console.error('Error updating notification badge:', error);
            }
        }

        // Load notifications for dropdown
        async function loadNotifications() {
            const loading = document.getElementById('notificationLoading');
            const empty = document.getElementById('notificationEmpty');
            const list = document.getElementById('notificationList');

            try {
                loading.classList.remove('d-none');
                empty.classList.add('d-none');
                list.innerHTML = '';

                const response = await fetch('/customer/notifications?per_page=100', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success && result.data.data.length > 0) {
                    list.innerHTML = result.data.data.map(notif => {
                        const icon = getNotificationIcon(notif.type);
                        const time = formatTimeAgo(notif.created_at);
                        const unreadClass = !notif.is_read ? 'bg-light' : '';

                        return `
                            <div class="notification-item-wrapper position-relative ${unreadClass}" style="border-bottom: 1px solid #e9ecef;">
                                ${!notif.is_read ? '<span class="unread-indicator"></span>' : ''}
                                <a class="dropdown-item notification-item-content"
                                   href="#"
                                   onclick="showNotificationModal(event, ${notif.id}, \`${escapeHtml(notif.title)}\`, \`${escapeHtml(notif.body)}\`, '${notif.created_at}', '${notif.type}', ${notif.is_read ? 'false' : 'true'})">
                                    <div class="d-flex align-items-start">
                                        <i class="${icon.icon} ${icon.color} me-3 mt-1 flex-shrink-0"></i>
                                        <div class="flex-grow-1 min-w-0" style="padding-right: 30px;">
                                            <div class="fw-semibold text-truncate">${notif.title}</div>
                                            <div class="text-muted small mt-1" style="line-height: 1.4;">${notif.body}</div>
                                            <small class="text-muted">
                                                <i class="far fa-clock me-1"></i>${time}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                                <div class="notification-item-menu position-absolute" style="top: 10px; right: 10px; z-index: 10;">
                                    <button class="btn btn-link text-muted p-0" type="button" onclick="event.stopPropagation(); toggleNotificationMenu(event, ${notif.id})">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="notification-dropdown-menu shadow-sm" id="notifMenu${notif.id}" style="display: none;">
                                        ${!notif.is_read ? `<a href="#" onclick="markNotificationAsRead(event, ${notif.id})">
                                            <i class="fas fa-check me-2 text-success"></i>Đánh dấu đã đọc
                                        </a>` : ''}
                                        <a href="#" onclick="deleteNotification(event, ${notif.id})">
                                            <i class="fas fa-trash me-2 text-danger"></i>Xóa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    empty.classList.remove('d-none');
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
                list.innerHTML = '<li class="text-center py-3 text-danger small">Lỗi tải thông báo</li>';
            } finally {
                loading.classList.add('d-none');
            }
        }

        // Helper function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML.replace(/'/g, '&#39;');
        }

        // Get notification icon based on type
        function getNotificationIcon(type) {
            const icons = {
                'order_confirmed': {
                    icon: 'fas fa-check-circle',
                    color: 'text-success'
                },
                'order_processing': {
                    icon: 'fas fa-box',
                    color: 'text-info'
                },
                'order_shipping': {
                    icon: 'fas fa-truck',
                    color: 'text-info'
                },
                'order_completed': {
                    icon: 'fas fa-check-double',
                    color: 'text-success'
                },
                'order_failed': {
                    icon: 'fas fa-times-circle',
                    color: 'text-danger'
                },
                'payment_paid': {
                    icon: 'fas fa-money-bill-wave',
                    color: 'text-success'
                },
                'payment_partial': {
                    icon: 'fas fa-coins',
                    color: 'text-warning'
                }
            };

            return icons[type] || {
                icon: 'fas fa-bell',
                color: 'text-primary'
            };
        }

        // Format time ago
        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000); // seconds

            if (diff < 60) return 'Vừa xong';
            if (diff < 3600) return `${Math.floor(diff / 60)} phút trước`;
            if (diff < 86400) return `${Math.floor(diff / 3600)} giờ trước`;
            if (diff < 2592000) return `${Math.floor(diff / 86400)} ngày trước`;

            return date.toLocaleDateString('vi-VN');
        }

        // Create modal element if not exists
        function ensureModalExists() {
            if (!document.getElementById('notificationModal')) {
                const modalHTML = `
                    <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header border-bottom-0">
                                    <h5 class="modal-title" id="notificationModalTitle"></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p id="notificationModalBody" class="mb-3" style="white-space: pre-wrap;"></p>
                                    <div class="text-muted small">
                                        <i class="far fa-clock me-1"></i>
                                        <span id="notificationModalTime"></span>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHTML);
            }
        }

        // Show notification modal
        window.showNotificationModal = async function(event, id, title, body, createdAt, type, isUnread) {
            event.preventDefault();
            event.stopPropagation();

            // Close dropdown
            const bsDropdown = bootstrap.Dropdown.getInstance(document.getElementById(
                'notificationDropdown'));
            if (bsDropdown) {
                bsDropdown.hide();
            }

            // Mark as read if unread
            if (isUnread) {
                try {
                    const response = await fetch(`/customer/notifications/${id}/read`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        }
                    });

                    const result = await response.json();

                    // Update badge and reload
                    updateNotificationBadge();
                    loadNotifications();
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            }

            // Ensure modal exists in DOM
            ensureModalExists();

            // Wait a bit for dropdown to close
            setTimeout(() => {
                // Populate modal
                const icon = getNotificationIcon(type);
                document.getElementById('notificationModalTitle').innerHTML = `
                    <i class="${icon.icon} ${icon.color} me-2"></i>${title}
                `;
                document.getElementById('notificationModalBody').textContent = body;
                document.getElementById('notificationModalTime').textContent = formatTimeAgo(
                    createdAt);

                // Show modal using Bootstrap's method
                const modalEl = document.getElementById('notificationModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }, 100);
        };

        // Mark all as read
        document.getElementById('markAllReadBtn')?.addEventListener('click', async function(e) {
            e.preventDefault();
            try {
                const response = await fetch('/customer/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success) {
                    // Reload notifications
                    loadNotifications();
                    // Update badge
                    updateNotificationBadge();
                }
            } catch (error) {
                console.error('Error marking all as read:', error);
            }
        });

        // Delete all read notifications
        document.getElementById('deleteAllReadBtn')?.addEventListener('click', async function(e) {
            e.preventDefault();
            if (!confirm('Bạn có chắc chắn muốn xóa tất cả thông báo đã đọc?')) return;

            try {
                const response = await fetch('/customer/notifications/delete-all-read', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success) {
                    loadNotifications();
                    updateNotificationBadge();
                }
            } catch (error) {
                console.error('Error deleting all read notifications:', error);
                alert('Có lỗi xảy ra khi xóa thông báo');
            }
        });

        // Logic bật thông báo đẩy đã được xử lý trong app.js với id="enableNotificationBtn"

        // Toggle notification item menu (3 dots)
        window.toggleNotificationMenu = function(event, notifId) {
            event.stopPropagation();
            const menu = document.getElementById(`notifMenu${notifId}`);
            const allMenus = document.querySelectorAll('.notification-dropdown-menu');

            // Close all other menus
            allMenus.forEach(m => {
                if (m.id !== `notifMenu${notifId}`) {
                    m.style.display = 'none';
                }
            });

            // Toggle current menu
            if (menu.style.display === 'none' || menu.style.display === '') {
                menu.style.display = 'block';
            } else {
                menu.style.display = 'none';
            }
        };

        // Mark single notification as read
        window.markNotificationAsRead = async function(event, notifId) {
            event.preventDefault();
            event.stopPropagation();

            try {
                const response = await fetch(`/customer/notifications/${notifId}/read`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success) {
                    loadNotifications();
                    updateNotificationBadge();
                }
            } catch (error) {
                console.error('Error marking notification as read:', error);
            }
        };

        // Delete single notification
        window.deleteNotification = async function(event, notifId) {
            event.preventDefault();
            event.stopPropagation();

            if (!confirm('Bạn có chắc chắn muốn xóa thông báo này?')) return;

            try {
                const response = await fetch(`/customer/notifications/${notifId}/delete`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success) {
                    loadNotifications();
                    updateNotificationBadge();
                }
            } catch (error) {
                console.error('Error deleting notification:', error);
                alert('Có lỗi xảy ra khi xóa thông báo');
            }
        };

        // Close menus when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.notification-item-menu')) {
                const allMenus = document.querySelectorAll('.notification-dropdown-menu');
                allMenus.forEach(m => m.style.display = 'none');
            }
        });

        // Load notifications when dropdown is opened
        document.getElementById('notificationDropdown')?.addEventListener('click', function() {
            loadNotifications();
        });

        // Initial badge load
        updateNotificationBadge();

        // Refresh badge every 30 seconds
        setInterval(updateNotificationBadge, 30000);

        // Listen for FCM notifications
        window.addEventListener('fcm-notification-received', function(event) {
            console.log('🔔 Notification received in navbar:', event.detail);
            // Update badge immediately
            updateNotificationBadge();
            // If dropdown is open, reload notifications
            const dropdown = document.getElementById('notificationDropdownMenu');
            if (dropdown && dropdown.classList.contains('show')) {
                loadNotifications();
            }
        });

        // Make updateNotificationBadge available globally for other scripts
        window.updateNotificationBadge = updateNotificationBadge;

        // ========================================
        // CHANGE PASSWORD MODAL
        // ========================================

        // Toggle password visibility
        window.togglePassword = function(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '_icon');

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        };

        // Handle change password form submission
        document.getElementById('changePasswordBtn')?.addEventListener('click', async function() {
            const form = document.getElementById('changePasswordForm');
            const btn = this;
            const alert = document.getElementById('changePasswordAlert');

            // Clear previous errors
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            alert.classList.add('d-none');

            // Get form data
            const formData = {
                current_password: document.getElementById('current_password').value,
                new_password: document.getElementById('new_password').value,
                new_password_confirmation: document.getElementById('new_password_confirmation')
                    .value
            };

            // Basic validation
            if (!formData.current_password || !formData.new_password || !formData
                .new_password_confirmation) {
                showAlert('Vui lòng điền đầy đủ thông tin', 'danger');
                return;
            }

            if (formData.new_password.length < 6) {
                showAlert('Mật khẩu mới phải có ít nhất 6 ký tự', 'danger');
                document.getElementById('new_password').classList.add('is-invalid');
                document.getElementById('new_password_error').textContent =
                    'Mật khẩu phải có ít nhất 6 ký tự';
                return;
            }

            if (formData.new_password !== formData.new_password_confirmation) {
                showAlert('Xác nhận mật khẩu không khớp', 'danger');
                document.getElementById('new_password_confirmation').classList.add('is-invalid');
                document.getElementById('new_password_confirmation_error').textContent =
                    'Mật khẩu xác nhận không khớp';
                return;
            }

            // Disable button and show loading
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang xử lý...';

            try {
                const response = await fetch('/customer/change-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message || 'Đổi mật khẩu thành công!', 'success');

                    // Reset form
                    form.reset();

                    // Close modal and redirect to login after showing success message
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById(
                            'changePasswordModal'));
                        modal.hide();

                        // Redirect directly to login page (không submit logout form để tránh lỗi 419)
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 500);
                    }, 1500);
                } else {
                    // Show error message
                    showAlert(result.message || 'Có lỗi xảy ra. Vui lòng thử lại!', 'danger');

                    // Show field-specific errors
                    if (result.errors) {
                        Object.keys(result.errors).forEach(field => {
                            const input = document.getElementById(field);
                            const errorDiv = document.getElementById(field + '_error');
                            if (input && errorDiv) {
                                input.classList.add('is-invalid');
                                errorDiv.textContent = result.errors[field][0];
                            }
                        });
                    }
                }
            } catch (error) {
                console.error('Error changing password:', error);
                showAlert('Có lỗi xảy ra khi đổi mật khẩu. Vui lòng thử lại!', 'danger');
            } finally {
                // Re-enable button
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check me-1"></i>Đổi mật khẩu';
            }
        });

        // Helper function to show alert
        function showAlert(message, type) {
            const alert = document.getElementById('changePasswordAlert');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            alert.classList.remove('d-none');
        }

        // Clear form when modal is closed
        document.getElementById('changePasswordModal')?.addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('changePasswordForm');
            form.reset();
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.getElementById('changePasswordAlert').classList.add('d-none');
        });
    });
</script>
