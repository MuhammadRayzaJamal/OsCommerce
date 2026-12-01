# PRD — Toko Online Dwell&Co

**Product Requirements Document**

| | |
|---|---|
| Produk | Dwell&Co Fine Home & Living, toko online perlengkapan rumah dan perawatan diri (skincare) |
| Platform | osCommerce CE Phoenix 1.0.7.x (PHP + MySQL `oscommerce_db`) |
| Pemilik proyek | Muhammad Rayza Jamal |
| Versi / status | 1.0 — Draft untuk ditinjau |
| Bahasa / mata uang | Indonesia / Rupiah (IDR, tanpa desimal) |
| Dokumen terkait | [ERD](erd.html), [kontrak kerja sama](ext/dwellco/docs/PRD-ERD-toko.md), [PRD front end tahap 2](ext/dwellco/docs/PRD-frontend.md) |

---

## 1. Ringkasan
Dwell&Co adalah toko online yang menjual perlengkapan rumah yang fungsional dan rapi (peralatan masak, penyimpanan, peralatan makan, dekorasi rumah, tekstil, kebersihan) serta produk perawatan diri/skincare (kategori terbesar, 17 produk, mis. merek Earthia Care). Pembeli memilih produk, memesan, dan membayar di tempat (COD). Pemilik toko mengelola semuanya dari panel admin osCommerce.

## 2. Masalah dan peluang
- Pilihan perlengkapan rumah dan perawatan diri tersebar di banyak toko, sulit dibandingkan, dan banyak toko tidak memakai Bahasa Indonesia atau Rupiah secara konsisten.
- Banyak pembeli belum nyaman membayar online, sehingga COD lebih diterima.
- Pembeli sering bertanya "pesanan saya sudah sampai mana?" karena tidak ada cara mengeceknya tanpa akun.

## 3. Tujuan dan metrik
| Tujuan | Metrik keberhasilan |
|---|---|
| Pembeli bisa menyelesaikan pesanan sendiri | Pesanan COD selesai dari keranjang sampai konfirmasi tanpa error |
| Produk mudah ditemukan | Pencarian menampilkan hasil relevan maksimal 6 saran per ketikan |
| Pemilik mengelola toko tanpa coding | Produk, pesanan, pelanggan, dan kupon dapat diubah dari admin |
| Mengurangi pertanyaan status pesanan | Pembeli bisa cek status dengan nomor pesanan + email |
| Mendorong pembelian | Kupon dipakai pada pesanan (`dw_coupon_redemptions` terisi) |

## 4. Bukan tujuan
Pembayaran online (kartu, e-wallet), pelacakan resi kurir otomatis, aplikasi mobile, multi-gudang, hosting dan domain produksi.

## 5. Pengguna
| Persona | Kebutuhan |
|---|---|
| **Tamu** (mis. pengunjung baru) | Melihat produk, mencari, dan cek pesanan tanpa daftar |
| **Pelanggan** (mis. Budi Santoso, Bandung) | Menyimpan alamat, memesan cepat, melihat riwayat pesanan |
| **Admin / pemilik toko** | Mengelola katalog, stok, pesanan, pelanggan, dan promo |

## 6. User story dan kriteria penerimaan

### A. Katalog dan pencarian
| ID | User story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| A-1 | Sebagai pembeli, saya ingin menelusuri produk per kategori | Kategori tampil dalam bahasa Indonesia; hanya produk aktif (`products_status = 1`) yang muncul | P0 |
| A-2 | Sebagai pembeli, saya ingin melihat detail produk | Halaman menampilkan nama, gambar, deskripsi, harga Rp, stok, dan tombol beli | P0 |
| A-3 | Sebagai pembeli, saya ingin mencari produk dengan cepat | Mengetik ≥ 2 huruf menampilkan maksimal 6 saran (nama, foto, harga); input dibatasi 64 karakter dan di-escape | P0 |
| A-4 | Sebagai pembeli, saya ingin melihat harga promo | Produk dengan `specials` aktif menampilkan harga coret dan harga promo; promo berhenti setelah `expires_date` | P1 |

