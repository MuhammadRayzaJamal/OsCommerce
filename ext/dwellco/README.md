# Dwell&Co di osCommerce Phoenix

**Mulai sekarang osCommerce adalah satu-satunya toko. Medusa (backend + storefront Next.js) tidak lagi dipakai.**
Data katalog (42 produk, 7 kategori, foto di `images/dwellco/`) sudah tersimpan di database `oscommerce_db`
dan dikelola lewat Admin osCommerce. `checkout_success.php` tidak lagi memanggil Dwell&Co.

Tampilan Dwell&Co (gaya editorial elegan: gading, tinta coklat tua, aksen emas dari logo; mode gelap; favorit; pita iklan mitra) ada di `tema/`:
`dwellco.php` (hook, disambung ke `templates/default/includes/hooks/shop/siteWide/`), `dwellco.css`,
`dwellco.js` (favorit, tab kategori, tata letak masuk/daftar & halaman produk), `wishlist.php` (halaman Favorit, disambung ke akar toko), `dw_cari.php` (saran cari JSON untuk kotak cari, disambung ke akar toko), `cek_pesanan.php` (cek status pesanan dengan nomor + email, disambung ke akar toko), kupon: `dw_kupon_lib.php` (aturan), `ot_dw_coupon.php` (modul total pesanan, disambung ke `includes/modules/order_total/`), `dw_kupon.php` (pakai/lepas kupon, akar toko), `hook_after_kupon.php` (catat pemakaian, disambung ke `templates/default/includes/hooks/shop/after/dw_kupon.php`), `admin_kupon.php` + `admin_box_kupon.php` (admin Katalog → Kupon),
`iklan.json` (daftar iklan mitra; promo diskon dan merek ditambahkan otomatis dari menu Diskon dan Produsen di admin). Panel admin: `tema/admin.php` (hook, disambung ke `includes/hooks/admin/siteWide/dwellco.php`), `admin.css`, `admin.js` — sidebar, dashboard
berbahasa Indonesia dengan grafik & persentase. Modul dashboard bawaan `d_phoenix_addons` dan `d_version_check` dinonaktifkan
(crash di PHP 8 / butuh internet). Logo: `images/dwellco-mark.png` dan `images/dwellco-icon.png` di toko.

Skrip `dwellco-sync.php` dan `dwellco-push-orders.php` di bawah hanya arsip integrasi lama; jangan dijadwalkan.

---

# Integrasi Dwell&Co dengan osCommerce Phoenix (ARSIP)

> Bagian di bawah ini hanya dokumentasi integrasi lama dengan Medusa, tidak lagi berlaku.

Dwell&Co (Medusa) adalah sumber data produk; osCommerce Phoenix menjadi etalase kedua.
Dua jalur data, lewat API Store Medusa (tanpa mengubah database Medusa):

| Arah | Skrip | Isi |
|---|---|---|
| Dwell&Co -> osCommerce | `dwellco-sync.php` | Kategori, produk (nama, deskripsi, harga Rupiah, berat, foto, stok), varian menjadi atribut produk |
| osCommerce -> Dwell&Co | `dwellco-push-orders.php` | Pesanan pembeli osCommerce menjadi order di Dwell&Co (metadata `source=oscommerce`, `oscommerce_order_id`) |

## Pasang (lokal XAMPP)

1. osCommerce Phoenix 1.0.7.18 ada di `htdocs/oscommerce` (database MySQL `oscommerce_db`).
2. `htdocs/oscommerce/ext/dwellco` adalah symlink ke folder ini.
3. (Arsip) `checkout_success.php` dulu memanggil `dwellco_push_pending()`; sekarang tidak lagi.
4. (Arsip) Backend Dwell&Co dulu harus berjalan di `http://localhost:9000`; Medusa tidak dipakai lagi.

## Pakai

```
php integrations/oscommerce/dwellco-sync.php          # tarik katalog Dwell&Co ke osCommerce
php integrations/oscommerce/dwellco-push-orders.php   # kirim pesanan yang belum/gagal terkirim
```

Keduanya aman dijalankan berulang. Jadwal yang disarankan (cron):

```
*/10 * * * * php /path/ke/dwellco/integrations/oscommerce/dwellco-sync.php >> /tmp/dwellco-sync.log 2>&1
*/5  * * * * php /path/ke/dwellco/integrations/oscommerce/dwellco-push-orders.php >> /tmp/dwellco-push.log 2>&1
```

Konfigurasi lewat environment bila bukan setup lokal: `MEDUSA_URL`, `MEDUSA_PK`,
`OSC_DB_HOST`, `OSC_DB_USER`, `OSC_DB_PASS`, `OSC_DB_NAME`, `OSC_DIR`.

## Aturan dan batasan

- **Harga dan stok dimiliki Dwell&Co.** Ubah di Dwell&Co; perubahan di osCommerce akan ditimpa sinkron berikutnya.
- Produk yang dihapus atau tidak punya harga IDR dinonaktifkan di osCommerce, tidak dihapus.
- Varian dengan harga berbeda menjadi atribut dengan selisih harga (+/-) dari harga terendah.
- Tabel pemetaan: `dwellco_sync_categories`, `dwellco_sync_products`, `dwellco_sync_orders`
  (status `sent` atau `failed` beserta pesan galat) di database osCommerce.
- Pesanan dicatat di Dwell&Co dengan penyedia pembayaran bawaan karena pembayaran sudah diurus
  osCommerce (COD). Ongkir dipilih yang termurah per profil pengiriman.
- Pesanan osCommerce hanya bisa dikirim bila semua produknya berasal dari sinkron Dwell&Co.
- Stok osCommerce tidak berkurang otomatis dari penjualan di Dwell&Co sampai sinkron berikutnya.

## Bahasa dan logo (Dwell&Co)

- Bahasa **Indonesia** (kode `id`, folder `includes/languages/indonesia`) adalah bahasa bawaan toko. Bahasa Inggris
  tetap tersedia lewat pilihan bahasa. Kamus terjemahan: `tampilan/terjemahan_id.py` (± 480 string halaman toko,
  menu, formulir, checkout, footer). Panel admin osCommerce tetap berbahasa Inggris.
- Teks katalog, halaman Kebijakan Privasi, Syarat & Ketentuan, dan Pengiriman & Pengembalian sudah diisi dalam bahasa Indonesia.
- Logo: `tampilan/store_logo.png` disalin ke `images/store_logo.png` osCommerce (logo asli di `store_logo.original.png`).
- Mata uang bawaan: Rupiah (IDR).
- Berkas inti Phoenix yang diubah: `checkout_success.php` (pemanggilan kirim pesanan sudah dihapus) dan
  `includes/system/versioned/1.0.7.6/info_pages.php` (halaman info mengikuti bahasa pengunjung).
