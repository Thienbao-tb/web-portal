// public/firebase-messaging-sw.js
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyDKsxSLeP01PEbMOytwjATsqR1XIprnkfw",
    authDomain: "kimdocustomerapp.firebaseapp.com",
    projectId: "kimdocustomerapp",
    storageBucket: "kimdocustomerapp.firebasestorage.app",
    messagingSenderId: "164782059770",
    appId: "1:164782059770:web:3109ddf2267b86aa631943"
});

const messaging = firebase.messaging();



// ✅ CHỈ CẦN xử lý khi click vào notification
self.addEventListener('notificationclick', function(event) {
    console.log('[SW] Notification click:', event.notification);

    event.notification.close();

    const data = event.notification.data || {};

    // Điều hướng đến trang cụ thể
    let url = '/';
    if (data.action_type === 'open_order_detail' && data.order_id) {
        url = `/orders/${data.order_id}`;
    }

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true })
            .then(function(clientList) {
                // Nếu đã có tab đang mở, focus vào đó
                for (let client of clientList) {
                    if (client.url === url && 'focus' in client) {
                        return client.focus();
                    }
                }
                // Nếu không, mở tab mới
                if (clients.openWindow) {
                    return clients.openWindow(url);
                }
            })
    );
});
