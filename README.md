# Web Profile & E-Commerce — Tahap 1 (Flow)

PHP native tanpa framework, jalan langsung di XAMPP.
Buka: **http://localhost/mitsubisi/** (Apache harus aktif, `mod_rewrite` menyala — default XAMPP sudah aktif).

## Struktur folder

```
mitsubisi/
├── index.php            ← router (daftar semua URL ada di sini)
├── .htaccess            ← URL rapih + blokir akses ke folder internal
├── config/config.php    ← nama brand, telepon, WhatsApp, email, sosmed
├── data/                ← SEMUA konten (nanti diganti database)
│   ├── models/{slug}.php ← 1 file per model (harga, DP, promo, warna, fitur, varian, spesifikasi)
│   │                      _contoh.php = template lengkap untuk model baru
│   ├── products.php     ← produk shop
│   └── content.php      ← banner hero, promo, dealer
├── includes/            ← header, footer, helper
├── pages/               ← satu file per halaman (+ partials/ untuk kartu)
└── assets/
    ├── css/style.css    ← semua style; warna & ukuran di :root paling atas
    ├── js/main.js
    ├── docs/            ← brosur PDF
    └── img/             ← semua gambar (lihat aturan di bawah)
```

## Aturan memasukkan aset gambar

Selama file belum ada, halaman menampilkan **kotak placeholder berisi path file yang dibutuhkan**.
Cukup taruh file dengan nama persis sama → otomatis tampil, tanpa ubah kode.

| Lokasi file | Ukuran saran | Keterangan |
|---|---|---|
| `img/brand/logo.svg` (atau `.png` / `.webp`) | tinggi ±36px, PNG transparan | Logo header (latar putih) |
| `img/brand/logo-white.svg` (atau `.png`) | sama | Logo footer (latar hitam). Kalau tidak ada, footer memakai `logo` |
| `img/brand/favicon.png` (atau `.svg` / `.ico`) | 512×512 | Ikon tab browser |
| `img/banners/hero-1.jpg`, `hero-2.jpg`, `hero-3.jpg` | 1920×900 | Slider beranda |
| `img/banners/about.jpg`, `map.jpg` | 1600×900 | Banner halaman |
| **Foto mobil: taruh foto asli di `img/_mentah/{slug}/` lalu klik `proses-foto.bat` (lihat `_mentah/BACA-SAYA.txt`)** | | |
| `img/models/{slug}/thumb.webp` | 1200×675, WebP transparan | Foto mobil di kartu & menu |
| `img/models/{slug}/hero.jpg` | 1920×900 | Banner halaman detail model |
| `img/models/{slug}/warna/{varian}/{warna}.webp` | 1600×900, WebP transparan | Foto konfigurator per varian & warna |
| `img/models/{slug}/gallery-1.jpg` … (jumlah bebas) | 1600×900 | Galeri detail model |
| `img/products/{slug}.jpg` | 800×800, bg putih | Foto produk shop |
| `img/promo/{slug}.jpg` | 1200×675 | Gambar promo |

| `docs/brosur-{slug}.pdf` | – | Brosur model |

Aturan nama: huruf kecil, pakai tanda `-`, tanpa spasi. `{slug}` diambil dari file data (mis. `xpander-cross`).
Kompres gambar dulu (mis. squoosh.app), JPG ≤ 300 KB, PNG ≤ 400 KB.

## Peta halaman (flow)

| URL | Halaman |
|---|---|
| `/` | Beranda: hero slider → lineup model (tab kategori) → promo → pilih kendaraan → shop |
| `/model`, `/model/{slug}` | Daftar model, detail (warna, galeri, spesifikasi, harga, aksesoris terkait) |
| `/bandingkan?a=&b=&c=` | Bandingkan hingga 3 model |
| `/promo`, `/promo/{slug}` | Promo |
| `/shop`, `/shop/{slug}` | Katalog (cari, filter kategori & model, urutkan) dan detail produk |
| `/keranjang` → `/checkout` | Keranjang (localStorage) → data, pengiriman, pembayaran → nomor pesanan |
| `/test-drive`, `/simulasi-kredit`, `/brosur`, `/cari-dealer`, `/hubungi-kami`, `/tentang-kami` | Shopping tools & info |

## Belum termasuk (tahap berikutnya)

- Database (MySQL) + panel admin untuk model, produk, promo, pesanan
- Penyimpanan form test drive / kontak / pesanan, notifikasi email
- Payment gateway (Midtrans/Xendit) dan ongkir otomatis (RajaOngkir)
- Akun pelanggan & riwayat pesanan
