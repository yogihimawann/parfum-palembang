<?php
declare(strict_types=1);
/**
 * Sriwijaya Scent – Unsri Decant Hub (PHP 8.1+ / MySQL) · v2.1 Boutique
 * SATU FILE: index.php berisi seluruh aplikasi (dulu 9 file terpisah).
 *
 * Rute (parameter ?p=):
 *   (kosong)           halaman pembeli / toko           (dulu index.php)
 *   ?p=admin           dashboard Admin                  (dulu admin.php)
 *   ?p=keuangan        laporan keuangan Admin           (dulu keuangan.php)
 *   ?p=kurir           dashboard Kurir                  (dulu kurir.php)
 *   ?p=checkout        endpoint JSON hitung/kirim pesanan (dulu checkout.php)
 *   ?p=ai              endpoint JSON AI Scent Advisor   (dulu ai_advisor.php)
 *   ?p=css|manifest|sw|offline   aset PWA & tema        (dulu style.css, manifest.json, sw.js, offline.html)
 *
 * Yang tetap di luar file ini: database.sql (impor sekali), folder icons/ dan uploads/ (gambar).
 * Sesuaikan DB_HOST / DB_NAME / DB_USER / DB_PASS di bagian KONEKSI di bawah.
 */

// ============================================================================
// 1. ASET STATIS (CSS tema, manifest PWA, service worker, halaman offline)
//    Dilayani paling awal, sebelum sesi dan database disentuh.
// ============================================================================
function aset_statis(string $p): never
{
    static $tipe = [
        'css' => 'text/css; charset=utf-8',
        'manifest' => 'application/manifest+json; charset=utf-8',
        'sw' => 'application/javascript; charset=utf-8',
        'offline' => 'text/html; charset=utf-8',
    ];
    $isi = match ($p) {
        'css' => <<<'CSS_STYLE'
/* ==========================================================================
   Sriwijaya Scent – Boutique Style
   Royal Blue (#0c1018 → #141b28) + aksen emas (#d4af37)
   ========================================================================== */
:root{
  --navy-950:#080b12;--navy-900:#0c1018;--navy-800:#141b28;--navy-700:#1d2740;--navy-600:#26324a;
  --gold:#d4af37;--gold-2:#f0d77a;--gold-3:#a8892a;--gold-soft:#e7d9a8;
  --tx:#ebe8df;--mu:#8e99ad;--ok:#8ee6ae;--bad:#ff8a80;--red:#b3261e;
  --r:14px;--ease:cubic-bezier(.22,.8,.26,1);
  --serif:'Playfair Display','Cormorant Garamond',Georgia,'Times New Roman',serif;
  --sans:'Inter','Segoe UI',system-ui,-apple-system,sans-serif;
  color-scheme:dark;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:84px}
body{margin:0;color:var(--tx);font:15px/1.6 var(--sans);-webkit-font-smoothing:antialiased;
  background:radial-gradient(1200px 600px at 85% -10%,#1b2a52 0,transparent 60%),radial-gradient(900px 500px at -10% 20%,#16213f 0,transparent 55%),linear-gradient(180deg,var(--navy-900),var(--navy-800) 55%,var(--navy-900));
  background-attachment:fixed}
body.noscroll{overflow:hidden}
a{color:var(--gold);text-underline-offset:3px}
h1,h2,h3{font-family:var(--serif);font-weight:600;letter-spacing:.2px;margin:.2em 0}
h2{font-size:1.7rem}h3{font-size:1.15rem}
.mu,.redup{color:var(--mu)}.kecil{font-size:.8rem}
:focus-visible{outline:2px solid var(--gold);outline-offset:2px}

/* ---------- header ---------- */
.site-head{position:sticky;top:0;z-index:35;backdrop-filter:blur(14px) saturate(1.2);-webkit-backdrop-filter:blur(14px) saturate(1.2);
  background:linear-gradient(180deg,#0c1018ee,#0c1018b8);border-bottom:1px solid #d4af3726}
.site-head>div{max-width:1180px;margin:0 auto;padding:10px 16px;display:flex;gap:14px;align-items:center;justify-content:space-between;flex-wrap:wrap}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;color:inherit}
.brand .logo{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;font:600 1.15rem var(--serif);color:#1a1405;background:conic-gradient(from 210deg,var(--gold-3),var(--gold-2),var(--gold),var(--gold-3));box-shadow:0 0 0 3px #d4af3733}
.brand b{font:600 1.25rem var(--serif);color:var(--gold);display:block;line-height:1.1}
.brand span{font-size:.72rem;color:var(--mu);letter-spacing:.14em;text-transform:uppercase}
.jam{padding:.4rem .85rem;border-radius:99px;font-size:.78rem;font-weight:600;line-height:1.3}
.jam.ya{background:#12301f;color:var(--ok);border:1px solid #2e7d4f}
.jam.tdk{background:#3a2e10;color:#f1d27a;border:1px solid #8a6d1c}
.row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.rr{display:flex;justify-content:space-between;gap:8px;align-items:center}
.social a,.social span{display:inline-grid;place-items:center;width:34px;height:34px;border-radius:50%;border:1px solid var(--navy-600);color:var(--tx);transition:.25s var(--ease)}
.social a:hover{border-color:var(--gold);color:var(--gold);transform:translateY(-2px)}

/* ---------- tombol ---------- */
.btn,.btn-gold{position:relative;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:99px;padding:.6rem 1.15rem;cursor:pointer;
  font:700 .88rem var(--sans);letter-spacing:.02em;color:#1a1405;text-decoration:none;
  background:linear-gradient(135deg,var(--gold-2),var(--gold) 55%,var(--gold-3));box-shadow:0 6px 18px -6px #d4af3777;transition:transform .25s var(--ease),box-shadow .25s var(--ease),filter .25s}
.btn::after{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,#fff6 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s var(--ease)}
.btn:hover{transform:translateY(-2px);box-shadow:0 12px 26px -8px #d4af37aa}.btn:hover::after{transform:translateX(120%)}
.btn:active{transform:translateY(0)}.btn:disabled{opacity:.4;cursor:not-allowed;transform:none;box-shadow:none}
.btn2,.btn-ghost{display:inline-flex;align-items:center;gap:6px;background:transparent;color:var(--tx);border:1px solid var(--navy-600);border-radius:99px;padding:.42rem .95rem;cursor:pointer;font:600 .82rem var(--sans);text-decoration:none;transition:.25s var(--ease)}
.btn2:hover,.btn2.on,.btn-ghost:hover{border-color:var(--gold);color:var(--gold);background:#d4af3710}
.btn-lg{padding:.8rem 1.6rem;font-size:.95rem}

/* ---------- form ---------- */
input,select,textarea{width:100%;background:#0a0f19;color:var(--tx);border:1px solid var(--navy-600);border-radius:10px;padding:.55rem .75rem;font:inherit;transition:border-color .2s,box-shadow .2s}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px #d4af3733}
input[type=checkbox]{width:auto;accent-color:var(--gold)}
input[type=file]{padding:.4rem;font-size:.82rem}

/* ---------- hero ---------- */
.hero{position:relative;max-width:1180px;margin:18px auto 8px;padding:0 16px}
.hero-in{position:relative;overflow:hidden;border-radius:26px;padding:clamp(28px,6vw,64px) clamp(20px,5vw,56px);
  background:radial-gradient(520px 260px at 90% 0,#d4af3733,transparent 70%),linear-gradient(135deg,#17224a,#0c1018 62%);border:1px solid #d4af3733;box-shadow:0 30px 60px -30px #000}
.hero-in::before{content:"";position:absolute;right:-60px;top:-60px;width:320px;height:320px;border-radius:50%;border:1px solid #d4af3744;box-shadow:0 0 0 38px #d4af3710,0 0 0 90px #d4af3708}
.hero-in::after{content:"";position:absolute;left:0;right:0;bottom:0;height:3px;background:linear-gradient(90deg,transparent,var(--gold),transparent)}
.eyebrow{display:inline-block;font-size:.72rem;letter-spacing:.22em;text-transform:uppercase;color:var(--gold)}
.hero h2{font-size:clamp(1.9rem,5vw,3.2rem);line-height:1.12;max-width:16ch;margin:.35em 0}
.hero h2 em{font-style:italic;color:var(--gold-2)}
.hero p{max-width:52ch;color:#c9cfdb;margin:.4em 0 1.2em}
.trust{display:flex;gap:10px 22px;flex-wrap:wrap;margin-top:22px;color:var(--mu);font-size:.8rem}.trust b{color:var(--gold)}

/* ---------- layout ---------- */
main{max-width:1180px;margin:0 auto;padding:6px 16px 90px}
nav.tab{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0}
.sec{display:none}.sec.on{display:block;animation:naik .45s var(--ease)}
@keyframes naik{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
.judul{display:flex;align-items:end;justify-content:space-between;gap:10px;margin:20px 0 10px}
.judul h2::after{content:"";display:block;width:54px;height:2px;margin-top:6px;background:linear-gradient(90deg,var(--gold),transparent)}
.card{background:linear-gradient(180deg,#161e30,var(--navy-800));border:1px solid var(--navy-600);border-radius:var(--r);padding:14px}
.grid{display:grid;gap:18px;grid-template-columns:repeat(auto-fill,minmax(262px,1fr))}

/* ---------- kartu produk ---------- */
.produk{position:relative;display:flex;flex-direction:column;gap:2px;padding:0;overflow:hidden;transition:transform .45s var(--ease),box-shadow .45s var(--ease),border-color .35s}
.produk:hover{transform:translateY(-7px);border-color:#d4af3799;box-shadow:0 22px 40px -22px #000,0 0 0 1px #d4af3733,0 18px 50px -26px #d4af37}
.produk .media{position:relative;overflow:hidden;background:var(--navy-700)}
.foto{width:100%;height:168px;object-fit:cover;display:block;transition:transform .8s var(--ease)}
.produk:hover .foto{transform:scale(1.07)}
.produk .isi{padding:12px 14px 14px;display:flex;flex-direction:column;gap:3px;flex:1}
.produk h3{font-size:1.2rem;margin:0}
.ribbon{position:absolute;left:10px;top:10px;display:flex;gap:6px;flex-wrap:wrap}
.bdg{display:inline-block;font-size:.68rem;padding:.12rem .55rem;border-radius:99px;border:1px solid var(--navy-600);color:var(--mu);margin:1px 2px 1px 0;white-space:nowrap}
.bdg.g,.bdg.dupe{border-color:#8a6d1c;color:var(--gold)}
.bdg.gold{background:var(--gold-soft);border-color:var(--gold-3);color:#3b2d07;font-weight:700}
.bdg.merah{background:linear-gradient(135deg,#d92d20,var(--red));border-color:var(--red);color:#fff;font-weight:700}
.bdg.warn{color:#e0a040;border-color:#8a6d1c}
.harga{display:flex;align-items:baseline;gap:8px;flex-wrap:wrap;margin:4px 0}
.harga b{font:700 1.2rem var(--serif);color:var(--gold-2)}
.coret{color:var(--mu);text-decoration:line-through;font-size:.9rem}
.flash{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:6px 0;padding:6px 10px;border-radius:10px;background:linear-gradient(90deg,#3a0f0c,#2a1f08);border:1px solid #b3261e88}
.flash .cd{font:700 .8rem ui-monospace,Menlo,monospace;color:var(--gold-2);letter-spacing:.03em}
.flash.habis{opacity:.5}
.btn-ulas{background:none;border:0;padding:0;color:var(--gold);font-size:.8rem;cursor:pointer;text-align:left}

/* ---------- discovery set ---------- */
.disc{display:flex;gap:18px;justify-content:space-between;align-items:center;flex-wrap:wrap;margin:14px 0 6px;padding:22px 26px;border-color:#d4af3755;
  background:radial-gradient(420px 200px at 100% 0,#d4af3730,transparent 70%),linear-gradient(120deg,#1a2548,#101828)}
.disc h2{margin:.15em 0}.disc p{margin:.2em 0;color:#c9cfdb;max-width:52ch}
.disc .harga b{font-size:1.9rem}
.ds-list{max-height:46vh;overflow:auto;display:grid;gap:6px;margin:10px 0}
.ds-item{display:flex;gap:10px;align-items:center;padding:8px 10px;border:1px solid var(--navy-600);border-radius:10px;cursor:pointer;transition:.2s}
.ds-item:hover{border-color:var(--gold-3)}.ds-item.on{border-color:var(--gold);background:#d4af3716}

/* ---------- slide-over cart ---------- */
#cartOv{position:fixed;inset:0;z-index:39;background:#05080ecc;opacity:0;pointer-events:none;transition:opacity .35s var(--ease);backdrop-filter:blur(2px)}
#cartOv.on{opacity:1;pointer-events:auto}
#cart{position:fixed;top:0;right:0;bottom:0;width:min(460px,100%);z-index:40;background:linear-gradient(180deg,var(--navy-800),var(--navy-900));border-left:1px solid #d4af3744;
  transform:translateX(104%);transition:transform .42s var(--ease);overflow-y:auto;padding:18px;box-shadow:-30px 0 60px -30px #000;visibility:hidden}
#cart.on{transform:none;visibility:visible}
.cart-h{position:sticky;top:-18px;z-index:2;margin:-18px -18px 8px;padding:14px 18px;background:linear-gradient(180deg,var(--navy-800),#141b28ee);border-bottom:1px solid var(--navy-600)}
.item{margin:8px 0}.kosong{padding:22px;text-align:center}

/* ---------- modal / chat / peta ---------- */
#md{position:fixed;inset:0;background:#05080ed9;z-index:60;display:none;overflow:auto;padding:18px;backdrop-filter:blur(3px)}
#md>div{max-width:680px;margin:4vh auto;animation:naik .35s var(--ease)}
.peta{height:260px;border-radius:12px;border:1px solid var(--navy-600);margin:8px 0}
.chat{height:420px;overflow-y:auto;padding:8px}
.bub{max-width:86%;padding:.55rem .8rem;border-radius:14px;margin:5px 0;font-size:.9rem}
.me{background:#3d3213;margin-left:auto;border-bottom-right-radius:4px}.bot{background:var(--navy-700);border-bottom-left-radius:4px}
.thumb-r{width:54px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--navy-600);transition:.2s}.thumb-r:hover{border-color:var(--gold);transform:scale(1.06)}
.ulasan{margin:6px 0;padding:10px}

/* ---------- floating ---------- */
.bar{position:fixed;left:14px;right:14px;bottom:74px;z-index:30;display:none;border-radius:14px}
.fab{position:fixed;right:16px;bottom:16px;z-index:30;padding:.8rem 1.15rem}
footer{max-width:1180px;margin:0 auto;padding:22px 16px 40px;border-top:1px solid #d4af3722;display:flex;gap:12px;justify-content:space-between;align-items:center;flex-wrap:wrap;color:var(--mu)}

/* ---------- responsif & aksesibilitas ---------- */
@media (max-width:640px){.site-head>div{padding:8px 12px}.brand span{display:none}.jam{font-size:.7rem}.disc{padding:18px}.hero-in{border-radius:20px}h2{font-size:1.4rem}.grid{grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:14px}}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
@media print{.site-head,.fab,.bar,#cart,#cartOv{display:none}body{background:#fff;color:#000}}
CSS_STYLE,
        'manifest' => <<<'JSON_MANIFEST'
{
  "name": "Sriwijaya Scent – Unsri Decant Hub",
  "short_name": "Sriwijaya Scent",
  "description": "Butik parfum decant, full bottle, dan preloved di sekitar Universitas Sriwijaya.",
  "lang": "id",
  "id": "./index.php",
  "start_url": "./index.php?utm_source=pwa",
  "scope": "./",
  "display": "standalone",
  "orientation": "portrait",
  "background_color": "#0c1018",
  "theme_color": "#0c1018",
  "categories": ["shopping", "lifestyle"],
  "icons": [
    { "src": "icons/icon-192.png", "sizes": "192x192", "type": "image/png", "purpose": "any" },
    { "src": "icons/icon-512.png", "sizes": "512x512", "type": "image/png", "purpose": "any" },
    { "src": "icons/maskable-512.png", "sizes": "512x512", "type": "image/png", "purpose": "maskable" }
  ],
  "shortcuts": [
    { "name": "AI Scent Advisor", "short_name": "AI Parfum", "url": "./index.php#ai", "icons": [{ "src": "icons/icon-192.png", "sizes": "192x192" }] },
    { "name": "Lacak Pesanan", "short_name": "Lacak", "url": "./index.php#lacak", "icons": [{ "src": "icons/icon-192.png", "sizes": "192x192" }] }
  ]
}
JSON_MANIFEST,
        'sw' => <<<'JS_SW'
/* Service Worker sederhana – hanya meng-cache ASET STATIS.
   Halaman PHP, API, checkout, admin, kurir, dan semua request POST TIDAK pernah di-cache
   (isinya dinamis dan memuat token keamanan). Naikkan VERSI saat CSS di index.php / ikon diubah. */
const VERSI = 'ss-v2';
const STATIS = ['index.php?p=css', 'index.php?p=manifest', 'index.php?p=offline', 'icons/icon-192.png', 'icons/icon-512.png', 'icons/maskable-512.png'];
const BYPASS = /^(admin|kurir|keuangan|checkout|ai)$/;   // nilai ?p= yang dinamis/privat

self.addEventListener('install', e => {
  e.waitUntil(caches.open(VERSI).then(c => c.addAll(STATIS)).then(() => self.skipWaiting()));
});
self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k => k !== VERSI).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});
async function batasi(nama, maks) {
  const c = await caches.open(nama), ks = await c.keys();
  if (ks.length > maks) { await c.delete(ks[0]); batasi(nama, maks); }
}
self.addEventListener('fetch', e => {
  const r = e.request;
  if (r.method !== 'GET') return;
  const u = new URL(r.url);
  if (u.origin !== location.origin || BYPASS.test(u.searchParams.get('p') || '') || u.searchParams.has('aksi')) return;

  // Navigasi halaman: selalu ke jaringan; bila offline tampilkan halaman offline
  if (r.mode === 'navigate') {
    e.respondWith(fetch(r).catch(() => caches.match('index.php?p=offline')));
    return;
  }
  // CSS & manifest: stale-while-revalidate (cepat, tetap segar)
  if (['css', 'manifest'].includes(u.searchParams.get('p'))) {
    e.respondWith(caches.open(VERSI).then(async c => {
      const lama = await c.match(r);
      const baru = fetch(r).then(res => { if (res.ok) c.put(r, res.clone()); return res; }).catch(() => lama);
      return lama || baru;
    }));
    return;
  }
  // Ikon & foto produk/review (nama file acak = tidak pernah berubah): cache-first
  if (/\/icons\//.test(u.pathname) || /\/uploads\/(produk|review)\//.test(u.pathname) || u.searchParams.get('p') === 'offline') {
    e.respondWith(caches.match(r).then(hit => hit || fetch(r).then(res => {
      if (res.ok) { const salin = res.clone(); caches.open(VERSI).then(c => c.put(r, salin)).then(() => batasi(VERSI, 90)); }
      return res;
    })));
  }
});
JS_SW,
        'offline' => <<<'HTML_OFFLINE'
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sedang offline – Sriwijaya Scent</title><meta name="theme-color" content="#0c1018">
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;text-align:center;padding:24px;color:#ebe8df;font:16px/1.6 system-ui,sans-serif;background:radial-gradient(800px 400px at 80% -10%,#1b2a52,transparent 60%),linear-gradient(180deg,#0c1018,#141b28)}
.k{max-width:420px;border:1px solid #d4af3744;border-radius:20px;padding:34px 26px;background:#141b28cc}
.logo{width:64px;height:64px;margin:0 auto 14px;border-radius:50%;display:grid;place-items:center;font:600 1.8rem Georgia,serif;color:#1a1405;background:linear-gradient(135deg,#f0d77a,#d4af37 55%,#a8892a)}
h1{font:600 1.5rem Georgia,serif;color:#d4af37;margin:.2em 0}p{color:#aab3c5}
button{margin-top:14px;border:0;border-radius:99px;padding:.7rem 1.4rem;font-weight:700;color:#1a1405;background:linear-gradient(135deg,#f0d77a,#d4af37);cursor:pointer}
</style></head><body><div class="k"><div class="logo">S</div><h1>Kamu sedang offline</h1>
<p>Katalog, keranjang, dan pelacakan pesanan butuh koneksi internet. Periksa jaringan lalu coba lagi.</p>
<button onclick="location.reload()">Coba lagi</button></div></body></html>
HTML_OFFLINE,
    };
    $etag = '"' . md5($isi) . '"';
    header('Content-Type: ' . $tipe[$p]);
    header('Cache-Control: no-cache');
    header('ETag: ' . $etag);
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);
        exit;
    }
    echo $isi;
    exit;
}

const HALAMAN_VALID = ['', 'admin', 'keuangan', 'kurir', 'checkout', 'ai'];
$hal_req = isset($_GET['p']) && is_string($_GET['p']) ? $_GET['p'] : '';
if (in_array($hal_req, ['css', 'manifest', 'sw', 'offline'], true)) {
    aset_statis($hal_req);
}
if (!in_array($hal_req, HALAMAN_VALID, true)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}
define('HALAMAN', $hal_req);
unset($hal_req);

// ============================================================================
// 2. KONEKSI & FUNGSI BERSAMA  (dulu koneksi.php)
// ============================================================================
/**
 * koneksi.php – konfigurasi PDO MySQL + fungsi bersama (harga, ongkir, jam aktif, upload, CSRF).
 * Dipakai oleh semua file lain. Sesuaikan DB_* di bawah dengan server Anda.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'sriwijaya_scent';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

// ---- Aturan bisnis ----
const TOKO_NAMA = 'Pindang Umak, Bukit Kecil, Palembang';
const TOKO_LAT = -2.9909;
const TOKO_LNG = 104.7465;
const JAM_BUKA = 9;                // 09:00 WIB
const JAM_TUTUP = 16;              // 16:00 WIB
const ONGKIR_GRATIS_KM = 5.0;      // <= 5 km gratis
const ONGKIR_FLAT = 5000;          // > 5 km: tambah Rp 5.000
const DISKON_BELANJA_MIN = 100000; // subtotal decant > Rp 100.000
const DISKON_BELANJA_NILAI = 5000; // otomatis potong Rp 5.000
const BONUS_MIN = 250000;          // subtotal decant > Rp 250.000 = bonus 2 decant 2 ml
const KECEPATAN_KURIR_KMH = 25.0;  // dasar perhitungan ETA
const FAKTOR_JALAN = 1.3;          // jarak garis lurus x 1.3 = perkiraan jarak jalan
const METODE_BAYAR = [
    'Transfer Bank (BCA / Mandiri / BRI)',
    'QRIS / E-Wallet (DANA, OVO, GoPay, ShopeePay)',
    'COD',
    'Google Checkout / Google Pay',
];
const BOTOL = [
    ['nama' => 'Botol Kaca Standar', 'biaya' => 0],
    ['nama' => 'Upgrade Travel Spray Kaca Tebal', 'biaya' => 3000],
    ['nama' => 'Upgrade Botol Metal Putar / Lipstick Luxury', 'biaya' => 5000],
];
const TIER_HARGA = [
    'A' => [1 => 25000, 2 => 41000, 3 => 48000, 5 => 75000, 10 => 180000, 15 => 280000],
    'B' => [1 => 12000, 2 => 22000, 3 => 30000, 5 => 50000, 10 => 110000, 15 => 150000],
    'C' => [1 => 10000, 2 => 18000, 3 => 26000, 5 => 42000, 10 => 90000, 15 => 130000],
    'D' => [1 => 8000, 2 => 15000, 3 => 20000, 5 => 30000, 10 => 75000, 15 => 100000],
];
const SEMPROT = [
    1 => '≈ 12–15x semprot · Coba wangi 2–3 hari', 2 => '≈ 25–30x semprot · Pakai ±1 minggu',
    3 => '≈ 40–45x semprot · Pakai ±10 hari', 5 => '≈ 70–75x semprot · Pakai 2–3 minggu',
    10 => '≈ 140–150x semprot · Pakai >1 bulan', 15 => '≈ 210x semprot · Travel size awet',
];

const DISCOVERY_TIER = ['C', 'D']; // Discovery Set hanya untuk parfum lokal (Tier C & D)

date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $env = getenv('SS_DSN'); // hanya untuk pengujian otomatis; kosongkan di produksi
    $dsn = $env ?: sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $pdo = new PDO($dsn, $env ? null : DB_USER, $env ? null : DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

// ---------------------------------------------------------------- umum
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function rp($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function json_out(array $d, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function redirect(string $url): never { header('Location: ' . $url); exit; }
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_ok(): bool
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    return is_string($t) && $t !== '' && hash_equals($_SESSION['csrf'] ?? '', $t);
}
function csrf_wajib(bool $json = false): void
{
    if (!csrf_ok()) {
        if ($json) {
            json_out(['ok' => false, 'err' => 'Sesi kedaluwarsa. Muat ulang halaman.'], 419);
        }
        http_response_code(419);
        exit('Token keamanan tidak valid. Muat ulang halaman.');
    }
}
function user_login(string $role): ?array
{
    $id = $_SESSION[$role . '_id'] ?? null;
    if (!$id) {
        return null;
    }
    $st = db()->prepare('SELECT * FROM users WHERE id = ? AND role = ? AND aktif = 1');
    $st->execute([$id, $role]);
    return $st->fetch() ?: null;
}
/** Proses form login; return pesan error atau null. */
function proses_login(string $role): ?string
{
    csrf_wajib();
    $st = db()->prepare('SELECT * FROM users WHERE username = ? AND role = ? AND aktif = 1');
    $st->execute([trim((string)($_POST['username'] ?? '')), $role]);
    $u = $st->fetch();
    if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION[$role . '_id'] = (int)$u['id'];
        redirect('index.php?p=' . HALAMAN);
    }
    usleep(600000);
    return 'Username atau password salah.';
}
function logout_role(string $role): never
{
    unset($_SESSION[$role . '_id']);
    redirect('index.php?p=' . HALAMAN);
}

// ---------------------------------------------------------- pengaturan
function pengaturan(): array
{
    static $c = null;
    if ($c === null) {
        $c = db()->query('SELECT * FROM pengaturan WHERE id = 1')->fetch() ?: [
            'nama_toko' => 'Sriwijaya Scent', 'wa_admin' => '', 'instagram_url' => '', 'shopee_url' => '',
            'rekening_teks' => '', 'min_belanja' => 15000, 'min_qty' => 1, 'max_km' => 25, 'discovery_harga' => 60000, 'discovery_aktif' => 1,
        ];
    }
    return $c;
}

// ------------------------------------------------- jam aktif pengiriman
function jam_status(?DateTimeInterface $now = null): array
{
    $now = $now ?: new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    $jam = (int)$now->format('G') + (int)$now->format('i') / 60;
    $aktif = $jam >= JAM_BUKA && $jam < JAM_TUTUP;
    return [
        'aktif' => $aktif,
        'teks' => $aktif
            ? '🟢 Jam Aktif Pengiriman (09:00–16:00 WIB) — Pesanan langsung diantar hari ini'
            : '🕒 Di Luar Jam Aktif Kirim (09:00–16:00 WIB) — Pesanan ditampung & dikirim besok jam 09:00',
        'wib' => $now->format('H:i'),
    ];
}

// ------------------------------------------------------ jarak & ongkir
function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $r = 6371.0088;
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
    return 2 * $r * asin(min(1, sqrt($a)));
}
function hitung_ongkir(float $km): int { return $km <= ONGKIR_GRATIS_KM ? 0 : ONGKIR_FLAT; }
function hitung_eta(float $kmLurus): int
{
    return (int)ceil(($kmLurus * FAKTOR_JALAN) / KECEPATAN_KURIR_KMH * 60) + 2;
}

// --------------------------------------------------------------- produk
function json_arr($v): array
{
    $d = is_string($v) ? json_decode($v, true) : $v;
    return is_array($d) ? $d : [];
}
function muat_produk(): array
{
    $rows = db()->query('SELECT * FROM produk ORDER BY id')->fetchAll();
    foreach ($rows as &$p) {
        foreach (['vibe', 'notes', 'lingkungan', 'gender', 'ukuran', 'harga_custom'] as $k) {
            $p[$k] = json_arr($p[$k] ?? '[]');
        }
        $p['ukuran'] = array_map('intval', $p['ukuran']);
        foreach (['id', 'harga_fb', 'stok_ml', 'modal_per_ml', 'modal_fb', 'time_est', 'fb_aktif', 'sold_out', 'sealed', 'preloved', 'harga_flash_sale'] as $k) {
            $p[$k] = (int)$p[$k];
        }
        $p['hype'] = (float)$p['hype'];
    }
    return $rows;
}
/** Harga ukuran baku (tabel tier x hype, atau harga custom Admin). 0 bila ukuran itu tidak punya harga. */
function harga_titik(array $p, int $ml): int
{
    $c = $p['harga_custom'] ?? [];
    if (isset($c[(string)$ml]) && (int)$c[(string)$ml] > 0) {
        return (int)$c[(string)$ml];
    }
    $tbl = TIER_HARGA[$p['tier']] ?? TIER_HARGA['C'];
    return (int)(round(($tbl[$ml] ?? 0) * (float)$p['hype'] / 1000) * 1000);
}
/** Titik harga ukuran baku yang dijual produk ini: ml => harga normal (urut naik). */
function titik_harga(array $p): array
{
    $out = [];
    foreach ($p['ukuran'] as $u) {
        $u = (int)$u;
        if ($u > 0 && ($h = harga_titik($p, $u)) > 0) { $out[$u] = $h; }
    }
    ksort($out);
    return $out;
}
/**
 * Harga dasar per 1 ml: diambil dari (harga 10 ml / 10) sesuai Tier produk (atau harga custom 10 ml).
 * Jika produk tidak punya ukuran decant sama sekali (kosong), mengembalikan 0.
 */
function harga_per_ml_dasar(array $p): float
{
    $c = $p['harga_custom'] ?? [];
    if (isset($c['10']) && (int)$c['10'] > 0) {
        return (int)$c['10'] / 10;
    }
    if (empty($p['ukuran'])) {
        return 0.0;
    }
    $tbl = TIER_HARGA[$p['tier']] ?? TIER_HARGA['C'];
    $h10 = round(($tbl[10] ?? 0) * (float)$p['hype'] / 1000) * 1000;
    return $h10 > 0 ? $h10 / 10 : 0.0;
}
/** Batas bawah ml yang boleh dipilih pembeli (1 ml jika produk dijual decant). */
function ml_min(array $p): int
{
    return harga_per_ml_dasar($p) > 0 ? 1 : 0;
}
/** Batas atas ml: maksimal 50 ml, dibatasi sisa cairan. 0 = tidak bisa dibeli per ml. */
function ml_maks(array $p): int
{
    if ($p['sold_out'] || harga_per_ml_dasar($p) <= 0) {
        return 0;
    }
    $maks = min(50, (int)$p['stok_ml']);
    return $maks >= 1 ? $maks : 0;
}
function ml_valid(array $p, int $ml): bool
{
    $mx = ml_maks($p);
    return $mx > 0 && $ml >= 1 && $ml <= $mx;
}
/**
 * Harga decant untuk 1–50 ml: (harga 10 ml / 10) * ml.
 */
function harga_ukuran(array $p, int $ml): int
{
    if ($ml <= 0) {
        return 0;
    }
    $perMl = harga_per_ml_dasar($p);
    if ($perMl <= 0) {
        return 0;
    }
    return (int)round($perMl * $ml);
}
function harga_fb(array $p): int
{
    $c = $p['harga_custom'] ?? [];
    return isset($c['FB']) && (int)$c['FB'] > 0 ? (int)$c['FB'] : (int)$p['harga_fb'];
}
/** Ukuran yang bisa dibeli: angka ml (1..ml_maks) dan 'FB'. */
function ukuran_tersedia(array $p): array
{
    if ($p['sold_out']) {
        return [];
    }
    $out = [];
    $mx = ml_maks($p);
    for ($ml = 1; $ml <= $mx; $ml++) {
        if (harga_ukuran($p, $ml) > 0) {
            $out[] = $ml;
        }
    }
    if ($p['fb_aktif'] && harga_fb($p) > 0) {
        $out[] = 'FB';
    }
    return $out;
}
function harga_referensi(array $p): int
{
    $ml = array_values(array_filter(ukuran_tersedia($p), 'is_int'));
    if (!$ml) {
        return 0;
    }
    return harga_efektif($p, in_array(5, $ml, true) ? 5 : (in_array(3, $ml, true) ? 3 : $ml[0]));
}

// ------------------------------------------------------ flash sale & discovery set
/** Flash sale aktif bila harga promo diisi dan waktu sekarang (WIB) < batas_flash_sale. */
function flash_aktif(array $p): bool
{
    return (int)($p['harga_flash_sale'] ?? 0) > 0 && !empty($p['batas_flash_sale']) && (string)$p['batas_flash_sale'] > date('Y-m-d H:i:s');
}
function flash_sisa_detik(array $p): int
{
    return flash_aktif($p) ? max(0, strtotime((string)$p['batas_flash_sale']) - time()) : 0;
}
/** Ukuran acuan promo: 10 ml bila ada, lalu 5 ml, jika tidak ukuran terkecil. */
function ukuran_acuan(array $p): int
{
    return in_array(10, $p['ukuran'], true) ? 10 : (in_array(5, $p['ukuran'], true) ? 5 : (int)min($p['ukuran'] ?: [1]));
}
/**
 * Harga yang DIBAYAR pembeli. Harga flash sale = harga promo untuk ukuran acuan;
 * ukuran lain mendapat potongan dengan persentase yang sama. Full Bottle tidak ikut promo.
 */
function harga_efektif(array $p, int $ml): int
{
    $normal = harga_ukuran($p, $ml);
    if ($ml <= 0 || !flash_aktif($p)) {
        return $normal;
    }
    $acuan = harga_ukuran($p, ukuran_acuan($p));
    $promo = (int)$p['harga_flash_sale'];
    if ($acuan <= 0 || $promo >= $acuan) {
        return $normal;
    }
    return max(1000, (int)(round($normal * $promo / $acuan / 1000) * 1000));
}
/** Parfum yang boleh dipilih untuk Paket Discovery Set: Tier C/D (lokal) dan tersedia dalam ukuran 2 ml. */
function discovery_layak(array $p): bool
{
    return in_array($p['tier'], DISCOVERY_TIER, true) && !$p['preloved'] && !$p['sealed'] && in_array(2, ukuran_tersedia($p), true);
}
/** Teks baris item pesanan (produk biasa atau Discovery Set). */
function item_label(array $i): string
{
    if (($i['tipe'] ?? 'produk') === 'discovery') {
        $n = array_map(fn($x) => $x['nama'] ?? '', json_arr($i['detail_json'] ?? '[]'));
        return 'Paket Discovery Set (3 × 2 ml): ' . implode(', ', $n);
    }
    return $i['nama_snapshot'] . ' (' . ((int)$i['ukuran_ml'] ? (int)$i['ukuran_ml'] . ' ml' : 'Full Bottle') . ')';
}

// --------------------------------------------------------------- upload
function simpan_upload(?array $f, string $sub, int $maxByte = 3145728): ?string
{
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > $maxByte) {
        throw new RuntimeException('Upload gagal atau file lebih dari ' . round($maxByte / 1048576) . ' MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) {
        throw new RuntimeException('Format file harus JPG, PNG, atau WEBP.');
    }
    $dir = __DIR__ . '/uploads/' . $sub;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Folder upload tidak bisa dibuat.');
    }
    $nama = bin2hex(random_bytes(10)) . '.' . $ext;
    $ok = is_uploaded_file($f['tmp_name']) ? move_uploaded_file($f['tmp_name'], "$dir/$nama") : copy($f['tmp_name'], "$dir/$nama");
    if (!$ok) {
        throw new RuntimeException('File tidak bisa disimpan.');
    }
    return "uploads/$sub/$nama";
}
function kode_order(PDO $db): string
{
    do {
        $k = 'SS-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $st = $db->prepare('SELECT 1 FROM pesanan WHERE kode = ?');
        $st->execute([$k]);
    } while ($st->fetchColumn());
    return $k;
}
const STATUS_LABEL = [1 => 'Menunggu Konfirmasi Pembayaran', 2 => 'Admin Sedang Meracik Decant', 3 => 'Pengirim Sedang di Jalan', 4 => 'Pesanan Selesai & Bukti Diterima', 9 => 'Pesanan Ditolak'];
function wa_link(string $no, string $teks = ''): string
{
    $no = preg_replace('/\D/', '', $no);
    if (str_starts_with($no, '0')) {
        $no = '62' . substr($no, 1);
    }
    return 'https://wa.me/' . $no . ($teks !== '' ? '?text=' . rawurlencode($teks) : '');
}
function ikon_ig(): string { return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>'; }
function ikon_shopee(): string { return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8a3 3 0 0 1 6 0"/></svg>'; }

// ------------------------------------------------------ tata letak panel (admin / keuangan / kurir)
function panel_awal(string $judul, string $nav = '', bool $peta = false): void
{
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . h($judul) . '</title>';
    if ($peta) {
        echo '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">';
    }
    echo '<style>:root{--bg:#0c1018;--cd:#141b28;--bd:#26324a;--tx:#ebe8df;--mu:#8e99ad;--g:#d4af37;color-scheme:dark}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--tx);font:14px/1.5 system-ui,Segoe UI,sans-serif}'
        . 'a{color:var(--g)}h1,h2,h3{font-family:Georgia,serif;margin:.3em 0}.mu{color:var(--mu)}.kecil{font-size:.8rem}main{max-width:1150px;margin:0 auto;padding:12px 14px 60px}'
        . '.top{display:flex;gap:6px;flex-wrap:wrap;align-items:center;padding:10px 14px;border-bottom:1px solid var(--bd);position:sticky;top:0;background:var(--bg);z-index:5}.top a{text-decoration:none;border:1px solid var(--bd);border-radius:8px;padding:.3rem .7rem;color:var(--tx)}.top a.on,.top a:hover{border-color:var(--g);color:var(--g)}'
        . '.card{background:var(--cd);border:1px solid var(--bd);border-radius:10px;padding:12px;margin:10px 0}.grid{display:grid;gap:12px;grid-template-columns:repeat(auto-fill,minmax(300px,1fr))}.row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.rr{display:flex;justify-content:space-between;gap:8px}'
        . '.btn{background:var(--g);color:#1a1405;border:0;border-radius:8px;padding:.45rem .85rem;font-weight:600;cursor:pointer}.btn.r{background:#b3261e;color:#fff}.btn2{background:none;color:var(--tx);border:1px solid var(--bd);border-radius:8px;padding:.3rem .65rem;cursor:pointer}'
        . 'input,select,textarea{width:100%;background:#0c1018;color:var(--tx);border:1px solid var(--bd);border-radius:8px;padding:.4rem .6rem;font:inherit}input[type=checkbox],input[type=radio]{width:auto}label{display:block;font-size:.78rem;color:var(--mu)}'
        . '.bdg{display:inline-block;font-size:.7rem;padding:.1rem .5rem;border-radius:99px;border:1px solid var(--bd);color:var(--mu)}.ok{color:#8ee6ae}.bad{color:#ff8a80}.flash{background:#12301f;border:1px solid #2e7d4f;color:#8ee6ae;padding:8px 12px;border-radius:8px;margin:8px 0}.flash.e{background:#3a1512;border-color:#8a3030;color:#ff8a80}'
        . '.peta{height:300px;border-radius:10px;border:1px solid var(--bd);margin:8px 0}table{width:100%;border-collapse:collapse}th,td{border-bottom:1px solid var(--bd);padding:6px;text-align:left;vertical-align:top}.thumb{width:56px;height:56px;object-fit:cover;border-radius:6px;background:var(--bd)}'
        . '@media print{.top,.btn,.btn2{display:none}body{background:#fff;color:#000}.card{border-color:#999;background:#fff}}</style></head><body>';
    echo '<div class="top"><b style="color:var(--g)">Sriwijaya Scent</b>' . $nav . '</div><main>';
    if (!empty($_SESSION['flash'])) {
        [$tipe, $msg] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="flash' . ($tipe === 'e' ? ' e' : '') . '">' . h($msg) . '</div>';
    }
}
function panel_akhir(): void { echo '</main></body></html>'; }
function flash(string $msg, string $tipe = 'ok'): void { $_SESSION['flash'] = [$tipe, $msg]; }
function form_login(string $judul, ?string $err): void
{
    panel_awal($judul);
    echo '<div class="card" style="max-width:360px;margin:40px auto"><h2>' . h($judul) . '</h2>' . ($err ? '<div class="flash e">' . h($err) . '</div>' : '')
        . '<form method="post"><input type="hidden" name="aksi" value="login"><input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">'
        . '<label>Username</label><input name="username" autocomplete="username" required><label style="margin-top:8px">Password</label><input type="password" name="password" autocomplete="current-password" required>'
        . '<button class="btn" style="width:100%;margin-top:12px">Masuk</button></form><p class="kecil mu"><a href="index.php">← Kembali ke toko</a></p></div>';
    panel_akhir();
}

// ============================================================================
// 3. AI SCENT ADVISOR – pustaka + endpoint ?p=ai  (dulu ai_advisor.php)
// ============================================================================
/**
 * index.php?p=ai – AI Scent Advisor (Strict Multi-Token Matcher), port dari versi JavaScript.
 *  - Dipakai sebagai pustaka oleh index.php (filter katalog = hasil yang sama dengan AI)
 *  - Dipanggil langsung sebagai endpoint JSON:  POST index.php?p=ai  {"q":"fresh nanas"}
 *
 * Aturan inti:
 *  1. Setiap NOTE spesifik yang disebut pengguna WAJIB ada di parfum (logika AND).
 *  2. VIBE (karakter umum) juga wajib; kalau tidak ada yang cocok, sistem memberi tahu dan
 *     menawarkan tombol "hapus kriteria" (tidak pernah melonggarkan diam-diam).
 *  3. Waktu: pencarian siang menyingkirkan parfum Night (dan sebaliknya); spesialis waktu
 *     selalu diurutkan di atas All-rounder.
 *  4. Skor: note +12, vibe +5, spesialis waktu +6, lingkungan +4, gender +4, versatility +2.
 */
const AI_VIBE_DEF=[['fresh','Fresh',['fresh','segar']],['sweet','Sweet',['sweet','manis']],['warm','Warm',['warm','hangat']],['clean','Clean',['clean','bersih']],['powdery','Powdery',['powdery','bedak']],['aquatic','Aquatic',['aquatic']],['sporty','Sporty',['sporty','olahraga']],['creamy','Creamy',['creamy']],['smoky','Smoky',['smoky','asap']],['woody','Woody',['woody','kayu']],['floral','Floral',['floral','bunga']],['fruity','Fruity',['fruity','buah']],['gourmand','Gourmand',['gourmand','dessert']],['spicy','Spicy',['spicy','rempah','pedas']],['musky','Musky',['musky']]];
const AI_NOTE_DEF=[['pineapple','Pineapple',['nanas','pineapple']],['mango','Mango',['mangga','mango']],['apple','Apple',['apel','apple']],['green apple','Green Apple',['apel hijau','green apple']],['coconut','Coconut',['kelapa','coconut']],['banana','Banana',['pisang','banana']],['berries','Berries',['berries','beri','red berries']],['peach','Peach',['persik','peach']],['plum','Plum',['plum']],['fig','Fig',['fig','ara']],['blackcurrant','Blackcurrant',['blackcurrant','kismis hitam']],['raspberry','Raspberry',['raspberry','frambos']],['bergamot','Bergamot',['bergamot']],['grapefruit','Grapefruit',['grapefruit','jeruk bali']],['lemon','Lemon',['lemon']],['lime','Lime',['lime','jeruk nipis']],['mandarin','Mandarin',['mandarin','jeruk mandarin']],['orange','Orange',['orange','jeruk']],['citron','Citron',['citron']],['jasmine','Jasmine',['jasmine','melati']],['rose','Rose',['rose','mawar']],['tuberose','Tuberose',['tuberose','sedap malam']],['lily','Lily',['lily','bunga lily','white lily']],['lavender','Lavender',['lavender']],['orange blossom','Orange Blossom',['orange blossom','bunga jeruk']],['ylang-ylang','Ylang-ylang',['ylang-ylang','ylang ylang','ylang']],['neroli','Neroli',['neroli']],['orchid','Orchid',['orchid','anggrek']],['vanilla','Vanilla',['vanilla','vanila']],['pistachio','Pistachio',['pistachio','kacang pistachio']],['coffee','Coffee',['coffee','kopi','latte']],['caramel','Caramel',['caramel','karamel']],['honey','Honey',['honey','madu']],['hazelnut','Hazelnut',['hazelnut']],['chocolate','Chocolate',['chocolate','cokelat','coklat']],['tonka','Tonka',['tonka']],['tea','Tea',['tea','teh']],['black tea','Black Tea',['black tea','teh hitam']],['green tea','Green Tea',['green tea','teh hijau']],['ginger','Ginger',['ginger','jahe']],['cinnamon','Cinnamon',['cinnamon','kayu manis']],['clove','Clove',['clove','cengkeh']],['cardamom','Cardamom',['cardamom','kapulaga']],['black pepper','Black Pepper',['black pepper','lada hitam','pepper','lada']],['turmeric','Turmeric',['turmeric','kunyit']],['sandalwood','Sandalwood',['sandalwood','cendana','kayu cendana']],['cedarwood','Cedarwood',['cedarwood','cedar','kayu cedar']],['oud','Oud',['oud','gaharu']],['vetiver','Vetiver',['vetiver']],['patchouli','Patchouli',['patchouli','nilam']],['oakmoss','Oakmoss',['oakmoss']],['amberwood','Amberwood',['amberwood']],['tobacco','Tobacco',['tobacco','tembakau']],['amber','Amber',['amber']],['musk','Musk',['musk']],['ambroxan','Ambroxan',['ambroxan']],['suede','Suede',['suede']],['mint','Mint',['mint']],['sage','Sage',['sage','clary sage']],['galbanum','Galbanum',['galbanum']],['labdanum','Labdanum',['labdanum']],['birch','Birch',['birch']]];
const AI_CTX_DEF=[[['siang','pagi','daytime','day','jogging'],['k'=>'time','v'=>'day']],[['kuliah','kampus','panas'],['k'=>'time','v'=>'day','env'=>'outdoor']],[['kantor','office'],['k'=>'time','v'=>'day','env'=>'indoor']],[['malam','night','nighttime','clubbing','party','nongkrong'],['k'=>'time','v'=>'night']],[['ngedate','date','kencan','dinner','romantis'],['k'=>'time','v'=>'night','env'=>'indoor']],[['sore','afternoon'],['k'=>'time','v'=>'sore']],[['cowok','cowo','pria','laki-laki','laki','men','man','masculine','maskulin','male'],['k'=>'gender','v'=>'masculine']],[['cewek','cewe','wanita','perempuan','women','woman','feminine','feminin','female'],['k'=>'gender','v'=>'feminine']],[['unisex'],['k'=>'gender','v'=>'unisex']],[['indoor','ac','ruangan','mall'],['k'=>'env','v'=>'indoor']],[['outdoor','motor','luar ruangan'],['k'=>'env','v'=>'outdoor']],[['versatile','versatil','serbaguna','fleksibel','segala cuaca','allround','all-round','all round'],['k'=>'vs','v'=>'high']],[['dupe','clone','kw','mirip','inspired','alternatif'],['k'=>'flag','v'=>'dupe']],[['murah','hemat','budget','terjangkau','irit','mahasiswa','pelajar'],['k'=>'flag','v'=>'cheap']],[['premium','niche','luxury','eksklusif','mahal'],['k'=>'flag','v'=>'premium']],[['tahan lama','awet','longlasting','long lasting','projection','nendang'],['k'=>'flag','v'=>'long']],[['preloved','bekas','second','segel','sealed'],['k'=>'flag','v'=>'pre']]];
const AI_STOP=['parfum','parfume','perfume','fragrance','scent','wangi','aroma','yang','untuk','buat','utk','yg','dengan','dan','atau','di','ke','dari','ada','apa','ya','nih','dong','mau','cari','carikan','rekomendasi','rekomendasikan','tolong','paling','terbaik','bagus','enak','for','the','a','an','with','and','or','of','in','to','me','my','i','want','need','looking','recommend','recommendation','that','is','are','kayak','seperti','sama','aku','saya','kamu','dipakai','pakai','cocok','bisa','banget','sekali','juga','tapi'];
const AI_NOTE_PARENT = ['black tea' => 'tea', 'green tea' => 'tea']; // "tea" mencakup black/green tea; apple != green apple
const AI_NEG = ['tanpa', 'without', 'non'];
const AI_VSLV = ['sangat tinggi' => 4, 'tinggi' => 3, 'menengah-tinggi' => 2, 'menengah' => 1, 'rendah-menengah' => 0];
const AI_SLOT = ['day' => '☀️ Day (siang)', 'night' => '🌙 Night (malam)', 'all' => '🔄 All-rounder'];

function &ai_kamus(): array
{
    static $k = null;
    if ($k === null) {
        $k = ['alias' => [], 'note' => [], 'vibe' => [], 'stop' => AI_STOP];
        foreach (AI_VIBE_DEF as [$id, $l, $al]) {
            $k['vibe'][$id] = $l;
            foreach ($al as $a) { $k['alias'][$a][] = ['k' => 'vibe', 'id' => $id]; }
        }
        foreach (AI_NOTE_DEF as [$id, $l, $al]) {
            $k['note'][$id] = $l;
            foreach ($al as $a) { $k['alias'][$a][] = ['k' => 'note', 'id' => $id]; }
        }
        foreach (AI_CTX_DEF as [$al, $e]) {
            foreach ($al as $a) { $k['alias'][$a][] = $e; }
        }
    }
    return $k;
}
/** Daftarkan notes buatan Admin (di luar kamus) agar ikut bisa dicari. */
function ai_register_custom(array $produk): void
{
    $k = &ai_kamus();
    foreach ($produk as $p) {
        foreach ($p['notes'] as $id) {
            if (!isset($k['note'][$id])) {
                $k['note'][$id] = ucwords($id);
                $k['alias'][$id][] = ['k' => 'note', 'id' => $id];
            }
        }
    }
}
function ai_label_note(string $id): string { return ai_kamus()['note'][$id] ?? ucwords($id); }
function ai_label_vibe(string $id): string { return ai_kamus()['vibe'][$id] ?? ucwords($id); }

function ai_norm(string $s): string
{
    return str_replace(['(', ')'], '', str_replace('louis vuitton', 'lv', mb_strtolower($s)));
}
function ai_tokens(string $q): array
{
    $q = preg_replace('/[^a-z0-9\x{00c0}-\x{024f}\-\s]/u', ' ', mb_strtolower($q)) ?? '';
    return array_values(array_filter(preg_split('/\s+/u', $q) ?: [], fn($t) => $t !== ''));
}
/** Pemindai frasa terpanjang-dulu (maks 3 kata) + negasi "tanpa". */
function ai_scan(array $tk): array
{
    $K = &ai_kamus();
    $r = ['notes' => [], 'vibes' => [], 'ctx' => [], 'unk' => [], 'negN' => [], 'negV' => []];
    $i = 0; $n = count($tk); $neg = false;
    while ($i < $n) {
        if (in_array($tk[$i], AI_NEG, true)) { $neg = true; $i++; continue; }
        $hit = false;
        for ($len = min(3, $n - $i); $len >= 1 && !$hit; $len--) {
            $ph = implode(' ', array_slice($tk, $i, $len));
            if (isset($K['alias'][$ph])) {
                foreach ($K['alias'][$ph] as $e) {
                    if ($e['k'] === 'note') {
                        $key = $neg ? 'negN' : 'notes';
                        if (!in_array($e['id'], $r[$key], true)) { $r[$key][] = $e['id']; }
                    } elseif ($e['k'] === 'vibe') {
                        $key = $neg ? 'negV' : 'vibes';
                        if (!in_array($e['id'], $r[$key], true)) { $r[$key][] = $e['id']; }
                    } elseif (!$neg) {
                        $r['ctx'][] = $e;
                    }
                }
                $i += $len; $hit = true;
            }
        }
        if (!$hit) {
            if (!$neg && !in_array($tk[$i], $K['stop'], true)) { $r['unk'][] = $tk[$i]; }
            $i++;
        }
        $neg = false;
    }
    return $r;
}
function ai_parse(string $q): array
{
    $s = mb_strtolower($q); $bud = 0;
    if (preg_match('/(\d{2,3})\s*(?:rb|ribu|k)\b/u', $s, $m)) {
        $bud = (int)$m[1] * 1000; $s = str_replace($m[0], ' ', $s);
    } elseif (preg_match('/rp\.?\s*([\d.]+)/u', $s, $m)) {
        $bud = (int)str_replace('.', '', $m[1]); $s = str_replace($m[0], ' ', $s);
    }
    $r = ai_scan(ai_tokens($s));
    $c = ['notes' => $r['notes'], 'vibes' => $r['vibes'], 'negN' => $r['negN'], 'negV' => $r['negV'], 'unk' => $r['unk'],
        'bud' => $bud, 'time' => [], 'env' => [], 'gender' => '', 'vs' => '', 'flags' => []];
    foreach ($r['ctx'] as $x) {
        if ($x['k'] === 'time') { $c['time'][$x['v']] = true; }
        if (isset($x['env'])) { $c['env'][$x['env']] = true; }
        if ($x['k'] === 'env') { $c['env'][$x['v']] = true; }
        if ($x['k'] === 'gender') { $c['gender'] = $x['v']; }
        if ($x['k'] === 'vs') { $c['vs'] = $x['v']; }
        if ($x['k'] === 'flag') { $c['flags'][$x['v']] = true; }
    }
    if ($bud) { $c['flags']['cheap'] = true; }
    $c['day'] = isset($c['time']['day']);
    $c['night'] = isset($c['time']['night']);
    return $c;
}

// ------------------------------------------------------------ data produk
function ai_pnotes(array $p): array
{
    $s = array_flip($p['notes']);
    foreach ($p['notes'] as $n) { if (isset(AI_NOTE_PARENT[$n])) { $s[AI_NOTE_PARENT[$n]] = 1; } }
    return $s;
}
function ai_has_note(array $p, string $id): bool { return isset(ai_pnotes($p)[$id]); }
function ai_has_vibe(array $p, string $id): bool { return in_array($id, $p['vibe'], true); }
function ai_gender_ok(array $p, string $g): bool
{
    return in_array($g, $p['gender'], true) || ($g !== 'unisex' && in_array('unisex', $p['gender'], true));
}
function ai_name_text(array $p): string
{
    return ai_norm($p['brand'] . ' ' . $p['nama'] . ' ' . preg_replace('/\(.*?\)/u', '', (string)$p['dupe']));
}
function ai_token_hit(string $text, string $t): bool
{
    return (bool)preg_match('/(^|[^a-z0-9])' . preg_quote($t, '/') . '/u', $text);
}
function ai_name_hit(array $p, string $t): bool { return ai_token_hit(ai_name_text($p), $t); }
function ai_vs_level(array $p): int
{
    $r = mb_strtolower((string)$p['vs_raw']);
    return AI_VSLV[$r] ?? ['high' => 3, 'medium' => 1, 'low' => 0][$p['versatility']] ?? 0;
}
function ai_vs_text(array $p): string
{
    return $p['vs_raw'] !== '' ? $p['vs_raw'] : ['high' => 'Tinggi', 'medium' => 'Menengah', 'low' => 'Rendah'][$p['versatility']];
}
function ai_slot_ok(array $p, array $c): bool
{
    return !($c['day'] && !$c['night'] && $p['time_slot'] === 'night') && !($c['night'] && !$c['day'] && $p['time_slot'] === 'day');
}
/** Filter katalog (Search Bar) memakai parser yang sama dengan AI. */
function ai_cat_hit(array $p, array $c): bool
{
    foreach ($c['notes'] as $n) { if (!ai_has_note($p, $n)) { return false; } }
    foreach ($c['vibes'] as $v) { if (!ai_has_vibe($p, $v)) { return false; } }
    foreach ($c['negN'] as $n) { if (ai_has_note($p, $n)) { return false; } }
    foreach ($c['negV'] as $v) { if (ai_has_vibe($p, $v)) { return false; } }
    if ($c['gender'] !== '' && !ai_gender_ok($p, $c['gender'])) { return false; }
    if (!ai_slot_ok($p, $c)) { return false; }
    if ($c['env'] && !array_intersect(array_keys($c['env']), $p['lingkungan'])) { return false; }
    if (isset($c['flags']['dupe']) && $p['dupe'] === '') { return false; }
    $aroma = ai_norm((string)$p['aroma_teks']);
    foreach ($c['unk'] as $t) {
        if (!ai_name_hit($p, $t) && !ai_token_hit($aroma, $t)) { return false; }
    }
    return true;
}
/** Normalisasi teks admin -> id vibe (kembalikan juga kata yang tidak dikenali). */
function ai_vibe_ids(string $text): array
{
    $ids = []; $warn = [];
    foreach (preg_split('/[,\/]/u', $text) ?: [] as $seg) {
        $seg = trim($seg);
        if ($seg === '') { continue; }
        $r = ai_scan(ai_tokens($seg));
        if ($r['vibes']) { foreach ($r['vibes'] as $v) { if (!in_array($v, $ids, true)) { $ids[] = $v; } } }
        else { $warn[] = $seg; }
    }
    return [$ids, $warn];
}
/** Normalisasi teks admin -> id notes. Notes di luar kamus disimpan apa adanya (huruf kecil). */
function ai_notes_ids(string $text): array
{
    $notes = []; $vibeExtra = [];
    foreach (explode(',', $text) as $seg) {
        $seg = trim($seg);
        if ($seg === '') { continue; }
        $r = ai_scan(ai_tokens($seg));
        if ($r['notes']) { foreach ($r['notes'] as $n) { if (!in_array($n, $notes, true)) { $notes[] = $n; } } }
        elseif ($r['vibes']) { foreach ($r['vibes'] as $v) { $vibeExtra[] = $v; } }
        else { $id = mb_strtolower(preg_replace('/\s+/u', ' ', $seg)); if (!in_array($id, $notes, true)) { $notes[] = $id; } }
    }
    return [$notes, $vibeExtra];
}

// ------------------------------------------------------------ mesin AI
function ai_crit_q(array $c, string $omit, array $known): string
{
    $p = [];
    foreach ($c['notes'] as $n) { if ($omit !== 'n:' . $n) { $p[] = $n; } }
    foreach ($c['vibes'] as $v) { if ($omit !== 'v:' . $v) { $p[] = $v; } }
    if ($omit !== 't') { if ($c['day'] && !$c['night']) { $p[] = 'siang'; } elseif ($c['night'] && !$c['day']) { $p[] = 'malam'; } }
    if ($c['env']) { $p[] = implode(' ', array_keys($c['env'])); }
    if ($omit !== 'g' && $c['gender'] !== '') { $p[] = $c['gender']; }
    if ($c['vs'] !== '') { $p[] = 'versatile'; }
    foreach (['dupe' => 'dupe', 'long' => 'tahan lama', 'pre' => 'preloved'] as $f => $w) { if (isset($c['flags'][$f])) { $p[] = $w; } }
    if ($c['bud']) { $p[] = 'budget ' . ($c['bud'] / 1000) . 'k'; } elseif (isset($c['flags']['cheap'])) { $p[] = 'murah'; }
    return implode(' ', array_merge($p, $known));
}
function ai_kartu(array $p, array $x): array
{
    $tersedia = ukuran_tersedia($p);
    $ml = array_values(array_filter($tersedia, 'is_int'));
    $uk = in_array(5, $ml, true) ? 5 : (in_array(3, $ml, true) ? 3 : ($tersedia[0] ?? null));
    $nm = $x['nm']; $vm = $x['vm'];
    $why = [];
    if ($nm) { $why[] = 'notes cocok: ' . implode(', ', array_map('ai_label_note', $nm)); }
    if ($vm) { $why[] = 'karakter cocok: ' . implode(', ', array_map('ai_label_vibe', $vm)); }
    if ($x['spec']) { $why[] = 'spesialis ' . ($p['time_slot'] === 'day' ? 'siang' : 'malam'); }
    if ($x['ev']) { $why[] = 'lingkungan ' . implode('/', $p['lingkungan']); }
    if ($x['gm']) { $why[] = 'gender ' . implode('/', $p['gender']); }
    return [
        'id' => $p['id'], 'brand' => $p['brand'], 'nama' => $p['nama'], 'dupe' => $p['dupe'],
        'vibe' => array_map(fn($v) => ['l' => ai_label_vibe($v), 'hit' => in_array($v, $vm, true)], $p['vibe']),
        'notes' => array_map(fn($n) => ['l' => ai_label_note($n), 'hit' => in_array($n, $nm, true) || (isset(AI_NOTE_PARENT[$n]) && in_array(AI_NOTE_PARENT[$n], $nm, true))], $p['notes']),
        'conf' => $p['notes_confidence'], 'slot' => AI_SLOT[$p['time_slot']], 'slot_est' => (bool)$p['time_est'],
        'waktu' => $p['waktu_label'], 'env' => implode(' / ', array_map('ucfirst', $p['lingkungan'])),
        'gender' => implode(' / ', array_map('ucfirst', $p['gender'])), 'vs' => ai_vs_text($p),
        'alasan' => implode(' · ', $why), 'tersedia' => (bool)$tersedia, 'foto' => $p['foto'] ?? null,
        'uk' => $uk, 'harga' => $uk === null ? 0 : ($uk === 'FB' ? harga_fb($p) : harga_efektif($p, (int)$uk)), 'flash' => flash_aktif($p),
    ];
}
/** Mesin utama. $produk = hasil muat_produk(). */
function ai_advise(string $q, array $produk): array
{
    ai_register_custom($produk);
    $K = ai_kamus();
    $c = ai_parse($q);
    $known = []; $ign = [];
    foreach ($c['unk'] as $t) {
        $ada = false;
        foreach ($produk as $p) { if (ai_name_hit($p, $t)) { $ada = true; break; } }
        if ($ada) { $known[] = $t; } else { $ign[] = $t; }
    }
    $L = fn(array $a, array $m) => implode(' + ', array_map(fn($x) => h($m[$x] ?? $x), $a));
    $crit = [];
    if ($c['notes']) { $crit[] = 'wajib note: ' . $L($c['notes'], $K['note']); }
    if ($c['vibes']) { $crit[] = 'karakter: ' . $L($c['vibes'], $K['vibe']); }
    if ($c['day'] && !$c['night']) { $crit[] = 'siang (Day)'; }
    elseif ($c['night'] && !$c['day']) { $crit[] = 'malam (Night)'; }
    elseif ($c['day'] && $c['night']) { $crit[] = 'siang & malam'; }
    if ($c['env']) { $crit[] = implode('/', array_keys($c['env'])); }
    if ($c['gender'] !== '') { $crit[] = $c['gender']; }
    if ($c['vs'] !== '') { $crit[] = 'versatile'; }
    if (isset($c['flags']['dupe'])) { $crit[] = 'dupe'; }
    if ($c['bud']) { $crit[] = 'budget ≤ ' . rp($c['bud']); } elseif (isset($c['flags']['cheap'])) { $crit[] = 'hemat'; }
    if (isset($c['flags']['premium']) && !isset($c['flags']['dupe'])) { $crit[] = 'premium'; }
    if (isset($c['flags']['long'])) { $crit[] = 'tahan lama'; }
    foreach ($c['negN'] as $n) { $crit[] = 'tanpa ' . h(ai_label_note($n)); }
    foreach ($c['negV'] as $v) { $crit[] = 'tanpa ' . h(ai_label_vibe($v)); }
    foreach ($known as $t) { $crit[] = '“' . h($t) . '”'; }
    $ignMsg = $ign ? '<br><span class="kecil redup">Kata yang tidak dikenali dan diabaikan: ' . implode(', ', array_map('h', $ign)) . '.</span>' : '';
    if (!$crit) {
        return ['h' => 'Aku belum menangkap kriteria yang bisa dicocokkan. Sebut notes (mis. nanas, vanilla, jasmine), karakter (fresh, manis), waktu (siang/malam), gender, atau lingkungan (indoor/outdoor).' . $ignMsg, 'recs' => [], 'btns' => []];
    }
    $wantPre = isset($c['flags']['pre']);
    $pool = array_values(array_filter($produk, function ($p) use ($c, $known, $wantPre) {
        if (!ukuran_tersedia($p)) { return false; }
        if (($p['preloved'] || $p['sealed']) && !$wantPre) { return false; }
        if ($c['gender'] !== '' && !ai_gender_ok($p, $c['gender'])) { return false; }
        if (isset($c['flags']['dupe']) && $p['dupe'] === '') { return false; }
        foreach ($known as $t) { if (!ai_name_hit($p, $t)) { return false; } }
        foreach ($c['negN'] as $n) { if (ai_has_note($p, $n)) { return false; } }
        foreach ($c['negV'] as $v) { if (ai_has_vibe($p, $v)) { return false; } }
        if ($c['bud']) { $r = harga_referensi($p); if (!$r || $r > $c['bud']) { return false; } }
        return true;
    }));
    $nOK = function ($p) use ($c) { foreach ($c['notes'] as $n) { if (!ai_has_note($p, $n)) { return false; } } return true; };
    $vOK = function ($p) use ($c) { foreach ($c['vibes'] as $v) { if (!ai_has_vibe($p, $v)) { return false; } } return true; };
    $tOK = fn($p) => ai_slot_ok($p, $c);
    $set = array_values(array_filter($pool, fn($p) => $nOK($p) && $vOK($p) && $tOK($p)));
    $mode = 'strict';
    if (!$set) {
        if ($c['notes'] && $c['vibes']) {
            $x = array_values(array_filter($pool, fn($p) => $nOK($p) && $tOK($p)));
            if ($x) { $set = $x; $mode = 'noVibe'; }
        } elseif (!$c['notes'] && count($c['vibes']) > 1) {
            $x = array_values(array_filter($pool, fn($p) => $tOK($p) && array_filter($c['vibes'], fn($v) => ai_has_vibe($p, $v))));
            if ($x) { $set = $x; $mode = 'partialVibe'; }
        }
    }
    if (!$set && $c['day'] !== $c['night']) {
        $x = array_values(array_filter($pool, fn($p) => $nOK($p) && $vOK($p)));
        if ($x) { $set = $x; $mode = 'offTime'; }
    }
    $btnRelax = function () use ($c, $known) {
        $b = [];
        foreach ($c['notes'] as $n) { $b[] = ['Hapus note: ' . ai_label_note($n), ai_crit_q($c, 'n:' . $n, $known)]; }
        foreach ($c['vibes'] as $v) { $b[] = ['Hapus karakter: ' . ai_label_vibe($v), ai_crit_q($c, 'v:' . $v, $known)]; }
        if ($c['day'] !== $c['night']) { $b[] = ['Hapus filter waktu', ai_crit_q($c, 't', $known)]; }
        if ($c['gender'] !== '') { $b[] = ['Hapus filter gender', ai_crit_q($c, 'g', $known)]; }
        return $b;
    };
    if (!$set) {
        $det = [];
        foreach ($c['notes'] as $n) { $det[] = ai_label_note($n) . ': ' . count(array_filter($pool, fn($p) => ai_has_note($p, $n))) . ' parfum'; }
        foreach ($c['vibes'] as $v) { $det[] = ai_label_vibe($v) . ': ' . count(array_filter($pool, fn($p) => ai_has_vibe($p, $v))) . ' parfum'; }
        return ['h' => 'Belum ada parfum yang memenuhi <b>semua</b> kriteria (' . implode(', ', $crit) . ').'
            . ($det ? '<br><span class="kecil">Rincian di koleksi yang tersedia: ' . h(implode(' · ', $det)) . '.</span>' : '')
            . '<br>Pencarian tidak saya longgarkan otomatis. Pilih kriteria yang mau dihapus:' . $ignMsg, 'recs' => [], 'btns' => $btnRelax()];
    }
    $spec = fn($p) => ($c['day'] && !$c['night'] && $p['time_slot'] === 'day') || ($c['night'] && !$c['day'] && $p['time_slot'] === 'night');
    $ranked = array_map(function ($p) use ($c, $spec) {
        $nm = array_values(array_filter($c['notes'], fn($n) => ai_has_note($p, $n)));
        $vm = array_values(array_filter($c['vibes'], fn($v) => ai_has_vibe($p, $v)));
        $s = 12 * count($nm) + 5 * count($vm);
        $sp = $spec($p);
        if ($sp) { $s += 6; } elseif ($c['day'] && $c['night'] && $p['time_slot'] === 'all') { $s += 4; }
        $ev = $c['env'] && array_intersect(array_keys($c['env']), $p['lingkungan']);
        if ($ev) { $s += 4; }
        $gm = $c['gender'] !== '' && in_array($c['gender'], $p['gender'], true);
        if ($c['gender'] !== '') { $s += $gm ? 4 : 2; }
        $vl = ai_vs_level($p);
        if ($c['vs'] !== '') { $s += $vl >= 3 ? 2 : ($vl >= 1 ? 1 : 0); }
        if (isset($c['time']['sore']) && ai_covers_sore($p)) { $s += 3; }
        if (isset($c['flags']['dupe']) && $p['dupe'] !== '') { $s += 3; }
        if (isset($c['flags']['cheap']) && !$c['bud']) { $s += ['D' => 3, 'C' => 1.5, 'B' => .5][$p['tier']] ?? 0; }
        if (isset($c['flags']['premium']) && !isset($c['flags']['dupe'])) { $s += ['A' => 3, 'B' => 1][$p['tier']] ?? 0; }
        if (isset($c['flags']['long']) && (ai_has_note($p, 'oud') || ai_has_note($p, 'amber') || ai_has_note($p, 'vanilla') || ai_has_note($p, 'tobacco') || ai_has_note($p, 'honey'))) { $s += 2; }
        $s += $vl * .2;
        return ['p' => $p, 's' => $s, 'nm' => $nm, 'vm' => $vm, 'spec' => $sp, 'ev' => (bool)$ev, 'gm' => $gm];
    }, $set);
    usort($ranked, fn($a, $b) => ((int)$b['spec'] <=> (int)$a['spec']) ?: ($b['s'] <=> $a['s']));
    $cap = $c['notes'] ? 8 : 5; $n = count($ranked); $top = array_slice($ranked, 0, $cap);
    $vL = $L($c['vibes'], $K['vibe']); $nL = $L($c['notes'], $K['note']);
    $head = [
        'strict' => 'Siap! Dari permintaanmu (<b>' . implode(', ', $crit) . '</b>), ditemukan <b>' . $n . '</b> parfum yang memenuhi semua kriteria' . ($n > $cap ? ' (menampilkan ' . $cap . ' teratas)' : '') . ':',
        'noVibe' => 'Belum ada parfum yang memenuhi <b>' . $nL . '</b> sekaligus karakter <b>' . $vL . '</b>. Ini ' . $n . ' parfum yang mengandung note tersebut (karakter itu tidak tercatat pada parfum ini):',
        'partialVibe' => 'Belum ada parfum dengan semua karakter <b>' . $vL . '</b>. Ini ' . $n . ' parfum yang memenuhi sebagian:',
        'offTime' => 'Tidak ada parfum ' . ($c['day'] ? 'Day (siang)' : 'Night (malam)') . ' yang memenuhi kriteria. Ini ' . $n . ' parfum yang memenuhi note/karakter, tetapi <b>di luar waktu yang kamu minta</b>:',
    ][$mode];
    $h = $head; $btns = [];
    if ($mode === 'strict' && $c['notes'] && $c['vibes']) {
        $ex = array_filter($pool, fn($p) => $nOK($p) && $tOK($p) && !$vOK($p));
        if ($ex) {
            $h .= '<br><span class="kecil redup">' . count($ex) . ' parfum lain mengandung ' . $nL . ' tetapi tanpa karakter ' . $vL . ' (tidak ditampilkan).</span>';
            foreach ($c['vibes'] as $v) { $btns[] = ['Tampilkan juga yang tanpa karakter ' . ai_label_vibe($v), ai_crit_q($c, 'v:' . $v, $known)]; }
        }
    }
    foreach ($top as $t) {
        if ($t['p']['notes_confidence'] !== 'verified' && $t['nm']) {
            $h .= '<br><span class="kecil redup">Penanda “estimasi” = notes diturunkan dari karakter aroma atau parfum inspirasi, bukan data pasti.</span>';
            break;
        }
    }
    if (isset($c['flags']['long'])) { $h .= '<br><span class="kecil redup">Database belum punya data ketahanan; dinilai dari notes pekat (oud, amber, vanilla, tobacco, honey).</span>'; }
    if ($n > $cap) { $btns[] = ['Lihat semua ' . $n . ' di Katalog', '@cat:' . $q]; }
    return [
        'h' => $h . $ignMsg . '<br><span class="kecil redup">Klik Tambah ke Keranjang, atau tanya lagi untuk mempersempit.</span>',
        'recs' => array_map(fn($t) => ai_kartu($t['p'], $t), $top), 'btns' => $btns,
    ];
}
function ai_covers_sore(array $p): bool
{
    $t = array_map('trim', explode('-', mb_strtolower((string)$p['waktu_label'])));
    $w = ['pagi', 'siang', 'sore', 'malam'];
    $a = array_search($t[0], $w, true); $b = array_search(end($t), $w, true);
    return $a !== false && $b !== false && 2 >= $a && 2 <= $b;
}

// ---------------------------------------------------------- endpoint JSON
if (HALAMAN === 'ai') {
    csrf_wajib(true);
    $in = json_decode((string)file_get_contents('php://input'), true);
    $q = trim((string)(is_array($in) ? ($in['q'] ?? '') : ($_POST['q'] ?? '')));
    if ($q === '' || mb_strlen($q) > 300) {
        json_out(['h' => 'Tulis pertanyaanmu dulu (maks. 300 karakter).', 'recs' => [], 'btns' => []], 400);
    }
    json_out(ai_advise($q, muat_produk()));
}

// ============================================================================
// 4. KONSTANTA HALAMAN PEMBELI (harus di tingkat atas, tidak boleh di dalam blok if)
// ============================================================================
const WA_TOKO = '6282179618320'; // tombol "Hubungi WhatsApp" (permanen)
const NCHIPS = [
    'nanas' => ['🍍 Nanas', ['pineapple'], []], 'mangga' => ['🥭 Mangga', ['mango'], []], 'apel' => ['🍏 Apel', ['apple', 'green apple'], []],
    'kelapa' => ['🥥 Kelapa', ['coconut'], []], 'tehjahe' => ['🍵 Teh & Jahe', ['tea', 'ginger'], []], 'jasmine' => ['🌸 Jasmine / Melati', ['jasmine'], []],
    'rose' => ['🌹 Rose', ['rose'], []], 'madu' => ['🍯 Madu & Tobacco', ['honey', 'tobacco'], []], 'kopi' => ['☕ Kopi & Caramel', ['coffee', 'caramel'], []],
    'pistachio' => ['🥜 Pistachio', ['pistachio'], []], 'vanilla' => ['🍦 Vanilla', ['vanilla'], []], 'oud' => ['🪵 Oud & Woody', ['oud'], ['woody']],
];

// ============================================================================
// 5. HALAMAN PEMBELI / TOKO  (dulu index.php)  →  index.php
// ============================================================================
if (HALAMAN === '') {
/**
 * index.php – halaman pembeli (TANPA login), tampilan Butik Premium (style.css) + PWA.
 * Katalog + filter (termasuk filter per Brand), pencarian (parser sama dengan AI),
 * Paket Discovery Set, Flash Sale + countdown, AI Scent Advisor, bandingkan,
 * review bintang + foto, keranjang slide-over + peta Leaflet, lacak pesanan, chat preloved.
 */

$db = db();
$set = pengaturan();
$aksi = (string)($_GET['aksi'] ?? $_POST['aksi'] ?? '');

// =============================================================== API kecil (JSON)
function detail_pesanan(PDO $db, array $o): array
{
    $it = $db->prepare('SELECT nama_snapshot, ukuran_ml, qty, jenis_botol, tipe, detail_json FROM pesanan_item WHERE pesanan_kode = ?');
    $it->execute([$o['kode']]);
    $items = array_map(fn($i) => ['label' => item_label($i), 'qty' => (int)$i['qty']], $it->fetchAll());
    $kurir = null;
    if ((int)$o['status'] === 3 && $o['kurir_id']) {
        $k = $db->prepare('SELECT nama, no_wa, foto_profil, plat_nomor FROM users WHERE id = ?');
        $k->execute([$o['kurir_id']]);
        if ($r = $k->fetch()) {
            $kurir = [
                'nama' => $r['nama'],
                'plat' => $r['plat_nomor'],
                'foto' => $r['foto_profil'],
                'wa' => wa_link((string)$r['no_wa'], 'Halo kak, saya pemesan ' . $o['kode']),
                'lat' => $o['kurir_lat'] !== null ? (float)$o['kurir_lat'] : null,
                'lng' => $o['kurir_lng'] !== null ? (float)$o['kurir_lng'] : null,
                'eta' => $o['eta_menit'] !== null ? (int)$o['eta_menit'] : null,
                'update' => $o['kurir_update'] ? max(0, time() - strtotime((string)$o['kurir_update'])) : null,
            ];
        }
    }
    return [
        'kode' => $o['kode'],
        'status' => (int)$o['status'],
        'status_label' => STATUS_LABEL[(int)$o['status']] ?? '',
        'total' => (int)$o['total'],
        'ongkir' => (int)$o['ongkir'],
        'jarak' => (float)$o['jarak_km'],
        'jam' => $o['keterangan_jam'],
        'dibuat' => $o['dibuat_pada'],
        'items' => $items,
        'lat' => (float)$o['lat'],
        'lng' => (float)$o['lng'],
        'kurir' => $kurir,
        'bukti_terima' => (int)$o['status'] === 4 ? $o['bukti_terima'] : null,
    ];
}
if ($aksi === 'lacak' || $aksi === 'track') {
    $q = trim((string)($_GET['q'] ?? ''));
    if (mb_strlen($q) < 4) { json_out(['ok' => false, 'err' => 'Masukkan nomor HP atau kode pesanan.']); }
    $st = $db->prepare('SELECT * FROM pesanan WHERE kode = ?');
    $st->execute([strtoupper($q)]);
    if ($o = $st->fetch()) { json_out(['ok' => true, 'mode' => 'detail', 'pesanan' => detail_pesanan($db, $o)]); }
    $telp = preg_replace('/\D/', '', $q);
    if (str_starts_with($telp, '0')) { $telp = '62' . substr($telp, 1); }
    if ($aksi === 'lacak' && strlen($telp) >= 10) {
        $st = $db->prepare('SELECT kode, status, total, dibuat_pada FROM pesanan WHERE telepon = ? ORDER BY dibuat_pada DESC LIMIT 10');
        $st->execute([$telp]);
        $rows = $st->fetchAll();
        foreach ($rows as &$r) { $r['status_label'] = STATUS_LABEL[(int)$r['status']] ?? ''; }
        json_out(['ok' => true, 'mode' => 'list', 'daftar' => $rows]);
    }
    json_out(['ok' => false, 'err' => 'Pesanan tidak ditemukan.']);
}
if ($aksi === 'review_list') {
    $st = $db->prepare('SELECT nama, rating, komentar, foto_review, dibuat_pada FROM review WHERE produk_id = ? ORDER BY id DESC LIMIT 30');
    $st->execute([(int)($_GET['id'] ?? 0)]);
    json_out(['ok' => true, 'review' => $st->fetchAll()]);
}
if ($aksi === 'review_kirim') {
    csrf_wajib(true);
    $nama = mb_substr(trim((string)($_POST['nama'] ?? '')), 0, 60);
    $kom = mb_substr(trim((string)($_POST['komentar'] ?? '')), 0, 500);
    $rat = (int)($_POST['rating'] ?? 0);
    $pid = (int)($_POST['produk_id'] ?? 0);
    $ada = $db->prepare('SELECT 1 FROM produk WHERE id = ?'); $ada->execute([$pid]);
    if ($nama === '' || $kom === '' || $rat < 1 || $rat > 5 || !$ada->fetchColumn()) { json_out(['ok' => false, 'err' => 'Isi nama, rating 1–5, dan komentar.']); }
    $_SESSION['rv'] = array_filter($_SESSION['rv'] ?? [], fn($t) => $t > time() - 3600);
    if (count($_SESSION['rv']) >= 5) { json_out(['ok' => false, 'err' => 'Batas 5 review per jam tercapai.']); }
    try {
        $foto = simpan_upload($_FILES['foto'] ?? null, 'review', 2097152);
    } catch (RuntimeException $e) {
        json_out(['ok' => false, 'err' => $e->getMessage()]);
    }
    $_SESSION['rv'][] = time();
    $db->prepare('INSERT INTO review (produk_id,nama,rating,komentar,foto_review,dibuat_pada) VALUES (?,?,?,?,?,?)')->execute([$pid, $nama, $rat, $kom, $foto, date('Y-m-d H:i:s')]);
    json_out(['ok' => true]);
}
// ---- chat preloved (thread = sesi browser pembeli) ----
if (empty($_SESSION['thread'])) { $_SESSION['thread'] = 'T' . bin2hex(random_bytes(6)); }
if ($aksi === 'chat_ambil') {
    $st = $db->prepare('SELECT id, pengirim, pesan, nama_parfum, kondisi, harga_tawar, foto, status_deal, dibuat_pada FROM preloved_chat WHERE thread = ? ORDER BY id');
    $st->execute([$_SESSION['thread']]);
    json_out(['ok' => true, 'pesan' => $st->fetchAll()]);
}
if ($aksi === 'chat_kirim' || $aksi === 'chat_status') {
    csrf_wajib(true);
    $last = $db->prepare('SELECT status_deal FROM preloved_chat WHERE thread = ? ORDER BY id DESC LIMIT 1');
    $last->execute([$_SESSION['thread']]);
    $status = $last->fetchColumn() ?: 'nego';
    try {
        if ($aksi === 'chat_status') {
            $s = in_array($_POST['status'] ?? '', ['deal', 'batal'], true) ? $_POST['status'] : null;
            if (!$s) { json_out(['ok' => false, 'err' => 'Status tidak valid.']); }
            $db->prepare("INSERT INTO preloved_chat (thread,pengirim,pesan,status_deal,dibuat_pada) VALUES (?,'sistem',?,?,?)")
                ->execute([$_SESSION['thread'], $s === 'deal' ? 'Deal – Lanjut COD Unsri' : 'Batal / Belum Cocok', $s, date('Y-m-d H:i:s')]);
            json_out(['ok' => true]);
        }
        $pesan = mb_substr(trim((string)($_POST['pesan'] ?? '')), 0, 600);
        $np = mb_substr(trim((string)($_POST['nama_parfum'] ?? '')), 0, 120);
        $harga = (int)preg_replace('/\D/', '', (string)($_POST['harga_tawar'] ?? '0'));
        $foto = simpan_upload($_FILES['foto'] ?? null, 'chat');
        if ($pesan === '' && $np === '') { json_out(['ok' => false, 'err' => 'Tulis pesan atau isi kartu penawaran.']); }
        if ($np !== '' && $harga <= 0) { json_out(['ok' => false, 'err' => 'Isi harga yang ditawarkan.']); }
        $db->prepare("INSERT INTO preloved_chat (thread,pengirim,pesan,nama_parfum,kondisi,harga_tawar,foto,status_deal,dibuat_pada) VALUES (?,'pengguna',?,?,?,?,?,?,?)")
            ->execute([$_SESSION['thread'], $pesan ?: null, $np ?: null, mb_substr(trim((string)($_POST['kondisi'] ?? '')), 0, 80) ?: null, $np ? $harga : null, $foto, $np ? 'nego' : $status, date('Y-m-d H:i:s')]);
        json_out(['ok' => true]);
    } catch (RuntimeException $e) {
        json_out(['ok' => false, 'err' => $e->getMessage()]);
    }
}

// ============================================================ data halaman
$produk = muat_produk();
ai_register_custom($produk);
$kat = $db->query('SELECT kode, nama FROM kategori ORDER BY kode')->fetchAll(PDO::FETCH_KEY_PAIR);
$rating = [];
foreach ($db->query('SELECT produk_id, AVG(rating) a, COUNT(*) n FROM review GROUP BY produk_id') as $r) {
    $rating[(int)$r['produk_id']] = ['a' => round((float)$r['a'], 1), 'n' => (int)$r['n']];
}

// Daftar brand unik untuk combo box filter brand (Mykonos, Louis Vuitton, YSL, dll.)
$brands = [];
foreach ($produk as $p) {
    $b = trim((string)($p['brand'] ?? ''));
    if ($b !== '') {
        $brands[$b] = $b;
    }
}
natcasesort($brands);

$f = [
    'q' => trim((string)($_GET['q'] ?? '')),
    'brand' => trim((string)($_GET['brand'] ?? '')),
    'tier' => (string)($_GET['tier'] ?? ''),
    'waktu' => (string)($_GET['waktu'] ?? ''),
    'ling' => (string)($_GET['ling'] ?? ''),
    'gender' => (string)($_GET['gender'] ?? ''),
    'n' => array_values(array_intersect((array)($_GET['n'] ?? []), array_keys(NCHIPS))),
];
$pq = ai_parse($f['q']);
$daftar = array_values(array_filter($produk, function ($p) use ($f, $pq) {
    if ($f['brand'] !== '' && strcasecmp((string)$p['brand'], $f['brand']) !== 0) { return false; }
    if ($f['tier'] !== '' && $p['tier'] !== $f['tier']) { return false; }
    if (in_array($f['waktu'], ['day', 'night', 'all'], true) && $p['time_slot'] !== $f['waktu']) { return false; }
    if ($f['ling'] !== '' && !in_array($f['ling'], $p['lingkungan'], true)) { return false; }
    if ($f['gender'] !== '' && !in_array($f['gender'], $p['gender'], true)) { return false; }
    foreach ($f['n'] as $k) {
        [, $notes, $vibes] = NCHIPS[$k];
        $ok = false;
        foreach ($notes as $n) { if (ai_has_note($p, $n)) { $ok = true; } }
        foreach ($vibes as $v) { if (ai_has_vibe($p, $v)) { $ok = true; } }
        if (!$ok) { return false; }
    }
    return ai_cat_hit($p, $pq);
}));

function foto_url(array $p): ?string
{
    $id = (int)($p['id'] ?? 0);
    $exts = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
    $folder = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'produk' . DIRECTORY_SEPARATOR;
    $root = realpath(__DIR__);

    $foto = trim((string)($p['foto'] ?? ''));
    if ($foto !== '') {
        if (preg_match('#^https?://#i', $foto)) {
            return $foto;
        }
        $path = parse_url(str_replace('\\', '/', $foto), PHP_URL_PATH);
        $lokal = is_string($path) ? realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim($path, '/')) : false;
        if ($root && $lokal && is_file($lokal)
            && strncasecmp($lokal, $root . DIRECTORY_SEPARATOR, strlen($root . DIRECTORY_SEPARATOR)) === 0) {
            return $foto;
        }
    }

    $namaBersih = strtolower(trim((string)($p['nama'] ?? '')));
    $brandBersih = strtolower(trim((string)($p['brand'] ?? '')));
    $brandInti = trim((string)(preg_replace('/\s*\([^)]*\)/', '', $brandBersih) ?? $brandBersih));
    $slugNama = trim((string)(preg_replace('/[^a-z0-9]+/', '-', $namaBersih) ?? ''), '-');
    $slugBrand = trim((string)(preg_replace('/[^a-z0-9]+/', '-', $brandInti) ?? ''), '-');
    $kandidat = [$slugNama, trim($slugBrand . '-' . $slugNama, '-')];

    if (str_contains($brandBersih, 'xerjoff')) {
        $kandidat[] = str_replace('xerjoff-', '', $slugNama);
    }
    if (str_contains($brandBersih, 'louis vuitton')) {
        $kandidat[] = 'lv-' . $slugNama;
    }
    $aliasNama = [
        '7-am' => '7am',
        'california-og' => 'calif-og',
        'monaco-royal' => 'monaco-royale',
        'opulince' => 'opulence',
    ];
    if (isset($aliasNama[$slugNama])) {
        $kandidat[] = $aliasNama[$slugNama];
    }
    if ($brandBersih === 'ysl' && $slugNama === 'myslf') {
        $kandidat[] = 'myself';
    }
    if ($brandBersih === 'ysl' && $slugNama === 'myslf-le-parfum') {
        $kandidat[] = 'myself-le-parfume';
    }
    if ($brandBersih === 'fragrance world' && $slugNama === 'one-self-le-parfum') {
        $kandidat[] = 'one-self';
    }
    if ($brandBersih === 'mykonos' && $slugNama === 'absolu') {
        $kandidat[] = 'cq-absolu';
    }
    $kandidat = array_values(array_unique(array_filter($kandidat)));

    foreach ($kandidat as $k) {
        foreach ($exts as $e) {
            $rel = 'uploads/produk/' . $k . '.' . $e;
            if (is_file($folder . $k . '.' . $e)) {
                return $rel;
            }
        }
        $relTanpaExt = 'uploads/produk/' . $k;
        if (is_file($folder . $k)) {
            return $relTanpaExt;
        }
    }

    if ($id > 0) {
        foreach ($exts as $e) {
            $f = 'uploads/produk/' . $id . '.' . $e;
            if (is_file($folder . $id . '.' . $e)) {
                return $f;
            }
        }
    }

    return null;
}

function avatar_hue(array $p): int { return array_sum(array_map('ord', str_split($p['brand'] . $p['nama']))) % 360; }
function avatar_ini(array $p): string
{
    $w = preg_split('/\s+/', trim($p['nama'])) ?: [];
    return mb_strtoupper(mb_substr($w[0] ?? '?', 0, 1) . mb_substr($w[1] ?? '', 0, 1));
}
function avatar_svg(array $p): string
{
    $hue = avatar_hue($p); $h2 = ($hue + 40) % 360; $id = (int)$p['id'];
    $brand = h(mb_strtoupper(mb_substr((string)$p['brand'], 0, 18)));
    return '<svg viewBox="0 0 240 168" preserveAspectRatio="xMidYMid meet" class="foto" role="img" aria-label="' . h($p['nama']) . '" style="background:linear-gradient(hsl(' . $hue . ' 35% 20%),hsl(' . $hue . ' 40% 8%))">'
        . '<defs><linearGradient id="lq' . $id . '" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="hsl(' . $hue . ' 70% 62%)"/><stop offset="1" stop-color="hsl(' . $h2 . ' 65% 36%)"/></linearGradient></defs>'
        . '<ellipse cx="120" cy="152" rx="54" ry="6" fill="#000" opacity=".35"/>'
        . '<rect x="108" y="10" width="24" height="16" rx="3" fill="#d4af37"/><rect x="112" y="26" width="16" height="10" fill="#a8892a"/>'
        . '<rect x="86" y="36" width="68" height="108" rx="12" fill="url(#lq' . $id . ')" stroke="#d4af37" stroke-width="1.5"/>'
        . '<rect x="94" y="42" width="8" height="94" rx="4" fill="#fff" opacity=".18"/>'
        . '<rect x="100" y="74" width="40" height="40" rx="4" fill="#0c1018" opacity=".55" stroke="#d4af37" stroke-opacity=".6"/>'
        . '<text x="120" y="100" text-anchor="middle" font-family="Georgia,serif" font-size="20" fill="#f0d77a">' . h(avatar_ini($p)) . '</text>'
        . '<text x="120" y="164" text-anchor="middle" font-family="Georgia,serif" font-size="8" letter-spacing="2" fill="#d4af37" opacity=".85">' . $brand . '</text></svg>';
}
$js = []; $discovery = [];
foreach ($produk as $p) {
    $tersedia = ukuran_tersedia($p);
    $harga = [];
    foreach ($tersedia as $u) { $harga[(string)$u] = $u === 'FB' ? harga_fb($p) : harga_efektif($p, $u); }
    $js[$p['id']] = [
        'id' => $p['id'],
        'brand' => $p['brand'],
        'nama' => $p['nama'],
        'tier' => $kat[$p['tier']] ?? $p['tier'],
        'dupe' => $p['dupe'],
        'vibe' => array_map('ai_label_vibe', $p['vibe']),
        'notes' => array_map('ai_label_note', $p['notes']),
        'conf' => $p['notes_confidence'],
        'slot' => AI_SLOT[$p['time_slot']],
        'waktu' => $p['waktu_label'],
        'env' => implode(' / ', array_map('ucfirst', $p['lingkungan'])),
        'gender' => implode(' / ', array_map('ucfirst', $p['gender'])),
        'vs' => ai_vs_text($p),
        'harga' => $harga,
        'flash' => flash_aktif($p),
        'rating' => $rating[$p['id']] ?? ['a' => 0, 'n' => 0],
        'foto' => foto_url($p),
        'hue' => avatar_hue($p),
        'ini' => avatar_ini($p),
        'pts' => (object)titik_harga($p),
        'perMl' => harga_per_ml_dasar($p),
        'mlMin' => ml_min($p),
        'mlMax' => ml_maks($p),
        'fb' => in_array('FB', $tersedia, true) ? harga_fb($p) : 0,
        'fPromo' => flash_aktif($p) ? (int)$p['harga_flash_sale'] : 0,
        'fAcuan' => flash_aktif($p) ? harga_ukuran($p, ukuran_acuan($p)) : 0,
    ];
    if (discovery_layak($p)) {
        $discovery[] = [
            'id' => $p['id'],
            'brand' => $p['brand'],
            'nama' => $p['nama'],
            'tier' => $kat[$p['tier']] ?? $p['tier'],
            'cat' => implode(', ', array_map('ai_label_vibe', array_slice($p['vibe'], 0, 3))),
        ];
    }
}
$jam = jam_status();
$cfg = [
    'csrf' => csrf_token(),
    'produk' => $js,
    'toko' => [TOKO_LAT, TOKO_LNG],
    'tokoNama' => TOKO_NAMA,
    'botol' => BOTOL,
    'metode' => METODE_BAYAR,
    'rek' => (string)$set['rekening_teks'],
    'semprot' => SEMPROT,
    'maxKm' => (float)$set['max_km'],
    'minBelanja' => (int)$set['min_belanja'],
    'discovery' => ['aktif' => (bool)(int)$set['discovery_aktif'], 'harga' => (int)$set['discovery_harga'], 'eligible' => $discovery],
    'jamBuka' => JAM_BUKA,
    'jamTutup' => JAM_TUTUP,
    'teksAktif' => jam_status(new DateTimeImmutable('2026-01-01 12:00', new DateTimeZone('Asia/Jakarta')))['teks'],
    'teksTutup' => jam_status(new DateTimeImmutable('2026-01-01 20:00', new DateTimeZone('Asia/Jakarta')))['teks'],
];
$ig = $set['instagram_url'] ? '<a href="' . h($set['instagram_url']) . '" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram">' . ikon_ig() . '</a>' : '<span title="Instagram segera hadir">' . ikon_ig() . '</span>';
$sp = $set['shopee_url'] ? '<a href="' . h($set['shopee_url']) . '" target="_blank" rel="noopener" title="Shopee" aria-label="Shopee">' . ikon_shopee() . '</a>' : '<span title="Shopee: Segera Hadir">' . ikon_shopee() . '</span><span class="kecil mu" style="border:0;width:auto">Shopee: Segera Hadir</span>';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($set['nama_toko']) ?> – Unsri Decant Hub</title>
<meta name="description" content="Butik parfum decant, full bottle, dan preloved di sekitar Universitas Sriwijaya.">
<!-- PWA -->
<link rel="manifest" href="index.php?p=manifest">
<meta name="theme-color" content="#0c1018">
<meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"><meta name="apple-mobile-web-app-title" content="Sriwijaya Scent">
<link rel="apple-touch-icon" href="icons/icon-192.png"><link rel="icon" type="image/png" href="icons/icon-192.png">
<script>
if ('serviceWorker' in navigator) { addEventListener('load', () => navigator.serviceWorker.register('index.php?p=sw').catch(() => {})); }
let tundaPasang = null;
addEventListener('beforeinstallprompt', e => { e.preventDefault(); tundaPasang = e; const b = document.getElementById('btnInstall'); if (b) b.style.display = 'inline-flex'; });
</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<link rel="stylesheet" href="index.php?p=css">
<style>
.fab{bottom:calc(16px + env(safe-area-inset-bottom,0px))}
.fab-wa{position:fixed;right:16px;bottom:calc(72px + env(safe-area-inset-bottom,0px));z-index:30;display:inline-flex;align-items:center;gap:8px;padding:.72rem 1.1rem;border-radius:99px;font:700 .88rem var(--sans);color:#06260f;text-decoration:none;background:linear-gradient(135deg,#7bf3a8,#25d366 55%,#128c4a);box-shadow:0 10px 24px -8px #25d366aa;transition:transform .25s var(--ease),box-shadow .25s var(--ease)}
.fab-wa:hover{transform:translateY(-2px);box-shadow:0 14px 28px -8px #25d366}
.fab-wa svg{flex:none}
.bar{bottom:calc(132px + env(safe-area-inset-bottom,0px))}
@media (max-width:420px){.fab-wa span{display:none}.fab-wa{padding:.8rem}}
.produk .media{background:var(--navy-700)}
.beli-ml{display:flex;flex-direction:column;gap:6px;margin-top:6px}
.harga-live{min-height:2.7em}.harga-live b{font:700 1.2rem var(--serif);color:var(--gold-2)}.harga-live.err{color:var(--bad)}
.item-r{display:flex;gap:10px;align-items:flex-start}
.thumb-c{width:58px;height:58px;border-radius:10px;overflow:hidden;flex:none;border:1px solid var(--navy-600);background:var(--navy-700);object-fit:cover;display:block}
.thumb-c svg{width:100%;height:100%;display:block}
</style>
</head><body>
<header class="site-head"><div>
 <a class="brand" href="index.php"><span class="logo">S</span><div><b><?= h($set['nama_toko']) ?></b><span>Unsri Decant Hub</span></div></a>
 <div id="jamBadge" class="jam <?= $jam['aktif'] ? 'ya' : 'tdk' ?>" role="status"><?= h($jam['teks']) ?></div>
 <div class="row"><span class="row social"><?= $ig ?><?= $sp ?></span>
  <button class="btn2" id="btnInstall" style="display:none" onclick="pasangApp()">⬇ Install Aplikasi</button>
  <button class="btn" onclick="bukaKeranjang()" aria-label="Buka keranjang">🛒 Keranjang (<span id="cartN">0</span>)</button></div>
</div></header>

<section class="hero"><div class="hero-in">
 <span class="eyebrow">Butik Parfum Decant · Universitas Sriwijaya</span>
 <h2>Wangi Mewah untuk Setiap <em>Momenmu</em></h2>
 <p>Koleksi <?= count($produk) ?> parfum pilihan, dari niche hingga lokal favorit, tersedia mulai 1 ml. Kurasi karakter aroma, notes, dan waktu pakai yang jujur, lengkap dengan AI Scent Advisor yang membantu memilih wangi paling tepat.</p>
 <div class="row"><a class="btn btn-lg" href="#katalog" onclick="pilihTab('katalog')">Belanja Sekarang</a><button class="btn-ghost btn-lg" onclick="pilihTab('ai')">🤖 Tanya AI Parfum</button></div>
 <div class="trust"><span><b>Gratis ongkir</b> ≤ 5 km dari <?= h(TOKO_NAMA) ?></span><span><b>Decant</b> 1–50 ml</span><span><b>Antar</b> 09:00–16:00 WIB</span><span><b>Diskon</b> belanja decant &gt; Rp 100.000</span></div>
</div></section>

<main>
<nav class="tab"><button class="btn2 on" data-t="katalog">Katalog</button><button class="btn2" data-t="ai">🤖 AI Scent Advisor</button><button class="btn2" data-t="preloved">Jual Parfum (Preloved/Segel)</button><button class="btn2" data-t="lacak">Pesanan Saya</button></nav>

<section id="katalog" class="sec on">
 <?php if ((int)$set['discovery_aktif'] && $discovery): ?>
 <div class="disc card" id="discovery">
  <div><span class="eyebrow">Paket Discovery Set</span><h2>Coba 3 Wangi, Satu Harga</h2><p>Pilih bebas <b>3 parfum berbeda</b> dari koleksi <b>lokal (Tier C &amp; D)</b> dalam ukuran <b>2 ml</b>. Cara termudah menemukan signature scent-mu sebelum membeli ukuran besar.</p></div>
  <div class="row" style="gap:18px"><div class="harga" style="flex-direction:column;align-items:flex-start"><b><?= rp($set['discovery_harga']) ?></b><span class="kecil mu">per paket · 3 × 2 ml</span></div><button class="btn btn-lg" onclick="bukaDiscovery()">Pilih 3 Parfum</button></div>
 </div>
 <?php endif; ?>
 <div class="judul"><h2>Katalog Parfum</h2><span class="mu kecil"><?= count($daftar) ?> dari <?= count($produk) ?> parfum</span></div>
 <form method="get" class="card" id="fKat">
  <div class="row"><input name="q" value="<?= h($f['q']) ?>" placeholder="Cari: fresh nanas, green apple, dupe LV Symphony, cowok malam…" style="flex:1;min-width:220px"><button class="btn">Cari</button><a class="btn2" href="index.php">Reset</a></div>
  <div class="row" style="margin-top:8px">
   <select name="brand" onchange="this.form.submit()" style="width:auto">
    <option value="">Semua brand</option>
    <?php foreach ($brands as $b): ?>
     <option value="<?= h($b) ?>" <?= strcasecmp($f['brand'], $b) === 0 ? 'selected' : '' ?>><?= h($b) ?></option>
    <?php endforeach; ?>
   </select>
   <select name="tier" onchange="this.form.submit()" style="width:auto"><option value="">Semua kategori</option><?php foreach ($kat as $k => $n): ?><option value="<?= h($k) ?>" <?= $f['tier'] === $k ? 'selected' : '' ?>><?= h($n) ?></option><?php endforeach; ?></select>
   <select name="waktu" onchange="this.form.submit()" style="width:auto"><option value="">Waktu: semua</option><option value="day" <?= $f['waktu'] === 'day' ? 'selected' : '' ?>>Day (siang)</option><option value="night" <?= $f['waktu'] === 'night' ? 'selected' : '' ?>>Night (malam)</option><option value="all" <?= $f['waktu'] === 'all' ? 'selected' : '' ?>>All-rounder</option></select>
   <select name="ling" onchange="this.form.submit()" style="width:auto"><option value="">Lingkungan: semua</option><option value="indoor" <?= $f['ling'] === 'indoor' ? 'selected' : '' ?>>Indoor</option><option value="outdoor" <?= $f['ling'] === 'outdoor' ? 'selected' : '' ?>>Outdoor</option></select>
   <select name="gender" onchange="this.form.submit()" style="width:auto"><option value="">Gender: semua</option><?php foreach (['masculine', 'feminine', 'unisex'] as $g): ?><option value="<?= $g ?>" <?= $f['gender'] === $g ? 'selected' : '' ?>><?= ucfirst($g) ?></option><?php endforeach; ?></select>
  </div>
  <div class="kecil mu" style="margin:10px 0 4px">Pilih Notes Populer (beberapa tombol harus terpenuhi semua):</div>
  <div class="row"><?php foreach (NCHIPS as $k => $c): ?><label class="btn2 <?= in_array($k, $f['n'], true) ? 'on' : '' ?>"><input type="checkbox" name="n[]" value="<?= $k ?>" <?= in_array($k, $f['n'], true) ? 'checked' : '' ?> onchange="this.form.submit()" style="display:none"><?= h($c[0]) ?></label><?php endforeach; ?></div>
 </form>
 <div class="grid" style="margin-top:18px">
 <?php foreach ($daftar as $p):
     $t = ukuran_tersedia($p); $id = $p['id']; $r = $rating[$id] ?? ['a' => 0, 'n' => 0];
     $flash = flash_aktif($p); $acuan = ukuran_acuan($p); ?>
  <article class="card produk" id="p<?= $id ?>">
   <div class="media"><?= ($fu = foto_url($p)) ? '<img class="foto" loading="lazy" src="' . h($fu) . '" alt="' . h($p['nama']) . '" onerror="this.onerror=null;this.src=\'data:image/svg+xml,' . rawurlencode(avatar_svg($p)) . '\'">' : avatar_svg($p) ?>
    <div class="ribbon"><?= $flash ? '<span class="bdg merah">🔥 FLASH SALE</span>' : '' ?><?= !$t ? '<span class="bdg merah">SOLD OUT / HABIS</span>' : '' ?><?= $p['preloved'] ? '<span class="bdg gold">Preloved</span>' : ($p['sealed'] ? '<span class="bdg gold">Full Bottle Segel (BNIB)</span>' : '') ?></div></div>
   <div class="isi">
   <div><span class="bdg"><?= h($kat[$p['tier']] ?? $p['tier']) ?></span><?= $p['brand'] === 'Bjorka' ? '<span class="bdg g">Underrated Local Brand</span>' : '' ?></div>
   <div class="mu kecil"><?= h($p['brand']) ?></div><h3><?= h($p['nama']) ?></h3>
   <?= $p['dupe'] ? '<div><span class="bdg g">Dupe / Inspired by: ' . h($p['dupe']) . '</span></div>' : '<div><span class="bdg">Original</span></div>' ?>
   <?php if ($flash && $t): ?>
    <div class="flash"><span class="bdg merah">⏱ Promo</span><span class="cd" data-sisa="<?= flash_sisa_detik($p) ?>">Promo Berakhir Dalam --:--:--</span></div>
    <div class="harga"><span class="coret"><?= rp(harga_ukuran($p, $acuan)) ?></span><b><?= rp(harga_efektif($p, $acuan)) ?></b><span class="kecil mu">/ <?= $acuan ?> ml</span></div>
   <?php endif; ?>
   <div><span class="bdg g"><?= h(AI_SLOT[$p['time_slot']]) ?><?= $p['time_est'] ? ' (estimasi)' : '' ?></span><span class="bdg"><?= h(implode(' / ', array_map('ucfirst', $p['lingkungan']))) ?></span><span class="bdg"><?= h(implode(' / ', array_map('ucfirst', $p['gender']))) ?></span><span class="bdg">Versatility: <?= h(ai_vs_text($p)) ?></span></div>
   <div><?php foreach ($p['vibe'] as $v): ?><span class="bdg"><?= h(ai_label_vibe($v)) ?></span><?php endforeach; ?></div>
   <div class="kecil"><span class="mu">Notes:</span> <?= $p['notes'] ? h(implode(', ', array_map('ai_label_note', $p['notes']))) : '<span class="mu">belum tercatat</span>' ?><?= $p['notes_confidence'] === 'estimated' ? ' <span class="bdg warn" title="Diestimasi dari karakter aroma/inspirasi">estimasi</span>' : ($p['notes_confidence'] === 'unverified' ? ' <span class="bdg warn">belum terverifikasi</span>' : '') ?></div>
   <?= $p['deskripsi'] ? '<div class="kecil mu">' . h($p['deskripsi']) . '</div>' : '' ?>
   <button class="btn-ulas" onclick="bukaReview(<?= $id ?>)"><?= $r['n'] ? '★ ' . $r['a'] . ' (' . $r['n'] . ')' : '☆ Belum ada rating' ?> · Lihat / Tulis Review (<?= $r['n'] ?>)</button>
   <?php $mlMin = ml_min($p); $mlMax = ml_maks($p); $fbOk = in_array('FB', $t, true); ?>
   <?php if ($mlMax > 0): ?>
    <div class="beli-ml">
     <label class="kecil mu" for="ml<?= $id ?>">Pilih ukuran decant <span>(1–<?= $mlMax ?> ml)</span></label>
     <select id="ml<?= $id ?>" onchange="hitungMl(<?= $id ?>)">
      <?php for ($u = 1; $u <= $mlMax; $u++): $hOpt = harga_efektif($p, $u); ?>
       <option value="<?= $u ?>"><?= $u ?> ml — <?= rp($hOpt) ?></option>
      <?php endfor; ?>
     </select>
     <div id="hm<?= $id ?>" class="harga-live"></div>
     <button class="btn" style="width:100%" onclick="tambahKatalog(<?= $id ?>)">Tambah ke keranjang</button>
    </div>
   <?php endif; ?>
   <?php if ($fbOk): ?><button class="btn2" style="width:100%;margin-top:6px;justify-content:center" onclick="tambahFB(<?= $id ?>)">Beli Full Bottle<?= $p['sealed'] ? ' Segel (BNIB)' : '' ?><?= $p['preloved'] ? ' Preloved' : '' ?> – <?= rp(harga_fb($p)) ?></button><?php endif; ?>
   <?php if ($mlMax <= 0 && !$fbOk): ?><button class="btn" style="width:100%;margin-top:6px" disabled>Stok Habis</button><?php endif; ?>
   <button class="btn2 kecil" style="width:100%;margin-top:6px;justify-content:center" id="cmp<?= $id ?>" onclick="togCmp(<?= $id ?>)">⚖️ Bandingkan</button>
   </div>
  </article>
 <?php endforeach; ?>
 </div>
 <?php if (!$daftar): ?><div class="card mu kosong">Tidak ada parfum yang cocok. Pencarian ini ketat: semua notes/karakter yang kamu tulis harus ada. Coba hapus salah satu kata.</div><?php endif; ?>
</section>

<section id="ai" class="sec">
 <div class="judul"><h2>AI Scent Advisor</h2></div>
 <div class="card">
  <div class="row" id="aiChips"></div>
  <div id="aiBox" class="chat"></div>
  <div class="row"><input id="aiIn" placeholder="Mis. parfum cowok pagi outdoor yang versatile / fresh nanas / dupe LV Symphony" style="flex:1"><button class="btn" onclick="tanyaAI()">Kirim</button></div>
 </div>
</section>

<section id="preloved" class="sec">
 <div class="judul"><h2>Jual Parfum Kamu (Preloved/Segel)</h2></div>
 <div class="card">
  <p class="mu kecil">Tawarkan parfum botol penuh (segel atau preloved) ke Admin, lalu nego di chat. Jika cocok: Deal – Lanjut COD Unsri.</p>
  <div id="chatBox" class="chat"></div>
  <div class="row" style="margin:6px 0"><input id="chPesan" placeholder="Tulis pesan…" style="flex:1"><button class="btn" onclick="kirimChat(false)">Kirim</button></div>
  <details class="card"><summary>Kartu penawaran cepat</summary>
   <input id="chNama" placeholder="Nama parfum" style="margin:6px 0"><select id="chKondisi"><option>Segel</option><option>Preloved – sisa 90%</option><option>Preloved – sisa 70%</option><option>Preloved – sisa 50%</option><option>Preloved – sisa 30%</option></select>
   <input id="chHarga" inputmode="numeric" placeholder="Harga jual yang ditawarkan (Rp)" style="margin:6px 0"><input id="chFoto" type="file" accept="image/*"><button class="btn" style="margin-top:6px" onclick="kirimChat(true)">Kirim penawaran</button></details>
  <div class="row" style="margin-top:8px"><button class="btn" onclick="statusChat('deal')">Deal – Lanjut COD Unsri</button><button class="btn2" onclick="statusChat('batal')">Batal / Belum Cocok</button></div>
 </div>
</section>

<section id="lacak" class="sec">
 <div class="judul"><h2>Pesanan Saya</h2></div>
 <div class="card"><div class="row"><input id="lcQ" placeholder="Nomor HP (0812…) atau kode pesanan (SS-261114-AB12)" style="flex:1"><button class="btn" onclick="lacak()">Cek status</button></div><div id="lcOut" style="margin-top:10px"></div></div>
</section>
</main>
<footer>
 <div class="kecil">© <?= date('Y') ?> <?= h($set['nama_toko']) ?> · <a href="index.php?p=admin">Admin</a> · <a href="index.php?p=kurir">Kurir</a></div>
 <div class="row social"><?= $ig ?><?= $sp ?></div>
</footer>

<button class="btn bar" id="cmpBar" onclick="lihatCmp()"></button>
<a class="fab-wa" href="https://wa.me/<?= WA_TOKO ?>" target="_blank" rel="noopener" aria-label="Hubungi WhatsApp"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2zm5.8 14.1c-.25.7-1.45 1.33-2 1.4-.52.07-1.17.1-1.88-.12a17 17 0 0 1-1.7-.63c-3-1.3-4.95-4.3-5.1-4.5-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.6-.37.8-.37h.57c.18 0 .43-.07.67.52l.93 2.27c.07.15.12.32.02.5-.1.2-.15.32-.3.5l-.45.52c-.15.15-.3.3-.13.6.17.3.77 1.27 1.65 2.05 1.13 1 2.1 1.32 2.4 1.47.3.15.47.12.65-.07.17-.2.75-.87.95-1.17.2-.3.4-.25.67-.15l2.12 1c.28.15.47.22.54.35.07.12.07.7-.17 1.4z"/></svg><span>Hubungi WhatsApp</span></a>
<button class="btn fab" onclick="pilihTab('ai');scrollTo({top:0,behavior:'smooth'})">🤖 Tanya AI Parfum</button>
<div id="md" onclick="if(event.target.id==='md')tutupModal()"><div class="card" id="mdIsi"></div></div>

<div id="cartOv" onclick="tutupKeranjang()"></div>
<aside id="cart" aria-label="Keranjang belanja" aria-hidden="true">
 <div class="rr cart-h"><h2>Keranjang & Checkout</h2><button class="btn2" onclick="tutupKeranjang()" aria-label="Tutup keranjang">✕</button></div>
 <div id="cartList"></div>
 <div id="cartForm" style="display:none">
  <div class="row" style="margin-top:8px"><input id="kVoucher" placeholder="Kode voucher" style="flex:1"><button class="btn2" onclick="hitung()">Pakai</button></div>
  <div id="ringkas" class="card" style="margin:8px 0"></div>
  <div id="bonusBox"></div>
  <input id="kNama" placeholder="Nama pengguna" style="margin:4px 0"><input id="kTelp" inputmode="tel" placeholder="Nomor telepon (WhatsApp)" style="margin:4px 0">
  <textarea id="kAlamat" rows="2" placeholder="Alamat lengkap pengantaran"></textarea>
  <div class="kecil mu" style="margin-top:6px">Klik peta untuk menentukan titik antar. Jarak dihitung otomatis dari <?= h(TOKO_NAMA) ?> (≤ 5 km gratis, &gt; 5 km +Rp 5.000).</div>
  <div class="row"><button class="btn2" onclick="lokasiSaya()">📍 Gunakan Lokasi Saya</button><span id="jarakInfo" class="kecil"></span></div>
  <div id="petaBeli" class="peta"></div>
  <input id="kLabel" placeholder="Custom teks label botol decant (opsional)" style="margin:4px 0"><textarea id="kCatatan" rows="2" placeholder="Note / Catatan request (opsional)"></textarea>
  <label class="kecil mu">Stiker custom (opsional)</label><input id="kStiker" type="file" accept="image/*">
  <select id="kMetode" onchange="infoBayar()" style="margin-top:6px"><option value="">Pilih metode pembayaran</option></select>
  <div id="infoBayar" class="card kecil" style="margin:6px 0">Pilih metode pembayaran untuk melihat instruksi.</div>
  <label class="kecil mu">Unggah bukti pembayaran</label><input id="kBukti" type="file" accept="image/*">
  <button class="btn" style="width:100%;margin-top:10px" id="btnKirim" onclick="kirim()">Kirim Pesanan</button>
 </div>
</aside>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
const SS=<?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const $=id=>document.getElementById(id),rp=n=>'Rp '+Number(n).toLocaleString('id-ID');
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function api(url,fd){const o=fd?{method:'POST',body:fd,headers:{'X-CSRF':SS.csrf}}:{};const r=await fetch(url,o);return r.json()}
function fdata(obj){const f=new FormData();f.append('_csrf',SS.csrf);Object.entries(obj).forEach(([k,v])=>f.append(k,v));return f}
function modal(h){$('mdIsi').innerHTML=h;$('md').style.display='block'}function tutupModal(){$('md').style.display='none'}
function toast(m){alert(m)}
function pasangApp(){if(!tundaPasang)return;tundaPasang.prompt();tundaPasang.userChoice.finally(()=>{tundaPasang=null;$('btnInstall').style.display='none'})}
/* tab */
function pilihTab(t){document.querySelectorAll('nav.tab button').forEach(x=>x.classList.toggle('on',x.dataset.t===t));document.querySelectorAll('.sec').forEach(s=>s.classList.toggle('on',s.id===t));if(t==='preloved')ambilChat()}
document.querySelectorAll('nav.tab button').forEach(b=>b.onclick=()=>pilihTab(b.dataset.t));
/* jam aktif (WIB) */
function jamBadge(){const p=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Jakarta',hour:'2-digit',minute:'2-digit',hour12:false}).formatToParts(new Date()),h=+p.find(x=>x.type==='hour').value+(+p.find(x=>x.type==='minute').value)/60,a=h>=SS.jamBuka&&h<SS.jamTutup,e=$('jamBadge');e.className='jam '+(a?'ya':'tdk');e.textContent=a?SS.teksAktif:SS.teksTutup}
jamBadge();setInterval(jamBadge,60000);
/* countdown flash sale */
const T0=Date.now();
function tickCD(){document.querySelectorAll('.cd').forEach(e=>{const s=Math.max(0,Math.round(+e.dataset.sisa-(Date.now()-T0)/1000));
 if(s<=0){e.textContent='Promo berakhir';const f=e.closest('.flash');if(f)f.classList.add('habis');if(!window._rl){window._rl=1;setTimeout(()=>location.reload(),1500)}return}
 const d=Math.floor(s/86400),h=Math.floor(s%86400/3600),m=Math.floor(s%3600/60),x=s%60,p=n=>String(n).padStart(2,'0');e.textContent='Promo Berakhir Dalam '+(d?d+'h ':'')+p(h)+':'+p(m)+':'+p(x)})}
tickCD();setInterval(tickCD,1000);
/* keranjang (slide-over) */
let cart=JSON.parse(localStorage.getItem('ss_cart')||'[]').filter(x=>x.tipe==='discovery'?(x.picks||[]).length===3&&SS.discovery.aktif&&x.picks.every(i=>SS.discovery.eligible.some(e=>e.id===i)):SS.produk[x.id]);
function simpan(){localStorage.setItem('ss_cart',JSON.stringify(cart));$('cartN').textContent=cart.reduce((a,c)=>a+c.qty,0)}
function tambah(id,ml,q=1){const e=cart.find(c=>!c.tipe&&c.id===id&&c.ml===ml);if(e)e.qty+=q;else cart.push({id,ml,qty:q,bt:0});simpan();renderCart()}
function tambahKatalog(id){const p=SS.produk[id],ml=hitungMl(id);if(!ml){toast('Pilih ukuran 1–'+p.mlMax+' ml dulu.');return}tambah(id,ml);bukaKeranjang()}
function tambahFB(id){tambah(id,0);bukaKeranjang()}
/* harga ml (1–50 ml): (harga 10 ml / 10) * ml */
function hargaNormalMl(p,ml){if(!p.perMl||ml<1||ml>p.mlMax)return 0;return Math.round(p.perMl*ml)}
function hargaMl(p,ml){if(!Number.isInteger(ml)||ml<1||ml>p.mlMax)return 0;const n=hargaNormalMl(p,ml);if(!n)return 0;if(!p.flash||!p.fAcuan||p.fPromo>=p.fAcuan)return n;return Math.max(1000,Math.round(n*p.fPromo/p.fAcuan/1000)*1000)}
function nilaiHarga(c){const p=SS.produk[c.id];return c.ml===0?(p.fb||0):hargaMl(p,c.ml)}
function botolSvg(p){const h=p.hue,h2=(h+40)%360;return `<svg viewBox="62 6 116 142" preserveAspectRatio="xMidYMid meet" aria-hidden="true" style="background:linear-gradient(hsl(${h} 35% 20%),hsl(${h} 40% 8%))"><defs><linearGradient id="lc${p.id}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="hsl(${h} 70% 62%)"/><stop offset="1" stop-color="hsl(${h2} 65% 36%)"/></linearGradient></defs><rect x="108" y="10" width="24" height="16" rx="3" fill="#d4af37"/><rect x="112" y="26" width="16" height="10" fill="#a8892a"/><rect x="86" y="36" width="68" height="108" rx="12" fill="url(#lc${p.id})" stroke="#d4af37" stroke-width="2"/><rect x="100" y="74" width="40" height="40" rx="4" fill="#0c1018" opacity=".55" stroke="#d4af37" stroke-opacity=".6"/><text x="120" y="100" text-anchor="middle" font-family="Georgia,serif" font-size="20" fill="#f0d77a">${esc(p.ini)}</text></svg>`}
function thumbHtml(p){return p.foto?`<img class="thumb-c" src="${esc(p.foto)}" alt="${esc(p.nama)}" loading="lazy">`:`<span class="thumb-c">${botolSvg(p)}</span>`}
function hitungMl(id){const p=SS.produk[id],o=$('hm'+id),el=$('ml'+id);if(!el)return 0;
 const ml=Number(el.value);
 if(!Number.isInteger(ml)||ml<1||ml>p.mlMax){o.className='harga-live kecil err';o.textContent='Pilih ukuran 1–'+p.mlMax+' ml.';return 0}
 const h=hargaMl(p,ml),n=hargaNormalMl(p,ml);
 o.className='harga-live';
 o.innerHTML='<b>'+rp(h)+'</b> '+(p.flash&&h<n?'<span class="coret">'+rp(n)+'</span> ':'')+'<span class="mu kecil">('+rp(Math.round(h/ml))+' / ml)</span><div class="kecil mu">± '+Math.round(ml*14)+'x semprot</div>';
 return ml}
Object.keys(SS.produk).forEach(id=>{if($('ml'+id))hitungMl(id)});
function renderCart(){
 $('cartN').textContent=cart.reduce((a,c)=>a+c.qty,0);
 if(!cart.length){$('cartList').innerHTML='<div class="card mu kosong">Keranjang masih kosong.</div>';$('cartForm').style.display='none';return}
 $('cartList').innerHTML=cart.map((c,i)=>{
  if(c.tipe==='discovery')return `<div class="card item" style="border-color:#d4af3766"><div class="rr"><b>Paket Discovery Set (3 × 2 ml)</b><button class="btn2" onclick="hapus(${i})" aria-label="Hapus">✕</button></div><div class="kecil mu">${c.picks.map(id=>esc(SS.produk[id].nama)).join(' · ')}</div><div class="kecil">${rp(SS.discovery.harga)} / paket</div><div class="row" style="margin-top:6px"><button class="btn2" onclick="ubahQty(${i},-1)">−</button><b>${c.qty}</b><button class="btn2" onclick="ubahQty(${i},1)">+</button><button class="btn2" onclick="bukaDiscovery(${i})">Ganti pilihan</button></div></div>`;
  const p=SS.produk[c.id];return `<div class="card item"><div class="item-r">${thumbHtml(p)}<div style="flex:1;min-width:0"><div class="rr"><b>${esc(p.brand)} – ${esc(p.nama)}</b><button class="btn2" onclick="hapus(${i})" aria-label="Hapus">✕</button></div><div class="kecil mu">${c.ml?c.ml+' ml · '+rp(Math.round(nilaiHarga(c)/c.ml))+' / ml':'Full Bottle'} · ${rp(nilaiHarga(c))}${p.flash&&c.ml?' 🔥':''}</div>${c.ml?`<select onchange="cart[${i}].bt=+this.value;simpan();hitung()">${SS.botol.map((b,k)=>`<option value="${k}" ${c.bt===k?'selected':''}>${esc(b.nama)} (${b.biaya?'+'+rp(b.biaya)+' / botol':'Gratis'})</option>`).join('')}</select>`:''}<div class="row" style="margin-top:6px"><button class="btn2" onclick="ubahQty(${i},-1)">−</button><b>${c.qty}</b><button class="btn2" onclick="ubahQty(${i},1)">+</button></div></div></div></div>`}).join('');
 $('cartForm').style.display='block';hitung();
}
function hapus(i){cart.splice(i,1);simpan();renderCart()}function ubahQty(i,d){cart[i].qty+=d;if(cart[i].qty<1)cart.splice(i,1);simpan();renderCart()}
let lokasi=null,peta=null,pin=null,bonus=[];
function payload(){return {items:cart.map(c=>c.tipe==='discovery'?{tipe:'discovery',picks:c.picks,qty:c.qty}:{id:c.id,ml:c.ml,qty:c.qty,bt:c.bt}),lat:lokasi?lokasi.lat:null,lng:lokasi?lokasi.lng:null,voucher:$('kVoucher').value,bonus,nama:$('kNama').value,telepon:$('kTelp').value,alamat:$('kAlamat').value,metode:$('kMetode').value,catatan:$('kCatatan').value,label:$('kLabel').value}}
async function hitung(){if(!cart.length)return;const r=await api('index.php?p=checkout',fdata({aksi:'hitung',payload:JSON.stringify(payload())}));const b=$('ringkas');
 if(!r.ok){b.innerHTML='<span style="color:#ff8a80">'+esc(r.err)+'</span>';return}const s=r.ringkasan,row=(l,v,c)=>`<div class="rr kecil"><span class="${c?'':'mu'}" ${c?'style="color:#8ee6ae"':''}>${l}</span><span>${v}</span></div>`;
 b.innerHTML=row('Subtotal',rp(s.subtotal))+(s.diskon_kuantitas?row('Diskon kuantitas','− '+rp(s.diskon_kuantitas),1):'')+(s.diskon_belanja?row('Diskon belanja decant &gt; Rp 100.000','− '+rp(s.diskon_belanja),1):'')+(s.diskon_voucher?row('Voucher '+esc(s.voucher),'− '+rp(s.diskon_voucher),1):'')+(s.biaya_botol?row('Upgrade botol','+ '+rp(s.biaya_botol)):'')+row('Ongkir',s.jarak===null?'Tentukan lokasi di peta':(s.ongkir?rp(s.ongkir):'Gratis')+' ('+s.jarak+' km)')+`<div class="rr"><b>Total</b><b style="color:var(--gold-2)">${rp(s.total)}</b></div><div class="jam ${s.jam_aktif?'ya':'tdk'}" style="margin-top:6px;font-size:.72rem;border-radius:10px">${esc(s.jam_teks)}</div>`;
 $('jarakInfo').textContent=s.jarak===null?'':s.jarak+' km dari toko · ongkir '+(s.ongkir?rp(s.ongkir):'gratis');
 $('bonusBox').innerHTML=s.bonus_ok?`<div class="card" style="background:#12301f"><b>Selamat! Anda berhak mendapat BONUS 2 pcs Decant (masing-masing 2 ml) Gratis!</b><select id="bn1" onchange="setBonus()"></select><select id="bn2" onchange="setBonus()" style="margin-top:4px"></select></div>`:'';
 if(s.bonus_ok){const o='<option value="">– pilih parfum bonus –</option>'+Object.values(SS.produk).filter(p=>Object.keys(p.harga).some(k=>k!=='FB')).map(p=>`<option value="${p.id}">${esc(p.brand+' '+p.nama)}</option>`).join('');['bn1','bn2'].forEach((id,i)=>{$(id).innerHTML=o;$(id).value=bonus[i]||''})}else bonus=[];
}
function setBonus(){bonus=[$('bn1').value,$('bn2').value].filter(Boolean).map(Number)}
function bukaKeranjang(){$('cart').classList.add('on');$('cartOv').classList.add('on');$('cart').setAttribute('aria-hidden','false');document.body.classList.add('noscroll');renderCart();initPetaBeli()}
function tutupKeranjang(){$('cart').classList.remove('on');$('cartOv').classList.remove('on');$('cart').setAttribute('aria-hidden','true');document.body.classList.remove('noscroll')}
addEventListener('keydown',e=>{if(e.key==='Escape'){tutupKeranjang();tutupModal()}});
function initPetaBeli(){if(peta){setTimeout(()=>peta.invalidateSize(),450);return}
 peta=L.map('petaBeli').setView(SS.toko,13);L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(peta);
 L.marker(SS.toko).addTo(peta).bindPopup('<b>Pusat toko</b><br>'+esc(SS.tokoNama));L.circle(SS.toko,{radius:5000,color:'#d4af37',fillOpacity:.05}).addTo(peta);
 peta.on('click',e=>setLokasi(e.latlng.lat,e.latlng.lng));setTimeout(()=>peta.invalidateSize(),450)}
function setLokasi(lat,lng){lokasi={lat:+lat.toFixed(6),lng:+lng.toFixed(6)};if(pin)pin.setLatLng([lat,lng]);else pin=L.marker([lat,lng]).addTo(peta);hitung()}
function lokasiSaya(){if(!navigator.geolocation)return toast('Browser tidak mendukung GPS.');navigator.geolocation.getCurrentPosition(p=>{setLokasi(p.coords.latitude,p.coords.longitude);peta.setView([p.coords.latitude,p.coords.longitude],15)},()=>toast('Lokasi tidak diizinkan. Klik titik di peta secara manual.'),{enableHighAccuracy:true,timeout:10000})}
SS.metode.forEach(m=>{const o=document.createElement('option');o.value=m;o.textContent=m;$('kMetode').appendChild(o)});
function infoBayar(){const m=$('kMetode').value;$('infoBayar').innerHTML=m?'<b>'+esc(m)+'</b><br>'+(SS.rek?esc(SS.rek).replace(/\n/g,'<br>'):'Hubungi admin untuk nomor rekening / QRIS.'):'Pilih metode pembayaran untuk melihat instruksi.'}
async function kirim(){const fd=fdata({aksi:'kirim',payload:JSON.stringify(payload())});if($('kBukti').files[0])fd.append('bukti',$('kBukti').files[0]);if($('kStiker').files[0])fd.append('stiker',$('kStiker').files[0]);
 $('btnKirim').disabled=true;try{const r=await api('index.php?p=checkout',fd);if(!r.ok){toast(r.err);return}
  cart=[];simpan();bonus=[];tutupKeranjang();renderCart();
  modal(`<h2 style="color:var(--gold)">Pesanan ${esc(r.kode)} tersimpan</h2><p>Total <b>${rp(r.total)}</b> · jarak ${r.jarak} km · ongkir ${r.ongkir?rp(r.ongkir):'Gratis'}</p><div class="jam ${r.jam_aktif?'ya':'tdk'}" style="border-radius:10px">${esc(r.jam_teks)}</div><div class="row" style="margin-top:10px"><a class="btn" style="background:#25d366" href="${esc(r.wa_url)}" target="_blank" rel="noopener">📲 Konfirmasi ke WhatsApp Admin</a><button class="btn2" onclick="$('lcQ').value='${esc(r.kode)}';tutupModal();pilihTab('lacak');lacak()">Lacak pesanan</button><button class="btn2" onclick="tutupModal()">Tutup</button></div><p class="kecil mu">Simpan kode pesananmu untuk melacak status.</p>`);
 }catch(e){toast('Gagal mengirim pesanan.')}finally{$('btnKirim').disabled=false}}
/* Paket Discovery Set: pilih tepat 3 parfum (2 ml) */
let dsPicks=[],dsEdit=-1;
function bukaDiscovery(idx=-1){dsEdit=idx;dsPicks=idx>=0?[...cart[idx].picks]:[];
 modal(`<h2>Paket Discovery Set</h2><p class="kecil mu">Pilih tepat <b>3 parfum berbeda</b> dari <b>lokal Tier C &amp; D</b> (ukuran 2 ml). Harga flat ${rp(SS.discovery.harga)} per paket.</p><input id="dsCari" placeholder="Cari parfum…" oninput="dsRender()"><div id="dsList" class="ds-list"></div><div class="rr"><span id="dsInfo" class="kecil"></span><div class="row"><button class="btn2" onclick="tutupModal()">Batal</button><button class="btn" id="dsOk" onclick="dsSimpan()">Simpan ke keranjang</button></div></div>`);dsRender()}
function dsRender(){const q=($('dsCari').value||'').toLowerCase();$('dsList').innerHTML=SS.discovery.eligible.filter(p=>(p.brand+' '+p.nama+' '+p.cat+' '+p.tier).toLowerCase().includes(q)).map(p=>`<label class="ds-item ${dsPicks.includes(p.id)?'on':''}"><input type="checkbox" ${dsPicks.includes(p.id)?'checked':''} onchange="dsToggle(${p.id},this)"><span><b>${esc(p.nama)}</b> <span class="mu kecil">${esc(p.brand)} · ${esc(p.tier)}${p.cat?' · '+esc(p.cat):''}</span></span></label>`).join('')||'<div class="mu">Tidak ada parfum yang cocok.</div>';dsInfo()}
function dsToggle(id,cb){const i=dsPicks.indexOf(id);if(i>=0)dsPicks.splice(i,1);else if(dsPicks.length>=3){cb.checked=false;return toast('Maksimal 3 parfum untuk satu paket.')}else dsPicks.push(id);dsRender()}
function dsInfo(){$('dsInfo').textContent='Terpilih '+dsPicks.length+'/3'+(dsPicks.length?': '+dsPicks.map(i=>SS.produk[i].nama).join(', '):'');$('dsOk').disabled=dsPicks.length!==3}
function dsSimpan(){if(dsPicks.length!==3)return toast('Pilih tepat 3 parfum.');if(dsEdit>=0)cart[dsEdit].picks=[...dsPicks];else cart.push({tipe:'discovery',picks:[...dsPicks],qty:1,id:0,ml:0,bt:0});simpan();tutupModal();bukaKeranjang()}
/* bandingkan */
let cmp=[];
function togCmp(id){const i=cmp.indexOf(id);if(i>=0)cmp.splice(i,1);else if(cmp.length>=3)return toast('Maksimal 3 parfum untuk dibandingkan.');else cmp.push(id);document.querySelectorAll('[id^=cmp]').forEach(b=>{if(b.id!=='cmpBar')b.textContent=cmp.includes(+b.id.slice(3))?'✓ Dibandingkan':'⚖️ Bandingkan'});const b=$('cmpBar');b.style.display=cmp.length>=2?'block':'none';b.textContent='⚖️ Bandingkan ('+cmp.length+'/3 Parfum) – Klik untuk Lihat Perbandingan'}
function lihatCmp(){const L2=cmp.map(i=>SS.produk[i]);const row=(l,f)=>`<tr><th style="text-align:left" class="mu kecil">${l}</th>${L2.map(p=>`<td style="padding:6px;vertical-align:top">${f(p)}</td>`).join('')}</tr>`;
 const hg=(p,k)=>p.harga[k]?rp(p.harga[k])+(k==='FB'?'':'<div class="kecil mu">'+rp(Math.round(p.harga[k]/k))+' / ml</div>'):'–';
 modal(`<h2>Bandingkan Parfum</h2><div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;min-width:420px">${row('Nama & Brand',p=>`<b>${esc(p.brand)}</b><br>${esc(p.nama)}`)}${row('Kategori',p=>esc(p.tier))}${row('Status',p=>p.dupe?'Dupe / inspired by: '+esc(p.dupe):'Original')}${row('Karakter (Vibe)',p=>esc(p.vibe.join(', ')||'–'))}${row('Notes',p=>esc(p.notes.join(', ')||'–')+(p.conf!=='verified'?' <span class="bdg warn">'+(p.conf==='estimated'?'estimasi':'belum terverifikasi')+'</span>':''))}${row('Waktu',p=>esc(p.slot)+' · '+esc(p.waktu))}${row('Lingkungan',p=>esc(p.env))}${row('Gender',p=>esc(p.gender))}${row('Versatility',p=>esc(p.vs))}${row('Rating',p=>p.rating.n?'★ '+p.rating.a+' ('+p.rating.n+')':'–')}${[1,2,3,5,10,15,'FB'].map(k=>row(k==='FB'?'Harga Full Bottle':'Harga '+k+' ml',p=>hg(p,k))).join('')}</table></div><div class="row" style="margin-top:8px"><button class="btn2" onclick="tutupModal()">Tutup</button></div>`)}
/* review bintang + foto */
async function bukaReview(id){const p=SS.produk[id],r=await api('index.php?aksi=review_list&id='+id);
 modal(`<h2>${esc(p.brand)} – ${esc(p.nama)}</h2><div style="max-height:260px;overflow:auto">${(r.review||[]).map(x=>`<div class="card ulasan"><div class="rr"><b>${esc(x.nama)}</b><span style="color:var(--gold)">${'★'.repeat(x.rating)}${'☆'.repeat(5-x.rating)}</span></div><div class="kecil">${esc(x.komentar)}</div>${x.foto_review?`<a href="${esc(x.foto_review)}" target="_blank" rel="noopener"><img class="thumb-r" loading="lazy" src="${esc(x.foto_review)}" alt="Foto review ${esc(x.nama)}"></a>`:''}</div>`).join('')||'<div class="mu">Belum ada review.</div>'}</div><input id="rvNama" placeholder="Nama" style="margin-top:8px"><select id="rvRat">${[5,4,3,2,1].map(n=>`<option value="${n}">${n} bintang</option>`).join('')}</select><textarea id="rvKom" rows="2" placeholder="Komentar tentang wangi / ketahanan"></textarea><label class="kecil mu">Foto barang yang kamu terima (opsional, maks 2 MB)</label><input id="rvFoto" type="file" accept="image/*"><div class="row" style="margin-top:6px"><button class="btn" onclick="kirimReview(${id})">Kirim review</button><button class="btn2" onclick="tutupModal()">Tutup</button></div>`)}
async function kirimReview(id){const fd=fdata({aksi:'review_kirim',produk_id:id,nama:$('rvNama').value,rating:$('rvRat').value,komentar:$('rvKom').value});if($('rvFoto').files[0])fd.append('foto',$('rvFoto').files[0]);const r=await api('index.php',fd);if(!r.ok)return toast(r.err);toast('Terima kasih! Review tersimpan.');location.reload()}
/* AI */
const AQ=[['☀️ Parfum Pagi/Siang Kuliah (Outdoor)','Rekomendasi parfum untuk pagi dan siang buat kuliah di outdoor yang versatile'],['🌙 Parfum Malam / Ngedate (Indoor)','Parfum malam buat ngedate indoor'],['🔥 Paling Versatile (Segala Cuaca)','Parfum paling versatile segala cuaca'],['👨 Rekomendasi Cowok Maskulin','Rekomendasi parfum cowok maskulin'],['👩 Rekomendasi Cewek Manis/Floral','Rekomendasi parfum cewek manis floral'],['💎 Dupe Parfum Mahal Terbaik','Dupe parfum mahal terbaik'],['🍍 Fresh Nanas','Parfum fresh nanas'],['☕ Kopi & Caramel Malam','Parfum kopi caramel untuk malam']];
$('aiChips').innerHTML=AQ.map(([l,q])=>`<button class="btn2 kecil" data-q="${esc(q)}">${l}</button>`).join('');$('aiChips').onclick=e=>{if(e.target.dataset.q)tanyaAI(e.target.dataset.q)};
function aiMsg(h,cls){const d=document.createElement('div');d.className='bub '+cls;d.innerHTML=h;$('aiBox').appendChild(d);return d}
aiMsg('Halo! Aku <b>Scent Advisor</b>. Ceritakan parfum yang kamu cari: notes (nanas, vanilla…), karakter (fresh, manis…), waktu, gender, lingkungan, atau parfum mahal yang mau dicari dupe-nya.','bot');
function kartuAI(x){const gold=l=>l.hit?'bdg gold':'bdg';return `<div class="card kecil"><div class="mu">${esc(x.brand)}</div><h3>${esc(x.nama)}</h3>${x.dupe?`<span class="bdg g">Dupe: ${esc(x.dupe)}</span>`:''}<div>${x.vibe.map(v=>`<span class="${gold(v)}">${esc(v.l)}</span>`).join('')||'<span class="mu">karakter belum tercatat</span>'}</div><div><span class="mu">Notes:</span> ${x.notes.map(n=>`<span class="${gold(n)}">${esc(n.l)}</span>`).join('')||'<span class="mu">belum tercatat</span>'}${x.conf==='estimated'?'<span class="bdg warn">estimasi</span>':x.conf==='unverified'?'<span class="bdg warn">belum terverifikasi</span>':''}</div><div><span class="bdg g">${esc(x.slot)}${x.slot_est?' (estimasi)':''} · ${esc(x.waktu)}</span><span class="bdg">${esc(x.env)}</span><span class="bdg">${esc(x.gender)}</span><span class="bdg">Versatility: ${esc(x.vs)}</span></div>${x.alasan?`<div style="color:var(--gold)">Alasan: ${esc(x.alasan)}</div>`:''}${x.tersedia?`<button class="btn" style="width:100%;margin-top:6px" onclick="tambah(${x.id},${x.uk==='FB'?0:x.uk});bukaKeranjang()">Tambah ke Keranjang (${x.uk==='FB'?'Full Bottle':x.uk+' ml'} · ${rp(x.harga)}${x.flash?' 🔥':''})</button>`:'<div class="mu">Stok habis</div>'}</div>`}
async function tanyaAI(q){q=(q||$('aiIn').value).trim();if(!q)return;$('aiIn').value='';aiMsg(esc(q),'me');
 try{const r=await (await fetch('index.php?p=ai',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF':SS.csrf},body:JSON.stringify({q})})).json();
  const d=aiMsg(r.h,'bot');if((r.recs||[]).length){const g=document.createElement('div');g.className='grid';g.style.marginTop='6px';g.innerHTML=r.recs.map(kartuAI).join('');d.appendChild(g)}
  if((r.btns||[]).length){const b=document.createElement('div');b.className='row';b.style.marginTop='6px';r.btns.forEach(([l,qq])=>{const x=document.createElement('button');x.className='btn2 kecil';x.textContent=l;x.onclick=()=>qq.startsWith('@cat:')?(location.href='index.php?q='+encodeURIComponent(qq.slice(5))):tanyaAI(qq);b.appendChild(x)});d.appendChild(b)}
 }catch(e){aiMsg('Maaf, AI sedang tidak bisa dihubungi.','bot')}$('aiBox').scrollTop=1e9}
$('aiIn').addEventListener('keydown',e=>{if(e.key==='Enter')tanyaAI()});
/* chat preloved */
async function ambilChat(){const r=await api('index.php?aksi=chat_ambil');if(!r.ok)return;$('chatBox').innerHTML=r.pesan.map(m=>m.pengirim==='sistem'?`<div class="kecil mu" style="text-align:center">${esc(m.pesan)}</div>`:`<div class="bub ${m.pengirim==='pengguna'?'me':'bot'}"><div class="kecil mu">${m.pengirim==='admin'?'Admin':'Kamu'}</div>${m.nama_parfum?`<b>Tawaran jual parfum</b><br>Parfum: ${esc(m.nama_parfum)}<br>Kondisi: ${esc(m.kondisi||'-')}<br>Harga: ${rp(m.harga_tawar||0)}<br>`:''}${m.foto?`<img src="${esc(m.foto)}" style="max-height:110px;border-radius:6px"><br>`:''}${esc(m.pesan||'')}</div>`).join('')||'<div class="mu kecil">Belum ada pesan. Kirim kartu penawaran atau tulis pesan.</div>';$('chatBox').scrollTop=1e9}
async function kirimChat(kartu){const o={aksi:'chat_kirim'};if(kartu){o.nama_parfum=$('chNama').value;o.kondisi=$('chKondisi').value;o.harga_tawar=$('chHarga').value}else o.pesan=$('chPesan').value;const fd=fdata(o);if(kartu&&$('chFoto').files[0])fd.append('foto',$('chFoto').files[0]);const r=await api('index.php',fd);if(!r.ok)return toast(r.err);$('chPesan').value='';if(kartu){$('chNama').value='';$('chHarga').value='';$('chFoto').value=''}ambilChat()}
async function statusChat(s){const r=await api('index.php',fdata({aksi:'chat_status',status:s}));if(!r.ok)return toast(r.err);ambilChat()}
setInterval(()=>{if($('preloved').classList.contains('on'))ambilChat()},8000);
/* lacak pesanan + ETA kurir */
let lcTimer=null,lcMap=null;
async function lacak(q){q=q||$('lcQ').value.trim();clearInterval(lcTimer);const r=await api('index.php?aksi=lacak&q='+encodeURIComponent(q));const o=$('lcOut');if(!r.ok){o.innerHTML='<div class="mu">'+esc(r.err)+'</div>';return}
 if(r.mode==='list'){o.innerHTML=r.daftar.map(d=>`<div class="card rr" style="margin:4px 0"><span><b>${esc(d.kode)}</b> · ${esc(d.status_label)} · ${rp(d.total)}</span><button class="btn2" onclick="lacak('${esc(d.kode)}')">Detail</button></div>`).join('')||'<div class="mu">Belum ada pesanan untuk nomor ini.</div>';return}
 tampilDetail(r.pesanan);if(r.pesanan.status===3)lcTimer=setInterval(async()=>{const x=await api('index.php?aksi=track&q='+encodeURIComponent(r.pesanan.kode));if(x.ok)tampilDetail(x.pesanan)},10000)}
function tampilDetail(p){const st=[1,2,3,4].map(i=>`<span style="flex:1;height:6px;border-radius:3px;background:${i<=p.status?'var(--gold)':'var(--navy-600)'}"></span>`).join('');
 const k=p.kurir,eta=k&&k.eta!==null?`<div class="jam ya">⏱ Perkiraan sampai ±${k.eta} menit${k.update!==null?' (lokasi kurir diperbarui '+k.update+' dtk lalu)':''}</div>`:(k?'<div class="jam tdk">Kurir belum membagikan lokasi GPS.</div>':'');
 $('lcOut').innerHTML=`<div class="card"><div class="rr"><b>${esc(p.kode)}</b><b>${rp(p.total)}</b></div><div class="row" style="margin:6px 0">${st}</div><div style="color:var(--gold)">${esc(p.status_label)}</div><div class="kecil mu">${esc(p.jam)}</div>${p.items.map(i=>`<div class="kecil mu">${i.qty}× ${esc(i.label)}</div>`).join('')}${k?`<div class="card row" style="margin:8px 0;background:#10192a">${k.foto?`<img src="${esc(k.foto)}" alt="Foto kurir" style="width:64px;height:64px;border-radius:50%;object-fit:cover">`:'<div style="width:64px;height:64px;border-radius:50%;background:var(--navy-600)"></div>'}<div><b>${esc(k.nama)}</b><br><span class="kecil">Plat: ${esc(k.plat||'-')}</span><br><a href="${esc(k.wa)}" target="_blank" rel="noopener" class="kecil">💬 Chat WA Kurir</a></div></div>${eta}`:''}${p.status===3?'<div id="lcPeta" class="peta"></div>':''}${p.bukti_terima?`<img src="${esc(p.bukti_terima)}" alt="Bukti diterima" style="max-height:140px;border-radius:8px">`:''}</div>`;
 if(p.status===3){lcMap=L.map('lcPeta').setView([p.lat,p.lng],14);L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap'}).addTo(lcMap);L.marker(SS.toko).addTo(lcMap).bindPopup('Toko');L.marker([p.lat,p.lng]).addTo(lcMap).bindPopup('Tujuan');const pts=[SS.toko,[p.lat,p.lng]];if(k&&k.lat!==null){L.circleMarker([k.lat,k.lng],{radius:9,color:'#25d366',fillOpacity:.9}).addTo(lcMap).bindPopup('Kurir');pts.push([k.lat,k.lng])}lcMap.fitBounds(pts,{padding:[30,30]})}}
renderCart();simpan();
</script>
</body></html>
<?php
}

// ============================================================================
// 6. CHECKOUT  (dulu checkout.php)  →  index.php?p=checkout
// ============================================================================
if (HALAMAN === 'checkout') {
/**
 * index.php?p=checkout – seluruh logika harga dihitung ULANG di server (harga dari klien tidak dipercaya).
 *   POST aksi=hitung  payload={...}            -> pratinjau total (dipanggil saat keranjang/peta berubah)
 *   POST aksi=kirim   payload={...} + file bukti (+ stiker) -> simpan pesanan ke database
 * payload: {items:[{id,ml,qty,bt} | {tipe:'discovery',picks:[id,id,id],qty}], lat, lng, voucher, bonus:[id,id], nama, telepon, alamat,
 *           metode, catatan, label}   (ml = 0 berarti Full Bottle)
 */
function hitung_pesanan(PDO $db, array $in): array
{
    $set = pengaturan();
    $items = $in['items'] ?? null;
    if (!is_array($items) || !$items || count($items) > 60) {
        return ['err' => 'Keranjang kosong.'];
    }
    $prod = [];
    foreach (muat_produk() as $p) { $prod[$p['id']] = $p; }

    $baris = []; $subtotal = 0; $decant = 0; $qtyTotal = 0; $botol = 0; $perProduk = []; $mlPerProduk = [];
    $subReguler = 0; $qtyReguler = 0; $decantReguler = 0; // item reguler SAJA (tanpa Discovery Set) untuk dasar diskon
    foreach ($items as $it) {
        $q = (int)($it['qty'] ?? 0);
        if (($it['tipe'] ?? '') === 'discovery') { // Paket Discovery Set: harga flat, WAJIB 3 parfum berbeda (2 ml)
            if (!(int)$set['discovery_aktif']) { return ['err' => 'Paket Discovery Set sedang tidak tersedia.']; }
            if ($q < 1 || $q > 20) { return ['err' => 'Jumlah paket Discovery Set tidak valid.']; }
            $picks = array_values(array_unique(array_map('intval', (array)($it['picks'] ?? []))));
            $ok = count($picks) === 3;
            foreach ($picks as $pid) {
                if (isset($prod[$pid]) && !in_array($prod[$pid]['tier'], DISCOVERY_TIER, true)) { // Tier A (Niche) & B (Timur Tengah) dilarang
                    return ['err' => $prod[$pid]['brand'] . ' ' . $prod[$pid]['nama'] . ' tidak bisa dipilih: Paket Discovery Set hanya untuk parfum lokal Tier C dan D.'];
                }
                if (!isset($prod[$pid]) || !discovery_layak($prod[$pid])) { $ok = false; }
            }
            if (!$ok) { return ['err' => 'Paket Discovery Set: pilih tepat 3 parfum berbeda (Tier C/D, ukuran 2 ml) yang tersedia.']; }
            $harga = (int)$set['discovery_harga'];
            $detail = []; $modal = 0;
            foreach ($picks as $pid) {
                $detail[] = ['id' => $pid, 'nama' => $prod[$pid]['brand'] . ' – ' . $prod[$pid]['nama']];
                $modal += (int)$prod[$pid]['modal_per_ml'] * 2;
                $mlPerProduk[$pid] = ($mlPerProduk[$pid] ?? 0) + 2 * $q;
            }
            $subtotal += $harga * $q; $decant += $harga * $q; $qtyTotal += $q;
            $baris[] = ['tipe' => 'discovery', 'id' => null, 'nama' => 'Paket Discovery Set (3 × 2 ml)', 'ml' => 0, 'qty' => $q, 'harga' => $harga,
                'bt' => 0, 'biaya_botol' => 0, 'modal' => $modal, 'detail' => $detail];
            continue;
        }
        $id = (int)($it['id'] ?? 0); $ml = (int)($it['ml'] ?? 0); $bt = (int)($it['bt'] ?? 0);
        $p = $prod[$id] ?? null;
        if (!$p || $q < 1 || $q > 99 || $ml < 0) { return ['err' => 'Item keranjang tidak valid.']; }
        if (!($ml === 0 ? in_array('FB', ukuran_tersedia($p), true) : ml_valid($p, $ml))) {
            return ['err' => $p['brand'] . ' ' . $p['nama'] . ($ml === 0 ? ' (Full Bottle)' : " $ml ml") . ' sudah tidak tersedia / stok habis.'];
        }
        $harga = $ml === 0 ? harga_fb($p) : harga_efektif($p, $ml); // memakai harga flash sale bila masih berlaku
        if ($ml === 0 || $bt < 0 || $bt >= count(BOTOL)) { $bt = 0; }
        $biayaBotol = BOTOL[$bt]['biaya'] * $q;
        $subtotal += $harga * $q; $qtyTotal += $q; $botol += $biayaBotol;
        $subReguler += $harga * $q; $qtyReguler += $q;
        if ($ml > 0) { $decant += $harga * $q; $decantReguler += $harga * $q; $mlPerProduk[$id] = ($mlPerProduk[$id] ?? 0) + $ml * $q; }
        $perProduk[$id] = ($perProduk[$id] ?? 0) + $q;
        $baris[] = ['tipe' => 'produk', 'id' => $id, 'nama' => $p['brand'] . ' – ' . $p['nama'], 'ml' => $ml, 'qty' => $q, 'harga' => $harga,
            'bt' => $bt, 'biaya_botol' => $biayaBotol, 'modal' => $ml === 0 ? $p['modal_fb'] : (int)round($p['modal_per_ml'] * $ml), 'detail' => null];
    }

    // Bonus 2 pcs decant 2 ml jika belanja decant > Rp 250.000
    $bonusOk = $decant > BONUS_MIN; $bonus = [];
    if ($bonusOk) {
        foreach (array_slice((array)($in['bonus'] ?? []), 0, 2) as $bid) {
            $bid = (int)$bid; $p = $prod[$bid] ?? null;
            if (!$p || !array_filter(ukuran_tersedia($p), 'is_int') || $p['preloved'] || $p['sealed']) { continue; }
            $bonus[] = $bid; $mlPerProduk[$bid] = ($mlPerProduk[$bid] ?? 0) + 2;
        }
    }
    foreach ($mlPerProduk as $id => $ml) {
        if ($ml > $prod[$id]['stok_ml']) { return ['err' => 'Sisa cairan ' . $prod[$id]['brand'] . ' ' . $prod[$id]['nama'] . ' hanya ' . $prod[$id]['stok_ml'] . ' ml.']; }
    }
    // Minimum pembelian
    if ($subtotal < (int)$set['min_belanja']) { return ['err' => 'Minimum belanja ' . rp($set['min_belanja']) . '.']; }
    foreach ($perProduk as $id => $q) {
        if ($q < (int)$set['min_qty']) { return ['err' => 'Minimal ' . $set['min_qty'] . ' pcs untuk ' . $prod[$id]['brand'] . ' ' . $prod[$id]['nama'] . '.']; }
    }
    // Jarak dari titik pusat toko (Pindang Umak) & ongkir
    $lat = isset($in['lat']) && is_numeric($in['lat']) ? (float)$in['lat'] : null;
    $lng = isset($in['lng']) && is_numeric($in['lng']) ? (float)$in['lng'] : null;
    $jarak = null; $ongkir = 0;
    if ($lat !== null && $lng !== null) {
        if (abs($lat) > 90 || abs($lng) > 180) { return ['err' => 'Koordinat lokasi tidak valid.']; }
        $jarak = round(haversine(TOKO_LAT, TOKO_LNG, $lat, $lng), 2);
        if ($jarak > (float)$set['max_km']) { return ['err' => "Lokasi {$jarak} km dari toko, di luar jangkauan layanan ({$set['max_km']} km)."]; }
        $ongkir = hitung_ongkir($jarak);
    }
    // Diskon kuantitas & belanja decant > Rp 100.000 HANYA dari item reguler (Discovery Set tidak ikut), lalu voucher berkuota
    $pct = $qtyReguler >= 5 ? 0.10 : ($qtyReguler >= 3 ? 0.05 : 0.0);
    $dKuantitas = (int)round($subReguler * $pct);
    $dBelanja = $decantReguler > DISKON_BELANJA_MIN ? DISKON_BELANJA_NILAI : 0;
    $setelah = max(0, $subtotal - $dKuantitas - $dBelanja);
    $voucher = null; $dVoucher = 0;
    $kode = strtoupper(trim((string)($in['voucher'] ?? '')));
    if ($kode !== '') {
        $st = $db->prepare('SELECT * FROM voucher WHERE kode = ?');
        $st->execute([$kode]);
        $voucher = $st->fetch() ?: null;
        if (!$voucher || !(int)$voucher['aktif']) { return ['err' => 'Kode voucher tidak valid.']; }
        if ((int)$voucher['terpakai'] >= (int)$voucher['kuota_maks']) { return ['err' => 'Kuota voucher ' . $kode . ' sudah habis.']; }
        $dVoucher = $voucher['tipe'] === 'persen' ? (int)round($setelah * (int)$voucher['nilai'] / 100) : min($setelah, (int)$voucher['nilai']);
    }
    $total = max(0, $setelah - $dVoucher) + $botol + $ongkir;
    return ['baris' => $baris, 'subtotal' => $subtotal, 'decant' => $decant, 'qty' => $qtyTotal, 'pct' => $pct,
        'd_kuantitas' => $dKuantitas, 'd_belanja' => $dBelanja, 'd_voucher' => $dVoucher, 'voucher' => $voucher,
        'biaya_botol' => $botol, 'ongkir' => $ongkir, 'jarak' => $jarak, 'lat' => $lat, 'lng' => $lng,
        'total' => $total, 'bonus' => $bonus, 'bonus_ok' => $bonusOk, 'jam' => jam_status()];
}
function ringkas_pesanan(array $r): array
{
    return ['subtotal' => $r['subtotal'], 'diskon_kuantitas' => $r['d_kuantitas'], 'diskon_belanja' => $r['d_belanja'],
        'diskon_voucher' => $r['d_voucher'], 'voucher' => $r['voucher']['kode'] ?? '', 'biaya_botol' => $r['biaya_botol'],
        'ongkir' => $r['ongkir'], 'jarak' => $r['jarak'], 'total' => $r['total'], 'bonus_ok' => $r['bonus_ok'],
        'jam_aktif' => $r['jam']['aktif'], 'jam_teks' => $r['jam']['teks']];
}

// ============================================================ endpoint
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'err' => 'Metode tidak diizinkan.'], 405);
}
csrf_wajib(true);
$in = json_decode((string)($_POST['payload'] ?? '{}'), true);
if (!is_array($in)) {
    json_out(['ok' => false, 'err' => 'Data tidak valid.'], 400);
}
$db = db();
$aksi = $_POST['aksi'] ?? 'hitung';

if ($aksi === 'hitung') {
    $r = hitung_pesanan($db, $in);
    isset($r['err']) ? json_out(['ok' => false, 'err' => $r['err']]) : json_out(['ok' => true, 'ringkasan' => ringkas_pesanan($r)]);
}
if ($aksi !== 'kirim') {
    json_out(['ok' => false, 'err' => 'Aksi tidak dikenal.'], 400);
}

// ---- kirim pesanan ----
if (time() - (int)($_SESSION['order_ts'] ?? 0) < 8) {
    json_out(['ok' => false, 'err' => 'Terlalu cepat. Tunggu beberapa detik lalu coba lagi.'], 429);
}
$nama = trim((string)($in['nama'] ?? ''));
$telp = preg_replace('/\D/', '', (string)($in['telepon'] ?? ''));
if (str_starts_with($telp, '0')) { $telp = '62' . substr($telp, 1); }
$alamat = trim((string)($in['alamat'] ?? ''));
$metode = (string)($in['metode'] ?? '');
$catatan = mb_substr(trim((string)($in['catatan'] ?? '')), 0, 400);
$label = mb_substr(trim((string)($in['label'] ?? '')), 0, 80);
if (mb_strlen($nama) < 2 || mb_strlen($nama) > 80) { json_out(['ok' => false, 'err' => 'Isi nama pengguna (2–80 karakter).']); }
if (!preg_match('/^62\d{8,13}$/', $telp)) { json_out(['ok' => false, 'err' => 'Nomor telepon/WhatsApp tidak valid.']); }
if (mb_strlen($alamat) < 5 || mb_strlen($alamat) > 300) { json_out(['ok' => false, 'err' => 'Isi alamat lengkap.']); }
if (!in_array($metode, METODE_BAYAR, true)) { json_out(['ok' => false, 'err' => 'Pilih metode pembayaran.']); }
if (!isset($in['lat'], $in['lng'])) { json_out(['ok' => false, 'err' => 'Tentukan lokasi pengantaran di peta.']); }

$files = [];
try {
    $bukti = simpan_upload($_FILES['bukti'] ?? null, 'bukti');
    if (!$bukti) { json_out(['ok' => false, 'err' => 'Unggah bukti pembayaran.']); }
    $files[] = $bukti;
    $stiker = simpan_upload($_FILES['stiker'] ?? null, 'stiker');
    if ($stiker) { $files[] = $stiker; }
} catch (RuntimeException $e) {
    foreach ($files as $f) { @unlink(__DIR__ . '/' . $f); }
    json_out(['ok' => false, 'err' => $e->getMessage()]);
}

$kode = kode_order($db);
try {
    $db->beginTransaction();
    $r = hitung_pesanan($db, $in);
    if (isset($r['err'])) { throw new RuntimeException($r['err']); }
    if ($r['jarak'] === null) { throw new RuntimeException('Tentukan lokasi pengantaran di peta.'); }
    if ($r['voucher']) { // kuota dikonsumsi atomik: gagal bila sudah penuh
        $u = $db->prepare('UPDATE voucher SET terpakai = terpakai + 1 WHERE id = ? AND terpakai < kuota_maks AND aktif = 1');
        $u->execute([$r['voucher']['id']]);
        if ($u->rowCount() !== 1) { throw new RuntimeException('Kuota voucher ' . $r['voucher']['kode'] . ' sudah habis.'); }
    }
    $now = date('Y-m-d H:i:s');
    $db->prepare('INSERT INTO pesanan (kode,nama,telepon,alamat,lat,lng,jarak_km,ongkir,subtotal,diskon_kuantitas,diskon_belanja,diskon_voucher,voucher_kode,biaya_botol,total,metode_bayar,bukti_bayar,catatan,label_botol,stiker,bonus_json,status,jam_aktif,keterangan_jam,dibuat_pada)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,?,?,?)')
        ->execute([$kode, $nama, $telp, $alamat, $r['lat'], $r['lng'], $r['jarak'], $r['ongkir'], $r['subtotal'], $r['d_kuantitas'],
            $r['d_belanja'], $r['d_voucher'], $r['voucher']['kode'] ?? null, $r['biaya_botol'], $r['total'], $metode, $bukti, $catatan,
            $label, $stiker, json_encode($r['bonus']), $r['jam']['aktif'] ? 1 : 0, $r['jam']['teks'], $now]);
    $ins = $db->prepare('INSERT INTO pesanan_item (pesanan_kode,produk_id,tipe,detail_json,nama_snapshot,ukuran_ml,qty,harga_satuan,jenis_botol,biaya_botol,modal_satuan) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    foreach ($r['baris'] as $b) {
        $ins->execute([$kode, $b['id'], $b['tipe'], $b['detail'] ? json_encode($b['detail'], JSON_UNESCAPED_UNICODE) : null, $b['nama'], $b['ml'], $b['qty'], $b['harga'], $b['bt'], $b['biaya_botol'], $b['modal']]);
    }
    $db->commit();
} catch (Throwable $e) {
    if ($db->inTransaction()) { $db->rollBack(); }
    foreach ($files as $f) { @unlink(__DIR__ . '/' . $f); }
    json_out(['ok' => false, 'err' => $e instanceof RuntimeException ? $e->getMessage() : 'Gagal menyimpan pesanan. Coba lagi.'], $e instanceof RuntimeException ? 200 : 500);
}
$_SESSION['order_ts'] = time();

$baris = array_map(fn($b) => '- ' . $b['qty'] . 'x ' . $b['nama'] . ($b['tipe'] === 'discovery' ? ': ' . implode(', ', array_column($b['detail'], 'nama')) : ' (' . ($b['ml'] ? $b['ml'] . ' ml' : 'Full Bottle') . ')'), $r['baris']);
$teks = "Halo Admin, saya konfirmasi pesanan *$kode*\nNama: $nama\nAlamat: $alamat (" . $r['jarak'] . " km dari toko)\n\n" . implode("\n", $baris)
    . "\n\nOngkir: " . ($r['ongkir'] ? rp($r['ongkir']) : 'Gratis') . "\n*TOTAL: " . rp($r['total']) . "*\nBayar: $metode\n" . $r['jam']['teks']
    . "\n\nBukti pembayaran sudah saya unggah di website.";
json_out(['ok' => true, 'kode' => $kode, 'total' => $r['total'], 'ongkir' => $r['ongkir'], 'jarak' => $r['jarak'],
    'jam_aktif' => $r['jam']['aktif'], 'jam_teks' => $r['jam']['teks'], 'wa_url' => wa_link((string)pengaturan()['wa_admin'], $teks)]);
}

// ============================================================================
// 7. ADMIN  (dulu admin.php)  →  index.php?p=admin
// ============================================================================
if (HALAMAN === 'admin') {
/**
 * index.php?p=admin – dashboard Admin (wajib login).
 * Tab: pesanan (verifikasi, tolak, kirim ke kurir + peta) · produk (stok, HPP, harga, quick upload foto, CRUD)
 *      voucher (CRUD + kuota) · pengaturan (WA, IG, Shopee, rekening, minimum, kategori, akun kurir) · chat preloved
 */
$db = db();
if (isset($_GET['logout'])) { logout_role('admin'); }
$err = null;
if (($_POST['aksi'] ?? '') === 'login') { $err = proses_login('admin'); }
$admin = user_login('admin');
if (!$admin) { form_login('Login Admin', $err); exit; }

$tab = in_array($_GET['tab'] ?? '', ['pesanan', 'produk', 'voucher', 'pengaturan', 'chat', 'review'], true) ? $_GET['tab'] : 'pesanan';

// ------------------------------------------------------------------ logika
function verifikasi_pesanan(PDO $db, string $kode): string
{
    $db->beginTransaction();
    try {
        $st = $db->prepare('SELECT * FROM pesanan WHERE kode = ?'); $st->execute([$kode]);
        $o = $st->fetch();
        if (!$o || (int)$o['status'] !== 1) { throw new RuntimeException('Pesanan tidak berstatus "menunggu verifikasi".'); }
        $it = $db->prepare('SELECT * FROM pesanan_item WHERE pesanan_kode = ?'); $it->execute([$kode]);
        $getP = $db->prepare('SELECT * FROM produk WHERE id = ?');
        $hpp = 0; $dec = 0; $fb = 0;
        foreach ($it->fetchAll() as $i) {
            if (($i['tipe'] ?? 'produk') === 'discovery') { // Paket Discovery Set: 3 parfum x 2 ml x jumlah paket
                foreach (json_arr($i['detail_json']) as $d) {
                    $getP->execute([(int)$d['id']]); $p = $getP->fetch();
                    $pakai = 2 * (int)$i['qty'];
                    if (!$p) { throw new RuntimeException('Parfum paket Discovery sudah dihapus.'); }
                    if ((int)$p['stok_ml'] < $pakai) { throw new RuntimeException('Sisa cairan ' . $d['nama'] . ' tinggal ' . $p['stok_ml'] . ' ml (butuh ' . $pakai . ' ml).'); }
                    $baru = (int)$p['stok_ml'] - $pakai;
                    $db->prepare('UPDATE produk SET stok_ml = ?, sold_out = ? WHERE id = ?')->execute([$baru, ($baru <= 0 && !(int)$p['fb_aktif']) ? 1 : (int)$p['sold_out'], $p['id']]);
                }
                $dec += 3 * (int)$i['qty'];
                $hpp += (int)$i['modal_satuan'] * (int)$i['qty'];
                continue;
            }
            $getP->execute([$i['produk_id']]); $p = $getP->fetch();
            if (!$p) { throw new RuntimeException('Produk ' . $i['nama_snapshot'] . ' sudah dihapus.'); }
            if ((int)$i['ukuran_ml'] > 0) {
                $pakai = (int)$i['ukuran_ml'] * (int)$i['qty'];
                if ((int)$p['stok_ml'] < $pakai) { throw new RuntimeException('Sisa cairan ' . $i['nama_snapshot'] . ' tinggal ' . $p['stok_ml'] . ' ml (butuh ' . $pakai . ' ml).'); }
                $baru = (int)$p['stok_ml'] - $pakai;
                $db->prepare('UPDATE produk SET stok_ml = ?, sold_out = ? WHERE id = ?')->execute([$baru, ($baru <= 0 && !(int)$p['fb_aktif']) ? 1 : (int)$p['sold_out'], $p['id']]);
                $dec += (int)$i['qty'];
            } else {
                $db->prepare('UPDATE produk SET fb_aktif = 0 WHERE id = ?')->execute([$p['id']]); // botol penuh terjual
                $fb += (int)$i['qty'];
            }
            $hpp += (int)$i['modal_satuan'] * (int)$i['qty'];
        }
        foreach (json_arr($o['bonus_json']) as $bid) { // bonus 2 ml ikut memotong stok & HPP
            $getP->execute([(int)$bid]); $p = $getP->fetch();
            if ($p && (int)$p['stok_ml'] >= 2) {
                $db->prepare('UPDATE produk SET stok_ml = stok_ml - 2 WHERE id = ?')->execute([$p['id']]);
                $hpp += (int)round((int)$p['modal_per_ml'] * 2);
            }
        }
        $diskon = (int)$o['diskon_kuantitas'] + (int)$o['diskon_belanja'] + (int)$o['diskon_voucher'];
        $db->prepare('INSERT INTO keuangan (tanggal,tipe,kategori,keterangan,nominal,omzet,diskon,hpp,ongkir,jml_decant,jml_fb,pesanan_kode,dibuat_pada) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([date('Y-m-d'), 'pemasukan', 'penjualan', 'Pesanan ' . $kode . ' – ' . $o['nama'], $o['total'], (int)$o['subtotal'] + (int)$o['biaya_botol'], $diskon, $hpp, $o['ongkir'], $dec, $fb, $kode, date('Y-m-d H:i:s')]);
        $db->prepare('UPDATE pesanan SET status = 2, hpp = ?, diverifikasi_pada = ? WHERE kode = ?')->execute([$hpp, date('Y-m-d H:i:s'), $kode]);
        $db->commit();
        return "Pesanan $kode diverifikasi: stok cairan berkurang dan masuk laporan keuangan.";
    } catch (Throwable $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        throw $e;
    }
}
/** Validasi input Flash Sale (harga promo untuk ukuran acuan + batas waktu WIB). Kosong = tanpa promo. */
function flash_dari_form(array $in, int $id): array
{
    $harga = (int)preg_replace('/\D/', '', (string)($in['harga_flash_sale'] ?? ''));
    $batas = trim((string)($in['batas_flash_sale'] ?? ''));
    if ($harga <= 0 && $batas === '') { return [null, null]; }
    if ($harga <= 0 || $batas === '') { throw new RuntimeException('Flash Sale: isi harga promo DAN tanggal/jam berakhir (atau kosongkan keduanya).'); }
    $ts = strtotime(str_replace('T', ' ', $batas));
    if (!$ts) { throw new RuntimeException('Format tanggal/jam promo tidak valid.'); }
    foreach (muat_produk() as $p) {
        if ($p['id'] === $id) {
            $acuan = harga_ukuran($p, ukuran_acuan($p));
            if ($acuan > 0 && $harga >= $acuan) { throw new RuntimeException('Harga promo harus lebih murah dari harga normal ' . ukuran_acuan($p) . ' ml (' . rp($acuan) . ').'); }
        }
    }
    return [$harga, date('Y-m-d H:i:s', $ts)];
}
function data_produk_form(array $in, ?array $lama = null): array
{
    [$vibe, ] = ai_vibe_ids((string)($in['vibe_text'] ?? ''));
    [$notes, $vx] = ai_notes_ids((string)($in['notes_text'] ?? ''));
    $vibe = array_values(array_unique(array_merge($vibe, $vx)));
    $slot = in_array($in['time_slot'] ?? '', ['day', 'night', 'all'], true) ? $in['time_slot'] : 'all';
    $env = ($in['lingkungan'] ?? 'both') === 'both' ? ['indoor', 'outdoor'] : [in_array($in['lingkungan'] ?? '', ['indoor', 'outdoor'], true) ? $in['lingkungan'] : 'indoor'];
    $gender = array_values(array_intersect(explode('+', (string)($in['gender'] ?? 'unisex')), ['masculine', 'feminine', 'unisex'])) ?: ['unisex'];
    $uk = [];
    foreach ([1, 2, 3, 5, 10, 15] as $ml) { if (!empty($in['uk'][$ml])) { $uk[] = $ml; } }
    $cust = [];
    foreach ([1, 2, 3, 5, 10, 15, 'FB'] as $k) { $v = (int)preg_replace('/\D/', '', (string)($in['hc'][$k] ?? '')); if ($v > 0) { $cust[(string)$k] = $v; } }
    return ['tier' => (string)($in['tier'] ?? 'C'), 'brand' => mb_substr(trim((string)($in['brand'] ?? '')), 0, 80), 'nama' => mb_substr(trim((string)($in['nama'] ?? '')), 0, 100),
        'dupe' => mb_substr(trim((string)($in['dupe'] ?? '')), 0, 120), 'aroma_teks' => mb_substr(trim((string)($in['vibe_text'] ?? '')), 0, 200),
        'vibe' => json_encode($vibe), 'notes' => json_encode($notes), 'notes_confidence' => in_array($in['conf'] ?? '', ['verified', 'estimated', 'unverified'], true) ? $in['conf'] : 'unverified',
        'time_slot' => $slot, 'time_est' => 0, 'waktu_label' => ['day' => 'Pagi-sore', 'night' => 'Sore-malam', 'all' => 'Pagi-malam'][$slot], 'lingkungan' => json_encode($env),
        'gender' => json_encode($gender), 'versatility' => in_array($in['versatility'] ?? '', ['low', 'medium', 'high'], true) ? $in['versatility'] : 'medium', 'vs_raw' => '',
        'ukuran' => json_encode($uk), 'fb_aktif' => !empty($in['fb_aktif']) ? 1 : 0, 'harga_fb' => max(0, (int)preg_replace('/\D/', '', (string)($in['harga_fb'] ?? '0'))),
        'stok_ml' => max(0, (int)($in['stok_ml'] ?? 0)), 'sold_out' => !empty($in['sold_out']) ? 1 : 0, 'sealed' => ($in['tipe'] ?? '') === 'seg' ? 1 : 0, 'preloved' => ($in['tipe'] ?? '') === 'pre' ? 1 : 0,
        'harga_custom' => json_encode((object)$cust), 'modal_per_ml' => max(0, (int)($in['modal_per_ml'] ?? 0)), 'modal_fb' => max(0, (int)($in['modal_fb'] ?? 0)),
        'deskripsi' => mb_substr(trim((string)($in['deskripsi'] ?? '')), 0, 400)];
}

// ------------------------------------------------------------------ aksi POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_wajib();
    $a = (string)($_POST['aksi'] ?? '');
    $kembali = 'index.php?p=admin&tab=' . $tab;
    try {
        switch ($a) {
            case 'verifikasi': flash(verifikasi_pesanan($db, (string)$_POST['kode'])); $kembali = 'index.php?p=admin&tab=pesanan'; break;
            case 'tolak':
                $db->beginTransaction();
                $st = $db->prepare('SELECT voucher_kode FROM pesanan WHERE kode = ? AND status = 1'); $st->execute([$_POST['kode']]);
                if ($o = $st->fetch()) {
                    $db->prepare('UPDATE pesanan SET status = 9 WHERE kode = ?')->execute([$_POST['kode']]);
                    if ($o['voucher_kode']) { $db->prepare('UPDATE voucher SET terpakai = terpakai - 1 WHERE kode = ? AND terpakai > 0')->execute([$o['voucher_kode']]); }
                }
                $db->commit(); flash('Pesanan ditolak; kuota voucher dikembalikan.'); $kembali = 'index.php?p=admin&tab=pesanan'; break;
            case 'kirim':
                $k = $db->prepare("SELECT id FROM users WHERE id = ? AND role = 'kurir' AND aktif = 1"); $k->execute([(int)$_POST['kurir_id']]);
                if (!$k->fetchColumn()) { throw new RuntimeException('Pilih kurir.'); }
                $u = $db->prepare('UPDATE pesanan SET status = 3, kurir_id = ?, dikirim_pada = ? WHERE kode = ? AND status = 2');
                $u->execute([(int)$_POST['kurir_id'], date('Y-m-d H:i:s'), $_POST['kode']]);
                flash($u->rowCount() ? 'Pesanan diteruskan ke kurir.' : 'Pesanan harus berstatus "diracik" dulu.', $u->rowCount() ? 'ok' : 'e'); $kembali = 'index.php?p=admin&tab=pesanan'; break;
            case 'produk_cepat':
                [$hf, $bf] = flash_dari_form($_POST, (int)$_POST['id']);
                $db->prepare('UPDATE produk SET stok_ml = ?, sold_out = ?, modal_per_ml = ?, modal_fb = ?, harga_fb = ?, harga_flash_sale = ?, batas_flash_sale = ? WHERE id = ?')
                    ->execute([max(0, (int)$_POST['stok_ml']), empty($_POST['sold_out']) ? 0 : 1, max(0, (int)$_POST['modal_per_ml']), max(0, (int)$_POST['modal_fb']), max(0, (int)$_POST['harga_fb']), $hf, $bf, (int)$_POST['id']]);
                flash($hf ? 'Stok, HPP, dan Flash Sale disimpan.' : 'Stok & HPP disimpan.'); break;
            case 'produk_foto':
                $path = simpan_upload($_FILES['foto'] ?? null, 'produk');
                if (!$path) { throw new RuntimeException('Pilih file foto.'); }
                $db->prepare('UPDATE produk SET foto = ? WHERE id = ?')->execute([$path, (int)$_POST['id']]); flash('Foto produk diperbarui.'); break;
            case 'produk_simpan':
                $d = data_produk_form($_POST); if ($d['brand'] === '' || $d['nama'] === '') { throw new RuntimeException('Brand dan nama wajib diisi.'); }
                $set = implode(',', array_map(fn($k) => "$k = ?", array_keys($d)));
                $db->prepare("UPDATE produk SET $set WHERE id = ?")->execute([...array_values($d), (int)$_POST['id']]); flash('Produk diperbarui.'); break;
            case 'produk_tambah':
                $d = data_produk_form($_POST); if ($d['brand'] === '' || $d['nama'] === '') { throw new RuntimeException('Brand dan nama wajib diisi.'); }
                if (($d['sealed'] || $d['preloved']) && !($d['fb_aktif'] && $d['harga_fb'] > 0)) { throw new RuntimeException('Segel/Preloved wajib mengaktifkan Full Bottle + harga.'); }
                $db->prepare('INSERT INTO produk (' . implode(',', array_keys($d)) . ') VALUES (' . implode(',', array_fill(0, count($d), '?')) . ')')->execute(array_values($d)); flash('Parfum ditambahkan.'); break;
            case 'produk_hapus':
                try { $db->prepare('DELETE FROM produk WHERE id = ?')->execute([(int)$_POST['id']]); flash('Produk dihapus.'); }
                catch (PDOException) { flash('Produk punya riwayat pesanan/review. Tandai Sold Out saja.', 'e'); } break;
            case 'voucher_tambah':
                $kode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$_POST['kode']));
                if ($kode === '' || (int)$_POST['nilai'] <= 0 || (int)$_POST['kuota_maks'] < 1) { throw new RuntimeException('Isi kode, nilai, dan kuota (min. 1).'); }
                $db->prepare('INSERT INTO voucher (kode,tipe,nilai,kuota_maks,terpakai,aktif) VALUES (?,?,?,?,0,1)')->execute([$kode, $_POST['tipe'] === 'persen' ? 'persen' : 'nominal', (int)$_POST['nilai'], (int)$_POST['kuota_maks']]); flash("Voucher $kode ditambahkan."); break;
            case 'voucher_simpan':
                $db->prepare('UPDATE voucher SET tipe = ?, nilai = ?, kuota_maks = ?, aktif = ?, terpakai = ? WHERE id = ?')
                    ->execute([$_POST['tipe'] === 'persen' ? 'persen' : 'nominal', max(1, (int)$_POST['nilai']), max(1, (int)$_POST['kuota_maks']), empty($_POST['aktif']) ? 0 : 1, max(0, (int)$_POST['terpakai']), (int)$_POST['id']]); flash('Voucher disimpan.'); break;
            case 'voucher_hapus':
                try { $db->prepare('DELETE FROM voucher WHERE id = ?')->execute([(int)$_POST['id']]); flash('Voucher dihapus.'); }
                catch (PDOException) { flash('Voucher sudah dipakai pesanan. Nonaktifkan saja.', 'e'); } break;
            case 'pengaturan':
                $db->prepare('UPDATE pengaturan SET nama_toko=?, wa_admin=?, instagram_url=?, shopee_url=?, rekening_teks=?, min_belanja=?, min_qty=?, max_km=?, discovery_harga=?, discovery_aktif=? WHERE id = 1')
                    ->execute([mb_substr(trim($_POST['nama_toko']), 0, 80) ?: 'Sriwijaya Scent', preg_replace('/\D/', '', (string)$_POST['wa_admin']),
                        filter_var(trim((string)$_POST['instagram_url']), FILTER_VALIDATE_URL) ?: '', filter_var(trim((string)$_POST['shopee_url']), FILTER_VALIDATE_URL) ?: '',
                        trim((string)$_POST['rekening_teks']), max(0, (int)$_POST['min_belanja']), max(1, (int)$_POST['min_qty']), max(1, (float)$_POST['max_km']),
                        max(1000, (int)preg_replace('/\D/', '', (string)$_POST['discovery_harga'])), empty($_POST['discovery_aktif']) ? 0 : 1]);
                flash('Pengaturan disimpan.'); break;
            case 'kategori_tambah':
                $k = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$_POST['kode'])); if ($k === '' || trim((string)$_POST['nama']) === '') { throw new RuntimeException('Isi kode & nama kategori.'); }
                $db->prepare('INSERT INTO kategori (kode,nama) VALUES (?,?)')->execute([$k, trim((string)$_POST['nama'])]); flash('Kategori ditambahkan (harga default memakai tabel tier C).'); break;
            case 'kurir_tambah':
                if (strlen((string)$_POST['password']) < 6 || trim((string)$_POST['username']) === '') { throw new RuntimeException('Username wajib dan password minimal 6 karakter.'); }
                $db->prepare("INSERT INTO users (username,password_hash,role,nama,no_wa,plat_nomor,aktif,dibuat_pada) VALUES (?,?,'kurir',?,?,?,1,?)")
                    ->execute([trim($_POST['username']), password_hash((string)$_POST['password'], PASSWORD_DEFAULT), trim($_POST['nama']), preg_replace('/\D/', '', (string)$_POST['no_wa']), trim($_POST['plat']), date('Y-m-d H:i:s')]); flash('Akun kurir dibuat.'); break;
            case 'review_hapus': // moderasi: hapus review (dan fotonya)
                $r = $db->prepare('SELECT foto_review FROM review WHERE id = ?'); $r->execute([(int)$_POST['id']]); $fr = $r->fetchColumn();
                $db->prepare('DELETE FROM review WHERE id = ?')->execute([(int)$_POST['id']]);
                if ($fr && str_starts_with((string)$fr, 'uploads/review/')) { @unlink(__DIR__ . '/' . $fr); }
                flash('Review dihapus.'); break;
            case 'chat_balas':
                $th = (string)$_POST['thread']; $kembali = 'index.php?p=admin&tab=chat&thread=' . urlencode($th);
                $pesan = mb_substr(trim((string)$_POST['pesan']), 0, 600);
                if ($pesan === '') { throw new RuntimeException('Tulis balasan.'); }
                $l = $db->prepare('SELECT status_deal FROM preloved_chat WHERE thread = ? ORDER BY id DESC LIMIT 1'); $l->execute([$th]);
                $db->prepare("INSERT INTO preloved_chat (thread,pengirim,pesan,status_deal,dibuat_pada) VALUES (?,'admin',?,?,?)")->execute([$th, $pesan, $l->fetchColumn() ?: 'nego', date('Y-m-d H:i:s')]); break;
            case 'chat_status':
                $th = (string)$_POST['thread']; $s = $_POST['status'] === 'deal' ? 'deal' : 'batal'; $kembali = 'index.php?p=admin&tab=chat&thread=' . urlencode($th);
                $db->prepare("INSERT INTO preloved_chat (thread,pengirim,pesan,status_deal,dibuat_pada) VALUES (?,'sistem',?,?,?)")->execute([$th, $s === 'deal' ? 'Deal – Lanjut COD Unsri' : 'Batal / Belum Cocok', $s, date('Y-m-d H:i:s')]); break;
        }
    } catch (Throwable $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        flash($e instanceof RuntimeException || $e instanceof PDOException ? $e->getMessage() : 'Terjadi kesalahan.', 'e');
    }
    redirect($kembali);
}

// ------------------------------------------------------------------ tampilan
$nav = '';
foreach (['pesanan' => 'Pesanan', 'produk' => 'Produk & Stok', 'voucher' => 'Voucher', 'pengaturan' => 'Pengaturan', 'chat' => 'Chat Preloved', 'review' => 'Review'] as $k => $n) { $nav .= '<a href="index.php?p=admin&tab=' . $k . '" class="' . ($tab === $k ? 'on' : '') . '">' . $n . '</a>'; }
$nav .= '<a href="index.php?p=keuangan">💰 Keuangan</a><a href="index.php" target="_blank">Toko</a><a href="index.php?p=admin&logout=1">Logout (' . h($admin['username']) . ')</a>';
panel_awal('Admin – Sriwijaya Scent', $nav, $tab === 'pesanan');
$tok = '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';

if ($tab === 'pesanan') {
    $filter = (int)($_GET['st'] ?? 0);
    if ($filter) {
        $q = $db->prepare('SELECT * FROM pesanan WHERE status = ? ORDER BY dibuat_pada DESC LIMIT 100');
        $q->execute([$filter]);
    } else {
        $q = $db->query('SELECT * FROM pesanan ORDER BY (status = 1) DESC, dibuat_pada DESC LIMIT 100');
    }
    $pesanan = $q->fetchAll();
    $kurir = $db->query("SELECT id, nama, plat_nomor FROM users WHERE role = 'kurir' AND aktif = 1")->fetchAll();
    $pin = [];
    foreach ($pesanan as $o) { if ((int)$o['status'] >= 1 && (int)$o['status'] <= 3) { $pin[] = ['kode' => $o['kode'], 'nama' => $o['nama'], 'lat' => (float)$o['lat'], 'lng' => (float)$o['lng'], 's' => (int)$o['status'], 'kl' => $o['kurir_lat'], 'kg' => $o['kurir_lng']]; } }
    echo '<h2>Pesanan</h2><div class="row">';
    foreach ([0 => 'Semua', 1 => 'Menunggu verifikasi', 2 => 'Diracik', 3 => 'Diantar', 4 => 'Selesai', 9 => 'Ditolak'] as $s => $n) { echo '<a class="btn2" style="text-decoration:none" href="index.php?p=admin&tab=pesanan&st=' . $s . '">' . $n . '</a>'; }
    echo '</div><div id="petaAdm" class="peta"></div>';
    foreach ($pesanan as $o) {
        $it = $db->prepare('SELECT * FROM pesanan_item WHERE pesanan_kode = ?'); $it->execute([$o['kode']]);
        $s = (int)$o['status'];
        echo '<div class="card"><div class="rr"><b>' . h($o['kode']) . '</b><span class="bdg">' . h(STATUS_LABEL[$s] ?? $s) . '</span></div>';
        echo '<div>' . h($o['nama']) . ' · <a href="' . h(wa_link($o['telepon'])) . '" target="_blank" rel="noopener">' . h($o['telepon']) . '</a><br>' . h($o['alamat']) . ' <span class="mu">(' . h($o['jarak_km']) . ' km · <a target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=' . h($o['lat']) . '&mlon=' . h($o['lng']) . '#map=16/' . h($o['lat']) . '/' . h($o['lng']) . '">peta</a>)</span></div>';
        echo '<div class="kecil ' . ($o['jam_aktif'] ? 'ok' : '') . '">' . h($o['keterangan_jam']) . '</div><ul>';
        foreach ($it->fetchAll() as $i) { echo '<li>' . h($i['qty']) . '× ' . h(item_label($i)) . ($i['jenis_botol'] ? ' · ' . h(BOTOL[(int)$i['jenis_botol']]['nama'] ?? '') : '') . '</li>'; }
        echo '</ul><div class="kecil mu">Subtotal ' . rp($o['subtotal']) . ' · diskon ' . rp((int)$o['diskon_kuantitas'] + (int)$o['diskon_belanja'] + (int)$o['diskon_voucher']) . ($o['voucher_kode'] ? ' (voucher ' . h($o['voucher_kode']) . ')' : '') . ' · botol ' . rp($o['biaya_botol']) . ' · ongkir ' . rp($o['ongkir']) . '</div>';
        echo '<div><b>Total ' . rp($o['total']) . '</b> · ' . h($o['metode_bayar']) . '</div>';
        if (json_arr($o['bonus_json'])) { echo '<div class="kecil ok">Bonus 2 ml: produk #' . h(implode(', #', json_arr($o['bonus_json']))) . '</div>'; }
        if ($o['label_botol']) { echo '<div class="kecil">Label botol: ' . h($o['label_botol']) . '</div>'; }
        if ($o['catatan']) { echo '<div class="kecil">Catatan: ' . h($o['catatan']) . '</div>'; }
        echo '<div class="row">' . ($o['bukti_bayar'] ? '<a href="' . h($o['bukti_bayar']) . '" target="_blank"><img class="thumb" src="' . h($o['bukti_bayar']) . '" alt="Bukti bayar"></a>' : '')
            . ($o['stiker'] ? '<a href="' . h($o['stiker']) . '" target="_blank"><img class="thumb" src="' . h($o['stiker']) . '" alt="Stiker"></a>' : '')
            . ($o['bukti_terima'] ? '<a href="' . h($o['bukti_terima']) . '" target="_blank"><img class="thumb" src="' . h($o['bukti_terima']) . '" alt="Bukti terima"></a>' : '') . '</div>';
        echo '<div class="row" style="margin-top:8px">';
        if ($s === 1) {
            echo '<form method="post">' . $tok . '<input type="hidden" name="aksi" value="verifikasi"><input type="hidden" name="kode" value="' . h($o['kode']) . '"><button class="btn">Verifikasi pembayaran & racik</button></form>'
                . '<form method="post" onsubmit="return confirm(\'Tolak pesanan ini?\')">' . $tok . '<input type="hidden" name="aksi" value="tolak"><input type="hidden" name="kode" value="' . h($o['kode']) . '"><button class="btn r">Tolak</button></form>';
        } elseif ($s === 2) {
            echo '<form method="post" class="row">' . $tok . '<input type="hidden" name="aksi" value="kirim"><input type="hidden" name="kode" value="' . h($o['kode']) . '"><select name="kurir_id" style="width:auto" required><option value="">Pilih kurir</option>';
            foreach ($kurir as $k) { echo '<option value="' . $k['id'] . '">' . h($k['nama'] . ' · ' . $k['plat_nomor']) . '</option>'; }
            echo '</select><button class="btn">Teruskan ke kurir (st=3)</button></form>';
        } elseif ($s === 3 && $o['kurir_update']) {
            echo '<span class="kecil ok">Kurir terakhir update GPS: ' . h($o['kurir_update']) . ' · ETA ±' . h($o['eta_menit']) . ' menit</span>';
        }
        echo '</div></div>';
    }
    if (!$pesanan) { echo '<div class="card mu">Belum ada pesanan.</div>'; }
    echo '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script><script>const PIN=' . json_encode($pin, JSON_HEX_TAG | JSON_HEX_AMP) . ',TOKO=[' . TOKO_LAT . ',' . TOKO_LNG . '];
const m=L.map("petaAdm").setView(TOKO,12);L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png",{maxZoom:19,attribution:"&copy; OpenStreetMap"}).addTo(m);
L.marker(TOKO).addTo(m).bindPopup("Pusat toko: Pindang Umak, Bukit Kecil");L.circle(TOKO,{radius:5000,color:"#d4af37",fillOpacity:.05}).addTo(m);
const esc=s=>String(s).replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",\'"\':"&quot;"}[c]));
PIN.forEach(p=>{L.marker([p.lat,p.lng]).addTo(m).bindPopup("<b>"+esc(p.kode)+"</b><br>"+esc(p.nama)+" · status "+p.s);if(p.kl)L.circleMarker([p.kl,p.kg],{radius:8,color:"#25d366"}).addTo(m).bindPopup("Kurir "+esc(p.kode))});</script>';
}

if ($tab === 'produk') {
    $kat = $db->query('SELECT kode, nama FROM kategori ORDER BY kode')->fetchAll(PDO::FETCH_KEY_PAIR);
    $produk = muat_produk();
    $kosong = count(array_filter($produk, fn($p) => $p['modal_per_ml'] === 0));
    echo '<h2>Produk, Stok & HPP</h2><p class="mu kecil">' . count($produk) . ' produk · <b class="' . ($kosong ? 'bad' : 'ok') . '">' . $kosong . ' produk HPP/ml belum diisi</b> (laba bersih akan tampak terlalu besar sampai HPP diisi).</p>';
    $opsKat = '';
    foreach ($kat as $k => $n) { $opsKat .= '<option value="' . h($k) . '">' . h($k . ' – ' . $n) . '</option>'; }
    $formFields = function (?array $p) use ($opsKat) {
        $v = fn($k, $d = '') => h($p[$k] ?? $d);
        $gen = $p ? implode('+', $p['gender']) : 'unisex'; $env = $p ? (count($p['lingkungan']) > 1 ? 'both' : $p['lingkungan'][0]) : 'both';
        $opt = fn(array $a, $cur) => implode('', array_map(fn($x) => '<option value="' . $x[0] . '"' . ($cur === $x[0] ? ' selected' : '') . '>' . $x[1] . '</option>', $a));
        $o = '<div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr))"><div><label>Brand</label><input name="brand" value="' . $v('brand') . '" required></div><div><label>Nama</label><input name="nama" value="' . $v('nama') . '" required></div>'
            . '<div><label>Kategori</label><select name="tier">' . str_replace('value="' . ($p['tier'] ?? 'C') . '"', 'value="' . ($p['tier'] ?? 'C') . '" selected', $opsKat) . '</select></div><div><label>Dupe / inspired by</label><input name="dupe" value="' . $v('dupe') . '"></div>'
            . '<div style="grid-column:1/-1"><label>Karakter Aroma Umum (VIBE), pisahkan koma</label><input name="vibe_text" value="' . h($p ? implode(', ', array_map('ai_label_vibe', $p['vibe'])) : '') . '" placeholder="Fresh, Sweet, Fruity, Woody"></div>'
            . '<div style="grid-column:1/-1"><label>Notes Spesifik, pisahkan koma</label><input name="notes_text" value="' . h($p ? implode(', ', array_map('ai_label_note', $p['notes'])) : '') . '" placeholder="Pineapple, Bergamot, Ginger, Green Apple"></div>'
            . '<div><label>Waktu Pemakaian</label><select name="time_slot">' . $opt([['day', 'Day'], ['night', 'Night'], ['all', 'All']], $p['time_slot'] ?? 'all') . '</select></div>'
            . '<div><label>Lingkungan</label><select name="lingkungan">' . $opt([['indoor', 'Indoor'], ['outdoor', 'Outdoor'], ['both', 'Both']], $env) . '</select></div>'
            . '<div><label>Gender</label><select name="gender">' . $opt([['masculine', 'Masculine'], ['feminine', 'Feminine'], ['unisex', 'Unisex'], ['masculine+unisex', 'Masculine / unisex'], ['feminine+unisex', 'Feminine / unisex']], $gen) . '</select></div>'
            . '<div><label>Versatility</label><select name="versatility">' . $opt([['low', 'Low'], ['medium', 'Medium'], ['high', 'High']], $p['versatility'] ?? 'medium') . '</select></div>'
            . '<div><label>Status keakuratan notes</label><select name="conf">' . $opt([['verified', 'Verified (data pemilik)'], ['estimated', 'Estimated'], ['unverified', 'Unverified']], $p['notes_confidence'] ?? 'unverified') . '</select></div>'
            . '<div><label>Tipe</label><select name="tipe">' . $opt([['dec', 'Decant'], ['seg', 'Full Bottle Segel (BNIB)'], ['pre', 'Preloved']], $p ? ($p['sealed'] ? 'seg' : ($p['preloved'] ? 'pre' : 'dec')) : 'dec') . '</select></div>'
            . '<div><label>Sisa cairan induk (ml)</label><input type="number" name="stok_ml" min="0" value="' . $v('stok_ml', '100') . '"></div><div><label>HPP / ml (Rp)</label><input type="number" name="modal_per_ml" min="0" value="' . $v('modal_per_ml', '0') . '"></div>'
            . '<div><label>HPP Full Bottle (Rp)</label><input type="number" name="modal_fb" min="0" value="' . $v('modal_fb', '0') . '"></div><div><label>Harga Full Bottle (Rp)</label><input type="number" name="harga_fb" min="0" value="' . $v('harga_fb', '0') . '"></div></div>';
        $o .= '<div class="row" style="margin:6px 0"><span class="kecil mu">Ukuran tersedia:</span>';
        foreach ([1, 2, 3, 5, 10, 15] as $ml) { $o .= '<label style="display:inline"><input type="checkbox" name="uk[' . $ml . ']" value="1" ' . (!$p ? ($ml <= 10 && $ml != 15 ? 'checked' : '') : (in_array($ml, $p['ukuran'], true) ? 'checked' : '')) . '> ' . $ml . ' ml</label>'; }
        $o .= '<label style="display:inline"><input type="checkbox" name="fb_aktif" value="1" ' . ($p && $p['fb_aktif'] ? 'checked' : '') . '> Full Bottle</label><label style="display:inline"><input type="checkbox" name="sold_out" value="1" ' . ($p && $p['sold_out'] ? 'checked' : '') . '> Sold Out</label></div>';
        $o .= '<div class="kecil mu">Harga pasar khusus (kosong = rumus tier):</div><div class="row">';
        foreach ([1, 2, 3, 5, 10, 15, 'FB'] as $k) { $o .= '<div style="width:90px"><label>' . $k . '</label><input type="number" min="0" name="hc[' . $k . ']" value="' . h($p['harga_custom'][(string)$k] ?? '') . '"></div>'; }
        return $o . '</div><label>Deskripsi</label><input name="deskripsi" value="' . $v('deskripsi') . '" maxlength="400">';
    };
    echo '<details class="card"><summary><b>+ Tambah parfum baru</b></summary><form method="post">' . $tok . '<input type="hidden" name="aksi" value="produk_tambah">' . $formFields(null) . '<button class="btn" style="margin-top:8px">Simpan parfum</button></form></details>';
    echo '<input id="cari" placeholder="Cari produk…" oninput="document.querySelectorAll(\'.pr\').forEach(e=>e.style.display=e.dataset.n.includes(this.value.toLowerCase())?\'\':\'none\')" style="max-width:340px"><div class="grid">';
    foreach ($produk as $p) {
        $id = $p['id'];
        echo '<div class="card pr" data-n="' . h(mb_strtolower($p['brand'] . ' ' . $p['nama'])) . '"><div class="row">'
            . ($p['foto'] ? '<img class="thumb" src="' . h($p['foto']) . '" alt="">' : '<div class="thumb"></div>')
            . '<div><b>' . h($p['brand'] . ' – ' . $p['nama']) . '</b><br><span class="kecil mu">' . h(AI_SLOT[$p['time_slot']]) . ' · ' . h(implode('/', $p['gender'])) . '</span></div></div>'
            // QUICK UPLOAD FOTO: otomatis terkirim begitu file dipilih
            . '<form method="post" enctype="multipart/form-data" style="margin:6px 0">' . $tok . '<input type="hidden" name="aksi" value="produk_foto"><input type="hidden" name="id" value="' . $id . '"><label>📷 Quick upload foto (JPG/PNG/WEBP, maks 3 MB)</label><input type="file" name="foto" accept="image/*" onchange="this.form.submit()"></form>'
            . '<form method="post">' . $tok . '<input type="hidden" name="aksi" value="produk_cepat"><input type="hidden" name="id" value="' . $id . '"><div class="grid" style="grid-template-columns:repeat(2,1fr);gap:6px">'
            . '<div><label>Sisa cairan (ml)</label><input type="number" min="0" name="stok_ml" value="' . $p['stok_ml'] . '"></div><div><label>Harga Full Bottle</label><input type="number" min="0" name="harga_fb" value="' . $p['harga_fb'] . '"></div>'
            . '<div><label>HPP / ml (Rp)</label><input type="number" min="0" name="modal_per_ml" value="' . $p['modal_per_ml'] . '"></div><div><label>HPP Full Bottle (Rp)</label><input type="number" min="0" name="modal_fb" value="' . $p['modal_fb'] . '"></div>'
            . '<div><label>🔥 Harga promo (' . ukuran_acuan($p) . ' ml)</label><input type="number" min="0" name="harga_flash_sale" value="' . h($p['harga_flash_sale'] ?: '') . '" placeholder="normal ' . harga_ukuran($p, ukuran_acuan($p)) . '"></div>'
            . '<div><label>Promo berakhir (WIB)</label><input type="datetime-local" name="batas_flash_sale" value="' . h($p['batas_flash_sale'] ? date('Y-m-d\\TH:i', strtotime((string)$p['batas_flash_sale'])) : '') . '"></div></div>'
            . '<div class="kecil ' . (flash_aktif($p) ? 'ok' : 'mu') . '">' . (flash_aktif($p) ? '🔥 Flash Sale AKTIF sampai ' . h($p['batas_flash_sale']) . ' (ukuran lain diskon proporsional, Full Bottle tidak ikut)' : ($p['harga_flash_sale'] ? 'Promo sudah berakhir (' . h($p['batas_flash_sale']) . ')' : 'Kosongkan harga & waktu untuk menonaktifkan promo')) . '</div>'
            . '<div class="row" style="margin-top:6px"><label style="display:inline"><input type="checkbox" name="sold_out" value="1" ' . ($p['sold_out'] ? 'checked' : '') . '> Sold Out</label><button class="btn">Simpan stok & HPP</button></div></form>'
            . '<details style="margin-top:6px"><summary class="kecil">Edit lengkap / hapus</summary><form method="post">' . $tok . '<input type="hidden" name="aksi" value="produk_simpan"><input type="hidden" name="id" value="' . $id . '">' . $formFields($p) . '<button class="btn" style="margin-top:6px">Simpan perubahan</button></form>'
            . '<form method="post" onsubmit="return confirm(\'Hapus produk ini?\')" style="margin-top:6px">' . $tok . '<input type="hidden" name="aksi" value="produk_hapus"><input type="hidden" name="id" value="' . $id . '"><button class="btn r">Hapus produk</button></form></details></div>';
    }
    echo '</div>';
}

if ($tab === 'voucher') {
    echo '<h2>Voucher berkuota</h2><p class="mu kecil">Voucher ditolak otomatis bila <code>terpakai ≥ kuota_maks</code> atau dinonaktifkan. Kuota dikembalikan jika pesanan ditolak.</p>';
    echo '<form method="post" class="card row">' . $tok . '<input type="hidden" name="aksi" value="voucher_tambah"><div><label>Kode</label><input name="kode" placeholder="UNSRIJAYA101" required></div><div><label>Tipe</label><select name="tipe"><option value="nominal">Nominal (Rp)</option><option value="persen">Persen (%)</option></select></div><div><label>Nilai</label><input type="number" name="nilai" min="1" required></div><div><label>Kuota maks</label><input type="number" name="kuota_maks" min="1" value="10" required></div><button class="btn" style="align-self:end">Tambah voucher</button></form>';
    foreach ($db->query('SELECT * FROM voucher ORDER BY id DESC') as $v) {
        echo '<div class="card"><form method="post" class="row">' . $tok . '<input type="hidden" name="aksi" value="voucher_simpan"><input type="hidden" name="id" value="' . $v['id'] . '"><b style="min-width:130px">' . h($v['kode']) . '</b>'
            . '<select name="tipe" style="width:auto"><option value="nominal" ' . ($v['tipe'] === 'nominal' ? 'selected' : '') . '>Nominal</option><option value="persen" ' . ($v['tipe'] === 'persen' ? 'selected' : '') . '>Persen</option></select>'
            . '<div style="width:110px"><label>Nilai</label><input type="number" name="nilai" min="1" value="' . $v['nilai'] . '"></div><div style="width:100px"><label>Kuota maks</label><input type="number" name="kuota_maks" min="1" value="' . $v['kuota_maks'] . '"></div><div style="width:100px"><label>Terpakai</label><input type="number" name="terpakai" min="0" value="' . $v['terpakai'] . '"></div>'
            . '<label style="display:inline"><input type="checkbox" name="aktif" value="1" ' . ($v['aktif'] ? 'checked' : '') . '> Aktif</label><span class="' . ((int)$v['terpakai'] >= (int)$v['kuota_maks'] ? 'bad' : 'ok') . ' kecil">' . ((int)$v['terpakai'] >= (int)$v['kuota_maks'] ? 'KUOTA HABIS' : 'sisa ' . ((int)$v['kuota_maks'] - (int)$v['terpakai'])) . '</span><button class="btn">Simpan</button></form>'
            . '<form method="post" onsubmit="return confirm(\'Hapus voucher?\')">' . $tok . '<input type="hidden" name="aksi" value="voucher_hapus"><input type="hidden" name="id" value="' . $v['id'] . '"><button class="btn2">Hapus</button></form></div>';
    }
}

if ($tab === 'pengaturan') {
    $s = pengaturan();
    echo '<h2>Pengaturan toko</h2><form method="post" class="card">' . $tok . '<input type="hidden" name="aksi" value="pengaturan"><div class="grid">'
        . '<div><label>Nama toko</label><input name="nama_toko" value="' . h($s['nama_toko']) . '"></div><div><label>Nomor WhatsApp Admin (62812…)</label><input name="wa_admin" value="' . h($s['wa_admin']) . '"></div>'
        . '<div><label>Link Instagram</label><input name="instagram_url" value="' . h($s['instagram_url']) . '" placeholder="https://instagram.com/…"></div><div><label>Link Shopee (kosong = "Segera Hadir")</label><input name="shopee_url" value="' . h($s['shopee_url']) . '" placeholder="https://shopee.co.id/…"></div>'
        . '<div><label>Minimum total belanja (Rp)</label><input type="number" name="min_belanja" min="0" value="' . h($s['min_belanja']) . '"></div><div><label>Minimum qty per produk</label><input type="number" name="min_qty" min="1" value="' . h($s['min_qty']) . '"></div>'
        . '<div><label>Jangkauan maksimum (km dari toko)</label><input type="number" step="0.5" name="max_km" min="1" value="' . h($s['max_km']) . '"></div>'
        . '<div><label>Harga Paket Discovery Set (Rp, flat 3 × 2 ml)</label><input type="number" name="discovery_harga" min="1000" value="' . h($s['discovery_harga']) . '"></div>'
        . '<div><label>&nbsp;</label><label style="display:inline"><input type="checkbox" name="discovery_aktif" value="1" ' . ($s['discovery_aktif'] ? 'checked' : '') . '> Tampilkan Paket Discovery Set di toko</label></div></div>'
        . '<label style="margin-top:8px">Rekening / E-Wallet / QRIS (tampil di checkout)</label><textarea name="rekening_teks" rows="4">' . h($s['rekening_teks']) . '</textarea><button class="btn" style="margin-top:8px">Simpan pengaturan</button></form>';
    echo '<div class="card"><h3>Kategori</h3><form method="post" class="row">' . $tok . '<input type="hidden" name="aksi" value="kategori_tambah"><div><label>Kode</label><input name="kode" maxlength="8" placeholder="E" required></div><div><label>Nama</label><input name="nama" required></div><button class="btn" style="align-self:end">Tambah kategori</button></form></div>';
    echo '<div class="card"><h3>Akun kurir</h3><table><tr><th>Username</th><th>Nama</th><th>Plat</th><th>WA</th></tr>';
    foreach ($db->query("SELECT * FROM users WHERE role = 'kurir'") as $k) { echo '<tr><td>' . h($k['username']) . '</td><td>' . h($k['nama']) . '</td><td>' . h($k['plat_nomor']) . '</td><td>' . h($k['no_wa']) . '</td></tr>'; }
    echo '</table><form method="post" class="row" style="margin-top:8px">' . $tok . '<input type="hidden" name="aksi" value="kurir_tambah"><div><label>Username</label><input name="username" required></div><div><label>Password (min 6)</label><input type="password" name="password" required></div><div><label>Nama</label><input name="nama" required></div><div><label>No. WA</label><input name="no_wa"></div><div><label>Plat nomor</label><input name="plat"></div><button class="btn" style="align-self:end">Buat akun kurir</button></form><p class="kecil mu">Foto profil kurir diunggah kurir sendiri di index.php?p=kurir.</p></div>';
}

if ($tab === 'review') {
    echo '<h2>Moderasi Review</h2><p class="mu kecil">Review (termasuk foto) dari pembeli tampil langsung di toko. Hapus yang tidak pantas.</p>';
    foreach ($db->query('SELECT r.*, p.brand, p.nama AS pn FROM review r JOIN produk p ON p.id = r.produk_id ORDER BY r.id DESC LIMIT 60') as $r) {
        echo '<div class="card"><div class="rr"><b>' . h($r['brand'] . ' – ' . $r['pn']) . '</b><span>' . str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']) . '</span></div><div>' . h($r['nama']) . ' · <span class="mu kecil">' . h($r['dibuat_pada']) . '</span></div><div>' . h($r['komentar']) . '</div>'
            . ($r['foto_review'] ? '<a href="' . h($r['foto_review']) . '" target="_blank"><img class="thumb" src="' . h($r['foto_review']) . '" alt="Foto review"></a>' : '')
            . '<form method="post" onsubmit="return confirm(\'Hapus review ini?\')" style="margin-top:6px">' . $tok . '<input type="hidden" name="aksi" value="review_hapus"><input type="hidden" name="id" value="' . $r['id'] . '"><button class="btn r">Hapus</button></form></div>';
    }
}
if ($tab === 'chat') {
    echo '<h2>Chat Jual Parfum (Preloved / Segel)</h2><div class="grid" style="grid-template-columns:260px 1fr">';
    $th = $db->query('SELECT thread, MAX(id) mid, COUNT(*) n FROM preloved_chat GROUP BY thread ORDER BY mid DESC LIMIT 50')->fetchAll();
    $pilih = (string)($_GET['thread'] ?? ($th[0]['thread'] ?? ''));
    echo '<div class="card">';
    foreach ($th as $t) { echo '<div><a href="index.php?p=admin&tab=chat&thread=' . urlencode($t['thread']) . '">' . ($t['thread'] === $pilih ? '▶ ' : '') . h($t['thread']) . '</a> <span class="mu kecil">(' . $t['n'] . ' pesan)</span></div>'; }
    echo $th ? '' : '<span class="mu">Belum ada percakapan.</span>';
    echo '</div><div class="card">';
    if ($pilih !== '') {
        $m = $db->prepare('SELECT * FROM preloved_chat WHERE thread = ? ORDER BY id'); $m->execute([$pilih]);
        $last = 'nego';
        foreach ($m->fetchAll() as $x) {
            $last = $x['status_deal'];
            if ($x['pengirim'] === 'sistem') { echo '<div class="kecil mu" style="text-align:center">' . h($x['pesan']) . '</div>'; continue; }
            echo '<div class="card" style="margin:4px 0;' . ($x['pengirim'] === 'admin' ? 'background:#1d2740' : '') . '"><span class="kecil mu">' . ($x['pengirim'] === 'admin' ? 'Admin' : 'Pembeli') . ' · ' . h($x['dibuat_pada']) . '</span>'
                . ($x['nama_parfum'] ? '<br><b>Tawaran:</b> ' . h($x['nama_parfum']) . ' · ' . h($x['kondisi']) . ' · ' . rp($x['harga_tawar']) : '') . ($x['foto'] ? '<br><a href="' . h($x['foto']) . '" target="_blank"><img class="thumb" src="' . h($x['foto']) . '" alt=""></a>' : '') . ($x['pesan'] ? '<br>' . h($x['pesan']) : '') . '</div>';
        }
        echo '<div class="kecil">Status: <b>' . h($last) . '</b></div><form method="post" class="row" style="margin-top:6px">' . $tok . '<input type="hidden" name="aksi" value="chat_balas"><input type="hidden" name="thread" value="' . h($pilih) . '"><input name="pesan" placeholder="Balas / nego…" style="flex:1" required><button class="btn">Kirim</button></form>'
            . '<div class="row" style="margin-top:6px"><form method="post">' . $tok . '<input type="hidden" name="aksi" value="chat_status"><input type="hidden" name="thread" value="' . h($pilih) . '"><input type="hidden" name="status" value="deal"><button class="btn">Deal – Lanjut COD Unsri</button></form><form method="post">' . $tok . '<input type="hidden" name="aksi" value="chat_status"><input type="hidden" name="thread" value="' . h($pilih) . '"><input type="hidden" name="status" value="batal"><button class="btn2">Batal / Belum Cocok</button></form></div>';
    }
    echo '</div></div>';
}
panel_akhir();
}

// ============================================================================
// 8. KEUANGAN  (dulu keuangan.php)  →  index.php?p=keuangan
// ============================================================================
if (HALAMAN === 'keuangan') {
/**
 * index.php?p=keuangan – laporan keuangan Admin: omzet, diskon, HPP, pengeluaran operasional, LABA BERSIH.
 * Rumus:  LABA BERSIH = Omzet − Diskon + Pemasukan lain − HPP − Pengeluaran operasional
 *   Omzet = Σ (subtotal + biaya botol) pesanan terverifikasi · HPP = Σ modal/ml × ml (snapshot saat checkout)
 *   Ongkir TIDAK dihitung sebagai omzet (diteruskan ke kurir) dan hanya ditampilkan sebagai info.
 * Export:  index.php?p=keuangan&export=csv&bulan=YYYY-MM  (pemisah titik koma, siap dibuka di Excel Indonesia)
 */
$db = db();
if (isset($_GET['logout'])) { logout_role('admin'); }
$err = null;
if (($_POST['aksi'] ?? '') === 'login') { $err = proses_login('admin'); }
$admin = user_login('admin');
if (!$admin) { form_login('Login Admin', $err); exit; }

$bulan = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string)($_GET['bulan'] ?? '')) ? $_GET['bulan'] : date('Y-m');
$awal = $bulan . '-01'; $akhir = date('Y-m-t', strtotime($awal));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_wajib();
    try {
        if ($_POST['aksi'] === 'catat') {
            $nom = (int)preg_replace('/\D/', '', (string)$_POST['nominal']);
            $tgl = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$_POST['tanggal']) ? $_POST['tanggal'] : date('Y-m-d');
            if (trim((string)$_POST['keterangan']) === '' || $nom <= 0) { throw new RuntimeException('Isi keterangan dan nominal.'); }
            $nota = simpan_upload($_FILES['nota'] ?? null, 'nota');
            $db->prepare('INSERT INTO keuangan (tanggal,tipe,kategori,keterangan,nominal,foto_nota,dibuat_pada) VALUES (?,?,?,?,?,?,?)')
                ->execute([$tgl, $_POST['tipe'] === 'pemasukan' ? 'pemasukan' : 'pengeluaran', mb_substr(trim((string)$_POST['kategori']), 0, 30) ?: 'operasional', mb_substr(trim((string)$_POST['keterangan']), 0, 200), $nom, $nota, date('Y-m-d H:i:s')]);
            flash('Catatan keuangan disimpan.');
        } elseif ($_POST['aksi'] === 'hapus') {
            $db->prepare('DELETE FROM keuangan WHERE id = ? AND pesanan_kode IS NULL')->execute([(int)$_POST['id']]); flash('Catatan manual dihapus.');
        }
    } catch (RuntimeException $e) { flash($e->getMessage(), 'e'); }
    redirect('index.php?p=keuangan&bulan=' . $bulan);
}

function ringkasan(PDO $db, string $awal, string $akhir): array
{
    $s = $db->prepare('SELECT COALESCE(SUM(omzet),0) omzet, COALESCE(SUM(diskon),0) diskon, COALESCE(SUM(hpp),0) hpp, COALESCE(SUM(ongkir),0) ongkir, COALESCE(SUM(jml_decant),0) dec, COALESCE(SUM(jml_fb),0) fb, COUNT(*) n FROM keuangan WHERE tanggal BETWEEN ? AND ? AND pesanan_kode IS NOT NULL');
    $s->execute([$awal, $akhir]); $r = $s->fetch();
    $l = $db->prepare("SELECT COALESCE(SUM(nominal),0) FROM keuangan WHERE tanggal BETWEEN ? AND ? AND pesanan_kode IS NULL AND tipe = 'pemasukan'"); $l->execute([$awal, $akhir]);
    $p = $db->prepare("SELECT COALESCE(SUM(nominal),0) FROM keuangan WHERE tanggal BETWEEN ? AND ? AND pesanan_kode IS NULL AND tipe = 'pengeluaran'"); $p->execute([$awal, $akhir]);
    $r = array_map('intval', $r);
    $r['lain'] = (int)$l->fetchColumn(); $r['opr'] = (int)$p->fetchColumn();
    $r['bersih_jual'] = $r['omzet'] - $r['diskon'];
    $r['laba'] = $r['omzet'] - $r['diskon'] + $r['lain'] - $r['hpp'] - $r['opr'];
    return $r;
}
function csv_cell($v): string
{
    $v = (string)$v;
    if ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false && !is_numeric($v)) { $v = "'" . $v; } // cegah formula injection di Excel
    return preg_match('/[";\r\n]/', $v) ? '"' . str_replace('"', '""', $v) . '"' : $v;
}
$R = ringkasan($db, $awal, $akhir);
$st = $db->prepare('SELECT * FROM keuangan WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC, id DESC'); $st->execute([$awal, $akhir]);
$baris = $st->fetchAll();

if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-keuangan-' . $bulan . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBFsep=;\r\n");
    $w = fn(array $a) => fwrite($o, implode(';', array_map('csv_cell', $a)) . "\r\n");
    $w(['LAPORAN KEUANGAN & PENJUALAN', $bulan]); $w([]);
    foreach ([['Total Omzet', $R['omzet']], ['Total Diskon', $R['diskon']], ['Pendapatan Bersih Penjualan', $R['bersih_jual']], ['Pendapatan Lain (manual)', $R['lain']],
        ['Total HPP (Modal)', $R['hpp']], ['Pengeluaran Operasional', $R['opr']], ['LABA BERSIH (Net Profit)', $R['laba']], ['Pesanan terverifikasi', $R['n']],
        ['Decant terjual (pcs)', $R['dec']], ['Full Bottle terjual (pcs)', $R['fb']], ['Ongkir diterima (diteruskan ke kurir, bukan omzet)', $R['ongkir']]] as $x) { $w($x); }
    $w([]);
    $w(['Tanggal', 'ID Order/Transaksi', 'Keterangan', 'Tipe', 'Kategori', 'Decant Terjual', 'Full Bottle Terjual', 'Omzet', 'Diskon', 'HPP', 'Nominal Kas', 'Laba Transaksi']);
    foreach (array_reverse($baris) as $b) {
        $order = $b['pesanan_kode'] !== null;
        $w([$b['tanggal'], $b['pesanan_kode'] ?? ('MNL-' . $b['id']), $b['keterangan'], $b['tipe'], $b['kategori'], $b['jml_decant'], $b['jml_fb'], $b['omzet'], $b['diskon'], $b['hpp'], $b['nominal'],
            $order ? $b['omzet'] - $b['diskon'] - $b['hpp'] : ($b['tipe'] === 'pemasukan' ? $b['nominal'] : -$b['nominal'])]);
    }
    $w([]); $w(['LABA BERSIH BULAN ' . $bulan . ' (Omzet - Diskon + Pendapatan Lain - HPP - Operasional)', '', '', '', '', '', '', $R['omzet'], $R['diskon'], $R['hpp'] + $R['opr'] . '', '', $R['laba']]);
    fclose($o); exit;
}

$sa = $db->query('SELECT stok_ml, sold_out, ukuran, fb_aktif, modal_per_ml FROM produk')->fetchAll();
$aktif = $tipis = $habis = $hppKosong = 0;
foreach ($sa as $p) {
    $p['ukuran'] = json_arr($p['ukuran']);
    if ($p['sold_out'] || (!$p['fb_aktif'] && !array_filter($p['ukuran'], fn($u) => $u <= $p['stok_ml']))) { $habis++; } else { $aktif++; if ($p['ukuran'] && $p['stok_ml'] > 0 && $p['stok_ml'] < 15) { $tipis++; } }
    if ((int)$p['modal_per_ml'] === 0) { $hppKosong++; }
}
$nav = '<a href="index.php?p=admin">Pesanan</a><a href="index.php?p=admin&tab=produk">Produk & Stok</a><a href="index.php?p=admin&tab=voucher">Voucher</a><a href="index.php?p=admin&tab=pengaturan">Pengaturan</a><a href="index.php?p=keuangan" class="on">💰 Keuangan</a><a href="index.php?p=admin&logout=1">Logout</a>';
panel_awal('Laporan Keuangan', $nav);
$K = fn($l, $v, $c = '') => '<div class="card" style="margin:0"><div class="kecil mu">' . $l . '</div><div style="font-size:1.35rem;font-weight:700" class="' . $c . '">' . $v . '</div></div>';
echo '<h2>Laporan Keuangan</h2><form method="get" class="row"><input type="hidden" name="p" value="keuangan"><input type="month" name="bulan" value="' . h($bulan) . '" style="width:auto"><button class="btn2">Tampilkan</button>'
    . '<a class="btn" style="text-decoration:none" href="index.php?p=keuangan&export=csv&bulan=' . h($bulan) . '">📊 Download Laporan Keuangan & Penjualan (.CSV / Excel)</a><button type="button" class="btn2" onclick="print()">🖨 Cetak</button></form>';
if ($hppKosong) { echo '<div class="flash e">' . $hppKosong . ' produk belum punya HPP/ml. Isi di Admin → Produk & Stok agar laba bersih akurat.</div>'; }
echo '<div class="grid" style="margin-top:10px">' . $K('Total Omzet', rp($R['omzet'])) . $K('Total Diskon', '− ' . rp($R['diskon']), 'bad') . $K('Total HPP (Modal)', '− ' . rp($R['hpp']), 'bad')
    . $K('Pengeluaran Operasional', '− ' . rp($R['opr']), 'bad') . $K('Pendapatan Lain', rp($R['lain'])) . $K('LABA BERSIH (Net Profit)', rp($R['laba']), $R['laba'] >= 0 ? 'ok' : 'bad')
    . $K('Pesanan terverifikasi', (string)$R['n']) . $K('Item terjual', $R['dec'] . ' decant · ' . $R['fb'] . ' full bottle') . $K('Ongkir (info, bukan omzet)', rp($R['ongkir']))
    . $K('Parfum aktif', (string)$aktif) . $K('Stok menipis (&lt; 15 ml)', (string)$tipis, $tipis ? 'bad' : '') . $K('Sold out', (string)$habis) . '</div>';
echo '<p class="kecil mu">Laba bersih = Omzet − Diskon + Pendapatan lain − HPP − Pengeluaran operasional.</p>';
echo '<div class="card"><h3>Catat keuangan manual</h3><form method="post" enctype="multipart/form-data" class="row">' . '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '"><input type="hidden" name="aksi" value="catat">'
    . '<div><label>Tipe</label><select name="tipe"><option value="pengeluaran">Pengeluaran</option><option value="pemasukan">Pemasukan</option></select></div><div><label>Kategori</label><input name="kategori" placeholder="operasional / kulakan / penjualan offline"></div>'
    . '<div style="flex:1;min-width:200px"><label>Keterangan</label><input name="keterangan" required placeholder="Kulakan botol decant"></div><div><label>Nominal (Rp)</label><input name="nominal" inputmode="numeric" required></div><div><label>Tanggal</label><input type="date" name="tanggal" value="' . date('Y-m-d') . '"></div>'
    . '<div><label>Foto nota (opsional)</label><input type="file" name="nota" accept="image/*"></div><button class="btn" style="align-self:end">Simpan</button></form></div>';
echo '<div class="card" style="overflow-x:auto"><h3>Riwayat transaksi ' . h($bulan) . '</h3><table><tr><th>Tanggal</th><th>ID / Keterangan</th><th>Tipe</th><th>Omzet</th><th>Diskon</th><th>HPP</th><th>Kas</th><th>Nota</th><th></th></tr>';
foreach ($baris as $b) {
    echo '<tr><td>' . h($b['tanggal']) . '</td><td>' . h($b['pesanan_kode'] ?? 'MNL-' . $b['id']) . '<br><span class="kecil mu">' . h($b['keterangan']) . '</span></td><td class="' . ($b['tipe'] === 'pemasukan' ? 'ok' : 'bad') . '">' . h($b['tipe']) . '</td><td>' . ($b['omzet'] ? rp($b['omzet']) : '–') . '</td><td>' . ($b['diskon'] ? rp($b['diskon']) : '–') . '</td><td>' . ($b['hpp'] ? rp($b['hpp']) : '–') . '</td><td>' . rp($b['nominal']) . '</td>'
        . '<td>' . ($b['foto_nota'] ? '<a href="' . h($b['foto_nota']) . '" target="_blank"><img class="thumb" src="' . h($b['foto_nota']) . '" alt="Nota"></a>' : '') . '</td><td>' . ($b['pesanan_kode'] === null ? '<form method="post" onsubmit="return confirm(\'Hapus?\')"><input type="hidden" name="_csrf" value="' . h(csrf_token()) . '"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="' . $b['id'] . '"><button class="btn2">✕</button></form>' : '') . '</td></tr>';
}
echo $baris ? '' : '<tr><td colspan="9" class="mu">Belum ada transaksi di bulan ini.</td></tr>';
echo '</table></div>';
panel_akhir();
}

// ============================================================================
// 9. KURIR  (dulu kurir.php)  →  index.php?p=kurir
// ============================================================================
if (HALAMAN === 'kurir') {
/**
 * index.php?p=kurir – dashboard Kurir (wajib login): pesanan siap antar (status 3), peta Leaflet, tombol
 * "Update Lokasi Saya (GPS)" (ETA real-time untuk pembeli), unggah bukti terima, profil + foto + plat.
 */
$db = db();
if (isset($_GET['logout'])) { logout_role('kurir'); }
$err = null;
if (($_POST['aksi'] ?? '') === 'login') { $err = proses_login('kurir'); }
$kurir = user_login('kurir');
if (!$kurir) { form_login('Login Kurir', $err); exit; }

$ambil = function (string $kode) use ($db, $kurir) {
    $s = $db->prepare('SELECT * FROM pesanan WHERE kode = ? AND kurir_id = ? AND status = 3'); $s->execute([$kode, $kurir['id']]);
    return $s->fetch() ?: null;
};
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = (string)($_POST['aksi'] ?? '');
    if ($a === 'gps') { // dipanggil via fetch (JSON)
        csrf_wajib(true);
        $o = $ambil((string)($_POST['kode'] ?? ''));
        if (!$o || !is_numeric($_POST['lat'] ?? null) || !is_numeric($_POST['lng'] ?? null) || abs((float)$_POST['lat']) > 90 || abs((float)$_POST['lng']) > 180) { json_out(['ok' => false, 'err' => 'Data lokasi tidak valid.'], 400); }
        $km = haversine((float)$_POST['lat'], (float)$_POST['lng'], (float)$o['lat'], (float)$o['lng']);
        $eta = hitung_eta($km);
        $db->prepare('UPDATE pesanan SET kurir_lat = ?, kurir_lng = ?, kurir_update = ?, eta_menit = ? WHERE kode = ?')->execute([(float)$_POST['lat'], (float)$_POST['lng'], date('Y-m-d H:i:s'), $eta, $o['kode']]);
        json_out(['ok' => true, 'eta' => $eta, 'jarak' => round($km, 2)]);
    }
    csrf_wajib();
    try {
        if ($a === 'profil') {
            $foto = simpan_upload($_FILES['foto'] ?? null, 'kurir') ?? $kurir['foto_profil'];
            $db->prepare('UPDATE users SET nama = ?, no_wa = ?, plat_nomor = ?, foto_profil = ? WHERE id = ?')
                ->execute([mb_substr(trim((string)$_POST['nama']), 0, 80) ?: $kurir['nama'], preg_replace('/\D/', '', (string)$_POST['no_wa']), mb_substr(strtoupper(trim((string)$_POST['plat'])), 0, 20), $foto, $kurir['id']]);
            flash('Profil disimpan. Pembeli akan melihat foto, nama, plat, dan WA ini saat pesanan diantar.');
        } elseif ($a === 'selesai') {
            $o = $ambil((string)$_POST['kode']);
            if (!$o) { throw new RuntimeException('Pesanan tidak ditemukan atau bukan tugasmu.'); }
            $bukti = simpan_upload($_FILES['bukti'] ?? null, 'terima');
            if (!$bukti) { throw new RuntimeException('Unggah foto bukti pengiriman & penerimaan dulu.'); }
            $db->prepare('UPDATE pesanan SET status = 4, bukti_terima = ?, selesai_pada = ? WHERE kode = ? AND status = 3')->execute([$bukti, date('Y-m-d H:i:s'), $o['kode']]);
            flash('Pesanan ' . $o['kode'] . ' selesai.');
        }
    } catch (RuntimeException $e) { flash($e->getMessage(), 'e'); }
    redirect('index.php?p=kurir');
}

$st = $db->prepare('SELECT * FROM pesanan WHERE kurir_id = ? AND status = 3 ORDER BY dibuat_pada'); $st->execute([$kurir['id']]);
$tugas = $st->fetchAll();
panel_awal('Kurir – Sriwijaya Scent', '<a href="index.php?p=kurir" class="on">Pengiriman</a><a href="index.php?p=kurir&logout=1">Logout (' . h($kurir['username']) . ')</a>', true);
$tok = '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
$jam = jam_status();
echo '<h2>Halo, ' . h($kurir['nama']) . '</h2><div class="kecil ' . ($jam['aktif'] ? 'ok' : '') . '">' . h($jam['teks']) . '</div>';
echo '<details class="card"' . (!$kurir['foto_profil'] || !$kurir['plat_nomor'] ? ' open' : '') . '><summary><b>Profil kurir (tampil ke pembeli)</b></summary><form method="post" enctype="multipart/form-data" class="row">' . $tok . '<input type="hidden" name="aksi" value="profil">'
    . ($kurir['foto_profil'] ? '<img class="thumb" src="' . h($kurir['foto_profil']) . '" alt="Foto">' : '') . '<div><label>Nama</label><input name="nama" value="' . h($kurir['nama']) . '"></div><div><label>No. WhatsApp</label><input name="no_wa" value="' . h($kurir['no_wa']) . '"></div><div><label>Plat nomor</label><input name="plat" value="' . h($kurir['plat_nomor']) . '" placeholder="BG 1234 XX"></div><div><label>Foto profil</label><input type="file" name="foto" accept="image/*"></div><button class="btn" style="align-self:end">Simpan</button></form></details>';
$pin = [];
foreach ($tugas as $o) {
    $pin[] = ['kode' => $o['kode'], 'lat' => (float)$o['lat'], 'lng' => (float)$o['lng']];
    $it = $db->prepare('SELECT * FROM pesanan_item WHERE pesanan_kode = ?'); $it->execute([$o['kode']]);
    echo '<div class="card"><div class="rr"><b>' . h($o['kode']) . '</b><span class="bdg">' . h(STATUS_LABEL[3]) . '</span></div><div><b>' . h($o['nama']) . '</b> · <a href="' . h(wa_link($o['telepon'])) . '" target="_blank" rel="noopener">' . h($o['telepon']) . '</a></div>'
        . '<div>' . h($o['alamat']) . ' <span class="mu">(' . h($o['jarak_km']) . ' km dari Pindang Umak)</span></div><div class="kecil ' . ($o['jam_aktif'] ? 'ok' : '') . '">' . h($o['keterangan_jam']) . '</div><ul>';
    foreach ($it->fetchAll() as $i) { echo '<li>' . h($i['qty']) . '× ' . h(item_label($i)) . '</li>'; }
    echo '</ul>' . ($o['label_botol'] ? '<div class="kecil">Label botol: ' . h($o['label_botol']) . '</div>' : '') . ($o['catatan'] ? '<div class="kecil">Catatan: ' . h($o['catatan']) . '</div>' : '')
        . '<div class="row" style="margin:8px 0"><button class="btn" onclick="kirimGPS(\'' . h($o['kode']) . '\')">📍 Update Lokasi Saya (GPS)</button><label style="display:inline"><input type="checkbox" onchange="auto(this,\'' . h($o['kode']) . '\')"> otomatis tiap 15 detik</label><span class="kecil ' . ($o['eta_menit'] !== null ? 'ok' : 'mu') . '" id="eta-' . h($o['kode']) . '">' . ($o['eta_menit'] !== null ? 'ETA ±' . h($o['eta_menit']) . ' menit (update ' . h($o['kurir_update']) . ')' : 'Lokasi belum dibagikan') . '</span></div>'
        . '<form method="post" enctype="multipart/form-data" class="row">' . $tok . '<input type="hidden" name="aksi" value="selesai"><input type="hidden" name="kode" value="' . h($o['kode']) . '"><div><label>Foto Bukti Pengiriman & Penerimaan</label><input type="file" name="bukti" accept="image/*" capture="environment" required></div><button class="btn" style="align-self:end">Tandai Selesai / Diterima</button></form></div>';
}
echo $tugas ? '<div id="petaK" class="peta"></div>' : '<div class="card mu">Belum ada pesanan yang ditugaskan ke kamu (status 3).</div>';
echo '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script><script>
const CSRF=' . json_encode(csrf_token()) . ',PIN=' . json_encode($pin, JSON_HEX_TAG | JSON_HEX_AMP) . ',TOKO=[' . TOKO_LAT . ',' . TOKO_LNG . '];let saya=null,peta=null,timers={};
if(document.getElementById("petaK")){peta=L.map("petaK").setView(TOKO,13);L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png",{maxZoom:19,attribution:"&copy; OpenStreetMap"}).addTo(peta);L.marker(TOKO).addTo(peta).bindPopup("Pusat toko: Pindang Umak");
 const b=[TOKO];PIN.forEach(p=>{L.marker([p.lat,p.lng]).addTo(peta).bindPopup(p.kode);b.push([p.lat,p.lng])});peta.fitBounds(b,{padding:[30,30]})}
function kirimGPS(kode){if(!navigator.geolocation)return alert("Browser tidak mendukung GPS.");navigator.geolocation.getCurrentPosition(async p=>{const f=new FormData();f.append("aksi","gps");f.append("kode",kode);f.append("lat",p.coords.latitude);f.append("lng",p.coords.longitude);f.append("_csrf",CSRF);
 const r=await (await fetch("index.php?p=kurir",{method:"POST",body:f})).json();const e=document.getElementById("eta-"+kode);if(r.ok){e.className="kecil ok";e.textContent="ETA ±"+r.eta+" menit · "+r.jarak+" km lagi (terkirim ke pembeli)";if(peta){if(saya)saya.setLatLng([p.coords.latitude,p.coords.longitude]);else saya=L.circleMarker([p.coords.latitude,p.coords.longitude],{radius:9,color:"#25d366",fillOpacity:.9}).addTo(peta).bindPopup("Posisi saya")}}else{e.className="kecil bad";e.textContent=r.err||"Gagal mengirim lokasi."}},()=>alert("Izin lokasi ditolak. Aktifkan GPS & izinkan lokasi untuk situs ini."),{enableHighAccuracy:true,timeout:15000})}
function auto(cb,kode){if(cb.checked){kirimGPS(kode);timers[kode]=setInterval(()=>kirimGPS(kode),15000)}else clearInterval(timers[kode])}
</script>';
panel_akhir();
}
