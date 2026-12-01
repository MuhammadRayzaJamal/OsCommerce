<?php
/**
 * Mengirim pesanan osCommerce Phoenix ke Dwell&Co (Medusa) agar stok dan pesanan seller
 * tercatat di satu tempat.
 *
 *   php integrations/oscommerce/dwellco-push-orders.php          (semua pesanan yang belum terkirim)
 *
 * Juga dipanggil otomatis dari checkout_success.php osCommerce (lihat README.md).
 * Pembayaran sudah ditangani osCommerce (mis. COD), jadi di Dwell&Co dicatat dengan penyedia
 * pembayaran bawaan. Pesanan membawa metadata source=oscommerce dan oscommerce_order_id.
 */

function dwellco_cfg(string $k, ?string $d = null): ?string
{
    $v = getenv($k);
    return ($v === false || $v === '') ? $d : $v;
}

function dwellco_api(string $method, string $url, string $pk, ?array $body = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => ["x-publishable-api-key: $pk", 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $body === null ? null : json_encode($body),
    ]);
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode((string) $raw, true) ?: [];
    if ($code >= 400) {
        throw new RuntimeException("$method $url -> HTTP $code: " . ($data['message'] ?? substr((string) $raw, 0, 200)));
    }
    return $data;
}

function dwellco_pk(): string
{
    $pk = dwellco_cfg('MEDUSA_PK');
    $envFile = dirname(__DIR__, 2) . '/apps/storefront/.env.local';
    if (!$pk && is_file($envFile) && preg_match('/^NEXT_PUBLIC_MEDUSA_PUBLISHABLE_KEY=(\S+)/m', file_get_contents($envFile), $m)) {
        $pk = $m[1];
    }
    if (!$pk) {
        throw new RuntimeException('MEDUSA_PK (publishable key) belum diisi.');
    }
    return $pk;
}

function dwellco_one(mysqli $db, string $sql, array $p = [])
{
    $st = $db->prepare($sql);
    if ($p) {
        $st->bind_param(str_repeat('s', count($p)), ...array_map('strval', $p));
    }
    $st->execute();
    $r = $st->get_result()->fetch_row();
    return $r ? $r[0] : null;
}

