import './bootstrap';

// Import các hàm từ file firebase-messaging.js
import { requestNotificationPermission, listenForMessages } from './firebase-messaging';

// Khi trang load xong
document.addEventListener('DOMContentLoaded', () => {

    const btn = document.getElementById('enableNotificationBtn');

    // Kiểm tra nếu đã có permission, tự động lắng nghe và cập nhật UI
    if (Notification.permission === 'granted') {
        console.log('✅ Permission đã được cấp, bắt đầu lắng nghe...');
        listenForMessages();

        // Cập nhật text và disable nút khi đã có permission
        if (btn) {
            btn.innerHTML = '<i class="fas fa-check me-2 text-success"></i>Đã bật thông báo';
            btn.disabled = true;
            btn.classList.add('disabled');
        }
    }

    // Xin quyền khi người dùng bấm nút
    if (btn && Notification.permission !== 'granted') {
        btn.addEventListener('click', async () => {
            const token = await requestNotificationPermission();
            if (token) {
                console.log('🎉 Đã bật notification');
                listenForMessages();
                btn.innerHTML = '<i class="fas fa-check me-2 text-success"></i>Đã bật thông báo';
                btn.disabled = true;
                btn.classList.add('disabled');
            }
        });
    }
});
