/*
 * Service worker Inventaris Aset SMAN Ambulu
 * - Tampilan (CSS, JS, font, ikon) disimpan agar aplikasi cepat dibuka.
 * - Halaman data selalu diambil langsung dari server (data selalu terbaru).
 * - Jika internet putus, tampil halaman offline.
 * CSS/JS dipanggil dengan ?v=waktu-ubah-file, jadi versi baru otomatis terambil.
 */
const VERSION = 'inventaris-v2';
const STATIC_CACHE = VERSION + '-static';
const OFFLINE_URL = 'offline.html';
// CSS/JS memakai ?v=... sehingga file baru otomatis tersimpan saat pertama dibuka
const PRECACHE = [
  OFFLINE_URL,
  'assets/images/logo.png',
  'assets/images/icon-192.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then((cache) => cache.addAll(PRECACHE.map((u) => new Request(u, { cache: 'reload' }))))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => !k.startsWith(VERSION)).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  // Halaman: selalu dari jaringan, cadangan halaman offline
  if (req.mode === 'navigate') {
    event.respondWith(fetch(req).catch(() => caches.match(OFFLINE_URL)));
    return;
  }

  // Aset tampilan: cache dulu, lalu perbarui di belakang layar
  if (/\/assets\//.test(url.pathname)) {
    event.respondWith(
      caches.open(STATIC_CACHE).then((cache) =>
        cache.match(req).then((cached) => {
          const network = fetch(req).then((res) => {
            if (res && res.ok) cache.put(req, res.clone());
            return res;
          }).catch(() => cached);
          return cached || network;
        })
      )
    );
  }
});
