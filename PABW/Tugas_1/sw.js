const CACHE = 'panyaweuyan-v1';
const ASSETS = [
  './index.html',
  './foto/pemandangan.jpg',
  './foto/panorama.jpg',
  './foto/slide-kabut.jpg',
  './foto/paket-keluarga.jpg',
  './foto/paket-sunrise.jpg',
  './foto/paket-kuliner.jpg',
  './foto/poster-video-1.jpg',
  './foto/poster-video-2.jpg',
  './foto/poster-video-3.jpg'
];
self.addEventListener('install', e => {
  e.waitUntil(
    caches.open(CACHE).then(function(c) {
      return Promise.all(ASSETS.map(function(url) {
        return c.add(url).catch(function(err) {
          console.warn('SW: gagal cache', url, err);
        });
      }));
    })
  );
});
self.addEventListener('fetch', e => {
  e.respondWith(
    caches.match(e.request).then(r => r || fetch(e.request).catch(() => caches.match('./index.html')))
  );
});
self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))));
});
