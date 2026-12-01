# Naskah Video YouTube: Toko Dwell&Co (osCommerce)

Durasi target 12–15 menit. Rekam layar di Mac dengan `Cmd+Shift+5` (pilih "Rekam seluruh layar", aktifkan mikrofon). Jendela browser 1440 px untuk desktop; untuk bagian HP buka DevTools mode responsif 375 px.

## Judul
Demo Toko Online osCommerce Dwell&Co: Dari Tampilan Pembeli sampai Panel Admin

## Deskripsi
Demo lengkap toko online berbasis osCommerce (CE Phoenix 1.0.7.18) dengan tema Dwell&Co: pencarian cepat, promo dengan hitung mundur, kupon, checkout COD, cek pesanan tanpa login, dan panel admin.
Kode dan database: https://github.com/MuhammadRayzaJamal/OsCommerce

## Persiapan sebelum rekam
- Nyalakan Apache dan MySQL di XAMPP.
- Buka http://localhost/oscommerce/ dan http://localhost/oscommerce/admin/ di dua tab.
- Akun pelanggan: `budi.santoso@example.com` / `password123`.
- Kupon: `SELAMATDATANG10`. Pesanan contoh: nomor 1 (email Budi), 2 (email Siti), 3 (email Andi).
- Jangan tampilkan password admin di layar. Ketik di luar rekaman atau pakai password manager.

## Bab dan naskah

### 00:00 Pembuka (30 detik)
Buka beranda. Ucapkan: "Ini toko online Dwell&Co, perlengkapan dapur dan rumah. Dibangun di atas osCommerce dengan tema sendiri. Di video ini kita lihat dari sisi pembeli dulu, lalu panel admin."

### 00:30 Beranda dan katalog (2 menit)
- Gulir beranda: bar pengumuman, teks berjalan, kategori (ada 7), produk unggulan (total 42 produk).
- Buka satu kategori, tunjukkan kartu produk, pilihan urut, dan nomor halaman.
- Buka halaman Promo: tunjukkan harga coret dan hitung mundur promo (F-03).

### 02:30 Pencarian cepat (1 menit)
- Ketik "tal" di kotak cari. Tunjukkan saran produk muncul (maksimal 6) dengan foto dan harga (F-05).
- Navigasi pakai panah bawah, Enter untuk membuka, Esc untuk menutup.

### 03:30 Halaman produk (2 menit)
- Buka "Talenan Kayu Jati". Tunjukkan zoom foto, pilihan ukuran, dan penanda stok tipis ("Sisa N") bila ada.
- Gulir ke bawah: "Anda mungkin juga suka" (F-01) dan "Terakhir dilihat" (F-02).
- Tunjukkan tombol Pesan via WhatsApp (F-08), jangan dikirim.
- Dari kartu produk di katalog, arahkan kursor lalu klik "Lihat cepat" (F-11).

### 05:30 Keranjang, kupon, checkout (2,5 menit)
- Tambah produk ke keranjang. Tunjukkan bar progres gratis ongkir; batasnya Rp 250.000 (F-09).
- Login sebagai Budi. Lanjut ke checkout: pengiriman, pembayaran COD, konfirmasi. Tunjukkan indikator langkah.
- Di konfirmasi, masukkan `SELAMATDATANG10`. Jelaskan aturannya: 10% maksimal Rp 50.000, minimal belanja Rp 100.000, pesanan pertama, sekali pakai (F-10).
- Selesaikan pesanan, catat nomor pesanannya.

### 08:00 Cek pesanan dan akun (1,5 menit)
- Buka Cek Pesanan dari footer. Isi nomor pesanan 2 dan `siti.rahayu@example.com`. Tunjukkan garis waktu status (F-04).
- Jelaskan batas 5 percobaan gagal per 15 menit dan bahwa alamat lengkap tidak ditampilkan.
- Buka Akun Saya: riwayat pesanan, buku alamat, ubah kata sandi.

### 09:30 Tampilan HP dan mode gelap (1 menit)
- Mode responsif 375 px: bar bawah di halaman produk, navigasi bawah, tombol tema gelap (F-06).

### 10:30 Panel admin (3 menit)
- Buka /admin/, login dengan username `admin`.
- Katalog: kategori, produk, dan Kupon (buat/ubah kupon, tanggal berlaku, kuota).
- Pelanggan: tunjukkan 5 pelanggan dummy.
- Pesanan: buka pesanan 1, ubah status ke "Diproses", lalu kembali ke Cek Pesanan di sisi pembeli untuk membuktikan status berubah.
- Konfigurasi: My Store (nomor WhatsApp), Stock (batas stok tipis), Modul → Order Total → Shipping (batas gratis ongkir).

### 13:30 Penutup (30 detik)
"Semua kode dan dump database ada di GitHub, link-nya di deskripsi. Terima kasih sudah menonton."

## Chapter untuk deskripsi YouTube
```
00:00 Pembuka
00:30 Beranda dan katalog
02:30 Pencarian cepat
03:30 Halaman produk
05:30 Keranjang, kupon, checkout
08:00 Cek pesanan dan akun
09:30 Tampilan HP dan mode gelap
10:30 Panel admin
13:30 Penutup
```

## Setelah rekam
Unggah di YouTube Studio, pilih "Tidak publik" dulu untuk dicek, lalu ubah ke publik. Cek bahwa layar tidak memperlihatkan password.