### B. Akun
| ID | User story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| B-1 | Sebagai pembeli, saya ingin mendaftar akun | Email unik; kata sandi disimpan sebagai hash; alamat pertama menjadi alamat utama | P0 |
| B-2 | Sebagai pelanggan, saya ingin login dan mengubah profil | Login berhasil dengan email + kata sandi; profil dan kata sandi dapat diubah | P0 |
| B-3 | Sebagai pelanggan, saya ingin mengelola buku alamat | Dapat menambah, mengubah, menghapus alamat; menandai alamat utama | P1 |

### C. Keranjang dan checkout
| ID | User story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| C-1 | Sebagai pembeli, saya ingin memasukkan produk ke keranjang | Jumlah dan subtotal diperbarui; isi keranjang tersimpan untuk pelanggan yang login | P0 |
| C-2 | Sebagai pelanggan, saya ingin checkout dengan COD | Memilih alamat kirim, ongkir flat Rp 20.000, metode COD, lalu konfirmasi; pesanan tercatat dengan status awal | P0 |
| C-3 | Sebagai pembeli, saya ingin memakai kupon | Kode valid mengurangi total; baris kupon tampil di rincian total; kode tidak valid menampilkan pesan yang jelas | P1 |

### D. Status pesanan
| ID | User story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| D-1 | Sebagai pelanggan, saya ingin melihat riwayat pesanan | Daftar pesanan milik pelanggan dengan status dan total | P0 |
| D-2 | Sebagai tamu, saya ingin cek status tanpa login | Halaman Cek Pesanan menerima nomor pesanan + email yang cocok; bila tidak cocok, tidak membocorkan data pesanan | P0 |

### E. Admin
| ID | User story | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| E-1 | Sebagai admin, saya ingin mengelola kategori dan produk | Tambah/ubah/nonaktifkan produk, harga, stok, gambar | P0 |
| E-2 | Sebagai admin, saya ingin memproses pesanan | Ubah status pesanan; perubahan tercatat di riwayat status | P0 |
| E-3 | Sebagai admin, saya ingin mengelola pelanggan | Melihat dan mengubah data pelanggan | P1 |
| E-4 | Sebagai admin, saya ingin mengelola kupon | Atur tipe (persen/nominal), nilai, minimum belanja, batas pemakaian, masa berlaku; aktif/nonaktif; hapus hanya bila belum pernah dipakai; formulir memakai token sesi | P1 |

## 7. Aturan bisnis
1. Harga dan total ditampilkan dalam Rupiah tanpa desimal.
2. Ongkir tarif tetap Rp 20.000.
3. Kupon: kode unik; tipe `percent` atau `fixed`; berlaku bila subtotal ≥ `min_subtotal`; potongan dibatasi `max_discount`; dibatasi `usage_limit` dan `per_customer_limit`; opsi khusus pesanan pertama; hanya antara `starts_at` dan `expires_at`.
4. Harga produk disalin ke `orders_products` saat pesanan dibuat, sehingga perubahan harga kemudian tidak mengubah pesanan lama.
5. Setiap perubahan status pesanan menambah satu baris di `orders_status_history`.

## 8. Alur utama
Beranda → cari/pilih kategori → detail produk → keranjang → (opsional) kupon → login/daftar → pilih alamat → ongkir flat → pilih COD → konfirmasi → pesanan dibuat → halaman sukses → cek status (riwayat atau Cek Pesanan).

## 9. Kebutuhan non-fungsional
| Aspek | Kebutuhan |
|---|---|
| Keamanan | Kata sandi di-hash; formulir admin memakai token sesi; input pencarian di-escape; Cek Pesanan memverifikasi email |
| Kompatibilitas | PHP 7.0–7.4 (sesuai CE Phoenix), MySQL/MariaDB; tema memakai hook agar tidak mengubah inti Phoenix |
| Tampilan | Responsif untuk HP dan desktop; mode gelap |
| Kinerja | Saran pencarian dibatasi 6 hasil; respons tanpa cache (`no-store`) |
| Bahasa | Seluruh antarmuka pembeli berbahasa Indonesia |

### 9.1 Tampilan web desktop dan web mobile

Satu tema yang sama dipakai di semua perangkat, dan tata letaknya menyesuaikan lebar layar. Titik patah (breakpoint) pada `ext/dwellco/tema/dwellco.css`:

