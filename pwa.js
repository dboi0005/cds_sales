if ("serviceWorker" in navigator){
  
    navigator.serviceWorker.register("serviceworker.js", { scope: '#!/' }).then(registration => {
        // console.log("SW Registered");
    }).catch(error => {
        console.log(error);
    })
}else{
    console.log('Inactive Service Worker PWA');
} 