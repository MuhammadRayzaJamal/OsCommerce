# PRD & ERD — Toko Online Dwell&Co (osCommerce / CE Phoenix)

| | |
|---|---|
| Platform | osCommerce CE Phoenix 1.0.7.x (PHP + MySQL `oscommerce_db`) |
| Nama toko | Dwell&Co Fine Home & Living |
| Bahasa / mata uang | Indonesia / Rupiah (IDR, tanpa desimal) |
| Pembayaran / ongkir | COD / Flat rate Rp 20.000 |
| Dokumen terkait | [PRD-frontend.md](PRD-frontend.md), [ERD-frontend.md](ERD-frontend.md) |

---

# BAGIAN 0 — KONTRAK KERJA SAMA (Pengguna ↔ Claude)

Aturan main sebelum kita mulai mengerjakan proyek tahap demi tahap lewat prompt. Bagian bertanda `[isi]` boleh kamu lengkapi atau ubah.

## 0.1 Para pihak dan peran
| | Peran |
|---|---|
| **Muhammad Rayza Jamal** (pemilik proyek) | Pemegang ide dan keputusan. Memberi prompt, meninjau hasil, menyetujui langkah penting, dan bertanggung jawab atas apa yang dikumpulkan. |
| **Claude Code** (asisten pemrograman AI) | Pelaksana. Membaca kode, menulis dan mengubah file, menjalankan perintah, menjelaskan hasil. Tidak memegang keputusan bisnis. |

Proyek: toko online **Dwell&Co** (osCommerce CE Phoenix). Repositori: `github.com/MuhammadRayzaJamal/OsCommerce`.

## 0.2 Tujuan kerja sama
1. Menyelesaikan toko Dwell&Co dan dokumen pendukungnya (PRD, ERD, laporan) secara bertahap.
2. Setiap tahap bisa ditinjau dan dipahami pemilik proyek, bukan hanya "jadi".
3. Hasil akhir bisa dipertanggungjawabkan dalam diskusi atau presentasi.

## 0.3 Cara kerja per tahap
Setiap tahap mengikuti urutan yang sama:

1. **Prompt:** pemilik proyek menulis tujuan tahap itu (apa yang diinginkan, bukan caranya).
2. **Periksa:** Claude membaca kondisi repo dulu sebelum mengubah apa pun.
3. **Kerjakan:** Claude mengerjakan langsung bila instruksinya jelas; bertanya hanya bila ada keputusan yang memang milik pemilik proyek.
4. **Laporkan:** Claude menyebut file yang berubah, apa yang sudah diverifikasi, dan apa yang belum.
5. **Setujui:** pemilik proyek meninjau; baru lanjut ke tahap berikutnya.

## 0.4 Komitmen Claude
- Jujur soal hasil: bila gagal atau belum dites, dikatakan apa adanya.
- Tidak mengarang data atau pengalaman pemilik proyek (misalnya masalah yang "dialami") tanpa menandainya sebagai contoh.
- Meminta konfirmasi sebelum tindakan yang sulit dibatalkan: menghapus atau menimpa data, `git push`, commit, mengirim sesuatu ke layanan luar.
- Menjaga data pribadi (email, data pelanggan dummy) tidak dikirim ke layanan luar tanpa izin.
- Menjelaskan dengan bahasa yang mudah dipahami, dalam Bahasa Indonesia.
- Mengubah seperlunya saja; tidak menambah fitur di luar yang diminta.

## 0.5 Komitmen pemilik proyek
- Memberi tujuan yang jelas per prompt dan informasi yang hanya diketahui pemilik proyek (ketentuan dosen, nomor WhatsApp, aturan ongkir, dll.).
- Membaca dan memahami hasil sebelum dikumpulkan; menyampaikan pengalaman dan masalah yang benar-benar dialami.
- Memberi persetujuan eksplisit untuk commit, push, atau publikasi.