| Perangkat | Lebar layar |
|---|---|
| Desktop besar | > 1200 px |
| Desktop / laptop kecil | 993 – 1200 px |
| Tablet | 641 – 992 px |
| HP (mobile) | ≤ 640 px (navigasi bawah dan bar beli aktif di ≤ 768 px) |

| Area | Web desktop | Web mobile |
|---|---|---|
| **Navigasi utama** | Menu dan kotak cari di header | Navigasi bawah: Beranda, Kategori, Cari, Favorit, Keranjang (dengan jumlah barang) |
| **Beranda** | Hero dengan judul besar; kategori 5–6 kolom (4 kolom di ≤ 1200 px) | Judul hero lebih kecil; kategori lebih sedikit kolom; ruang bawah hero dipadatkan |
| **Daftar produk** | Grid banyak kolom; label "Urutkan" tampil | Grid lebih sempit; label "Urutkan" disembunyikan, hanya pilihan urutan; chip kategori digulir ke samping |
| **Kartu produk** | Tombol **Lihat cepat** muncul saat kursor di atas kartu; ikon favorit muncul saat hover | Tidak ada Lihat cepat; ikon favorit selalu terlihat (tanpa hover) |
| **Halaman produk** | Tombol tambah ke keranjang di halaman | Bar bawah berisi harga + tombol "Tambah ke keranjang", muncul setelah tombol asli tergulir keluar layar |
| **Produk serupa / terakhir dilihat** | Baris geser 4–5 kartu (3 kartu di ≤ 992 px) | Baris geser dengan kartu ±44% lebar layar; produk serupa maksimal 4 |
| **Saran pencarian** | Daftar saran di bawah kotak cari | Daftar saran dengan susunan foto di kiri, nama dan harga bertumpuk (≤ 768 px) |
| **Keranjang dan checkout** | Langkah checkout menampilkan semua label | Hanya label langkah aktif yang tampil |
| **Akun saya** | Menu samping di sisi kiri | Menu menjadi satu kolom di atas; kartu ringkasan 2 kolom (≤ 480 px) |
| **Cek Pesanan** | Kartu lebar dengan rincian beberapa kolom | Padding lebih kecil; rincian 2 kolom (≤ 640 px) |
| **Footer** | Beberapa kolom | 2 kolom; kolom terakhir selebar penuh |
| **Mode gelap** | Tersedia | Tersedia; bar bawah tidak boleh menutupi tombol mode gelap atau konten paling bawah |
| **Animasi** | Mengikuti `prefers-reduced-motion` | Sama |
| **Admin** | Dirancang untuk desktop (sidebar, dashboard grafik) | Tidak dioptimalkan untuk HP; admin dipakai lewat desktop `[isi bila perlu]` |

**Kriteria penerimaan tampilan**
1. Tidak ada gulir horizontal pada halaman di lebar 360 px (HP), 768 px (tablet), dan 1280 px (desktop).
2. Semua tombol utama (beli, checkout, cari) bisa dijangkau dan tidak tertutup bar bawah di HP.
3. Fitur khusus hover (Lihat cepat) tidak tampil di layar sentuh.
4. Teks tetap terbaca dan tidak terpotong di tiga lebar uji di atas, baik mode terang maupun gelap.

## 10. Data dan model
Skema lengkap di [erd.html](erd.html). Tabel kunci: `products`, `categories`, `customers`, `address_book`, `orders`, `orders_products`, `orders_total`, `orders_status_history`, `specials`, serta tabel kupon khusus `dw_coupons` dan `dw_coupon_redemptions`.

