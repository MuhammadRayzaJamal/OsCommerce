# Video 1 — Frontend (sisi pembeli)

Durasi target 12–14 menit. Buka http://localhost/oscommerce/ di desktop 1440 px. Sudah dicek: beranda, Promo, pencarian cepat, Cek Pesanan, login, keranjang, dan halaman produk membalas HTTP 200.
Akun pelanggan: `budi.santoso@example.com` / `password123`. Kupon: `SELAMATDATANG10`.

Format tiap fitur: **Klik** (urutan aksi), **Penjelasan** (apa, cara kerja, aturan), **Kegunaan** (manfaat untuk pembeli dan toko).

## 1. Beranda (0:00)
- **Klik:** buka beranda, gulir pelan dari atas ke footer. Berhenti sebentar di tiap blok.
- **Penjelasan:** Halaman ini memakai tema Dwell&Co di atas osCommerce CE Phoenix 1.0.7.18. Dari atas: bar pengumuman (memuat info gratis ongkir), menu dan kotak cari, teks berjalan berisi foto produk, deretan kategori, produk pilihan, lalu footer berisi layanan dan tautan Cek Pesanan. Harga memakai Rupiah dan bahasa Indonesia.
- **Kegunaan:** pembeli langsung tahu promo yang berjalan dan bisa masuk ke kategori tanpa mencari. Toko bisa menaruh informasi penting (ongkir, promo) di tempat yang pasti terbaca.

## 2. Kategori dan daftar produk (1:30)
- **Klik:** pilih satu kategori. Ubah pilihan urut. Pindah ke halaman berikutnya.
- **Penjelasan:** Ada 7 kategori dan 42 produk. Setiap kartu produk menampilkan foto rasio 4:5, label kategori, nama, harga, dan harga coret bila sedang diskon. Bar di atas daftar menampilkan jumlah produk dan pilihan urut. Di bawah ada nomor halaman beserta teks "Halaman 1 dari N".
- **Kegunaan:** menjelajah dan membandingkan harga dengan cepat. Kartu yang seragam di semua daftar (beranda, kategori, merek, hasil cari, promo) membuat tampilan konsisten.

## 3. Promo dan hitung mundur — F-03 (3:00)
- **Klik:** menu Promo. Buka satu produk diskon yang punya tanggal berakhir.
- **Penjelasan:** Ada 6 produk diskon. Jika sebuah diskon punya tanggal berakhir, halaman produk dan bagian atas halaman Promo menampilkan "Promo berakhir dalam X hari Y jam". Kurang dari 24 jam, tampilannya berganti menjadi jam:menit:detik. Diskon tanpa tanggal berakhir tidak punya hitung mundur. Saat waktu habis, halaman dimuat ulang dan diskon yang sudah kedaluwarsa otomatis hilang.
- **Kegunaan:** menciptakan rasa mendesak sehingga pembeli memutuskan sebelum promo habis. Bagi toko, promo terjadwal tanpa perlu dimatikan manual.

## 4. Pencarian cepat — F-05 (4:15)
- **Klik:** ketik "tal" pelan-pelan di kotak cari. Tekan panah bawah dua kali, Enter. Kembali, ketik lagi, lalu tekan Esc. Klik "Lihat semua hasil".
- **Penjelasan:** Setelah dua huruf dan jeda 250 ms, kotak cari memanggil `dw_cari.php?q=...` yang mengembalikan JSON berisi maksimal 6 produk aktif (saya cek: "tal" menghasilkan 2 produk, termasuk Talenan Kayu Jati). Pencocokan pada nama produk, tidak membedakan huruf besar atau kecil. Tiap saran punya foto, nama, dan harga.
- **Kegunaan:** pembeli menemukan barang tanpa menunggu halaman hasil. Produk nonaktif tidak pernah muncul, jadi tidak ada saran yang tidak bisa dibeli.

## 5. Halaman produk (5:30)
- **Klik:** buka Talenan Kayu Jati. Pilih ukuran, perhatikan perubahan harga. Zoom foto. Gulir ke bawah.
- **Penjelasan:** Halaman memuat foto dengan zoom, pilihan ukuran (ukuran lebih besar bisa menambah harga, misalnya +Rp 40.000), tombol tambah ke keranjang, dan deskripsi. Di bawah deskripsi ada dua bagian:
  - **Produk serupa (F-01):** hingga 4 produk aktif dari kategori yang sama, diurutkan dari yang paling laris lalu yang terbaru. Bila kategori kurang dari 4 produk, sisanya diisi produk terlaris dari kategori lain.
  - **Terakhir dilihat (F-02):** hingga 8 produk yang terakhir dibuka, disimpan di browser (`localStorage`, kunci `dw-recent`), jadi tanpa login.
  - **Stok tipis (F-07):** stok 1–5 tampil "Sisa N". Stok 0 tampil "Stok habis" dan tombol beli nonaktif. Batas 5 berasal dari pengaturan admin Stock.
- **Kegunaan:** mendorong pembeli melihat lebih banyak produk per kunjungan, dan memberi sinyal jujur soal stok.

