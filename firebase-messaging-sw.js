importScripts('https://www.gstatic.com/firebasejs/7.18.0/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/7.18.0/firebase-messaging.js');

const firebaseConfig = {
  apiKey: "AIzaSyAyt-ZsY5P-UaSVGIgzUKDrVkGugvm3LoE",
  authDomain: "sales-ba208.firebaseapp.com",
  projectId: "sales-ba208",
  storageBucket: "sales-ba208.appspot.com",
  messagingSenderId: "677666605353",
  appId: "1:677666605353:web:75e0034723ca1a67af4f38",
  measurementId: "G-SP78P34Z2J"
};

firebase.initializeApp(firebaseConfig);
const messaging = firebase.messaging();


messaging.setBackgroundMessageHandler(function (payload) {
    
  const notification = JSON.parse(payload);
  const notificationOption = {
      body:notification.body,
      icon:notification.icon
  };

  return self.registration.showNotification(payload.notification.title, notificationOption);
});

// messaging.onBackgroundMessage((payload) => {
//   console.log('[firebase-messaging-sw.js] Received background message ', payload);

//   console.log(notiContent);

//   // Customize notification here
//   const notificationTitle = notiContent.title;
//   const notificationOptions = {
//     body: notiContent.body,
//     icon: notiContent.icon
//   };

//   self.registration.showNotification(notificationTitle,
//     notificationOptions);
// });