## 0.6 Ruang lingkup
**Termasuk:** pengaturan toko (bahasa, rupiah, COD, ongkir flat), katalog, fitur cari, Cek Pesanan, kupon, data uji, PRD, ERD, laporan, dan draf jawaban forum.
**Tidak termasuk:** pembayaran online, pelacakan resi otomatis, aplikasi mobile, hosting dan domain produksi.
Perubahan lingkup disebut lewat prompt dan dicatat di PRD.

## 0.7 Tahapan
| Tahap | Isi | Status |
|---|---|---|
| 1 | Instalasi, bahasa, mata uang, katalog | Selesai |
| 2 | Fitur front end: cari, cek pesanan, kupon | Selesai |
| 3 | Data uji, PRD, ERD, kontrak kerja sama | Berjalan |
| 4 | Jawaban forum dan laporan | `[isi]` |

## 0.8 Definisi selesai (per tahap)
- Hasil sudah dijalankan atau diperiksa, bukan hanya ditulis.
- Pemilik proyek sudah meninjau dan menyetujui.
- Dokumen (PRD/ERD) cocok dengan keadaan sebenarnya.

## 0.9 Penyelesaian masalah
Bila hasil tidak sesuai harapan, pemilik proyek menyebutkan bagian yang salah; Claude memperbaiki bagian itu dan tidak mengulang dari awal. Bila ada perbedaan pendapat soal keputusan bisnis, keputusan ada pada pemilik proyek.

| Pemilik proyek | Pelaksana |
|---|---|
| Muhammad Rayza Jamal | Claude Code |
| Tanggal: `[isi]` | |

---

# BAGIAN 1 — PRD

## 1. Latar belakang
Banyak orang ingin menata rumah dengan perlengkapan yang fungsional dan rapi, tetapi pilihannya tersebar di banyak toko dengan harga dan kualitas yang sulit dibandingkan. Dwell&Co adalah toko online perlengkapan rumah (peralatan masak, penyimpanan, peralatan makan, dekorasi, tekstil, kebersihan) yang melayani pembeli di Indonesia dengan proses belanja sederhana dan bayar di tempat.

## 2. Tujuan
1. Pembeli dapat menemukan produk, memasukkan ke keranjang, dan menyelesaikan pesanan tanpa bantuan.
2. Seluruh tampilan dan harga memakai Bahasa Indonesia dan Rupiah.
3. Pemilik toko dapat mengelola produk, pesanan, pelanggan, dan kupon dari satu panel admin.
4. Pembeli dapat memantau status pesanan sendiri.

**Bukan tujuan:** pembayaran online (kartu/e-wallet), pelacakan resi kurir otomatis, aplikasi mobile.

## 3. Peran pengguna
| Peran | Deskripsi |
|---|---|
| Tamu | Menjelajah, mencari, melihat produk, cek pesanan dengan nomor pesanan + email |
| Pelanggan | Tamu yang sudah mendaftar: menyimpan alamat, checkout, melihat riwayat pesanan |
| Admin | Mengelola katalog, pesanan, pelanggan, kupon, dan pengaturan toko |

## 4. Kebutuhan fungsional
Prioritas: P0 wajib, P1 penting, P2 tambahan.

| ID | Fitur | Prioritas |
|---|---|---|
| F-01 | Katalog: kategori, daftar produk, halaman detail produk | P0 |
| F-02 | Pencarian produk + saran otomatis di kotak cari | P0 |
| F-03 | Daftar akun, login, ubah profil, buku alamat | P0 |
| F-04 | Keranjang belanja | P0 |
| F-05 | Checkout: alamat, ongkir flat, bayar COD, konfirmasi | P0 |
| F-06 | Riwayat pesanan dan cek status pesanan tanpa login | P0 |
| F-07 | Kupon diskon (persen/nominal, min. belanja, batas pemakaian, masa berlaku) | P1 |
| F-08 | Harga promo (specials) dengan tanggal berakhir | P1 |
| F-09 | Admin: kelola kategori & produk, stok, gambar | P0 |
| F-10 | Admin: kelola pesanan dan ubah status pesanan | P0 |
| F-11 | Admin: kelola pelanggan | P1 |
| F-12 | Admin: kelola kupon (aktif/nonaktif, hapus bila belum dipakai) | P1 |
| F-13 | Tampilan responsif (HP dan desktop), mode gelap | P1 |