## 6. Lihat cepat dan WhatsApp — F-11, F-08 (7:30)
- **Klik:** di daftar produk arahkan kursor ke kartu, klik "Lihat cepat", pilih ukuran, tambah ke keranjang, lalu tutup dengan Esc. Di halaman produk tunjuk tombol WhatsApp. Jangan dikirim.
- **Penjelasan:** Lihat cepat hanya muncul di desktop. Jendela memuat foto, nama, harga, dan pilihan dari halaman produk, lalu menambahkan ke keranjang lewat formulir yang sama. Pilihan wajib seperti ukuran tetap divalidasi. Setelah itu muncul "Masuk ke keranjang" dengan tombol Lihat keranjang atau Lanjut belanja. Tombol WhatsApp membuka `wa.me` ke nomor toko dengan pesan terisi: nama produk, pilihan, harga (termasuk biaya pilihan), dan tautan produk.
- **Kegunaan:** Lihat cepat memangkas satu kali pindah halaman. WhatsApp melayani pembeli yang ragu dan ingin bertanya sebelum membeli. Nomor diganti dari admin.

## 7. Keranjang dan gratis ongkir — F-09 (9:00)
- **Klik:** tambah produk hingga di bawah Rp 250.000, buka keranjang. Tambah lagi sampai melewati batas.
- **Penjelasan:** Keranjang menampilkan bar progres "Tambah Rp X lagi untuk gratis ongkir". Di bawah Rp 250.000 ongkir tarif tetap Rp 20.000. Begitu batas terlewati, pesannya berubah menjadi "Anda dapat gratis ongkir". Aturan ini memakai fitur bawaan Phoenix dan hanya berlaku untuk pengiriman dalam Indonesia.
- **Kegunaan:** mendorong pembeli menambah barang agar nilai pesanan naik.

## 8. Checkout dan kupon — F-10 (10:15)
- **Klik:** login sebagai Budi. Lanjut checkout: pengiriman, pembayaran COD, konfirmasi. Di konfirmasi isi `SELAMATDATANG10`. Tunjukkan baris potongan di total. Selesaikan pesanan dan catat nomornya.
- **Penjelasan:** Indikator langkah "Pengiriman → Pembayaran → Konfirmasi" ada di atas tiap halaman. Pembayaran satu-satunya: bayar di tempat (COD). Kupon SELAMATDATANG10: potongan 10%, maksimal Rp 50.000, minimal belanja Rp 100.000, khusus pesanan pertama, satu kali per pembeli. Potongan dihitung sebelum ongkir, sehingga syarat gratis ongkir memakai total setelah potongan. Kupon diperiksa ulang tiap total dihitung. Salah memasukkan kode lebih dari 10 kali dalam 15 menit akan diblokir sementara.
- **Kegunaan:** menarik pelanggan baru, dengan batas yang melindungi toko dari penyalahgunaan. Catatan: Budi punya pesanan dummy, jadi kupon "pesanan pertama" mungkin ditolak untuknya. Pakai akun baru bila ingin menunjukkan kupon berhasil.

## 9. Cek pesanan tanpa login — F-04 (12:00)
- **Klik:** footer, Layanan, Cek Pesanan. Isi nomor `2` dan `siti.rahayu@example.com`. Tunjukkan hasil. Lalu coba email salah.
- **Penjelasan:** Halaman `cek_pesanan.php` menampilkan tanggal pesan, status, metode pembayaran, garis waktu status, dan daftar barang beserta total. Garis waktu hanya memuat status publik dan komentar yang dikirim ke pelanggan. Hanya kota tujuan yang tampil, alamat lengkap dan telepon disembunyikan. Jika nomor atau email salah, pesannya tetap umum: "Pesanan tidak ditemukan". Lima kali gagal per IP dalam 15 menit akan diblokir. Pelanggan yang sudah login bisa membuka pesanannya sendiri tanpa email.
- **Kegunaan:** mengurangi pertanyaan "pesanan saya sampai mana?" lewat chat, tanpa membuka data pribadi.

## 10. Akun pelanggan (13:00)
- **Klik:** Akun Saya, Riwayat Pesanan, Buku Alamat, Ubah Kata Sandi.
- **Penjelasan:** Pelanggan login dengan email sebagai username. Menu akun ada di samping (desktop) atau berupa tab (HP). Di sini pelanggan melihat riwayat, mengelola alamat, dan mengganti kata sandi.
- **Kegunaan:** belanja ulang lebih cepat karena alamat tersimpan.

## 11. HP dan mode gelap — F-06 (13:45)
- **Klik:** DevTools, mode responsif 375 px. Buka halaman produk lalu gulir. Klik tombol tema gelap.
- **Penjelasan:** Di halaman produk, bar bawah berisi harga dan tombol tambah ke keranjang; muncul setelah tombol aslinya tergulir keluar layar. Di halaman lain ada navigasi bawah: Beranda, Kategori, Cari, Favorit, Keranjang (dengan jumlah barang). Tombol tema gelap mengubah seluruh warna halaman.
- **Kegunaan:** belanja sama nyamannya di HP, tempat sebagian besar pembeli berbelanja.
