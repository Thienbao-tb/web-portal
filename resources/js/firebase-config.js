// resources/js/firebase/config.js
import { initializeApp } from 'firebase/app';
import { getMessaging, getToken, onMessage } from 'firebase/messaging';

const firebaseConfig = {
  apiKey: "AIzaSyDKsxSLeP01PEbMOytwjATsqR1XIprnkfw",
  authDomain: "kimdocustomerapp.firebaseapp.com",
  projectId: "kimdocustomerapp",
  storageBucket: "kimdocustomerapp.firebasestorage.app",
  messagingSenderId: "164782059770",
  appId: "1:164782059770:web:3109ddf2267b86aa631943",
  measurementId: "G-89XSBWEGSK"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);

// Initialize Messaging
let messaging = null;
if (typeof window !== 'undefined' && 'serviceWorker' in navigator) {
  messaging = getMessaging(app);
}

export { app, messaging, getToken, onMessage };
