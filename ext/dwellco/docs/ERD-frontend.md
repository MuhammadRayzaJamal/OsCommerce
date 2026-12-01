# ERD — Fitur Front End Tahap 2 (Toko osCommerce Dwell&Co)

Skema data untuk fitur di [PRD-frontend.md](PRD-frontend.md). Tiga bagian:

- **(A)** tabel bawaan CE Phoenix yang dibaca fitur-fitur ini (hanya kolom yang dipakai);
- **(B)** penyimpanan di browser;
- **(C)** tabel baru yang diusulkan untuk kupon (menunggu keputusan pemilik).

> Database: MySQL `oscommerce_db`. Bahasa aktif disaring lewat `language_id` (Indonesia = 2). Phoenix tidak memakai foreign key fisik, jadi garis di diagram adalah relasi logis.

## A. Tabel bawaan yang dipakai

```mermaid
erDiagram
    PRODUCTS ||--o{ PRODUCTS_DESCRIPTION : "nama per bahasa"
    PRODUCTS ||--o{ PRODUCTS_TO_CATEGORIES : "masuk ke"
    CATEGORIES ||--o{ PRODUCTS_TO_CATEGORIES : "berisi"
    PRODUCTS ||--o| SPECIALS : "diskon aktif"
    MANUFACTURERS ||--o{ PRODUCTS : "merek"
    ORDERS ||--o{ ORDERS_PRODUCTS : "berisi"
    ORDERS ||--o{ ORDERS_STATUS_HISTORY : "riwayat"
    ORDERS_STATUS ||--o{ ORDERS : "status saat ini"
    ORDERS_STATUS ||--o{ ORDERS_STATUS_HISTORY : "status per langkah"
    ORDERS ||--o{ ORDERS_TOTAL : "rincian total"

    PRODUCTS {
        int products_id PK
        int products_quantity "F-07 stok tipis"
        string products_image
        decimal products_price
        int products_status "1 = aktif"
        int products_tax_class_id
        int manufacturers_id FK
        int products_ordered "F-01 urutan terlaris"
        datetime products_date_added
    }
    PRODUCTS_DESCRIPTION {
        int products_id PK
        int language_id PK
        string products_name "F-05 pencarian"
        text products_description
        int products_viewed
    }
    PRODUCTS_TO_CATEGORIES {
        int products_id PK
        int categories_id PK "F-01 kategori sama"
    }
    CATEGORIES {
        int categories_id PK
        int parent_id
    }
    SPECIALS {
        int specials_id PK
        int products_id FK
        decimal specials_new_products_price
        datetime expires_date "F-03 hitung mundur"
        int status "1 = aktif"
    }
    MANUFACTURERS {
        int manufacturers_id PK
        string manufacturers_name
    }
    ORDERS {
        int orders_id PK "F-04 nomor pesanan"
        int customers_id
        string customers_email_address "F-04 pencocokan"
        string delivery_city "F-04 ditampilkan"
        string payment_method
        datetime date_purchased
        int orders_status FK
    }
    ORDERS_PRODUCTS {
        int orders_products_id PK
        int orders_id FK
        string products_name
        decimal final_price
        int products_quantity
    }
    ORDERS_TOTAL {
        int orders_total_id PK
        int orders_id FK
        string class "ot_subtotal, ot_shipping, ot_total, ot_dw_coupon"
        string title
        decimal value
    }
    ORDERS_STATUS_HISTORY {
        int orders_status_history_id PK
        int orders_id FK
        int orders_status_id FK
        datetime date_added
        int customer_notified "1 = komentar boleh tampil"
        text comments
    }
    ORDERS_STATUS {
        int orders_status_id PK
        int language_id PK
        string orders_status_name "Menunggu, Diproses, Terkirim"
        int public_flag "1 = tampil ke pembeli"
    }
```

**Tabel pendukung (tanpa perubahan skema):**

| Tabel | Dipakai oleh | Isi |
|---|---|---|
| `action_recorder` | F-04, F-10 | Mencatat percobaan cek pesanan: `module = 'dw_cek_pesanan'`, `identifier` = IP, `success` = 0/1. Dipakai untuk batas 5 gagal / 15 menit. Kupon: `module = 'dw_kupon'`, `user_id` = pelanggan, batas 10 kode salah / 15 menit. |
| `configuration` | F-08, F-09 | `STORE_PHONE` (nomor WhatsApp, sekarang `085767812257`); `MODULE_ORDER_TOTAL_SHIPPING_FREE_SHIPPING` (sekarang `True`) dan `..._OVER` (batas gratis ongkir, sekarang `250000`); `MODULE_SHIPPING_FLAT_COST` (tarif tetap, `20000`). |

### Kueri inti

| Fitur | Kueri (ringkas) |
|---|---|
| F-01 Produk serupa | `products` ⨝ `products_to_categories` (kategori sama) ⨝ `products_description` (bahasa aktif) ⟕ `specials` aktif, `WHERE products_status = 1 AND products_id <> :id ORDER BY products_ordered DESC, products_date_added DESC LIMIT 4` |
| F-02 Terakhir dilihat | Data dari `localStorage`; penyaringan produk aktif memakai peta `products_to_categories` ⨝ `products` (`products_status = 1`) yang dikirim ke halaman sebagai `window.DW_CAT` |
| F-03 Hitung mundur | `specials WHERE products_id = :id AND status = 1 AND expires_date IS NOT NULL` |
| F-04 Cek pesanan | `orders WHERE orders_id = :no AND customers_email_address = :email`, lalu `orders_status_history` ⨝ `orders_status` (`public_flag = 1`) urut `date_added`, `orders_products`, `orders_total` |
| F-05 Saran cari | `products_description WHERE language_id = 2 AND products_name LIKE '%:q%'` ⨝ `products` (`status = 1`) ⟕ `specials`, `LIMIT 6` |
| F-07 Stok tipis | `products.products_quantity BETWEEN 1 AND 5` (dibaca bersama data kartu, tanpa kueri tambahan) |