### 10.1 Pemetaan fitur ke tabel ERD
| Fitur (ID) | Tabel yang dipakai |
|---|---|
| Katalog dan detail produk (A-1, A-2) | `categories`, `categories_description`, `products`, `products_description`, `products_to_categories`, `manufacturers`, `languages` |
| Pencarian (A-3) | `products`, `products_description` (kolom `products_name`) |
| Harga promo (A-4) | `specials` |
| Akun dan alamat (B-1 – B-3) | `customers`, `customers_info`, `address_book`, `countries`, `zones` |
| Keranjang (C-1) | `customers_basket`, `customers_basket_attributes` |
| Checkout COD (C-2) | `orders`, `orders_products`, `orders_total`, `orders_status_history` |
| Kupon (C-3, E-4) | `dw_coupons`, `dw_coupon_redemptions`, `orders_total` (kelas `ot_dw_coupon`) |
| Riwayat dan Cek Pesanan (D-1, D-2) | `orders`, `orders_products`, `orders_status`, `orders_status_history` |
| Admin (E-1 – E-3) | `administrators`, `products`, `categories`, `orders`, `customers` |

### 10.2 Status pesanan
Status tersimpan di `orders_status` (tiap status punya versi Inggris `language_id = 1` dan Indonesia `language_id = 2`).

| ID | Tampil (Indonesia) | Arti |
|---|---|---|
| 1 | Menunggu | Pesanan masuk, belum diproses admin |
| 2 | Diproses | Admin sedang menyiapkan atau mengemas pesanan |
| 3 | Terkirim | Pesanan sudah dikirim ke pembeli |

Alur normal: Menunggu → Diproses → Terkirim. Setiap perpindahan status menambah satu baris di `orders_status_history`. Status tambahan (mis. Dibatalkan) dapat ditambah dari admin bila diperlukan `[isi]`.

## 11. Data uji
Database memuat pelanggan dan pesanan dummy (mis. Budi Santoso, Siti Rahayu, Andi Wijaya) untuk menguji alur login, riwayat pesanan, dan Cek Pesanan.

## 12. Asumsi, risiko, dan pertanyaan terbuka
| Jenis | Isi |
|---|---|
| Asumsi | Pembeli berada di Indonesia dan menerima COD |
| Risiko | CE Phoenix hanya teruji sampai PHP 7.4; PHP lebih baru dapat memunculkan peringatan atau error |
| Risiko | Ongkir flat tidak mencerminkan jarak dan berat sebenarnya |
| Terbuka | Apakah perlu pembayaran transfer bank atau e-wallet di tahap berikutnya? `[isi]` |
| Terbuka | Aturan ongkir gratis di atas nominal tertentu `[isi]` |

## 13. Tahapan pengerjaan

Setiap tahap dikerjakan lewat prompt dengan alur: prompt → periksa repo → kerjakan → laporkan → disetujui pemilik proyek (lihat [kontrak kerja sama](ext/dwellco/docs/PRD-ERD-toko.md)). Tahap berikutnya dimulai setelah tahap sebelumnya disetujui.

| Tahap | Nama | Isi pekerjaan | Hasil | Kriteria selesai | Status |
|---|---|---|---|---|---|
| 1 | Fondasi toko | Instalasi CE Phoenix; bahasa Indonesia; mata uang Rupiah; COD dan ongkir flat; kategori dan produk | Toko dasar berjalan | Pesanan COD bisa dibuat dari awal sampai akhir | Selesai |
| 2 | Fitur front end | Saran pencarian, Cek Pesanan tanpa login, kupon (modul total pesanan + admin), favorit, mode gelap, tema Dwell&Co | Fitur pembeli dan admin tambahan | Setiap fitur sesuai kriteria penerimaan di bagian 6 | Selesai |
| 3 | Dokumentasi dan data uji | Data pelanggan dan pesanan dummy; PRD; ERD; kontrak kerja sama | `PRD.md`, `erd.html`, `PRD-ERD-toko.md` | Dokumen sesuai skema database dan fitur yang berjalan; bagian `[isi]` terisi | Berjalan |
| 4 | Verifikasi (UAT) | Impor database dan jalankan toko di komputer sendiri; uji semua skenario user story A–E; catat bug dan perbaiki | Tabel hasil uji (skenario, langkah, hasil diharapkan, hasil sebenarnya) | Semua skenario P0 lulus; bug yang ditemukan tercatat beserta solusinya | Berjalan |
| 5 | Pelaporan dan diskusi | Perbarui laporan instalasi agar sesuai PRD/ERD; susun jawaban forum (platform, pengaturan, masalah dan solusi); tanggapan untuk teman | Laporan dan jawaban forum | Masalah yang ditulis adalah yang benar-benar dialami; dikumpulkan sebelum batas waktu | Belum |
| 6 | Penyimpanan hasil | Commit dan push ke GitHub `MuhammadRayzaJamal/OsCommerce` | Repositori terbarui | Disetujui pemilik proyek sebelum push | Belum |
| 7 | Pengembangan lanjutan (opsional) | Pembayaran transfer/e-wallet, ongkir per berat atau kota, ongkir gratis di atas nominal, notifikasi email, halaman kebijakan | Fitur baru di PRD versi berikutnya | Diputuskan pemilik proyek (lihat bagian 12) | Opsional |

