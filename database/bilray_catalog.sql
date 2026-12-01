-- BilRay Atelier: katalog tas + varian + spesifikasi untuk bilray_db (jalankan SEKALI pada salinan database baru).
-- Menghapus katalog/pesanan lama lalu mengisi ulang. JANGAN dijalankan pada oscommerce_db.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
CREATE TABLE IF NOT EXISTS dw_product_specs (spec_id int(11) NOT NULL AUTO_INCREMENT, products_id int(11) NOT NULL, label varchar(120) NOT NULL, value varchar(255) NOT NULL, sort_order int(11) NOT NULL DEFAULT 0, PRIMARY KEY (spec_id), KEY idx_products (products_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS dw_desc_images (img_id int(11) NOT NULL AUTO_INCREMENT, products_id int(11) NOT NULL, image varchar(255) NOT NULL, sort_order int(11) NOT NULL DEFAULT 0, PRIMARY KEY (img_id), KEY idx_products (products_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS dw_variant_images (products_id int(11) NOT NULL, options_values_id int(11) NOT NULL, image varchar(255) NOT NULL, PRIMARY KEY (products_id, options_values_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
DELETE FROM `orders_total`;
DELETE FROM `orders_status_history`;
DELETE FROM `orders_products_attributes`;
DELETE FROM `orders_products_download`;
DELETE FROM `orders_products`;
DELETE FROM `orders`;
DELETE FROM `dw_coupon_redemptions`;
DELETE FROM `customers_basket_attributes`;
DELETE FROM `customers_basket`;
DELETE FROM `reviews_description`;
DELETE FROM `reviews`;
DELETE FROM `products_notifications`;
DELETE FROM `specials`;
DELETE FROM `products_to_categories`;
DELETE FROM `products_description`;
DELETE FROM `products_attributes`;
DELETE FROM `products`;
DELETE FROM `categories_description`;
DELETE FROM `categories`;
DELETE FROM `manufacturers_info`;
DELETE FROM `manufacturers`;
DELETE FROM `products_options_values_to_products_options`;
DELETE FROM `products_options_values`;
DELETE FROM `products_options`;
DELETE FROM `dw_product_specs`;
DELETE FROM `dw_variant_images`;
DELETE FROM `dw_desc_images`;
DELETE FROM `dwellco_sync_orders`;
DELETE FROM `dwellco_sync_products`;
DELETE FROM `dwellco_sync_categories`;
ALTER TABLE `products` AUTO_INCREMENT=1;
ALTER TABLE `categories` AUTO_INCREMENT=1;
ALTER TABLE `orders` AUTO_INCREMENT=1;
ALTER TABLE `orders_products` AUTO_INCREMENT=1;
ALTER TABLE `orders_total` AUTO_INCREMENT=1;
ALTER TABLE `orders_status_history` AUTO_INCREMENT=1;
ALTER TABLE `specials` AUTO_INCREMENT=1;
ALTER TABLE `manufacturers` AUTO_INCREMENT=1;
ALTER TABLE `products_attributes` AUTO_INCREMENT=1;
ALTER TABLE `products_options_values_to_products_options` AUTO_INCREMENT=1;
ALTER TABLE `dw_product_specs` AUTO_INCREMENT=1;
UPDATE configuration SET configuration_value='BilRay Atelier' WHERE configuration_key IN ('STORE_NAME','STORE_OWNER');
UPDATE configuration SET configuration_value='BilRay Atelier\nBandung, Indonesia\nCP: 0857-6781-2257' WHERE configuration_key='STORE_ADDRESS';
UPDATE dw_coupons SET code='BILRAY10';
INSERT INTO products_options (products_options_id,language_id,products_options_name,sort_order) VALUES (1,1,'Warna',1),(2,1,'Ukuran',2);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (1,1,'Cognac',1);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (2,1,'Navy',2);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (3,1,'Hitam',3);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (4,1,'Sand',4);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (5,1,'Olive',5);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (6,1,'Burgundy',6);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (7,1,'Charcoal',7);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (11,1,'14"',11);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (12,1,'16"',12);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (13,1,'40 L',13);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (14,1,'55 L',14);
INSERT INTO products_options (products_options_id,language_id,products_options_name,sort_order) VALUES (1,2,'Warna',1),(2,2,'Ukuran',2);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (1,2,'Cognac',1);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (2,2,'Navy',2);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (3,2,'Hitam',3);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (4,2,'Sand',4);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (5,2,'Olive',5);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (6,2,'Burgundy',6);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (7,2,'Charcoal',7);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (11,2,'14"',11);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (12,2,'16"',12);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (13,2,'40 L',13);
INSERT INTO products_options_values (products_options_values_id,language_id,products_options_values_name,sort_order) VALUES (14,2,'55 L',14);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,1);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,2);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,3);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,4);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,5);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,6);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (1,7);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (2,11);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (2,12);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (2,13);
INSERT INTO products_options_values_to_products_options (products_options_id,products_options_values_id) VALUES (2,14);
INSERT INTO categories (categories_id,categories_image,parent_id,sort_order,date_added) VALUES (1,'bilray/tote-harian-cognac.svg',0,1,NOW());
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (1,1,'Tote Bag');
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (1,2,'Tote Bag');
INSERT INTO categories (categories_id,categories_image,parent_id,sort_order,date_added) VALUES (2,'bilray/sling-mini-hitam.svg',0,2,NOW());
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (2,1,'Sling Bag');
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (2,2,'Sling Bag');
INSERT INTO categories (categories_id,categories_image,parent_id,sort_order,date_added) VALUES (3,'bilray/ransel-kampus-navy.svg',0,3,NOW());
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (3,1,'Ransel');
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (3,2,'Ransel');
INSERT INTO categories (categories_id,categories_image,parent_id,sort_order,date_added) VALUES (4,'bilray/clutch-malam-burgundy.svg',0,4,NOW());
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (4,1,'Clutch & Pouch');
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (4,2,'Clutch & Pouch');
INSERT INTO categories (categories_id,categories_image,parent_id,sort_order,date_added) VALUES (5,'bilray/tas-laptop-charcoal.svg',0,5,NOW());
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (5,1,'Tas Laptop');
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (5,2,'Tas Laptop');
INSERT INTO categories (categories_id,categories_image,parent_id,sort_order,date_added) VALUES (6,'bilray/duffel-akhir-pekan-olive.svg',0,6,NOW());
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (6,1,'Tas Travel');
INSERT INTO categories_description (categories_id,language_id,categories_name) VALUES (6,2,'Tas Travel');
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (1,24,'BRA-001','bilray/tote-harian-cognac.svg',289000,DATE_SUB(NOW(),INTERVAL 3 DAY),0.80,1,0,0,48);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (1,1,'Tote Harian','<p>Tote harian dengan ruang lega untuk buku, botol minum, dan kebutuhan sehari-hari. Bahan tebal, jahitan ganda di bagian tali.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Cognac, Navy, Hitam, Sand</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (1,2,'Tote Harian','<p>Tote harian dengan ruang lega untuk buku, botol minum, dan kebutuhan sehari-hari. Bahan tebal, jahitan ganda di bagian tali.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Cognac, Navy, Hitam, Sand</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (1,1);
INSERT INTO specials (products_id,specials_new_products_price,specials_date_added,expires_date,status) VALUES (1,249000,NOW(),'2026-12-31 23:59:59',1);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (1,1,1,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (1,1,'bilray/tote-harian-cognac.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (1,1,2,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (1,2,'bilray/tote-harian-navy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (1,1,3,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (1,3,'bilray/tote-harian-hitam.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (1,1,4,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (1,4,'bilray/tote-harian-sand.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Ukuran','38 x 30 x 12 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Bahan','Kulit sintetis premium',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Penutup','Resleting',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Model','Tote',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Furing','Satin halus',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Kantong','1 kantong dalam dengan resleting',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Panjang tali','60 cm',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (1,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (2,40,'BRA-002','bilray/tote-kanvas-navy.svg',219000,DATE_SUB(NOW(),INTERVAL 6 DAY),0.80,1,0,0,63);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (2,1,'Tote Kanvas','<p>Tote kanvas ringan namun kuat, cocok untuk kuliah dan belanja. Dilengkapi kancing magnet dan kantong kecil di dalam.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Navy, Sand, Hitam</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (2,2,'Tote Kanvas','<p>Tote kanvas ringan namun kuat, cocok untuk kuliah dan belanja. Dilengkapi kancing magnet dan kantong kecil di dalam.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Navy, Sand, Hitam</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (2,1);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (2,1,2,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (2,2,'bilray/tote-kanvas-navy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (2,1,4,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (2,4,'bilray/tote-kanvas-sand.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (2,1,3,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (2,3,'bilray/tote-kanvas-hitam.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Ukuran','38 x 30 x 12 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Bahan','Kulit sintetis premium',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Penutup','Resleting',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Model','Tote',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Furing','Satin halus',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Kantong','1 kantong dalam dengan resleting',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Panjang tali','60 cm',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (2,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (3,3,'BRA-003','bilray/sling-mini-hitam.svg',249000,DATE_SUB(NOW(),INTERVAL 9 DAY),0.80,1,0,0,35);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (3,1,'Sling Mini','<p>Sling bag mungil untuk ponsel, dompet, dan kunci. Tali panjang dapat diatur, penutup flap dengan kancing logam.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Hitam, Sand, Burgundy</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (3,2,'Sling Mini','<p>Sling bag mungil untuk ponsel, dompet, dan kunci. Tali panjang dapat diatur, penutup flap dengan kancing logam.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Hitam, Sand, Burgundy</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (3,2);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (3,1,3,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (3,3,'bilray/sling-mini-hitam.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (3,1,4,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (3,4,'bilray/sling-mini-sand.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (3,1,6,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (3,6,'bilray/sling-mini-burgundy.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Ukuran','22 x 16 x 7 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Bahan','Kulit sintetis premium',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Penutup','Flap dengan kancing',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Model','Sling / crossbody',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Furing','Satin halus',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Kantong','2 ruang utama, 1 kantong depan',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Panjang tali','Dapat diatur hingga 120 cm',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (3,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (4,18,'BRA-004','bilray/sling-crossbody-sand.svg',229000,DATE_SUB(NOW(),INTERVAL 12 DAY),0.80,1,0,0,29);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (4,1,'Sling Crossbody','<p>Crossbody berwarna netral yang mudah dipadukan. Dua ruang utama, satu kantong depan, tali nyaman di bahu.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Sand, Olive, Cognac</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (4,2,'Sling Crossbody','<p>Crossbody berwarna netral yang mudah dipadukan. Dua ruang utama, satu kantong depan, tali nyaman di bahu.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Sand, Olive, Cognac</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (4,2);
INSERT INTO specials (products_id,specials_new_products_price,specials_date_added,expires_date,status) VALUES (4,199000,NOW(),'2026-12-31 23:59:59',1);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (4,1,4,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (4,4,'bilray/sling-crossbody-sand.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (4,1,5,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (4,5,'bilray/sling-crossbody-olive.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (4,1,1,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (4,1,'bilray/sling-crossbody-cognac.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Ukuran','22 x 16 x 7 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Bahan','Kulit sintetis premium',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Penutup','Flap dengan kancing',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Model','Sling / crossbody',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Furing','Satin halus',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Kantong','2 ruang utama, 1 kantong depan',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Panjang tali','Dapat diatur hingga 120 cm',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (4,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (5,15,'BRA-005','bilray/ransel-kampus-navy.svg',349000,DATE_SUB(NOW(),INTERVAL 15 DAY),0.80,1,0,0,71);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (5,1,'Ransel Kampus 20L','<p>Ransel 20 liter untuk kuliah dan kerja dengan sekat laptop, kantong depan, dan tali bahu empuk. Bahan tahan percikan air.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Navy, Olive, Hitam</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (5,2,'Ransel Kampus 20L','<p>Ransel 20 liter untuk kuliah dan kerja dengan sekat laptop, kantong depan, dan tali bahu empuk. Bahan tahan percikan air.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Navy, Olive, Hitam</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (5,3);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (5,1,2,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (5,2,'bilray/ransel-kampus-navy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (5,1,5,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (5,5,'bilray/ransel-kampus-olive.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (5,1,3,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (5,3,'bilray/ransel-kampus-hitam.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Ukuran','30 x 44 x 14 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Kapasitas','20 liter',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Bahan','Polyester tebal tahan percikan air',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Penutup','Resleting ganda',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Model','Ransel',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Sekat laptop','Hingga 14 inci',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Tali bahu','Empuk, dapat diatur',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (5,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (6,9,'BRA-006','bilray/ransel-urban-olive.svg',379000,DATE_SUB(NOW(),INTERVAL 18 DAY),0.80,1,0,0,44);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (6,1,'Ransel Urban','<p>Ransel gaya urban dengan dua kantong samping, tali dada, dan punggung berventilasi untuk pemakaian seharian.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Olive, Hitam, Sand</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (6,2,'Ransel Urban','<p>Ransel gaya urban dengan dua kantong samping, tali dada, dan punggung berventilasi untuk pemakaian seharian.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Olive, Hitam, Sand</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (6,3);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (6,1,5,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (6,5,'bilray/ransel-urban-olive.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (6,1,3,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (6,3,'bilray/ransel-urban-hitam.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (6,1,4,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (6,4,'bilray/ransel-urban-sand.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Ukuran','30 x 44 x 14 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Kapasitas','20 liter',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Bahan','Polyester tebal tahan percikan air',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Penutup','Resleting ganda',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Model','Ransel',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Sekat laptop','Hingga 14 inci',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Tali bahu','Empuk, dapat diatur',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (6,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (7,12,'BRA-007','bilray/clutch-malam-burgundy.svg',159000,DATE_SUB(NOW(),INTERVAL 21 DAY),0.80,1,0,0,22);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (7,1,'Clutch Malam','<p>Clutch ramping untuk acara malam. Muat ponsel, kartu, dan lipstik. Penutup flap dengan kancing magnet tersembunyi.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Burgundy, Hitam, Cognac</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (7,2,'Clutch Malam','<p>Clutch ramping untuk acara malam. Muat ponsel, kartu, dan lipstik. Penutup flap dengan kancing magnet tersembunyi.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Burgundy, Hitam, Cognac</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (7,4);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (7,1,6,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (7,6,'bilray/clutch-malam-burgundy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (7,1,3,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (7,3,'bilray/clutch-malam-hitam.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (7,1,1,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (7,1,'bilray/clutch-malam-cognac.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Ukuran','24 x 14 x 3 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Bahan','Kulit sintetis premium',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Penutup','Flap kancing magnet',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Model','Clutch',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Furing','Satin halus',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Muat','Ponsel, kartu, dompet kecil',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Berat','± 0,8 kg',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Asal produk','Indonesia',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Masa garansi','7 hari tukar jika cacat produksi',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (7,'Dikirim dari','Bandung',10);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (8,60,'BRA-008','bilray/pouch-serbaguna-cognac.svg',79000,DATE_SUB(NOW(),INTERVAL 24 DAY),0.80,1,0,0,90);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (8,1,'Pouch Serbaguna','<p>Pouch ritsleting untuk kosmetik, kabel, atau alat tulis. Lapisan dalam tahan noda dan mudah dibersihkan.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Cognac, Navy, Sand, Olive</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (8,2,'Pouch Serbaguna','<p>Pouch ritsleting untuk kosmetik, kabel, atau alat tulis. Lapisan dalam tahan noda dan mudah dibersihkan.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Cognac, Navy, Sand, Olive</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (8,4);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (8,1,1,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (8,1,'bilray/pouch-serbaguna-cognac.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (8,1,2,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (8,2,'bilray/pouch-serbaguna-navy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (8,1,4,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (8,4,'bilray/pouch-serbaguna-sand.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (8,1,5,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (8,5,'bilray/pouch-serbaguna-olive.svg');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Ukuran','24 x 14 x 3 cm (P x T x L)',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Bahan','Kulit sintetis premium',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Penutup','Flap kancing magnet',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Model','Clutch',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Furing','Satin halus',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Muat','Ponsel, kartu, dompet kecil',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Berat','± 0,8 kg',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Asal produk','Indonesia',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Masa garansi','7 hari tukar jika cacat produksi',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (8,'Dikirim dari','Bandung',10);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (9,14,'BRA-009','bilray/tas-laptop-charcoal.svg',329000,DATE_SUB(NOW(),INTERVAL 27 DAY),0.80,1,0,0,38);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (9,1,'Tas Laptop','<p>Tas jinjing untuk laptop dengan busa pelindung, kantong depan untuk charger, dan tali bahu yang dapat dilepas.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Charcoal, Navy</li><li>Ukuran tersedia: 14", 16"</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (9,2,'Tas Laptop','<p>Tas jinjing untuk laptop dengan busa pelindung, kantong depan untuk charger, dan tali bahu yang dapat dilepas.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Charcoal, Navy</li><li>Ukuran tersedia: 14", 16"</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (9,5);
INSERT INTO specials (products_id,specials_new_products_price,specials_date_added,expires_date,status) VALUES (9,299000,NOW(),'2026-12-31 23:59:59',1);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (9,1,7,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (9,7,'bilray/tas-laptop-charcoal.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (9,1,2,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (9,2,'bilray/tas-laptop-navy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (9,2,11,0,'+');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (9,2,12,40000,'+');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Ukuran','14" (muat laptop 14") / 16" (muat laptop 16")',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Bahan','Polyester tebal dengan busa pelindung',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Penutup','Resleting',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Model','Tas jinjing / messenger',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Kantong','Kantong depan untuk charger',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Tali bahu','Dapat dilepas',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Alas','Anti gores',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Berat','± 0,8 kg',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Asal produk','Indonesia',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Masa garansi','7 hari tukar jika cacat produksi',10);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (9,'Dikirim dari','Bandung',11);
INSERT INTO products (products_id,products_quantity,products_model,products_image,products_price,products_date_added,products_weight,products_status,products_tax_class_id,manufacturers_id,products_ordered) VALUES (10,10,'BRA-010','bilray/duffel-akhir-pekan-olive.svg',449000,DATE_SUB(NOW(),INTERVAL 30 DAY),0.80,1,0,0,19);
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (10,1,'Duffel Akhir Pekan','<p>Duffel untuk menginap dua hingga tiga hari. Resleting lebar, kantong sepatu terpisah, dan tali bahu empuk.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Olive, Cognac, Navy</li><li>Ukuran tersedia: 40 L, 55 L</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_description (products_id,language_id,products_name,products_description) VALUES (10,2,'Duffel Akhir Pekan','<p>Duffel untuk menginap dua hingga tiga hari. Resleting lebar, kantong sepatu terpisah, dan tali bahu empuk.</p><h4>Detail</h4><ul><li>Bahan dan jahitan dipilih agar awet dipakai harian</li><li>Warna tersedia: Olive, Cognac, Navy</li><li>Ukuran tersedia: 40 L, 55 L</li></ul><h4>Perawatan</h4><ul><li>Bersihkan noda dengan kain lembut atau tisu basah</li><li>Hindari terkena air berlebihan dan sinar matahari langsung</li><li>Simpan dalam dust bag bila tidak dipakai</li></ul><h4>Catatan</h4><ul><li>Warna di layar dapat sedikit berbeda dari aslinya</li><li>Siap kirim; pesanan sebelum pukul 16.00 WIB dikirim di hari yang sama</li><li>Bayar di tempat (COD) tersedia</li></ul>');
INSERT INTO products_to_categories (products_id,categories_id) VALUES (10,6);
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (10,1,5,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (10,5,'bilray/duffel-akhir-pekan-olive.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (10,1,1,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (10,1,'bilray/duffel-akhir-pekan-cognac.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (10,1,2,0,'+');
INSERT INTO dw_variant_images (products_id,options_values_id,image) VALUES (10,2,'bilray/duffel-akhir-pekan-navy.svg');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (10,2,13,0,'+');
INSERT INTO products_attributes (products_id,options_id,options_values_id,options_values_price,price_prefix) VALUES (10,2,14,60000,'+');
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Kapasitas','40 L / 55 L',1);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Bahan','Kanvas tebal, alas diperkuat',2);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Penutup','Resleting lebar',3);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Model','Duffel',4);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Kantong','Kantong sepatu terpisah, kantong samping',5);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Tali bahu','Empuk, dapat dilepas',6);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Berat','± 0,8 kg',7);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Asal produk','Indonesia',8);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Masa garansi','7 hari tukar jika cacat produksi',9);
INSERT INTO dw_product_specs (products_id,label,value,sort_order) VALUES (10,'Dikirim dari','Bandung',10);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (1,'bilray/desc/tote-harian-ukuran.svg',1),(1,'bilray/desc/tote-harian-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (2,'bilray/desc/tote-kanvas-ukuran.svg',1),(2,'bilray/desc/tote-kanvas-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (3,'bilray/desc/sling-mini-ukuran.svg',1),(3,'bilray/desc/sling-mini-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (4,'bilray/desc/sling-crossbody-ukuran.svg',1),(4,'bilray/desc/sling-crossbody-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (5,'bilray/desc/ransel-kampus-ukuran.svg',1),(5,'bilray/desc/ransel-kampus-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (6,'bilray/desc/ransel-urban-ukuran.svg',1),(6,'bilray/desc/ransel-urban-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (7,'bilray/desc/clutch-malam-ukuran.svg',1),(7,'bilray/desc/clutch-malam-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (8,'bilray/desc/pouch-serbaguna-ukuran.svg',1),(8,'bilray/desc/pouch-serbaguna-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (9,'bilray/desc/tas-laptop-ukuran.svg',1),(9,'bilray/desc/tas-laptop-warna.svg',2);
INSERT INTO dw_desc_images (products_id,image,sort_order) VALUES (10,'bilray/desc/duffel-akhir-pekan-ukuran.svg',1),(10,'bilray/desc/duffel-akhir-pekan-warna.svg',2);
SET FOREIGN_KEY_CHECKS=1;

-- Halaman informasi: ganti merek lama
UPDATE pages_description SET pages_text = REPLACE(REPLACE(pages_text,'Dwell&amp;Co','BilRay Atelier'),'Dwell&Co','BilRay Atelier');

-- Negara utama Indonesia: 38 provinsi + zona toko (Jawa Barat)
DELETE FROM zones WHERE zone_country_id=100;
INSERT INTO zones (zone_country_id,zone_code,zone_name) VALUES
(100,'AC','Aceh'),
(100,'SU','Sumatera Utara'),
(100,'SB','Sumatera Barat'),
(100,'RI','Riau'),
(100,'KR','Kepulauan Riau'),
(100,'JA','Jambi'),
(100,'SS','Sumatera Selatan'),
(100,'BB','Kepulauan Bangka Belitung'),
(100,'BE','Bengkulu'),
(100,'LA','Lampung'),
(100,'JK','DKI Jakarta'),
(100,'BT','Banten'),
(100,'JB','Jawa Barat'),
(100,'JT','Jawa Tengah'),
(100,'YO','DI Yogyakarta'),
(100,'JI','Jawa Timur'),
(100,'BA','Bali'),
(100,'NB','Nusa Tenggara Barat'),
(100,'NT','Nusa Tenggara Timur'),
(100,'KB','Kalimantan Barat'),
(100,'KT','Kalimantan Tengah'),
(100,'KS','Kalimantan Selatan'),
(100,'KI','Kalimantan Timur'),
(100,'KU','Kalimantan Utara'),
(100,'SA','Sulawesi Utara'),
(100,'GO','Gorontalo'),
(100,'ST','Sulawesi Tengah'),
(100,'SR','Sulawesi Barat'),
(100,'SN','Sulawesi Selatan'),
(100,'SG','Sulawesi Tenggara'),
(100,'MA','Maluku'),
(100,'MU','Maluku Utara'),
(100,'PA','Papua'),
(100,'PB','Papua Barat'),
(100,'PD','Papua Barat Daya'),
(100,'PS','Papua Selatan'),
(100,'PT','Papua Tengah'),
(100,'PE','Papua Pegunungan');
UPDATE configuration SET configuration_value=(SELECT zone_id FROM zones WHERE zone_country_id=100 AND zone_name='Jawa Barat' LIMIT 1) WHERE configuration_key='STORE_ZONE';
UPDATE configuration SET configuration_value='100' WHERE configuration_key='STORE_COUNTRY';