## B. Penyimpanan di browser

Tidak ada tabel. Data milik masing-masing pengunjung di perangkatnya, seperti favorit yang sudah ada.

| Kunci `localStorage` | Bentuk | Fitur |
|---|---|---|
| `dw-fav` | `[products_id, …]` | Favorit (sudah ada) |
| `dw-recent` | `[{id, title, img, price, old, href}, …]`, maksimal 8, terbaru di depan. Produk yang tidak ada di daftar produk aktif (`window.DW_CAT`) disaring saat ditampilkan. | F-02 |
| `dw-theme` | `"dark"` / `"light"` | Mode gelap (sudah ada) |

## C. Tabel kupon (F-10)

> Sudah dibuat (17 Okt 2026). Isinya diatur dari halaman admin **Katalog → Kupon** (`admin/dw_kupon.php`). Potongan tampil lewat modul total pesanan `ot_dw_coupon` (urutan 15: setelah Sub-Total, sebelum Ongkir).

```mermaid
erDiagram
    DW_COUPONS ||--o{ DW_COUPON_REDEMPTIONS : "dipakai di"
    ORDERS ||--o| DW_COUPON_REDEMPTIONS : "memakai"
    CUSTOMERS ||--o{ DW_COUPON_REDEMPTIONS : "oleh"

    DW_COUPONS {
        int coupon_id PK
        string code UK "huruf besar, mis. SELAMATDATANG10"
        string type "percent | fixed"
        decimal amount "10 = 10% atau Rp 10"
        decimal min_subtotal "minimal belanja, 0 = tanpa batas"
        decimal max_discount "batas potongan untuk tipe persen, NULL = tanpa batas"
        int usage_limit "kuota total, NULL = tanpa batas"
        int per_customer_limit "default 1"
        int first_order_only "1 = khusus pesanan pertama"
        datetime starts_at
        datetime expires_at
        int status "1 = aktif"
        datetime date_added
    }
    DW_COUPON_REDEMPTIONS {
        int redemption_id PK
        int coupon_id FK
        int orders_id FK
        int customers_id FK
        string customers_email_address "untuk batas per pelanggan saat tamu"
        decimal discount_value
        datetime date_redeemed
    }
    ORDERS {
        int orders_id PK
    }
    CUSTOMERS {
        int customers_id PK
    }
```

**Aturan data kupon:**
1. `code` unik dan disimpan dalam huruf besar; input pembeli diubah ke huruf besar sebelum dicocokkan.
2. Kupon sah jika `status = 1`, `NOW()` di antara `starts_at` dan `expires_at`, subtotal ≥ `min_subtotal`, jumlah pemakaian < `usage_limit`, pemakaian oleh email/pelanggan yang sama < `per_customer_limit`, dan (bila `first_order_only = 1`) pelanggan/email itu belum punya pesanan.
3. Potongan dicatat sebagai baris `orders_total` dengan `class = 'ot_dw_coupon'` (nilai negatif), sekaligus satu baris `dw_coupon_redemptions`, dalam transaksi yang sama dengan pembuatan pesanan.
4. Jika pesanan dibatalkan, baris redemption dihapus agar kuota kembali.

```sql
CREATE TABLE dw_coupons (
  coupon_id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(32) NOT NULL UNIQUE,
  type ENUM('percent','fixed') NOT NULL,
  amount DECIMAL(15,4) NOT NULL,
  min_subtotal DECIMAL(15,4) NOT NULL DEFAULT 0,
  max_discount DECIMAL(15,4) NULL,
  usage_limit INT NULL,
  per_customer_limit INT NOT NULL DEFAULT 1,
  first_order_only TINYINT(1) NOT NULL DEFAULT 0,
  starts_at DATETIME NULL,
  expires_at DATETIME NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  date_added DATETIME NOT NULL
);

CREATE TABLE dw_coupon_redemptions (
  redemption_id INT AUTO_INCREMENT PRIMARY KEY,
  coupon_id INT NOT NULL,
  orders_id INT NOT NULL,
  customers_id INT NOT NULL DEFAULT 0,
  customers_email_address VARCHAR(255) NOT NULL,
  discount_value DECIMAL(15,4) NOT NULL,
  date_redeemed DATETIME NOT NULL,
  KEY idx_coupon (coupon_id),
  KEY idx_email (customers_email_address),
  UNIQUE KEY uq_order (orders_id)
);
```

## Indeks yang disarankan

| Tabel | Indeks | Alasan |
|---|---|---|
| `products_description` | sudah ada `products_name` | F-05 saran cari |
| `orders` | `(orders_id, customers_email_address)` — `orders_id` sudah PK, cukup | F-04 |
| `specials` | sudah ada `products_id` | F-01, F-03, F-05 |
| `action_recorder` | sudah ada indeks terpisah `module`, `identifier`, `date_added` | F-04 batas percobaan (volume kecil, cukup) |

Tidak ada perubahan pada tabel bawaan Phoenix.
