// Import and configure the Firebase SDK
// These scripts are made available when the app is served or deployed on Firebase Hosting
// If you do not serve/host your project using Firebase Hosting see https://firebase.google.com/docs/web/setup
importScripts('https://www.gstatic.com/firebasejs/8.2.8/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.2.8/firebase-messaging.js');

// TODO: Replace the following with your app's Firebase project configuration
// For Firebase JavaScript SDK v7.20.0 and later, `measurementId` is an optional field
var firebaseConfig = {
  apiKey: "AIzaSyA7B6XQmQ0HFXrpdjFvIA3XhK6_blzCvWo",
  authDomain: "iws-web-2179b.firebaseapp.com",
  projectId: "iws-web-2179b",
  storageBucket: "iws-web-2179b.appspot.com",
  messagingSenderId: "332980852378",
  appId: "1:332980852378:web:9d627468921f05cfc5b123",
  measurementId: "G-DR109CJQ2R"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

const messaging = firebase.messaging();
// if ('serviceWorker' in navigator) {
// navigator.serviceWorker.register('../firebase-messaging-sw.js')
//   .then(function(registration) {
//     console.log('Registration successful, scope is:', registration.scope);
//   }).catch(function(err) {
//     console.log('Service worker registration failed, error:', err);
//   });
// }

messaging.setBackgroundMessageHandler(function(payload) {
  console.log(
      "[firebase-messaging-sw.js] Received background message ",
      payload,
  );
  // Customize notification here
  const notificationTitle = "Background Message Title";
  const notificationOptions = {
      body: "Background Message body.",
      icon: "/itwonders-web-logo.png",
  };
  // const audio = new Audio('https://member.iwsunited.co.id/assets/sound/notification.mp3');
  // audio.play();

  return self.registration.showNotification(
      notificationTitle,
      notificationOptions,
  );
});


// If you would like to customize notifications that are received in the
// background (Web app is closed or not in browser focus) then you should
// implement this optional method.
// Keep in mind that FCM will still show notification messages automatically 
// and you should use data messages for custom notifications.
// For more info see: 
// https://firebase.google.com/docs/cloud-messaging/concept-options
// messaging.onBackgroundMessage(function(payload) {
//   console.log('[firebase-messaging-sw.js] Received background message ', payload);
//   // Customize notification here
//   const notificationTitle = 'IWS UNITED';
//   const notificationOptions = {
//     body: '',
//     icon: 'https://member.iwsunited.co.id/assets/img/logo-only.png'
//   };
//   const audio = new Audio('https://member.iwsunited.co.id/assets/sound/notification.mp3');
//   audio.play();

//   self.registration.showNotification(notificationTitle,
//     notificationOptions);
// });

