self.addEventListener('install',(e) =>{
    e.waitUntil(
        caches.open('v1')
            .then((cache) => {
    
        })
    );
});

self.addEventListener('fetch',event => {
    event.respondWith(
        caches.match(event.request)
          .then(function(response) {
            // Cache hit - return response
            return response || fetch(event.request)
          }
        )
    );
});

self.addEventListener('activate',event =>{
  let cacheAllowlist = ['v1'];
  event.waitUntil(
    caches.keys().then(cacheNames =>{
      return Promise.all(
        cacheNames.map(cacheName=>{
          if(cacheAllowlist.indexOf(cacheName) === -1){
            return caches.delete(cacheName);
          }
        })
      )
    })
  );
});