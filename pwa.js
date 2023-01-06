if ("serviceWorker" in navigator){
  
    navigator.serviceWorker.register("service-worker.js", { scope: '#!/' })
    .then(registration => {
        // console.log("SW Registered");
        console.log("Registration succeeded.");
        registration.unregister().then((boolean) => {
            // if boolean = true, unregister is successful
        });
    }).catch(error => {
        console.log(error);
    })
}else{
    console.log('Inactive Service Worker PWA');
} 