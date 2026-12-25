const CACHE_NAME = 'gadgetselection-shell-v2';
const SHELL = ['/', '/public/assets/styles.css', '/public/assets/base.css', '/public/assets/header-footer.css', '/public/assets/home.css', '/public/assets/logo_gadgetselection_premium.webp'];
self.addEventListener('install', event => {
  event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(SHELL)));
  self.skipWaiting();
});
self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key)))));
  self.clients.claim();
});
self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;
  event.respondWith(fetch(event.request).catch(() => caches.match(event.request).then(hit => hit || caches.match('/'))));
});