## 5. Alur utama pembeli
Beranda → cari/pilih produk → detail produk → keranjang → (opsional) pasang kupon → login/daftar → pilih alamat → ongkir flat → konfirmasi COD → pesanan dibuat dengan status awal → pembeli cek status.

## 6. Aturan bisnis
- Hanya produk dengan `products_status = 1` yang tampil.
- Ongkir tarif tetap Rp 20.000 (flat rate).
- Kupon: kode unik; tipe `percent` atau `fixed`; berlaku jika subtotal ≥ `min_subtotal`; potongan dibatasi `max_discount`; dibatasi `usage_limit` total dan `per_customer_limit` per pelanggan; bisa khusus pesanan pertama; hanya dalam rentang `starts_at`–`expires_at`.
- Kupon yang sudah pernah dipakai tidak boleh dihapus (hanya dinonaktifkan).
- Setiap perubahan status pesanan dicatat di riwayat status.
- Harga pesanan disimpan sebagai salinan di `orders_products` sehingga tidak berubah bila harga produk diubah kemudian.

## 7. Kebutuhan non-fungsional
- Kata sandi disimpan dalam bentuk hash (bukan teks asli).
- Formulir admin dilindungi token sesi; input pencarian dibatasi dan di-escape.
- Berjalan di PHP 7.0–7.4 (sesuai CE Phoenix) dan MySQL/MariaDB.
- Halaman utama termuat cepat; gambar produk berukuran wajar.

## 8. Metrik keberhasilan
Jumlah pesanan selesai, rasio keranjang → pesanan, pemakaian kupon, jumlah pencarian yang berujung klik produk.

## 9. Data uji
Database memuat pelanggan dan pesanan dummy (Budi Santoso, Siti Rahayu, Andi Wijaya, dst.) untuk mencoba alur dari login sampai riwayat pesanan.

---

# BAGIAN 2 — ERD

Phoenix tidak memakai foreign key fisik; garis pada diagram adalah relasi logis. Tabel berawalan `dw_` dibuat khusus untuk Dwell&Co (kupon).

## A. Katalog

```mermaid
erDiagram
    CATEGORIES ||--o{ CATEGORIES : "induk (parent_id)"
    CATEGORIES ||--o{ CATEGORIES_DESCRIPTION : "nama per bahasa"
    CATEGORIES ||--o{ PRODUCTS_TO_CATEGORIES : "berisi"
    PRODUCTS ||--o{ PRODUCTS_TO_CATEGORIES : "masuk ke"
    PRODUCTS ||--o{ PRODUCTS_DESCRIPTION : "nama per bahasa"
    PRODUCTS ||--o| SPECIALS : "harga promo"
    MANUFACTURERS ||--o{ PRODUCTS : "merek"
    LANGUAGES ||--o{ PRODUCTS_DESCRIPTION : "bahasa"
    LANGUAGES ||--o{ CATEGORIES_DESCRIPTION : "bahasa"

    CATEGORIES {
        int categories_id PK
        int parent_id
        string categories_image
        int sort_order
    }
    CATEGORIES_DESCRIPTION {
        int categories_id PK
        int language_id PK
        string categories_name
    }
    PRODUCTS {
        int products_id PK
        string products_model "SKU"
        string products_image
        decimal products_price
        int products_quantity "stok"
        int products_status "1 = aktif"
        int products_tax_class_id
        int manufacturers_id FK
        int products_ordered
    }
    PRODUCTS_DESCRIPTION {
        int products_id PK
        int language_id PK
        string products_name
        text products_description
    }
    PRODUCTS_TO_CATEGORIES {
        int products_id PK
        int categories_id PK
    }
    SPECIALS {
        int specials_id PK
        int products_id FK
        decimal specials_new_products_price
        datetime expires_date
        int status
    }
    MANUFACTURERS {
        int manufacturers_id PK
        string manufacturers_name
    }
    LANGUAGES {
        int languages_id PK
        string code "id / en"
    }
```

