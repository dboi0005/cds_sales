const firebaseConfig = {
  apiKey: "AIzaSyBG9x0azES4LJ64DANx4fqJfYyP01DmRQ0",
  authDomain: "sales-9134a.firebaseapp.com",
  projectId: "sales-9134a",
  storageBucket: "sales-9134a.appspot.com",
  messagingSenderId: "417198561430",
  appId: "1:417198561430:web:610328251b5aeb70940ab7",
  measurementId: "G-BYY7GNXNXR"
};

// firebase.initializeApp(firebaseConfig);
// const messaging=firebase.messaging();

// function IntitalizeFireBaseMessaging(){
//     messaging
//         .requestPermission()
//         .then(function () {
//             // console.log("Notification Permission");
//             return messaging.getToken();
//         })
//         .then(function (token) {
//             console.log("Token : " + token);

//             // use to global
//             GLOBAL_FIREBASE_TOKEN = token;
//             document.getElementById("token").innerHTML=token;
//         })
//         .catch(function (reason) {
//             // console.log(reason);
//         });
// }

// messaging.onMessage(function (payload){

//     if( $(window).width() < 1020){ 
//         alert(`${payload.notification.body}`);
//     }

//     // console.log(payload);
//     const notificationOption = {
//         body:payload.notification.body,
//         icon:payload.notification.icon
//     };

//     if(Notification.permission === "granted"){

//         var notification = new Notification(payload.notification.title,notificationOption);
//         notification.onclick = function (ev) {
//             ev.preventDefault();
//             window.open(payload.notification.click_action,'_blank');
//             notification.close();
//         }
//     }

// });

// messaging.onTokenRefresh(function (){
//     messaging.getToken()
//         .then(function (newtoken) {
//             console.log("New Token : " + newtoken);
//         })
//         .catch(function (reason) {
//             // console.log(reason);
//             //alert(reason);
//         })
// })

// IntitalizeFireBaseMessaging();
