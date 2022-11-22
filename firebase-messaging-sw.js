importScripts('https://www.gstatic.com/firebasejs/7.14.6/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/7.14.6/firebase-messaging.js');

const firebaseConfig = {
  apiKey: "AIzaSyBG9x0azES4LJ64DANx4fqJfYyP01DmRQ0",
  authDomain: "sales-9134a.firebaseapp.com",
  projectId: "sales-9134a",
  storageBucket: "sales-9134a.appspot.com",
  messagingSenderId: "417198561430",
  appId: "1:417198561430:web:610328251b5aeb70940ab7",
  measurementId: "G-BYY7GNXNXR"
};

firebase.initializeApp(firebaseConfig);
const messaging = firebase.messaging();

messaging.setBackgroundMessageHandler(function (payload) {
    
    const notification = JSON.parse(payload);
    const notificationOption = {
        body:notification.body,
        icon:notification.icon
    };

    return self.registration.showNotification(payload.notification.title,notificationOption);
});

