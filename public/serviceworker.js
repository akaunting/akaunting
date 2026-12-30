// Shows a page when there is no connection. Only that page is kept: the pages of the
// companies never are, as more than one person can use the same browser.
var cacheName = 'pwa-offline';
var offlinePage = 'pwa/offline';

self.addEventListener('install', event => {
    self.skipWaiting();

    // The version and the language are in the address of this file, so the page is new when one
    // of them changes. It is asked for without the cookies, as the page of nobody.
    event.waitUntil(
        fetch(offlinePage + self.location.search, { cache: 'no-store', credentials: 'omit' })
            .then(response => {
                // An error or the installation wizard, the browser tries again on the next page
                if (! response.ok || response.redirected) {
                    throw new Error('The offline page could not be loaded');
                }

                return caches.open(cacheName).then(cache => cache.put(offlinePage, response));
            })
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(names => Promise.all(
                names
                    .filter(name => name.startsWith('pwa-') && name !== cacheName)
                    .map(name => caches.delete(name))
            ))
            // The page is asked for while this file starts, so it does not slow the visit
            .then(() => self.registration.navigationPreload && self.registration.navigationPreload.enable())
    );
});

self.addEventListener('fetch', event => {
    // The forms, ajax requests and files go to the server as if this file was not here
    if (event.request.mode !== 'navigate' || event.request.method !== 'GET') {
        return;
    }

    event.respondWith(
        Promise.resolve(event.preloadResponse)
            .then(response => response || fetch(event.request))
            .catch(() => caches.open(cacheName)
                .then(cache => cache.match(offlinePage))
                .then(response => response || Response.error())
            )
    );
});