## B. Pelanggan dan pesanan

```mermaid
erDiagram
    CUSTOMERS ||--o{ ADDRESS_BOOK : "punya alamat"
    CUSTOMERS ||--o{ ORDERS : "membuat"
    CUSTOMERS ||--o{ CUSTOMERS_BASKET : "isi keranjang"
    PRODUCTS ||--o{ CUSTOMERS_BASKET : "dimasukkan"
    ORDERS ||--|{ ORDERS_PRODUCTS : "berisi"
    PRODUCTS ||--o{ ORDERS_PRODUCTS : "dipesan"
    ORDERS ||--o{ ORDERS_TOTAL : "rincian total"
    ORDERS ||--o{ ORDERS_STATUS_HISTORY : "riwayat status"
    ORDERS_STATUS ||--o{ ORDERS : "status saat ini"
    ORDERS_STATUS ||--o{ ORDERS_STATUS_HISTORY : "status per langkah"
    COUNTRIES ||--o{ ADDRESS_BOOK : "negara"

    CUSTOMERS {
        int customers_id PK
        string customers_firstname
        string customers_lastname
        string customers_email_address UK
        string customers_telephone
        string customers_password "hash"
        int customers_default_address_id FK
    }
    ADDRESS_BOOK {
        int address_book_id PK
        int customers_id FK
        string entry_firstname
        string entry_street_address
        string entry_city
        string entry_postcode
        int entry_country_id FK
    }
    CUSTOMERS_BASKET {
        int customers_basket_id PK
        int customers_id FK
        string products_id FK
        int customers_basket_quantity
    }
    ORDERS {
        int orders_id PK
        int customers_id FK
        string customers_name
        string delivery_street_address
        string delivery_city
        string payment_method "COD"
        datetime date_purchased
        int orders_status FK
        char currency "IDR"
    }
    ORDERS_PRODUCTS {
        int orders_products_id PK
        int orders_id FK
        int products_id FK
        string products_name "salinan"
        decimal final_price
        int products_quantity
    }
    ORDERS_TOTAL {
        int orders_total_id PK
        int orders_id FK
        string class "ot_subtotal, ot_dw_coupon, ot_shipping, ot_total"
        decimal value
    }
    ORDERS_STATUS {
        int orders_status_id PK
        int language_id PK
        string orders_status_name
    }
    ORDERS_STATUS_HISTORY {
        int orders_status_history_id PK
        int orders_id FK
        int orders_status_id FK
        datetime date_added
        text comments
    }
    COUNTRIES {
        int countries_id PK
        string countries_name
    }
```

## C. Kupon (tabel khusus Dwell&Co)

```mermaid
erDiagram
    DW_COUPONS ||--o{ DW_COUPON_REDEMPTIONS : "dipakai"
    ORDERS ||--o| DW_COUPON_REDEMPTIONS : "memakai kupon"
    CUSTOMERS ||--o{ DW_COUPON_REDEMPTIONS : "pemakai"

    DW_COUPONS {
        int coupon_id PK
        string code UK
        enum type "percent / fixed"
        decimal amount
        decimal min_subtotal
        decimal max_discount
        int usage_limit
        int per_customer_limit
        bool first_order_only
        datetime starts_at
        datetime expires_at
        bool status
    }
    DW_COUPON_REDEMPTIONS {
        int redemption_id PK
        int coupon_id FK
        int orders_id FK
        int customers_id FK
        string customers_email_address
        decimal discount_value
        datetime date_redeemed
    }
```

## D. Ringkasan kardinalitas
- Satu **kategori** berisi banyak **produk** dan sebaliknya (via `products_to_categories`).
- Satu **pelanggan** punya banyak **alamat** dan banyak **pesanan**.
- Satu **pesanan** berisi banyak **produk pesanan**, banyak **baris total** (subtotal, kupon, ongkir, total), dan banyak **riwayat status**.
- Satu **kupon** bisa dipakai di banyak pesanan, tetapi satu pesanan memakai paling banyak satu kupon.
