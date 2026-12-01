<?php
/**
 * Sinkronisasi katalog Dwell&Co (Medusa) -> osCommerce Phoenix.
 *
 *   php integrations/oscommerce/dwellco-sync.php
 *
 * Satu arah: kategori, produk (nama, deskripsi, harga, berat, foto, stok) dan varian
 * (menjadi atribut produk osCommerce). Aman dijalankan berulang: produk yang sudah
 * dipetakan diperbarui, yang hilang dari Dwell&Co dinonaktifkan di osCommerce.
 *
 * Konfigurasi lewat environment (semua opsional untuk setup lokal XAMPP):
 *   MEDUSA_URL, MEDUSA_PK, OSC_DB_HOST, OSC_DB_USER, OSC_DB_PASS, OSC_DB_NAME, OSC_DIR
 */


$root = dirname(__DIR__, 2);
$env = static function (string $k, ?string $d = null) {
    $v = getenv($k);
    return ($v === false || $v === '') ? $d : $v;
};

$medusa = rtrim($env('MEDUSA_URL', 'http://localhost:9000'), '/');
$pk = $env('MEDUSA_PK');
if (!$pk && is_file("$root/apps/storefront/.env.local")) {
    if (preg_match('/^NEXT_PUBLIC_MEDUSA_PUBLISHABLE_KEY=(\S+)/m', file_get_contents("$root/apps/storefront/.env.local"), $m)) {
        $pk = $m[1];
    }
}
if (!$pk) {
    fwrite(STDERR, "MEDUSA_PK (publishable key) belum diisi.\n");
    exit(1);
}
$oscDir = rtrim($env('OSC_DIR', '/Applications/XAMPP/xamppfiles/htdocs/oscommerce'), '/');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($env('OSC_DB_HOST', 'localhost'), $env('OSC_DB_USER', 'root'), $env('OSC_DB_PASS', ''), $env('OSC_DB_NAME', 'oscommerce_db'));
$db->set_charset('utf8mb4');

function api(string $url, string $pk): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 60, CURLOPT_HTTPHEADER => ["x-publishable-api-key: $pk"]]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200) {
        throw new RuntimeException("GET $url -> HTTP $code: " . substr((string) $body, 0, 200));
    }
    return json_decode($body, true);
}

function q(mysqli $db, string $sql, array $p = [])
{
    $st = $db->prepare($sql);
    if ($p) {
        $st->bind_param(str_repeat('s', count($p)), ...array_map(static fn($x) => $x === null ? null : (string) $x, $p));
    }
    $st->execute();
    return $st;
}

function one(mysqli $db, string $sql, array $p = [])
{
    $r = q($db, $sql, $p)->get_result()->fetch_row();
    return $r ? $r[0] : null;
}

// Semua bahasa osCommerce menerima teks yang sama (isi katalog sudah berbahasa Indonesia).
$langIds = [];
$lr = $db->query('SELECT languages_id FROM languages ORDER BY languages_id');
while ($lrow = $lr->fetch_row()) { $langIds[] = (int) $lrow[0]; }

// --- Tabel pemetaan --------------------------------------------------------
$db->query("CREATE TABLE IF NOT EXISTS dwellco_sync_categories (medusa_id VARCHAR(64) PRIMARY KEY, osc_id INT NOT NULL, synced_at DATETIME NOT NULL)");
$db->query("CREATE TABLE IF NOT EXISTS dwellco_sync_products (medusa_id VARCHAR(64) PRIMARY KEY, osc_id INT NOT NULL, handle VARCHAR(191) NOT NULL, synced_at DATETIME NOT NULL)");