/** Mengirim satu pesanan; mengembalikan id order Medusa. */
function dwellco_push_order(mysqli $db, int $oscOrderId): string
{
    $medusa = rtrim(dwellco_cfg('MEDUSA_URL', 'http://localhost:9000'), '/');
    $pk = dwellco_pk();

    $o = $db->query("SELECT * FROM orders WHERE orders_id = $oscOrderId")->fetch_assoc();
    if (!$o) {
        throw new RuntimeException("Pesanan osCommerce #$oscOrderId tidak ada.");
    }

    $regions = dwellco_api('GET', "$medusa/store/regions?fields=id,currency_code", $pk)['regions'];
    $regionId = null;
    foreach ($regions as $r) {
        if (strtolower($r['currency_code']) === 'idr') { $regionId = $r['id']; break; }
    }
    if (!$regionId) {
        throw new RuntimeException('Region IDR tidak ditemukan di Dwell&Co.');
    }

    // Item pesanan -> varian Medusa.
    $items = [];
    $res = $db->query("SELECT * FROM orders_products WHERE orders_id = $oscOrderId");
    while ($line = $res->fetch_assoc()) {
        $medusaProductId = dwellco_one($db, 'SELECT medusa_id FROM dwellco_sync_products WHERE osc_id=?', [$line['products_id']]);
        if (!$medusaProductId) {
            throw new RuntimeException("Produk osCommerce #{$line['products_id']} tidak berasal dari Dwell&Co.");
        }
        $labels = [];
        $a = $db->query("SELECT products_options_values FROM orders_products_attributes WHERE orders_products_id = " . (int) $line['orders_products_id']);
        while ($row = $a->fetch_assoc()) { $labels[] = $row['products_options_values']; }

        $prod = dwellco_api('GET', "$medusa/store/products/$medusaProductId?region_id=$regionId&fields=" . rawurlencode('*variants,*variants.options'), $pk)['product'];
        $variantId = null;
        foreach ($prod['variants'] as $v) {
            $values = array_map(static fn($x) => $x['value'], $v['options'] ?? []);
            if (!$labels || !array_diff($labels, array_merge($values, [$v['title']]))) { $variantId = $v['id']; break; }
        }
        $variantId = $variantId ?? ($prod['variants'][0]['id'] ?? null);
        if (!$variantId) {
            throw new RuntimeException("Produk {$prod['title']} tidak punya varian.");
        }
        $items[] = ['variant_id' => $variantId, 'quantity' => (int) $line['products_quantity']];
    }

    $names = explode(' ', trim($o['delivery_name'] ?: $o['customers_name']), 2);
    $cart = dwellco_api('POST', "$medusa/store/carts", $pk, [
        'region_id' => $regionId,
        'email' => $o['customers_email_address'],
        'metadata' => ['source' => 'oscommerce', 'oscommerce_order_id' => (string) $oscOrderId],
    ])['cart'];
    foreach ($items as $it) {
        dwellco_api('POST', "$medusa/store/carts/{$cart['id']}/line-items", $pk, $it);
    }
    dwellco_api('POST', "$medusa/store/carts/{$cart['id']}", $pk, ['shipping_address' => [
        'first_name' => $names[0] ?: 'Pelanggan',
        'last_name' => $names[1] ?? '-',
        'address_1' => $o['delivery_street_address'] ?: '-',
        'city' => $o['delivery_city'] ?: '-',
        'province' => $o['delivery_state'] ?: '',
        'postal_code' => $o['delivery_postcode'] ?: '00000',
        'country_code' => 'id',
        'phone' => $o['customers_telephone'] ?: '0',
    ]]);

    // Satu metode kirim termurah per profil pengiriman.
    $opts = dwellco_api('GET', "$medusa/store/shipping-options?cart_id={$cart['id']}", $pk)['shipping_options'] ?? [];
    $best = [];
    foreach ($opts as $opt) {
        $pid = $opt['shipping_profile_id'] ?? 'x';
        if (!isset($best[$pid]) || ($opt['amount'] ?? 0) < ($best[$pid]['amount'] ?? PHP_INT_MAX)) { $best[$pid] = $opt; }
    }
    foreach ($best as $opt) {
        dwellco_api('POST', "$medusa/store/carts/{$cart['id']}/shipping-methods", $pk, ['option_id' => $opt['id']]);
    }

    $pc = dwellco_api('POST', "$medusa/store/payment-collections", $pk, ['cart_id' => $cart['id']])['payment_collection'];
    dwellco_api('POST', "$medusa/store/payment-collections/{$pc['id']}/payment-sessions", $pk, ['provider_id' => 'pp_system_default']);
    $done = dwellco_api('POST', "$medusa/store/carts/{$cart['id']}/complete", $pk, []);
    if (($done['type'] ?? '') !== 'order') {
        throw new RuntimeException('Keranjang tidak selesai menjadi order: ' . json_encode($done['error'] ?? $done));
    }
    return $done['order']['id'];
}

/** Kirim semua pesanan yang belum terkirim; kembalikan [berhasil, gagal]. */
function dwellco_push_pending(mysqli $db, bool $verbose = false): array
{
    $db->query("CREATE TABLE IF NOT EXISTS dwellco_sync_orders (osc_order_id INT PRIMARY KEY, medusa_order_id VARCHAR(64) NULL, status VARCHAR(16) NOT NULL, error TEXT NULL, synced_at DATETIME NOT NULL)");
    $ok = $fail = 0;
    $res = $db->query("SELECT o.orders_id FROM orders o LEFT JOIN dwellco_sync_orders s ON s.osc_order_id=o.orders_id WHERE s.osc_order_id IS NULL OR s.status='failed' ORDER BY o.orders_id");
    foreach ($res->fetch_all(MYSQLI_NUM) as [$id]) {
        try {
            $mid = dwellco_push_order($db, (int) $id);
            $st = $db->prepare("REPLACE INTO dwellco_sync_orders VALUES (?,?,'sent',NULL,NOW())");
            $st->bind_param('is', $id, $mid);
            $st->execute();
            $ok++;
            if ($verbose) echo "Pesanan #$id -> $mid\n";
        } catch (Throwable $e) {
            $st = $db->prepare("REPLACE INTO dwellco_sync_orders VALUES (?,NULL,'failed',?,NOW())");
            $msg = $e->getMessage();
            $st->bind_param('is', $id, $msg);
            $st->execute();
            $fail++;
            if ($verbose) echo "Pesanan #$id GAGAL: $msg\n";
        }
    }
    return [$ok, $fail];
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $db = new mysqli(dwellco_cfg('OSC_DB_HOST', 'localhost'), dwellco_cfg('OSC_DB_USER', 'root'), dwellco_cfg('OSC_DB_PASS', ''), dwellco_cfg('OSC_DB_NAME', 'oscommerce_db'));
    $db->set_charset('utf8mb4');
    [$ok, $fail] = dwellco_push_pending($db, true);
    echo "Terkirim: $ok, gagal: $fail\n";
}
