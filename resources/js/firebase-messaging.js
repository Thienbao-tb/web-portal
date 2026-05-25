// resources/js/firebase-messaging.js
import { messaging } from './firebase-config';
import { getToken, onMessage } from 'firebase/messaging';

// VAPID Key - Lấy từ Firebase Console > Project Settings > Cloud Messaging > Web Push certificates
const VAPID_KEY = 'BEYKt6yDsLe4sOsyxu8ZVdWobhRHaKim6-0TtPtl8Z2SMzrDG77fSbCLn7mKtieFCcsR0WOlmuGk4jRkFMm6A-I'; // Bạn cần lấy key này từ Firebase Console

// Đăng ký Service Worker
export async function registerServiceWorker() {
    if ('serviceWorker' in navigator) {
        try {
            // Force update Service Worker nếu có thay đổi
            const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
                updateViaCache: 'none' // Không cache, luôn tải version mới
            });

            // Force update ngay lập tức
            await registration.update();

            console.log('✅ Service Worker registered:', registration);
            return registration;
        } catch (error) {
            console.error('❌ Service Worker registration failed:', error);
            return null;
        }
    } else {
        console.warn('⚠️ Service Worker not supported');
        return null;
    }
}

// Yêu cầu quyền notification
export async function requestNotificationPermission() {
    try {
        console.log('📢 Requesting notification permission...');
        const permission = await Notification.requestPermission();

        if (permission !== 'granted') {
            console.log('❌ Notification permission denied');
            return null;
        }

        console.log('✅ Notification permission granted');

        // 1️⃣ Đăng ký Service Worker
        const registration = await registerServiceWorker();
        if (!registration) {
            console.error('❌ Service Worker not registered');
            return null;
        }

        // 2️⃣ Đợi Service Worker ACTIVE
        const readyRegistration = await navigator.serviceWorker.ready;
        console.log('🟢 Service Worker is active:', readyRegistration);

        // 3️⃣ Lấy FCM token (bắt buộc có SW active)
        const token = await getToken(messaging, {
            vapidKey: VAPID_KEY,
            serviceWorkerRegistration: readyRegistration,
        });

        if (token) {
            console.log('🔑 FCM Token:', token);
            await saveTokenToServer(token);
            return token;
        } else {
            console.log('⚠️ No FCM token available');
            return null;
        }

    } catch (error) {
        console.error('❌ Error requesting notification permission:', error);
        return null;
    }
}


// Lưu token lên server
async function saveTokenToServer(token) {
    try {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

        const response = await fetch('/auth/device-token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                device_token: token,
                device_type: 'web',
                device_name: getBrowserInfo(),
                device_id: getDeviceId(),
                app_version: window.APP_VERSION || '1.0.0'
            })
        });

        const result = await response.json();

        if (response.ok && result.success) {
            console.log('✅ Token saved to server:', result.message);
            return true;
        } else {
            console.error('❌ Failed to save token:', result.message || 'Unknown error');
            return false;
        }
    } catch (error) {
        console.error('❌ Error saving token to server:', error);
        return false;
    }
}


// Lấy thông tin browser
function getBrowserInfo() {
    const ua = navigator.userAgent;
    let browser = 'Unknown';

    if (ua.includes('Chrome')) browser = 'Chrome';
    else if (ua.includes('Firefox')) browser = 'Firefox';
    else if (ua.includes('Safari')) browser = 'Safari';
    else if (ua.includes('Edge')) browser = 'Edge';

    return `${browser} - ${navigator.platform}`;
}

// Tạo device ID duy nhất cho browser
function getDeviceId() {
    let deviceId = localStorage.getItem('web_device_id');
    if (!deviceId) {
        deviceId = 'web-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('web_device_id', deviceId);
    }
    return deviceId;
}

// Lắng nghe notification khi app đang mở (foreground)
export function listenForMessages() {
    onMessage(messaging, (payload) => {
        console.log('📨 Message received (foreground):', payload);

        const notificationData = payload.notification || {};
        const title = notificationData.title || 'Thông báo mới';
        const body = notificationData.body || '';
        const data = payload.data || {};

        // ✅ CHỈ hiển thị toast KHI TAB ĐANG ACTIVE (visible)
        // Nếu tab không active, Service Worker sẽ hiển thị system notification
        if (document.visibilityState === 'visible') {
            console.log('📱 Tab đang active, hiển thị toast notification');
            showWebNotification(title, body, data);
        } else {
            console.log('📴 Tab không active, để Service Worker xử lý system notification');
        }

        // Trigger custom event để update UI (luôn chạy)
        window.dispatchEvent(new CustomEvent('fcm-notification-received', {
            detail: payload
        }));

        // Update notification badge nếu có (luôn chạy)
        updateNotificationBadge();
    });

    console.log('✅ Đã bắt đầu lắng nghe notification foreground');
}

