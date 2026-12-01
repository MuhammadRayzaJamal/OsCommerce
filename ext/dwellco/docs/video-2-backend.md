# Video 2 — Backend (panel admin)

Durasi target 9–10 menit. Buka http://localhost/oscommerce/admin/ (akan diarahkan ke halaman login). Username `admin`. Ketik password di luar rekaman atau pakai password manager.
Menu mengikuti file di admin/includes/boxes: Katalog, Pelanggan, Pesanan, Konfigurasi, Modul, Lokalisasi, Laporan. Nama persis di layar bisa sedikit berbeda, sesuaikan saat merekam. Isi tiap menu belum saya buka di browser.

Format tiap fitur: **Klik**, **Penjelasan**, **Kegunaan**.

## 1. Login dan dasbor (0:00)
- **Klik:** login, tunjukkan dasbor dan menu samping.
- **Penjelasan:** Panel admin ada di folder `admin/`, terpisah dari toko. Akunnya disimpan di tabel `administrators` (kolom `user_name`), dengan password ter-hash. Percobaan login yang gagal dicatat di `action_recorder`; terlalu banyak gagal memblokir login selama beberapa menit.
- **Kegunaan:** pengelola toko mengatur semuanya dari satu tempat, dengan perlindungan dari tebak-tebak password.

## 2. Katalog: kategori dan produk (1:00)
- **Klik:** Katalog, Kategori/Produk. Buka satu produk. Tunjukkan nama, harga, stok, status aktif, foto, kategori, dan merek.
- **Penjelasan:** Kategori bisa bertingkat. Produk punya nama dan deskripsi per bahasa, harga, kelas pajak, stok, tanggal tersedia, berat, dan status aktif. Produk nonaktif tidak tampil di toko dan tidak muncul di saran pencarian. Stok di bawah batas akan tampil "Sisa N" di toko.
- **Kegunaan:** mengelola 42 produk dan 7 kategori tanpa menyentuh kode.

## 3. Specials / Promo (2:45)
- **Klik:** Katalog, Specials. Tunjukkan harga diskon, tanggal berakhir, dan status.
- **Penjelasan:** Specials memberi harga khusus pada produk. Ada 6 diskon aktif. Kolom tanggal berakhir inilah yang dipakai hitung mundur di toko. Diskon yang kedaluwarsa dinonaktifkan otomatis.
- **Kegunaan:** menjadwalkan promo di muka, tanpa harus mematikannya sendiri.

## 4. Kupon (3:45)
- **Klik:** Katalog, Kupon. Buka SELAMATDATANG10. Tunjukkan tipe, nominal, maksimal potongan, minimal belanja, kuota, batas per pelanggan, khusus pesanan pertama, tanggal mulai dan berakhir, status.
- **Penjelasan:** Kupon disimpan di tabel `dw_coupons`, pemakaiannya di `dw_coupon_redemptions`. Admin bisa membuat kupon baru, mengubah, mengatur masa berlaku dan kuota, dan menonaktifkan. Kupon yang sudah pernah dipakai tidak bisa dihapus agar riwayat tetap utuh. Masa berlaku kupon pertama belum diisi, jadi tentukan sendiri.
- **Kegunaan:** menjalankan promosi baru kapan saja tanpa programmer.

## 5. Pelanggan (5:00)
- **Klik:** Pelanggan, daftar pelanggan. Buka satu pelanggan.
- **Penjelasan:** Daftar berisi 5 pelanggan dummy. Admin bisa melihat nama, email, telepon, alamat, dan riwayat. Email berfungsi sebagai username login.
- **Kegunaan:** layanan pelanggan, misalnya membantu memperbaiki data.

## 6. Pesanan dan status (5:45)
- **Klik:** Pesanan, buka pesanan 1. Ubah status ke Diproses, centang beri tahu pelanggan, tulis komentar, simpan. Pindah ke tab toko, Cek Pesanan nomor 1 dengan `budi.santoso@example.com`. Kembali ke admin, tunjukkan tombol faktur dan packing slip.
- **Penjelasan:** Ada 3 pesanan dummy dengan status Menunggu, Diproses, Terkirim. Setiap perubahan status ditulis ke `orders_status_history`, dan itulah yang dibaca garis waktu di Cek Pesanan. Komentar yang dikirim ke pelanggan ikut tampil di sana.
- **Kegunaan:** satu sumber data untuk admin dan pembeli.

## 7. Pengaturan yang menggerakkan fitur toko (7:30)
- **Klik:** Konfigurasi, My Store (nomor WhatsApp). Konfigurasi, Stock (batas stok tipis). Modul, Order Total, Shipping (batas gratis ongkir).
- **Penjelasan:** Tiga pengaturan penting: nomor WhatsApp (tombol WhatsApp di toko), batas stok tipis (default 5), dan batas gratis ongkir (default Rp 250.000). Mengubahnya langsung memengaruhi toko. Halaman Pengiriman & Pengembalian ditulis manual, jadi perlu disesuaikan bila batas ongkir diubah.
- **Kegunaan:** mengubah aturan toko tanpa mengedit kode.

## 8. Laporan, lokalisasi, administrator (8:45)
- **Klik:** Laporan (produk dilihat, produk terbeli, pelanggan). Lokalisasi (mata uang, bahasa, status pesanan). Konfigurasi, Administrators.
- **Penjelasan:** Laporan menunjukkan produk terlaris dan pelanggan teratas. Mata uang utama IDR, bahasa Inggris dan Indonesia. Di Administrators, admin menambah atau mengganti akun admin dan passwordnya.
- **Kegunaan:** memantau penjualan, dan menjaga akses admin tetap aman.