Tanggal target tiap tahap: `[isi]`.

### 13.1 Persiapan per tahap

Centang saat selesai.

**Tahap 3 — Dokumentasi dan data uji**
- [ ] Isi semua `[isi]` di PRD dan kontrak: tanggal kontrak, tanggal target tiap tahap.
- [ ] Putuskan: perlu status "Dibatalkan"? pembayaran tambahan? ongkir gratis di atas nominal?
- [ ] Tanyakan ke dosen: format laporan, batas waktu, dan apakah PRD/ERD harus PDF atau Word.

**Tahap 4 — Verifikasi (UAT)**
- [x] Pasang XAMPP/MAMP (Apache, PHP, MySQL). (XAMPP sudah terpasang dan berjalan)
- [x] Impor `database/oscommerce_db.sql`. (database `oscommerce_db` sudah ada: 43 produk, 7 kategori)
- [x] Sesuaikan koneksi database di `includes/configure.php` dan `admin/includes/configure.php`.
- [x] Cek versi PHP (CE Phoenix teruji sampai 7.4); catat error bila ada. (PHP 8.0.28: toko berjalan, tetapi log penuh peringatan Deprecated)
- [ ] Jalankan 20 skenario di Lampiran A dan isi kolom hasil.
- [ ] Ambil tangkapan layar: beranda, produk, checkout, Cek Pesanan, admin (kupon, pesanan).
- [ ] Catat setiap masalah yang ditemui dan cara memperbaikinya.

**Tahap 5 — Pelaporan dan diskusi**
- [ ] Tulis masalah asli yang dialami dan solusinya (ganti contoh di draf forum).
- [ ] Baca 1–2 jawaban teman, lalu tulis tanggapan.
- [ ] Perbarui laporan agar sesuai PRD dan ERD terbaru, tambahkan tangkapan layar.
- [ ] Ekspor dokumen ke PDF bila diminta (termasuk ERD dari `erd.html`).

**Tahap 6 — Penyimpanan hasil**
- [ ] Periksa file sensitif (kata sandi database di `configure.php`) agar tidak ikut terunggah.
- [ ] Tinjau daftar file yang akan di-commit.
- [ ] Beri persetujuan, lalu commit dan push ke GitHub.

**Tahap 7 — Pengembangan lanjutan (opsional)**
- [ ] Pilih fitur dari bagian 12 yang ingin dikerjakan, lalu perbarui PRD ke versi berikutnya.

---

## Lampiran A. Rencana pengujian (UAT)

Kolom "Hasil sebenarnya" dan "Lulus?" diisi saat pengujian di tahap 4. Keterangan: **Lulus** = dites lewat HTTP/skrip dan sesuai; **(API)** = hanya endpoint JSON, tampilan di browser belum dicek; **(aturan)** = aturan kupon dites langsung, bukan lewat halaman checkout. Tanggal uji: 22 Nov 2026, XAMPP, PHP 8.0.28. Baris kosong = belum diuji. Akun uji: pelanggan dummy `budi.santoso@example.com`. Kupon uji: `SELAMATDATANG10` (10%, minimum belanja Rp 100.000, potongan maksimal Rp 50.000, 1 kali per pelanggan, hanya pesanan pertama).