// --- Mata uang Rupiah sebagai bawaan ----------------------------------------
if (!one($db, "SELECT currencies_id FROM currencies WHERE code='IDR'")) {
    $db->query("INSERT INTO currencies (title, code, symbol_left, symbol_right, decimal_point, thousands_point, decimal_places, value, last_updated)
                VALUES ('Rupiah Indonesia','IDR','Rp ','',',','.','0',1,NOW())");
}
$db->query("UPDATE currencies SET value=0.000062 WHERE code='USD'");
$db->query("UPDATE currencies SET value=0.000057 WHERE code='EUR'");
$db->query("UPDATE configuration SET configuration_value='IDR' WHERE configuration_key='DEFAULT_CURRENCY'");

// --- Kategori -------------------------------------------------------------------
$cats = api("$medusa/store/product-categories?limit=200&fields=id,name,handle,description,parent_category_id", $pk)['product_categories'];
$catMap = [];
foreach ($cats as $i => $c) {
    $oscId = one($db, 'SELECT osc_id FROM dwellco_sync_categories WHERE medusa_id=?', [$c['id']]);
    if ($oscId === null) {
        q($db, 'INSERT INTO categories (parent_id, sort_order, date_added) VALUES (0, ?, NOW())', [$i + 1]);
        $oscId = $db->insert_id;
        foreach ($langIds as $lid) {
            q($db, 'INSERT INTO categories_description (categories_id, language_id, categories_name) VALUES (?,?,?)', [$oscId, $lid, $c['name']]);
        }
        q($db, 'INSERT INTO dwellco_sync_categories VALUES (?,?,NOW())', [$c['id'], $oscId]);
    } else {
        foreach ($langIds as $lid) {
            if (one($db, 'SELECT 1 FROM categories_description WHERE categories_id=? AND language_id=?', [$oscId, $lid])) {
                q($db, 'UPDATE categories_description SET categories_name=? WHERE categories_id=? AND language_id=?', [$c['name'], $oscId, $lid]);
            } else {
                q($db, 'INSERT INTO categories_description (categories_id, language_id, categories_name) VALUES (?,?,?)', [$oscId, $lid, $c['name']]);
            }
        }
        q($db, 'UPDATE dwellco_sync_categories SET synced_at=NOW() WHERE medusa_id=?', [$c['id']]);
    }
    $catMap[$c['id']] = (int) $oscId;
}
// Sub-kategori: set parent setelah semua id diketahui.
foreach ($cats as $c) {
    if (!empty($c['parent_category_id']) && isset($catMap[$c['parent_category_id']])) {
        q($db, 'UPDATE categories SET parent_id=? WHERE categories_id=?', [$catMap[$c['parent_category_id']], $catMap[$c['id']]]);
    }
}
echo 'Kategori: ' . count($cats) . "\n";

// --- Produk ---------------------------------------------------------------------
$regions = api("$medusa/store/regions?limit=20&fields=id,currency_code", $pk)['regions'];
$regionId = null;
foreach ($regions as $r) {
    if (strtolower($r['currency_code']) === 'idr') { $regionId = $r['id']; break; }
}
if (!$regionId) { fwrite(STDERR, "Region IDR tidak ditemukan.\n"); exit(1); }

$fields = 'id,title,handle,description,thumbnail,weight,*images,*categories,*options,*options.values,*variants,*variants.options,*variants.calculated_price,variants.manage_inventory,variants.inventory_quantity';
$products = [];
for ($offset = 0;; $offset += 100) {
    $page = api("$medusa/store/products?limit=100&offset=$offset&region_id=$regionId&fields=" . rawurlencode($fields), $pk);
    $products = array_merge($products, $page['products']);
    if ($offset + 100 >= $page['count']) break;
}

@mkdir("$oscDir/images/dwellco", 0777, true);
$seen = [];
$ins = $upd = $imgs = 0;

foreach ($products as $p) {
    $variants = $p['variants'] ?? [];
    $prices = [];
    $stock = 0;
    foreach ($variants as $v) {
        $amt = $v['calculated_price']['calculated_amount'] ?? null;
        if ($amt !== null) $prices[] = (float) $amt;
        $stock += ($v['manage_inventory'] ?? false) ? max(0, (int) ($v['inventory_quantity'] ?? 0)) : 999;
    }
    if (!$prices) continue; // tanpa harga IDR tidak bisa dijual
    $base = min($prices);

    // Foto: unduh satu kali ke folder images/dwellco.
    $image = null;
    $imgUrl = $p['thumbnail'] ?? ($p['images'][0]['url'] ?? null);
    if ($imgUrl) {
        $ext = strtolower(pathinfo(parse_url($imgUrl, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) ?: 'jpg';
        $rel = "dwellco/{$p['handle']}.$ext";
        $dest = "$oscDir/images/$rel";
        if (!is_file($dest)) {
            $data = @file_get_contents($imgUrl);
            if ($data !== false && file_put_contents($dest, $data) !== false) { $imgs++; }
        }
        if (is_file($dest)) $image = $rel;
    }

    $sku = $variants[0]['sku'] ?? $p['handle'];
    $weight = min(999.99, round(((float) ($p['weight'] ?? 500)) / 1000, 2));
    $oscId = one($db, 'SELECT osc_id FROM dwellco_sync_products WHERE medusa_id=?', [$p['id']]);

    if ($oscId === null) {
        q($db, 'INSERT INTO products (products_quantity, products_model, products_image, products_price, products_date_added, products_weight, products_status, products_tax_class_id) VALUES (?,?,?,?,NOW(),?,1,0)',
            [$stock, $sku, $image, $base, $weight]);
        $oscId = $db->insert_id;
        foreach ($langIds as $lid) {
            q($db, 'INSERT INTO products_description (products_id, language_id, products_name, products_description) VALUES (?,?,?,?)',
                [$oscId, $lid, $p['title'], $p['description'] ?? '']);
        }
        q($db, 'INSERT INTO dwellco_sync_products VALUES (?,?,?,NOW())', [$p['id'], $oscId, $p['handle']]);
        $ins++;
    } else {
        q($db, 'UPDATE products SET products_quantity=?, products_model=?, products_image=COALESCE(?, products_image), products_price=?, products_weight=?, products_status=1, products_last_modified=NOW() WHERE products_id=?',
            [$stock, $sku, $image, $base, $weight, $oscId]);
        foreach ($langIds as $lid) {
            if (one($db, 'SELECT 1 FROM products_description WHERE products_id=? AND language_id=?', [$oscId, $lid])) {
                q($db, 'UPDATE products_description SET products_name=?, products_description=? WHERE products_id=? AND language_id=?',
                    [$p['title'], $p['description'] ?? '', $oscId, $lid]);
            } else {
                q($db, 'INSERT INTO products_description (products_id, language_id, products_name, products_description) VALUES (?,?,?,?)',
                    [$oscId, $lid, $p['title'], $p['description'] ?? '']);
            }
        }
        q($db, 'UPDATE dwellco_sync_products SET synced_at=NOW(), handle=? WHERE medusa_id=?', [$p['handle'], $p['id']]);
        $upd++;
    }
    $oscId = (int) $oscId;
    $seen[$p['id']] = true;

    // Kategori produk
    q($db, 'DELETE FROM products_to_categories WHERE products_id=?', [$oscId]);
    foreach (($p['categories'] ?? []) as $c) {
        if (isset($catMap[$c['id']])) {
            q($db, 'INSERT INTO products_to_categories (products_id, categories_id) VALUES (?,?)', [$oscId, $catMap[$c['id']]]);
        }
    }

    // Varian -> atribut. Satu opsi: nama opsi dipakai; beberapa opsi: gabungan jadi "Varian".
    q($db, 'DELETE FROM products_attributes WHERE products_id=?', [$oscId]);
    if (count($variants) > 1) {
        $optName = count($p['options'] ?? []) === 1 ? $p['options'][0]['title'] : 'Varian';
        $optId = one($db, 'SELECT products_options_id FROM products_options WHERE products_options_name=?', [$optName]);
        if ($optId === null) {
            $optId = ((int) one($db, 'SELECT COALESCE(MAX(products_options_id),0) FROM products_options')) + 1;
            foreach ($langIds as $lid) {
                q($db, 'INSERT INTO products_options (products_options_id, language_id, products_options_name, sort_order) VALUES (?,?,?,0)', [$optId, $lid, $optName]);
            }
        }
        foreach ($variants as $v) {
            $label = count($p['options'] ?? []) === 1 ? ($v['options'][0]['value'] ?? $v['title']) : $v['title'];
            $vp = (float) ($v['calculated_price']['calculated_amount'] ?? $base);
            $valId = one($db, 'SELECT products_options_values_id FROM products_options_values WHERE products_options_values_name=?', [$label]);
            if ($valId === null) {
                $valId = ((int) one($db, 'SELECT COALESCE(MAX(products_options_values_id),0) FROM products_options_values')) + 1;
                foreach ($langIds as $lid) {
                    q($db, 'INSERT INTO products_options_values (products_options_values_id, language_id, products_options_values_name, sort_order) VALUES (?,?,?,0)', [$valId, $lid, $label]);
                }
            }
            if (!one($db, 'SELECT 1 FROM products_options_values_to_products_options WHERE products_options_id=? AND products_options_values_id=?', [$optId, $valId])) {
                q($db, 'INSERT INTO products_options_values_to_products_options (products_options_id, products_options_values_id) VALUES (?,?)', [$optId, $valId]);
            }
            $delta = $vp - $base;
            q($db, 'INSERT INTO products_attributes (products_id, options_id, options_values_id, options_values_price, price_prefix) VALUES (?,?,?,?,?)',
                [$oscId, $optId, $valId, abs($delta), $delta < 0 ? '-' : '+']);
        }
    }
}

// Produk yang hilang dari Dwell&Co dinonaktifkan.
$off = 0;
$res = $db->query('SELECT medusa_id, osc_id FROM dwellco_sync_products');
while ($row = $res->fetch_assoc()) {
    if (!isset($seen[$row['medusa_id']])) {
        q($db, 'UPDATE products SET products_status=0 WHERE products_id=?', [$row['osc_id']]);
        $off++;
    }
}

printf("Produk: %d baru, %d diperbarui, %d dinonaktifkan; foto baru: %d\n", $ins, $upd, $off, $imgs);
