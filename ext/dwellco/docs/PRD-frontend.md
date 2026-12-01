# PRD — Fitur Front End Tahap 2 (Toko osCommerce Dwell&Co)

Tambahan fitur dan perbaikan tampilan di sisi pembeli untuk toko `oscommerce` (http://localhost/oscommerce/) (CE Phoenix 1.0.7.18 + tema `tema/dwellco.php`).

| | |
|---|---|
| Status | Draft 1 |
| Lingkup | Storefront saja (admin tidak berubah, kecuali pengaturan yang disebut di bawah) |
| Bahasa / mata uang | Bahasa Indonesia / Rupiah (IDR) |
| Pembayaran | Bayar di tempat (COD), ongkir tarif tetap Rp 20.000 |
| Skema data | Lihat [ERD-frontend.md](ERD-frontend.md) |

---

## 1. Latar belakang & tujuan

Toko sudah bisa dipakai dari beranda sampai pesanan COD selesai. Yang masih kurang adalah hal-hal yang membuat pembeli **terus menjelajah**, **cepat menemukan barang**, dan **tidak perlu bertanya lewat chat** untuk hal rutin.

**Tujuan:**
1. Menambah jumlah produk yang dilihat per kunjungan.
2. Mempercepat pencarian produk.
3. Mendorong pembelian produk promo sebelum masa berlakunya habis.
4. Mengurangi pertanyaan "pesanan saya sudah sampai mana?".
5. Membuat belanja di HP senyaman di desktop.

**Bukan tujuan (tahap ini):** ulasan atau testimoni buatan, pembayaran online, pelacakan resi kurir otomatis, aplikasi mobile.

## 2. Peran pengguna

| Peran | Deskripsi | Fitur yang relevan |
|---|---|---|
| **Tamu** | Belum login | Semua fitur, termasuk cek pesanan dengan nomor pesanan + email |
| **Pelanggan** | Sudah login | Semua fitur; cek pesanan juga tersedia di Riwayat Pesanan |
| **Admin** | Pengelola toko | Mengatur promo, stok, nomor WhatsApp, dan aturan ongkir dari panel admin |

## 3. Kebutuhan fungsional

Prioritas: **P0** wajib, **P1** penting, **P2** nice-to-have.

| ID | Fitur | Prioritas | Butuh keputusan pemilik? |
|---|---|---|---|
| F-01 | Produk serupa di halaman produk | P0 | Tidak |
| F-02 | Produk terakhir dilihat | P1 | Tidak |
| F-03 | Hitung mundur promo | P1 | Tidak |
| F-04 | Cek status pesanan tanpa login | P0 | Tidak |
| F-05 | Saran langsung di kotak cari | P0 | Tidak |
| F-06 | Tombol beli menempel + navigasi bawah di HP | P0 | Tidak |
| F-07 | Penanda stok tipis | P1 | Tidak |
| F-08 | Pesan via WhatsApp per produk | P1 | ✅ Nomor 0857-6781-2257, selesai 17 Okt 2026 |
| F-09 | Gratis ongkir di atas nominal + bar progres di keranjang | P2 | ✅ Min. Rp 250.000, selesai 17 Okt 2026 |
| F-10 | Kode kupon | P2 | ✅ SELAMATDATANG10, selesai 17 Okt 2026 |
| F-11 | Lihat cepat (quick view) di kartu produk | P2 | ✅ Selesai 17 Okt 2026 |

### F-01 Produk serupa
- Tampil di bawah deskripsi halaman produk dengan judul "Anda mungkin juga suka".
- Isi: hingga 4 produk aktif dari kategori yang sama, tidak termasuk produk yang sedang dibuka. Diurutkan dari yang paling laris (`products_ordered`), lalu yang terbaru.
- Jika kategorinya berisi kurang dari 4 produk, sisanya diisi produk terlaris dari kategori lain.
- Kartu produk memakai komponen yang sama dengan beranda: foto, nama, harga, dan harga coret jika diskon.

### F-02 Terakhir dilihat
- Browser menyimpan hingga 8 produk terakhir yang dibuka, terbaru di depan, tanpa duplikat.
- Tampil sebagai baris geser di halaman produk (tanpa produk yang sedang dibuka) dan di keranjang.
- Disimpan di `localStorage` (`dw-recent`), sama seperti favorit, sehingga tidak perlu login. Produk yang sudah nonaktif tidak ditampilkan.

### F-03 Hitung mundur promo
- Untuk produk diskon yang punya tanggal berakhir (`specials.expires_date`), tampilkan "Promo berakhir dalam X hari Y jam" di halaman produk dan di bagian atas halaman Promo.
- Jika sisa waktunya kurang dari 24 jam, tampilkan jam:menit:detik.
- Diskon tanpa tanggal berakhir tidak menampilkan hitung mundur.
- Saat waktu habis, halaman dimuat ulang. Phoenix sudah menonaktifkan diskon yang kedaluwarsa.

### F-04 Cek status pesanan
- Halaman baru `cek_pesanan.php`, ditautkan dari footer (Layanan), halaman sukses checkout, dan menu akun.
- Formulir berisi nomor pesanan dan email yang dipakai saat memesan.
- Jika keduanya cocok, tampilkan:
  - tanggal pesan, status saat ini, dan metode pembayaran;
  - garis waktu status dari `orders_status_history` (hanya status dengan `public_flag = 1`, dan komentar yang dikirim ke pelanggan);
  - daftar barang beserta total.
- Jika tidak cocok, tampilkan pesan umum "Pesanan tidak ditemukan", tanpa menyebut bagian mana yang salah.
- Batas percobaan: 5 kali gagal per IP dalam 15 menit, dicatat di `action_recorder`.
- Alamat lengkap dan nomor telepon **tidak** ditampilkan; hanya kota tujuan.
- Pelanggan yang sudah masuk bisa membuka `cek_pesanan.php?no=N` tanpa email, **hanya** untuk pesanannya sendiri; pesanan orang lain tampil sebagai "Pesanan tidak ditemukan".
- Catatan di garis waktu diberi label: baris pertama "Catatan Anda" (ditulis pembeli saat checkout), selanjutnya "Dari Dwell&Co".

### F-05 Saran langsung di kotak cari
- Setelah 2 huruf diketik (jeda 250 ms), tampilkan hingga 6 produk yang cocok dengan foto, nama, dan harga, ditambah tautan "Lihat semua hasil".
- Pencocokan pada nama produk (bahasa aktif), tidak membedakan huruf besar/kecil.
- Bisa dipakai dengan keyboard: panah atas/bawah, Enter, Esc.
- Data diambil dari endpoint JSON `dw_cari.php?q=...` yang hanya mengembalikan produk aktif.

### F-06 Kenyamanan di HP (lebar ≤ 768 px)
- Di halaman produk, bar bawah berisi harga dan tombol "Tambah ke keranjang". Bar muncul setelah tombol aslinya tergulir keluar layar.
- Di halaman lain, navigasi bawah berisi Beranda, Kategori, Cari, Favorit, dan Keranjang (dengan jumlah barang).
- Tidak boleh menutupi tombol tema gelap atau konten paling bawah; beri ruang sesuai tinggi bar.

### F-07 Penanda stok tipis
- Jika stok 1–5, tampilkan "Sisa N" di kartu produk dan halaman produk.
- Jika stok 0, tampilkan "Stok habis" dan nonaktifkan tombol beli (sesuai pengaturan Phoenix `STOCK_ALLOW_CHECKOUT`).
- Batas memakai pengaturan bawaan Phoenix `STOCK_REORDER_LEVEL` (sekarang 5), yang bisa diubah di admin: Konfigurasi → Stock.

### F-08 Pesan via WhatsApp
- Tombol sekunder di halaman produk. Tombol ini membuka `https://wa.me/<STORE_PHONE>` dengan pesan terisi: nama produk, pilihan (misalnya ukuran), harga, dan tautan produk.
- Nomor diambil dari `STORE_PHONE` (sekarang 085767812257), sehingga cukup diganti di admin: Konfigurasi → My Store. Harga di pesan ikut menambahkan biaya pilihan, misalnya ukuran Besar (+Rp 40.000).

### F-09 Gratis ongkir di atas nominal
- Memakai fitur bawaan Phoenix (`MODULE_ORDER_TOTAL_SHIPPING_FREE_SHIPPING` dan `..._OVER`); tidak perlu tabel baru.
- Keranjang menampilkan bar progres "Tambah Rp X lagi untuk gratis ongkir", lalu "Anda dapat gratis ongkir" setelah batas tercapai.
- Aktif dengan batas **Rp 250.000** (pengiriman dalam Indonesia). Di bawah batas tetap tarif Rp 20.000. Batas bisa diubah di admin: Modul → Order Total → Shipping.
- Bar pengumuman, baris janji di halaman produk, dan halaman Pengiriman & Pengembalian menyebut aturan ini. Isi halaman Pengiriman ditulis manual, jadi perlu disesuaikan bila batas diubah.

### F-10 Kode kupon
- Kolom "Kode kupon" di halaman konfirmasi checkout. Potongan muncul sebagai baris di ringkasan total.
- Butuh tabel baru (lihat ERD) dan modul *order total* kustom.
- Kupon pertama: **SELAMATDATANG10**, potongan 10% (maks. Rp 50.000), minimal belanja Rp 100.000, khusus pesanan pertama, satu kali per pembeli. Masa berlaku belum diisi (diatur pemilik di admin).
- Kupon dikelola di admin: **Katalog → Kupon** (buat, ubah, tanggal mulai/berakhir, kuota, aktif/nonaktif; kupon yang sudah dipakai tidak bisa dihapus).
- Kupon diperiksa ulang setiap kali total dihitung. Potongan dihitung sebelum ongkir, jadi syarat gratis ongkir memakai total setelah potongan.
- Batas 10 kode salah per pelanggan dalam 15 menit (action_recorder, module `dw_kupon`).

### F-11 Lihat cepat
- Tombol "Lihat cepat" muncul saat kursor berada di atas kartu produk (desktop saja).
- Membuka jendela berisi foto, nama, harga, pilihan, dan tombol tambah ke keranjang, tanpa pindah halaman.
- Isi diambil dari halaman produk (fetch), tambah ke keranjang lewat formulir produk yang sama, lalu tampil "Masuk ke keranjang" dengan tombol Lihat keranjang / Lanjut belanja. Pilihan wajib (mis. ukuran) tetap divalidasi. Tutup dengan Esc, klik latar, atau tombol ×; fokus keyboard terkunci di dalam jendela.

## 3B. Perbaikan & penyempurnaan tampilan

Halaman yang sudah ada, tanpa fitur baru. Temuan berasal dari potret halaman Promo, merek Earthia Care, produk, dan testimoni (desktop 1440 px).

| ID | Halaman / bagian | Masalah sekarang | Perbaikan | Prioritas |
|---|---|---|---|---|
| U-01 | Daftar produk bawaan Phoenix (Promo, merek, hasil cari, Terbaru) | Nama produk menjorok ke kanan, tidak sejajar dengan harga; kartu belum sama dengan kartu beranda | Pakai kartu yang sama dengan beranda (`dw-card`): foto, label kategori, nama, harga, lencana diskon, tombol favorit | P0 |
| U-02 | Daftar produk bawaan | Tombol "Urutkan" polos, melayang tanpa label jumlah produk | Bar atas daftar: "N produk" di kiri, pilihan urut bergaya chip/select tema di kanan, seperti `semua_produk.php` | P0 |
| U-03 | Navigasi halaman (pagination) | Hanya panah ‹ › yang berjauhan di kanan | Nomor halaman bergaya tombol bulat, di tengah, dengan teks "Halaman 1 dari 3" | P1 |
| U-04 | Halaman merek | Deskripsi merek menjorok seperti kotak bawaan | Header merek seperti header kategori di katalog: eyebrow "Merek", judul, deskripsi, foto | P1 |
| U-05 | Halaman Promo | Judul bawaan "Buruan, Selagi Ada!" tanpa konteks | Header promo: eyebrow "Promo", jumlah produk diskon, hitung mundur (F-03), lencana persen di tiap kartu | P0 |
| U-06 | Keadaan kosong (testimoni, keranjang, favorit, hasil cari, riwayat pesanan) | Kotak abu-abu polos berisi satu kalimat | Tampilan kosong yang ramah: ikon garis, judul, satu kalimat ajakan, tombol ke katalog | P0 |
| U-07 | Halaman produk: baris ulasan | "0 Ulasan · Jadilah yang pertama…" kecil dan terkesan kosong | Tampilkan bintang hanya jika sudah ada ulasan; jika belum, tautan kecil "Tulis ulasan" di bawah deskripsi | P1 |
| U-08 | Halaman produk: foto | Satu foto statis | Zoom saat kursor di atas foto (desktop) dan ketuk untuk layar penuh (HP); siap untuk banyak foto jika nanti ditambah | P2 |
| U-09 | Teks berjalan iklan | Foto produk sangat kecil dan terpotong persegi | Foto bulat 28 px dengan bingkai tipis, jarak antar-item rata, berhenti saat disentuh/diarahkan kursor | P1 |
| U-10 | Langkah checkout | Belum ada penanda posisi langkah | Indikator langkah "Pengiriman → Pembayaran → Konfirmasi" di atas setiap halaman checkout | P1 |
| U-11 | Halaman akun (Akun saya, Riwayat pesanan, Buku alamat, Ubah kata sandi) | Masih tata letak kartu bawaan Phoenix | Menu akun di samping (desktop) / tab (HP), kartu sesuai tema | P1 |
| U-12 | Seluruh halaman di HP (375 px) dan mode gelap | Belum diaudit ulang setelah perubahan terakhir | Audit semua halaman, perbaiki yang meluber, terpotong, atau kontrasnya kurang | P0 |
| U-13 | Interaksi kecil | Perpindahan hover dan tombol masih kaku di beberapa tempat | Transisi 150–200 ms yang seragam, status fokus keyboard yang jelas, rasio foto kartu konsisten 4:5 | P2 |

**Kriteria selesai untuk 3B:** setiap halaman dipotret di 1440 px dan 375 px, terang dan gelap, tanpa elemen meluber atau teks bawaan Phoenix berbahasa Inggris; uji belanja otomatis tetap lolos.

## 4. Aturan bisnis

1. Harga yang ditampilkan di semua fitur selalu memakai harga diskon aktif jika ada, sama dengan kasir.
2. Produk nonaktif (`products_status = 0`) tidak pernah muncul di saran cari, produk serupa, terakhir dilihat, atau lihat cepat.
3. Cek pesanan hanya menampilkan data yang aman dibagikan: tanpa alamat lengkap, telepon, atau email lengkap.
4. Ulasan dan testimoni hanya berasal dari pembeli sungguhan. Tidak ada data contoh.
5. Semua teks dalam Bahasa Indonesia, mengikuti gaya tema (Cormorant Garamond + Jost, gading/tinta/emas), dan mendukung mode gelap.

## 5. Alur utama

**Menemukan produk:** ketik di kotak cari → pilih saran → halaman produk → lihat produk serupa / terakhir dilihat → tambah ke keranjang.

**Promo:** menu Promo atau teks berjalan → produk diskon dengan hitung mundur → tambah ke keranjang → checkout COD.

**Cek pesanan:** checkout selesai (nomor pesanan ditampilkan) → footer "Cek pesanan" → isi nomor + email → lihat garis waktu status.

## 6. Kebutuhan non-fungsional

- **Kinerja:** endpoint saran cari < 150 ms untuk katalog ≤ 1.000 produk; tidak ada pustaka JS tambahan (vanilla JS, seperti `dwellco.js`).
- **Keamanan:** semua input lewat `tep_db_prepare_input` / `tep_db_input`; output di-escape; ada batas percobaan di cek pesanan.
- **Aksesibilitas:** saran cari memakai pola `combobox`/`listbox` ARIA; kontras memenuhi WCAG AA di mode terang dan gelap.
- **Responsif:** diuji di lebar 375 px dan 1440 px.
- **Kompatibel:** tidak mengubah file inti Phoenix. Semua lewat hook tema dan file halaman di `tema/` (disambung ke root toko seperti `semua_produk.php`).

## 7. Rencana tahapan

| Fase | Isi | Hasil | Status |
|---|---|---|---|
| 1 | U-01, U-02, U-03, U-05, U-06, U-04 | Semua daftar produk dan keadaan kosong rapi dan seragam | ✅ Selesai 17 Okt 2026 |
| 2 | F-01, F-02, F-07, U-07 | Halaman produk lebih lengkap | ✅ Selesai 17 Okt 2026 |
| 3 | F-05, F-06, U-12 | Pencarian cepat + nyaman di HP, audit HP & mode gelap | ✅ Selesai 17 Okt 2026 |
| 4 | F-03, F-04, U-09, U-10, U-11 | Promo mendesak, cek pesanan, checkout & akun rapi | ✅ Selesai 17 Okt 2026 |
| 5 | F-08, F-09, F-10 (setelah keputusan pemilik), F-11, U-08, U-13 | Fitur dan sentuhan pelengkap | ✅ Selesai 17 Okt 2026 |
| QA | Uji belanja otomatis (`uji-belanja.mjs`) + potret desktop/HP/gelap tiap fase | Tidak ada regresi checkout | Dijalankan tiap fase |

## 8. Hal yang perlu diputuskan

1. ~~Nomor WhatsApp toko~~: 0857-6781-2257 (sudah dipasang).
2. ~~Gratis ongkir~~: ya, minimal belanja Rp 250.000.
3. ~~Kupon~~: ya, SELAMATDATANG10. Masa berlaku diisi pemilik sendiri di admin.
4. ~~Batas "stok tipis"~~: memakai `STOCK_REORDER_LEVEL` (5), bisa diubah sendiri di admin.

## 9. Akun & data dummy untuk pengujian

Dipakai hanya di lingkungan lokal. Semua data ini fiktif.

### 9.1 Akun backend (admin)

| | |
|---|---|
| URL | http://localhost/oscommerce/admin/ |
| Username | `admin` |
| Password | Diatur sendiri saat instalasi. Tidak dicatat di repo ini. |

Akun admin tersimpan di tabel `administrators` (`user_name`). Data tabel ini tidak disertakan di dump SQL.

### 9.2 Pelanggan terdaftar (dummy)

Pelanggan tidak punya kolom username. Login memakai email (`customers_email_address`). Semua memakai password `password123`.

| ID | Nama | Email (username) | Telepon | Kota |
|---|---|---|---|---|
| 1 | Budi Santoso | budi.santoso@example.com | 081200000001 | Bandung |
| 2 | Siti Rahayu | siti.rahayu@example.com | 081200000002 | Jakarta |
| 3 | Andi Wijaya | andi.wijaya@example.com | 081200000003 | Surabaya |
| 4 | Dewi Lestari | dewi.lestari@example.com | 081200000004 | Yogyakarta |
| 5 | Rizky Pratama | rizky.pratama@example.com | 081200000005 | Medan |

### 9.3 Pesanan contoh (dummy)

| Pesanan | Pelanggan | Isi | Total (termasuk ongkir Rp 20.000) | Status |
|---|---|---|---|---|
| 1 | Budi Santoso | Talenan Kayu Jati x1, Gelas Kaca Bening x2 | Rp 447.000 | Menunggu |
| 2 | Siti Rahayu | Pisau Chef Baja Jerman x1 | Rp 195.000 | Diproses |
| 3 | Andi Wijaya | Wajan Anti Lengket x1, Mangkuk Sup List Emas x2 | Rp 387.000 | Terkirim |

Ulasan dan testimoni sengaja tidak diisi dengan data dummy, sesuai bagian "Bukan tujuan" di atas.