| No | User story | Skenario | Langkah | Hasil yang diharapkan | Hasil sebenarnya | Lulus? |
|---|---|---|---|---|---|---|
| 1 | A-1 | Menelusuri kategori | Buka beranda → pilih kategori "Peralatan Masak" | Hanya produk aktif kategori itu tampil, nama berbahasa Indonesia | | |
| 2 | A-2 | Detail produk | Klik satu produk | Nama, gambar, deskripsi, harga "Rp ..." tanpa desimal, tombol beli tampil | | |
| 3 | A-3 | Saran pencarian | Ketik "gel" di kotak cari | Muncul saran (maks. 6) dengan foto dan harga; 1 huruf tidak memunculkan saran | Dites lewat `dw_cari.php`: "gel" → Gelas Kaca Bening Rp 149.000; "a" → 0 saran | Lulus (API) |
| 4 | A-3 | Input berbahaya | Ketik `%` atau `'` di kotak cari | Tidak error, tidak menampilkan semua produk | `%` dan `'` → 0 hasil, tanpa error | Lulus (API) |
| 5 | A-4 | Harga promo | Buka produk yang punya `specials` aktif | Harga coret dan harga promo tampil | | |
| 6 | B-1 | Daftar akun | Isi form daftar dengan email baru | Akun terbuat, otomatis login; email yang sama ditolak | | |
| 7 | B-2 | Login | Login sebagai Budi dengan kata sandi benar dan salah | Benar: masuk; salah: pesan error | | |
| 8 | B-3 | Buku alamat | Tambah, ubah, hapus alamat | Perubahan tersimpan; alamat utama bisa diganti | | |
| 9 | C-1 | Keranjang | Tambah 2 produk, ubah jumlah, hapus satu | Subtotal ikut berubah | | |
| 10 | C-3 | Kupon valid | Subtotal ≥ Rp 100.000, pasang `SELAMATDATANG10` | Potongan 10% (maks. Rp 50.000) tampil di rincian total | Subtotal Rp 300.000 → hemat Rp 30.000; Rp 1.000.000 → hemat Rp 50.000 (batas maks) | Lulus (aturan) |
| 11 | C-3 | Kupon tidak valid | Subtotal < Rp 100.000 atau kode salah | Pesan penolakan yang jelas; total tidak berubah | Subtotal Rp 50.000 → ditolak "minimal Rp 100.000"; kode salah → ditolak | Lulus (aturan) |
| 12 | C-2 | Checkout COD | Checkout dengan alamat dan metode COD | Ongkir Rp 20.000; pesanan tercatat status "Menunggu"; halaman sukses tampil | | |
| 13 | C-3 | Pemakaian kupon tercatat | Setelah no. 12 dengan kupon | Baris baru di `dw_coupon_redemptions`; kupon yang sama ditolak untuk pesanan berikutnya | | |
| 14 | D-1 | Riwayat pesanan | Login → Riwayat Pesanan | Pesanan baru tampil dengan status dan total | | |
| 15 | D-2 | Cek Pesanan cocok | Tanpa login, isi nomor pesanan + email yang benar | Status pesanan tampil | Pesanan 1 + email benar → status tampil; email huruf besar tetap dikenali | Lulus |
| 16 | D-2 | Cek Pesanan tidak cocok | Nomor pesanan benar, email salah | Data pesanan tidak tampil | Email salah / milik orang lain → "Pesanan tidak ditemukan", data tidak bocor | Lulus |
| 17 | E-1 | Admin produk | Login admin → ubah harga dan stok produk | Perubahan tampil di toko | | |
| 18 | E-2 | Admin pesanan | Ubah status pesanan ke "Diproses" lalu "Terkirim" | Status berubah; dua baris baru di riwayat status | | |
| 19 | E-4 | Admin kupon | Buat kupon, nonaktifkan, coba hapus kupon yang sudah dipakai | Kupon nonaktif tidak bisa dipakai; kupon yang sudah dipakai tidak bisa dihapus | | |
| 20 | Non-fungsional | Tampilan HP | Buka toko di lebar 360 px | Tidak ada gulir horizontal; navigasi bawah dan bar beli tampil; mode gelap berfungsi | | |
| 21 | Non-fungsional | Tampilan tablet | Buka toko di lebar 768 px | Tata letak rapi, menu samping akun menjadi satu kolom | | |
| 22 | Non-fungsional | Tampilan desktop | Buka toko di lebar 1280 px | Lihat cepat muncul saat kursor di atas kartu; navigasi bawah tidak tampil | | |
