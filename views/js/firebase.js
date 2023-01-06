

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


messaging.getToken().then((currentToken) => {  
  if( currentToken ){
    
    GLOBAL_FIREBASE_TOKEN = currentToken;
    localStorage.setItem('GLOBAL_FIREBASE_TOKEN', currentToken);

    $.ajax({
      url: 'https://sales.cerebrodiagnostics.com/firebase/save-token',
      type: 'POST',
      data: {
        TOKEN: currentToken,
      },
      success: function (response) {
        console.log(response);
      },
      error: function (err) {
        console.log(err);
      }
    });
  }
  else{
    console.log('No token');
  } 
}).catch((err) => {
    console.log('Error Token: ', err);
});


messaging.onMessage((payload) => {

  const notiContent = payload.notification;
  console.log(notiContent);

  const notification = new Notification( notiContent.title,{ 
    body: notiContent.body, 
    icon: notiContent.icon, 
    click_action: notiContent.click_action
  });
  
});