// Hiển thị notification trên web (toast) - Dành cho FOREGROUND
function showWebNotification(title, body, data = {}) {
    // Tạo toast container nếu chưa có
    let toastContainer = document.getElementById('fcm-toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'fcm-toast-container';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 400px;
        `;
        document.body.appendChild(toastContainer);
    }

    // Tạo toast element
    const toast = document.createElement('div');
    toast.className = 'fcm-toast';
    toast.style.cssText = `
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        padding: 16px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        animation: slideIn 0.3s ease-out;
        cursor: pointer;
        transition: transform 0.2s;
        border-left: 4px solid var(--primary-color, #8B5CF6);
    `;

    // Icon
    const icon = document.createElement('div');
    icon.style.cssText = `
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--color-light-purple, #F5F3FF);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    `;
    icon.textContent = '🔔';

    // Content
    const content = document.createElement('div');
    content.style.cssText = 'flex: 1; min-width: 0;';

    const titleEl = document.createElement('div');
    titleEl.style.cssText = `
        font-weight: 600;
        font-size: 14px;
        color: #1f2937;
        margin-bottom: 4px;
        word-wrap: break-word;
    `;
    titleEl.textContent = title;

    const bodyEl = document.createElement('div');
    bodyEl.style.cssText = `
        font-size: 13px;
        color: #6b7280;
        line-height: 1.4;
        word-wrap: break-word;
    `;
    bodyEl.textContent = body;

    // Close button
    const closeBtn = document.createElement('button');
    closeBtn.innerHTML = '×';
    closeBtn.style.cssText = `
        background: none;
        border: none;
        font-size: 24px;
        color: #9ca3af;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    `;
    closeBtn.onmouseover = () => closeBtn.style.color = '#ef4444';
    closeBtn.onmouseout = () => closeBtn.style.color = '#9ca3af';

    // Assemble toast
    content.appendChild(titleEl);
    content.appendChild(bodyEl);
    toast.appendChild(icon);
    toast.appendChild(content);
    toast.appendChild(closeBtn);

    // Add animation keyframes
    if (!document.getElementById('fcm-toast-styles')) {
        const style = document.createElement('style');
        style.id = 'fcm-toast-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(400px);
                    opacity: 0;
                }
            }
            .fcm-toast:hover {
                transform: scale(1.02);
                box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
            }
        `;
        document.head.appendChild(style);
    }

    // Click handler - navigate
    toast.onclick = (e) => {
        if (e.target === closeBtn) return;

        if (data.action_type === 'open_order_detail' && data.order_id) {
            window.location.href = `/customer/orders/${data.order_id}`;
        } else if (data.url) {
            window.location.href = data.url;
        }
        removeToast(toast);
    };

    // Close button handler
    closeBtn.onclick = (e) => {
        e.stopPropagation();
        removeToast(toast);
    };

    // Add to container
    toastContainer.appendChild(toast);

    // Auto remove after 8 seconds
    setTimeout(() => removeToast(toast), 8000);

    console.log('🔔 Đã hiển thị toast notification:', title);
}

// Remove toast with animation
function removeToast(toast) {
    toast.style.animation = 'slideOut 0.3s ease-out';
    setTimeout(() => {
        if (toast.parentElement) {
            toast.parentElement.removeChild(toast);
        }
    }, 300);
}

// Update notification badge (số thông báo chưa đọc)
function updateNotificationBadge() {
    // Web sử dụng session authentication (cookies)
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    fetch('/customer/notifications/unread-count', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
        },
        credentials: 'include' // Quan trọng: Gửi cookies để auth
    })
    .then(res => {
        if (!res.ok) {
            // Không log error nếu user chưa login (401) - đó là bình thường
            if (res.status !== 401) {
                console.warn('⚠️ Cannot fetch unread count:', res.status);
            }
            return null;
        }
        return res.json();
    })
    .then(data => {
        if (data && data.success && data.count !== undefined) {
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
            console.log('🔢 Unread notifications:', data.count);
        }
    })
    .catch(err => {
        // Chỉ log error thật sự, không phải network issues
        console.error('❌ Error updating badge:', err);
    });
}
