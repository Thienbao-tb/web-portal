@extends('layouts.main')

@section('title', 'Thông báo')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-bell me-2 text-primary"></i>Thông báo
                    </h4>
                    <button class="btn btn-sm btn-outline-primary" id="markAllReadBtn">
                        <i class="fas fa-check-double me-1"></i>Đánh dấu tất cả đã đọc
                    </button>
                </div>

                <!-- Notifications List -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0" id="notificationsContainer">
                        <!-- Loading -->
                        <div class="text-center py-5" id="loadingSpinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="text-muted mt-2">Đang tải thông báo...</p>
                        </div>

                        <!-- Empty State (hidden by default) -->
                        <div class="text-center py-5 d-none" id="emptyState">
                            <i class="fas fa-bell-slash text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Không có thông báo nào</p>
                        </div>

                        <!-- Notifications will be loaded here -->
                        <div id="notificationsList"></div>
                    </div>
                </div>

                <!-- Pagination -->
                <div id="paginationContainer" class="mt-3"></div>
            </div>
        </div>
    </div>

    <style>
        .notification-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.2s;
            cursor: pointer;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        .notification-item.unread {
            background-color: #f0f7ff;
            border-left: 3px solid var(--primary-color, #667eea);
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .notification-icon.success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .notification-icon.info {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .notification-icon.warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .notification-icon.danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>

    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        let currentPage = 1;

        // Load notifications
        async function loadNotifications(page = 1) {
            try {
                document.getElementById('loadingSpinner').classList.remove('d-none');
                document.getElementById('emptyState').classList.add('d-none');

                const response = await fetch(`/customer/notifications?page=${page}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                const result = await response.json();

                if (result.success) {
                    renderNotifications(result.data.data);
                    renderPagination(result.data);
                    currentPage = page;
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
            } finally {
                document.getElementById('loadingSpinner').classList.add('d-none');
            }
        }

        // Render notifications
        function renderNotifications(notifications) {
            const container = document.getElementById('notificationsList');

            if (notifications.length === 0) {
                container.innerHTML = '';
                document.getElementById('emptyState').classList.remove('d-none');
                return;
            }

            container.innerHTML = notifications.map(notif => {
                const icon = getNotificationIcon(notif.type);
                const time = formatTime(notif.created_at);
                const unreadClass = !notif.is_read ? 'unread' : '';

                return `
                    <div class="notification-item ${unreadClass}" data-id="${notif.id}" onclick="handleNotificationClick(${notif.id}, '${notif.action_type || ''}', ${JSON.stringify(notif.action_data || {})})">
                        <div class="d-flex">
                            <div class="notification-icon ${icon.class} me-3 flex-shrink-0">
                                <i class="${icon.icon}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="fw-semibold">${notif.title}</div>
                                    ${!notif.is_read ? '<span class="badge bg-primary rounded-pill">Mới</span>' : ''}
                                </div>
                                <div class="text-muted small mt-1">${notif.body}</div>
                                <div class="text-muted" style="font-size: 0.75rem; margin-top: 0.5rem;">
                                    <i class="far fa-clock me-1"></i>${time}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Get icon based on notification type
        function getNotificationIcon(type) {
            const icons = {
                'order_confirmed': {
                    icon: 'fas fa-check-circle',
                    class: 'success'
                },
                'order_processing': {
                    icon: 'fas fa-box',
                    class: 'info'
                },
                'order_shipping': {
                    icon: 'fas fa-truck',
                    class: 'info'
                },
                'order_completed': {
                    icon: 'fas fa-check-double',
                    class: 'success'
                },
                'order_failed': {
                    icon: 'fas fa-times-circle',
                    class: 'danger'
                },
                'payment_paid': {
                    icon: 'fas fa-money-bill-wave',
                    class: 'success'
                },
                'payment_partial': {
                    icon: 'fas fa-coins',
                    class: 'warning'
                }
            };

            return icons[type] || {
                icon: 'fas fa-bell',
                class: 'info'
            };
        }

        // Format time ago
        function formatTime(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000); // seconds

            if (diff < 60) return 'Vừa xong';
            if (diff < 3600) return `${Math.floor(diff / 60)} phút trước`;
            if (diff < 86400) return `${Math.floor(diff / 3600)} giờ trước`;
            if (diff < 2592000) return `${Math.floor(diff / 86400)} ngày trước`;

            return date.toLocaleDateString('vi-VN');
        }

        // Handle notification click
        async function handleNotificationClick(id, actionType, actionData) {
            try {
                // Mark as read
                await fetch(`/customer/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });

                // Remove unread class
                const item = document.querySelector(`[data-id="${id}"]`);
                if (item) {
                    item.classList.remove('unread');
                    const badge = item.querySelector('.badge');
                    if (badge) badge.remove();
                }

                // Navigate based on action type
                if (actionType === 'open_order_detail' && actionData.order_id) {
                    window.location.href = `/customer/orders/${actionData.order_id}`;
                }
            } catch (error) {
                console.error('Error handling notification click:', error);
            }
        }

        // Mark all as read
        document.getElementById('markAllReadBtn').addEventListener('click', async function() {
            if (!confirm('Đánh dấu tất cả thông báo đã đọc?')) return;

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
                    // Remove all unread classes
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                        const badge = item.querySelector('.badge');
                        if (badge) badge.remove();
                    });

                    // Update badge in navbar if exists
                    if (window.updateNotificationBadge) {
                        window.updateNotificationBadge();
                    }
                }
            } catch (error) {
                console.error('Error marking all as read:', error);
            }
        });

        // Render pagination
        function renderPagination(data) {
            const container = document.getElementById('paginationContainer');

            if (data.last_page <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '<nav><ul class="pagination justify-content-center">';

            // Previous
            html += `<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadNotifications(${data.current_page - 1}); return false;">Trước</a>
            </li>`;

            // Pages
            for (let i = 1; i <= data.last_page; i++) {
                if (i === 1 || i === data.last_page || (i >= data.current_page - 2 && i <= data.current_page + 2)) {
                    html += `<li class="page-item ${i === data.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="loadNotifications(${i}); return false;">${i}</a>
                    </li>`;
                } else if (i === data.current_page - 3 || i === data.current_page + 3) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }

            // Next
            html += `<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadNotifications(${data.current_page + 1}); return false;">Sau</a>
            </li>`;

            html += '</ul></nav>';
            container.innerHTML = html;
        }

        // Load on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
        });

        // Listen for new notifications from FCM
        window.addEventListener('fcm-notification-received', function() {
            // Reload first page when new notification arrives
            if (currentPage === 1) {
                loadNotifications(1);
            }
        });
    </script>
@endsection
