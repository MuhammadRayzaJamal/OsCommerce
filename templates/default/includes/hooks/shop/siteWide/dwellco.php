<?php
/**
 * Hook tampilan BilRay Atelier untuk osCommerce Phoenix (gaya editorial elegan):
 * bar pengumuman, header dengan logo di tengah, navigasi kategori, beranda editorial
 * (hero, kategori bergambar, koleksi dengan tab), favorit (disimpan di browser),
 * mode terang/gelap, pita iklan mitra.
 * Iklan diatur di iklan.json (folder ini).
 */
if (!function_exists('dw_tanggal')) {
  /** "2026-10-17 20:32:00" -> "17 Okt 2026, 20.32" */
  function dw_tanggal($dt) {
    $t = strtotime((string)$dt);
    if (!$t) { return ''; }
    $b = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('j', $t) . ' ' . $b[(int)date('n', $t)] . ' ' . date('Y, H.i', $t);
  }
}

class hook_shop_siteWide_dwellco {

  private function dir() { return DIR_FS_CATALOG . 'ext/dwellco/tema/'; }

  private function is_home() {
    return basename($_SERVER['SCRIPT_NAME']) === 'index.php'
      && empty($_GET['cPath']) && empty($_GET['manufacturers_id']);
  }

  private function link($page, $params = '') { return tep_href_link($page, $params); }

  /** Nomor WhatsApp toko dari STORE_PHONE (Konfigurasi > My Store) dalam format internasional: 0857… -> 62857… */
  private function wa_number() { return preg_replace('/^0/', '62', preg_replace('/\D/', '', (string)STORE_PHONE)); }

  private function categories() {
    global $languages_id;
    $out = [];
    $q = tep_db_query("SELECT c.categories_id, cd.categories_name, (SELECT p.products_image FROM products p JOIN products_to_categories pc ON pc.products_id = p.products_id WHERE pc.categories_id = c.categories_id AND p.products_status = 1 ORDER BY p.products_id LIMIT 1) AS img FROM categories c JOIN categories_description cd ON cd.categories_id = c.categories_id AND cd.language_id = " . (int)$languages_id . " WHERE c.parent_id = 0 ORDER BY c.sort_order, cd.categories_name");
    while ($r = tep_db_fetch_array($q)) { $out[] = $r; }
    return $out;
  }

  /** Kota toko dari STORE_ADDRESS (baris pertama yang bukan nama toko / "CP:"). */
  private function city() {
    foreach (preg_split('/\r\n|\r|\n/', (string)STORE_ADDRESS) as $l) {
      $l = trim($l);
      if ($l !== '' && $l !== STORE_NAME && stripos($l, 'CP:') !== 0) { return preg_replace('/,.*$/', '', $l); }
    }
    return 'Indonesia';
  }

  private function card($p, $cat = 0) {
    global $currencies;
    $href = $this->link('product_info.php', 'products_id=' . (int)$p['products_id']);
    $rate = tep_get_tax_rate($p['products_tax_class_id']);
    $special = tep_get_products_special_price($p['products_id']);
    $price = $special
      ? '<span class="dw-price">' . $currencies->display_price($special, $rate) . '</span> <s class="dw-old">' . $currencies->display_price($p['products_price'], $rate) . '</s>'
      : '<span class="dw-price">' . $currencies->display_price($p['products_price'], $rate) . '</span>';
    $disc = $special ? '<span class="dw-badge">-' . round((1 - $special / $p['products_price']) * 100) . '%</span>' : '';
    $save = $special ? '<span class="dw-save">Hemat ' . $currencies->display_price($p['products_price'] - $special, $rate) . '</span>' : '';
    $sold = (int)($p['products_ordered'] ?? 0);
    $meta = '<p class="dw-card-meta">' . ($sold > 0 ? '<span>Terjual ' . $sold . '</span>' : '<span>Baru</span>') . '<span><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($this->city()) . '</span></p>';
    $name = htmlspecialchars($p['products_name']);
    $disc .= $this->stock_badge($p['products_quantity'] ?? null);
    $catName = !empty($p['cat_name']) ? '<span class="dw-card-eyebrow">' . htmlspecialchars($p['cat_name']) . '</span>' : '';
    return '<a class="dw-card" href="' . $href . '" data-id="' . (int)$p['products_id'] . '" data-cat="' . (int)$cat . '"><div class="dw-card-img"><img loading="lazy" decoding="async" src="' . htmlspecialchars('images/' . $p['products_image']) . '" alt="' . $name . '">' . $disc
      . '</div><div class="dw-card-body">' . $catName . '<p class="dw-card-title">' . $name . '</p><p class="dw-card-price">' . $price . '</p>' . $save . $meta . '</div></a>';
  }

  /** "Sisa N" bila stok <= STOCK_REORDER_LEVEL, "Stok habis" bila 0. */
  private function stock_badge($qty) {
    if ($qty === null) { return ''; }
    $qty = (int)$qty;
    if ($qty <= 0) { return '<span class="dw-stock out">Stok habis</span>'; }
    return $qty <= (int)STOCK_REORDER_LEVEL ? '<span class="dw-stock">Sisa ' . $qty . '</span>' : '';
  }

  /** Produk serupa: kategori yang sama dulu (terlaris, lalu terbaru), sisanya produk terlaris lain. */
  private function related($id, $limit = 4) {
    global $languages_id;
    $cat = tep_db_fetch_array(tep_db_query("SELECT MIN(categories_id) c FROM products_to_categories WHERE products_id = " . (int)$id));
    $cat = (int)($cat['c'] ?? 0);
    $q = tep_db_query("SELECT p.products_id, p.products_image, p.products_price, p.products_tax_class_id, p.products_quantity, p.products_ordered, pd.products_name,
        (SELECT MIN(p2c.categories_id) FROM products_to_categories p2c WHERE p2c.products_id = p.products_id) AS cat,
        (SELECT cd.categories_name FROM products_to_categories p2c JOIN categories_description cd ON cd.categories_id = p2c.categories_id AND cd.language_id = " . (int)$languages_id . " WHERE p2c.products_id = p.products_id ORDER BY p2c.categories_id LIMIT 1) AS cat_name,
        EXISTS (SELECT 1 FROM products_to_categories x WHERE x.products_id = p.products_id AND x.categories_id = " . $cat . ") AS same
      FROM products p JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = " . (int)$languages_id . "
      WHERE p.products_status = 1 AND p.products_id <> " . (int)$id . "
      ORDER BY same DESC, p.products_ordered DESC, p.products_date_added DESC, p.products_id DESC LIMIT " . (int)$limit);
    $out = '';
    while ($p = tep_db_fetch_array($q)) { $out .= $this->card($p, $p['cat']); }
    return $out;
  }

  /** Akhir promo per produk (ms sejak epoch) untuk hitung mundur; diskon tanpa tanggal berakhir tidak ikut. */
  private function promo_ends() {
    $out = [];
    $q = tep_db_query("SELECT s.products_id, UNIX_TIMESTAMP(s.expires_date) t FROM specials s JOIN products p ON p.products_id = s.products_id AND p.products_status = 1 WHERE s.status = 1 AND s.expires_date IS NOT NULL AND s.expires_date > NOW()");
    while ($r = tep_db_fetch_array($q)) { $out[(int)$r['products_id']] = (int)$r['t'] * 1000; }
    return (object)$out;
  }

  /** Gratis ongkir (bawaan Phoenix, ot_shipping): batas, isi keranjang, dan tarif tetap. null bila tidak aktif. */
  private function ship_info() {
    global $cart;
    if (!defined('MODULE_ORDER_TOTAL_SHIPPING_FREE_SHIPPING') || MODULE_ORDER_TOTAL_SHIPPING_FREE_SHIPPING !== 'True') { return null; }
    return ['over' => (float)MODULE_ORDER_TOTAL_SHIPPING_FREE_SHIPPING_OVER, 'total' => is_object($cart) ? (float)$cart->show_total() : 0, 'fee' => defined('MODULE_SHIPPING_FLAT_COST') ? (float)MODULE_SHIPPING_FLAT_COST : 0];
  }

  /** Status kupon untuk kotak kupon di halaman konfirmasi checkout (pesan hanya ditampilkan sekali). */
  private function coupon_state() {
    if (basename($_SERVER['SCRIPT_NAME']) !== 'checkout_confirmation.php' || !isset($_SESSION['customer_id'])) { return null; }
    $msg = $_SESSION['dw_coupon_msg'] ?? null;
    unset($_SESSION['dw_coupon_msg']);
    return ['code' => $_SESSION['dw_coupon'] ?? null, 'msg' => $msg, 'token' => $_SESSION['sessiontoken'], 'action' => tep_href_link('dw_kupon.php')];
  }

  /** Nama depan pelanggan yang masuk dan nomor pesanan terakhirnya (untuk halaman akun & sukses checkout). */
  private function user_info() {
    if (!isset($_SESSION['customer_id'])) { return null; }
    $c = tep_db_fetch_array(tep_db_query("SELECT customers_firstname FROM customers WHERE customers_id = " . (int)$_SESSION['customer_id']));
    $o = tep_db_fetch_array(tep_db_query("SELECT MAX(orders_id) id FROM orders WHERE customers_id = " . (int)$_SESSION['customer_id']));
    return ['name' => $c['customers_firstname'] ?? '', 'last_order' => (int)($o['id'] ?? 0)];
  }

  /** $order: new | cheap */
  private function products($order, $limit) {
    global $languages_id;
    $by = ['new' => 'p.products_date_added DESC, p.products_id DESC', 'cheap' => 'p.products_price ASC, p.products_id ASC', 'best' => 'p.products_ordered DESC, p.products_id ASC', 'sale' => 'p.products_ordered DESC, p.products_id ASC'][$order];
    $extra = $order === 'sale' ? " AND EXISTS (SELECT 1 FROM specials sp WHERE sp.products_id = p.products_id AND sp.status = 1 AND (sp.expires_date IS NULL OR sp.expires_date > NOW()))" : '';
    $out = '';
    $q = tep_db_query("SELECT p.products_id, p.products_image, p.products_price, p.products_tax_class_id, p.products_quantity, p.products_ordered, pd.products_name,
        (SELECT MIN(p2c.categories_id) FROM products_to_categories p2c WHERE p2c.products_id = p.products_id) AS cat,
        (SELECT cd.categories_name FROM products_to_categories p2c JOIN categories_description cd ON cd.categories_id = p2c.categories_id AND cd.language_id = " . (int)$languages_id . " WHERE p2c.products_id = p.products_id ORDER BY p2c.categories_id LIMIT 1) AS cat_name
      FROM products p JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = " . (int)$languages_id . "
      WHERE p.products_status = 1" . $extra . " ORDER BY " . $by . " LIMIT " . (int)$limit);
    while ($p = tep_db_fetch_array($q)) { $out .= $this->card($p, $p['cat']); }
    return $out;
  }

  /** Isi halaman Semua Produk (semua_produk.php): filter kategori, urutan, grid kartu. */
  public function catalog() {
    global $languages_id;
    $cat = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
    $sorts = ['terbaru' => ['Terbaru', 'p.products_date_added DESC, p.products_id DESC'], 'termurah' => ['Harga terendah', 'p.products_price ASC'], 'termahal' => ['Harga tertinggi', 'p.products_price DESC'], 'nama' => ['Nama A–Z', 'pd.products_name ASC']];
    $sort = isset($_GET['urut'], $sorts[$_GET['urut']]) ? $_GET['urut'] : 'terbaru';
    $where = $cat ? ' AND EXISTS (SELECT 1 FROM products_to_categories x WHERE x.products_id = p.products_id AND x.categories_id = ' . $cat . ')' : '';
    $q = tep_db_query("SELECT p.products_id, p.products_image, p.products_price, p.products_tax_class_id, p.products_quantity, p.products_ordered, pd.products_name,
        (SELECT MIN(p2c.categories_id) FROM products_to_categories p2c WHERE p2c.products_id = p.products_id) AS cat,
        (SELECT cd.categories_name FROM products_to_categories p2c JOIN categories_description cd ON cd.categories_id = p2c.categories_id AND cd.language_id = " . (int)$languages_id . " WHERE p2c.products_id = p.products_id ORDER BY p2c.categories_id LIMIT 1) AS cat_name
      FROM products p JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = " . (int)$languages_id . "
      WHERE p.products_status = 1" . $where . " ORDER BY " . $sorts[$sort][1]);
    $cards = ''; $n = 0;
    while ($p = tep_db_fetch_array($q)) { $cards .= $this->card($p, $p['cat']); $n++; }

    $catName = 'Semua produk';
    $chips = '<a class="dw-chip' . ($cat ? '' : ' on') . '" href="' . $this->link('semua_produk.php', 'urut=' . $sort) . '">Semua</a>';
    foreach ($this->categories() as $c) {
      $on = $cat === (int)$c['categories_id'];
      if ($on) { $catName = $c['categories_name']; }
      $chips .= '<a class="dw-chip' . ($on ? ' on' : '') . '" href="' . $this->link('semua_produk.php', 'kategori=' . (int)$c['categories_id'] . '&urut=' . $sort) . '">' . htmlspecialchars($c['categories_name']) . '</a>';
    }
    $opts = '';
    foreach ($sorts as $k => $s) { $opts .= '<option value="' . $k . '"' . ($k === $sort ? ' selected' : '') . '>' . $s[0] . '</option>'; }
    $form = '<form class="dw-sort" method="get" action="' . $this->link('semua_produk.php') . '">' . ($cat ? '<input type="hidden" name="kategori" value="' . $cat . '">' : '')
      . '<label for="dw-urut">Urutkan</label><select id="dw-urut" name="urut" onchange="this.form.submit()">' . $opts . '</select><noscript><button type="submit">Terapkan</button></noscript></form>';

    return '<div class="dw-catalog"><div class="dw-cat-hero"><span class="dw-eyebrow">Katalog BilRay Atelier</span><h1>' . htmlspecialchars($catName) . '</h1>'
      . '<p>' . $n . ' tas pilihan untuk kerja, kuliah, dan bepergian.</p></div>'
      . '<div class="dw-toolbar"><div class="dw-chips">' . $chips . '</div>' . $form . '</div>'
      . ($n ? '<div class="dw-grid">' . $cards . '</div>' : '<div class="dw-empty-state"><i class="fas fa-search"></i><h2>Belum ada produk</h2><p>Coba pilih kategori lain.</p><a class="dw-btn" href="' . $this->link('semua_produk.php') . '">Lihat semua produk</a></div>')
      . '</div>';
  }

  /**
   * Isi halaman Cek Pesanan (cek_pesanan.php): nomor pesanan + email, atau langsung bila pesanan milik pelanggan yang masuk.
   * Gagal maksimal 5 kali per IP dalam 15 menit (dicatat di action_recorder, module dw_cek_pesanan).
   * Tidak menampilkan alamat lengkap, telepon, atau email; hanya kota tujuan.
   */
  public function track() {
    global $languages_id, $currencies;
    $ip = tep_get_ip_address();
    $no = (int)($_POST['no'] ?? $_GET['no'] ?? 0);
    $email = trim((string)($_POST['email'] ?? ''));
    $msg = ''; $order = null;

    $fails = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM action_recorder WHERE module = 'dw_cek_pesanan' AND identifier = '" . tep_db_input($ip) . "' AND success = 0 AND date_added > DATE_SUB(NOW(), INTERVAL 15 MINUTE)"));
    $blocked = (int)$fails['n'] >= 5;
    $mine = isset($_SESSION['customer_id']) && $no > 0 && !isset($_POST['email']);
    $posted = isset($_POST['no']) && isset($_POST['formid']) && $_POST['formid'] === $_SESSION['sessiontoken'];

    if ($blocked && ($posted || $mine)) {
      $msg = 'Terlalu banyak percobaan. Silakan coba lagi dalam 15 menit.';
    } elseif ($posted || $mine) {
      $where = $mine && !$posted
        ? "orders_id = " . $no . " AND customers_id = " . (int)$_SESSION['customer_id']
        : "orders_id = " . $no . " AND LOWER(customers_email_address) = '" . tep_db_input(strtolower(tep_db_prepare_input($email))) . "'";
      $order = ($no > 0 && ($mine || filter_var($email, FILTER_VALIDATE_EMAIL))) ? tep_db_fetch_array(tep_db_query("SELECT orders_id, date_purchased, orders_status, payment_method, delivery_city, delivery_state, currency, currency_value FROM orders WHERE " . $where)) : null;
      if ($posted) {
        tep_db_perform('action_recorder', ['module' => 'dw_cek_pesanan', 'user_id' => (int)($_SESSION['customer_id'] ?? 0), 'user_name' => '', 'identifier' => $ip, 'success' => $order ? 1 : 0, 'date_added' => 'now()']);
      }
      if (!$order) { $msg = 'Pesanan tidak ditemukan. Periksa kembali nomor pesanan dan email yang Anda pakai saat memesan.'; }
    }

    $h = '<div class="dw-track"><div class="dw-cat-hero"><span class="dw-eyebrow">Layanan</span><h1>Cek status pesanan</h1>'
      . '<p>Masukkan nomor pesanan dan email yang Anda pakai saat memesan. Nomor pesanan ada di halaman konfirmasi dan email pesanan.</p></div>';

    if ($order) {
      $statuses = [];
      $q = tep_db_query("SELECT orders_status_id, orders_status_name FROM orders_status WHERE language_id = " . (int)$languages_id . " AND public_flag = 1 ORDER BY orders_status_id");
      while ($s = tep_db_fetch_array($q)) { $statuses[(int)$s['orders_status_id']] = $s['orders_status_name']; }
      $hist = [];
      $q = tep_db_query("SELECT orders_status_id, date_added, customer_notified, comments FROM orders_status_history WHERE orders_id = " . (int)$order['orders_id'] . " ORDER BY date_added, orders_status_history_id");
      while ($r = tep_db_fetch_array($q)) { if (isset($statuses[(int)$r['orders_status_id']])) { $hist[] = $r; } }
      $cur = (int)$order['orders_status'];
      $reached = [];
      foreach ($hist as $r) { $reached[(int)$r['orders_status_id']] = $r['date_added']; }

      $steps = '';
      foreach ($statuses as $id => $name) {
        $cls = $id === $cur ? 'on' : ($id < $cur ? 'done' : '');
        $when = isset($reached[$id]) ? '<small>' . htmlspecialchars(dw_tanggal($reached[$id])) . '</small>' : '';
        $steps .= '<li class="' . $cls . '"><span class="dw-step-dot"></span><b>' . htmlspecialchars($name) . '</b>' . $when . '</li>';
      }
      $notes = '';
      foreach ($hist as $k => $r) {
        if ((int)$r['customer_notified'] === 1 && trim((string)$r['comments']) !== '') {
          // baris riwayat pertama berisi catatan yang ditulis pembeli saat checkout
          $who = $k === 0 ? 'Catatan Anda' : 'Dari BilRay Atelier';
          $notes .= '<li><small>' . $who . ' &middot; ' . htmlspecialchars(dw_tanggal($r['date_added'])) . '</small><p>' . nl2br(htmlspecialchars(trim($r['comments']))) . '</p></li>';
        }
      }
      $items = '';
      $q = tep_db_query("SELECT products_name, products_quantity, final_price, products_tax FROM orders_products WHERE orders_id = " . (int)$order['orders_id']);
      while ($p = tep_db_fetch_array($q)) {
        $line = tep_add_tax($p['final_price'], $p['products_tax']) * $p['products_quantity'];
        $items .= '<li><span>' . htmlspecialchars($p['products_name']) . ' <em>&times; ' . (int)$p['products_quantity'] . '</em></span><span>' . $currencies->format($line, true, $order['currency'], $order['currency_value']) . '</span></li>';
      }
      $totals = '';
      $q = tep_db_query("SELECT title, text, class FROM orders_total WHERE orders_id = " . (int)$order['orders_id'] . " ORDER BY sort_order");
      while ($t = tep_db_fetch_array($q)) {
        $totals .= '<li class="' . ($t['class'] === 'ot_total' ? 'dw-total' : '') . '"><span>' . htmlspecialchars(rtrim(strip_tags($t['title']), ':')) . '</span><span>' . strip_tags($t['text']) . '</span></li>';
      }
      $city = trim($order['delivery_city'] . ($order['delivery_state'] ? ', ' . $order['delivery_state'] : ''));

      $h .= '<div class="dw-track-card"><div class="dw-track-head"><div><span class="dw-eyebrow">Pesanan</span><h2>#' . (int)$order['orders_id'] . '</h2></div>'
        . '<span class="dw-pill">' . htmlspecialchars($statuses[$cur] ?? '-') . '</span></div>'
        . '<dl class="dw-track-meta"><div><dt>Tanggal pesan</dt><dd>' . htmlspecialchars(dw_tanggal($order['date_purchased'])) . '</dd></div>'
        . '<div><dt>Pembayaran</dt><dd>' . htmlspecialchars(strip_tags($order['payment_method'])) . '</dd></div>'
        . '<div><dt>Dikirim ke</dt><dd>' . htmlspecialchars($city ?: '-') . '</dd></div></dl>'
        . '<ol class="dw-steps">' . $steps . '</ol>'
        . ($notes ? '<div class="dw-track-sec"><h3>Catatan</h3><ul class="dw-notes">' . $notes . '</ul></div>' : '')
        . '<div class="dw-track-sec"><h3>Barang</h3><ul class="dw-lines">' . $items . '</ul><ul class="dw-lines dw-totals">' . $totals . '</ul></div>'
        . '<p class="dw-track-help">Ada pertanyaan tentang pesanan ini? <a href="' . $this->link('contact_us.php') . '">Hubungi kami</a>.</p></div>'
        . '<p class="dw-track-again"><a class="dw-link" href="' . $this->link('cek_pesanan.php') . '">Cek pesanan lain <i class="fas fa-arrow-right"></i></a></p>';
    } else {
      $h .= '<div class="dw-track-form">' . ($msg ? '<div class="alert alert-danger" role="alert">' . htmlspecialchars($msg) . '</div>' : '')
        . tep_draw_form('dw_track', $this->link('cek_pesanan.php'), 'post', '', true)
        . '<div class="form-group"><label for="dw-no">Nomor pesanan</label><input class="form-control" id="dw-no" name="no" inputmode="numeric" pattern="[0-9]*" required placeholder="Contoh: 12" value="' . ($no ?: '') . '"></div>'
        . '<div class="form-group"><label for="dw-email">Email</label><input class="form-control" id="dw-email" type="email" name="email" required autocomplete="email" placeholder="nama@email.com" value="' . htmlspecialchars($email) . '"></div>'
        . '<button class="dw-btn btn-block" type="submit"' . ($blocked ? ' disabled' : '') . '><i class="fas fa-search"></i> Cek pesanan</button></form>'
        . (isset($_SESSION['customer_id']) ? '<p class="dw-track-help">Sudah masuk? Semua pesanan Anda ada di <a href="' . $this->link('account_history.php') . '">Riwayat pesanan</a>.</p>' : '<p class="dw-track-help">Punya akun? <a href="' . $this->link('login.php') . '">Masuk</a> untuk melihat semua pesanan Anda.</p>')
        . '</div>';
    }
    return $h . '</div>';
  }

  function listen_injectSiteStart() {
    $css = @file_get_contents($this->dir() . 'dwellco.css') . @file_get_contents($this->dir() . 'bilray.css');
    $init = "try{var p=localStorage.getItem('dw-theme')||'auto',d=p==='dark'||(p==='auto'&&window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches);document.documentElement.classList.toggle('dark',d);document.documentElement.style.colorScheme=d?'dark':'light'}catch(e){}";
    $fonts = '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
      . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">';
    return $fonts . '<link rel="icon" type="image/svg+xml" href="images/bilray-icon.svg"><script>' . $init . '</script><style id="dwellco-theme">' . $css . '</style>' . PHP_EOL;
  }

  function listen_injectBodyStart() {
    global $cart;
    $page = preg_replace('/[^a-z0-9_]/', '', basename($_SERVER['SCRIPT_NAME'], '.php'));
    $js = "document.body.classList.add('dw-p-" . $page . "');" . ($this->is_home() ? "document.body.classList.add('dw-home');" : '');
    $n = is_object($cart) ? (int)$cart->count_contents() : 0;
    $in = isset($_SESSION['customer_id']);
    $cPath = isset($_GET['cPath']) ? (int)$_GET['cPath'] : 0;

    $cats = '';
    foreach ($this->categories() as $c) {
      $on = $cPath === (int)$c['categories_id'] ? ' class="on"' : '';
      $cats .= '<a' . $on . ' href="' . $this->link('index.php', 'cPath=' . (int)$c['categories_id']) . '">' . htmlspecialchars($c['categories_name']) . '</a>';
    }
    $all = '<a href="' . $this->link('semua_produk.php') . '">Semua produk</a>';

    $icons = '<button type="button" class="dw-ico" id="dw-search-toggle" aria-label="Cari"><i class="fas fa-search"></i></button>'
      . '<a class="dw-ico" href="' . $this->link('wishlist.php') . '" aria-label="Favorit"><i class="far fa-heart"></i><b class="dw-count" id="dw-fav-count"></b></a>'
      . '<a class="dw-ico" href="' . $this->link($in ? 'account.php' : 'login.php') . '" aria-label="' . ($in ? 'Akun saya' : 'Masuk') . '"><i class="far fa-user"></i></a>'
      . '<a class="dw-ico" href="' . $this->link('shopping_cart.php') . '" aria-label="Keranjang"><i class="fas fa-shopping-bag"></i>' . ($n ? '<b class="dw-count">' . $n . '</b>' : '') . '</a>';

    $left = '<button type="button" class="dw-ico dw-burger" id="dw-menu-toggle" aria-label="Menu"><i class="fas fa-bars"></i></button>'
      . '<nav class="dw-head-links">' . $all . '<a href="' . $this->link('products_new.php') . '">Terbaru</a><a href="' . $this->link('specials.php') . '">Promo</a><a href="' . $this->link('contact_us.php') . '">Hubungi kami</a></nav>';

    $logo = '<a class="dw-brand" href="' . $this->link('index.php') . '"><img src="images/bilray-mark.svg" alt="" width="44" height="44"><span><b>BilRay</b><small>Atelier</small></span></a>';

    $acct = $in
      ? '<a href="' . $this->link('account.php') . '">Akun saya</a><a href="' . $this->link('account_history.php') . '">Pesanan</a><a href="' . $this->link('address_book.php') . '">Alamat</a><a href="' . $this->link('logoff.php') . '">Keluar</a>'
      : '<a href="' . $this->link('login.php') . '">Masuk</a><a href="' . $this->link('create_account.php') . '">Daftar</a>';

    return '<script>' . $js . '</script>'
      . '<div class="dw-announce"><span>Bayar di tempat (COD) untuk setiap pesanan</span><span class="dw-sep">·</span>' . (($si = $this->ship_info()) ? '<span>Gratis ongkir belanja min. ' . $GLOBALS['currencies']->format($si['over']) . '</span>' : '<span>Tas pilihan, dijahit dengan teliti</span>') . '<span class="dw-sep">·</span><a href="https://wa.me/' . $this->wa_number() . '" target="_blank" rel="noopener">Tanya via WhatsApp</a></div>'
      . '<header class="dw-header"><div class="dw-head-in"><div class="dw-head-left">' . $left . '</div>' . $logo
      . '<form class="dw-searchbar" id="dw-searchbar" action="' . $this->link('advanced_search_result.php') . '" method="get" role="search"><i class="fas fa-search"></i><input type="search" name="keywords" placeholder="Cari tas, misalnya tote, sling, ransel…" aria-label="Cari produk" required><button type="submit">Cari</button></form>'
      . '<div class="dw-head-right">' . $icons . '</div></div>'
      . '<nav class="dw-catnav" id="dw-catnav"><div class="dw-catnav-in">' . $all . $cats . '<span class="dw-catnav-acct">' . $acct . '</span></div></nav></header>';
  }


  /** Halaman produk bergaya marketplace: galeri + varian (opsi produk Phoenix) + kotak beli + spesifikasi + deskripsi. */
  private function pdp() {
    global $languages_id, $currencies, $messageStack;
    $pid = (int)($_GET['products_id'] ?? 0);
    if ($pid < 1) { return ''; }
    $L = (int)$languages_id;
    $p = tep_db_fetch_array(tep_db_query("SELECT p.products_id, p.products_image, p.products_price, p.products_tax_class_id, p.products_quantity, p.products_ordered, pd.products_name, pd.products_description
      FROM products p JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = " . $L . " WHERE p.products_id = " . $pid . " AND p.products_status = 1"));
    if (!$p) { return ''; }

    $rate = tep_get_tax_rate($p['products_tax_class_id']);
    $special = tep_get_products_special_price($pid);
    $base = (int)round(tep_add_tax($special ? $special : $p['products_price'], $rate));
    $old = $special ? (int)round(tep_add_tax($p['products_price'], $rate)) : 0;
    $name = htmlspecialchars($p['products_name']);
    $city = $this->city();

    $cat = tep_db_fetch_array(tep_db_query("SELECT cd.categories_id, cd.categories_name FROM products_to_categories pc JOIN categories_description cd ON cd.categories_id = pc.categories_id AND cd.language_id = " . $L . " WHERE pc.products_id = " . $pid . " LIMIT 1"));
    $hasVi = tep_db_num_rows(tep_db_query("SHOW TABLES LIKE 'dw_variant_images'")) > 0;
    $hasSp = tep_db_num_rows(tep_db_query("SHOW TABLES LIKE 'dw_product_specs'")) > 0;

    // opsi / varian
    $opts = []; $thumbs = [];
    $q = tep_db_query("SELECT po.products_options_id oid, po.products_options_name oname, pov.products_options_values_id vid, pov.products_options_values_name vname, pa.options_values_price price, pa.price_prefix prefix"
      . ($hasVi ? ", vi.image" : ", NULL AS image")
      . " FROM products_attributes pa
         JOIN products_options po ON po.products_options_id = pa.options_id AND po.language_id = " . $L . "
         JOIN products_options_values pov ON pov.products_options_values_id = pa.options_values_id AND pov.language_id = " . $L
      . ($hasVi ? " LEFT JOIN dw_variant_images vi ON vi.products_id = pa.products_id AND vi.options_values_id = pa.options_values_id" : '')
      . " WHERE pa.products_id = " . $pid . " ORDER BY po.sort_order, po.products_options_id, pa.products_attributes_id");
    while ($r = tep_db_fetch_array($q)) {
      $o = (int)$r['oid'];
      if (!isset($opts[$o])) { $opts[$o] = ['name' => $r['oname'], 'vals' => [], 'order' => []]; }
      $opts[$o]['order'][] = (int)$r['vid'];
      $add = (float)$r['price'] * ($r['prefix'] === '-' ? -1 : 1);
      $img = $r['image'] ? 'images/' . $r['image'] : '';
      $opts[$o]['vals'][(int)$r['vid']] = ['n' => $r['vname'], 'add' => (int)round(tep_add_tax($add, $rate)), 'img' => $img];
      if ($img) { $thumbs[$img] = $r['vname']; }
    }
    $main = 'images/' . $p['products_image'];
    if (!$thumbs) { $thumbs[$main] = $p['products_name']; }

    $cfg = ['pid' => $pid, 'name' => $p['products_name'], 'base' => $base, 'old' => $old, 'stock' => (int)$p['products_quantity'],
      'allow' => defined('STOCK_ALLOW_CHECKOUT') && STOCK_ALLOW_CHECKOUT === 'true', 'opts' => (object)$opts, 'main' => $main,
      'wa' => $this->wa_number(), 'cart' => $this->link('checkout_shipping.php'), 'url' => $this->link('product_info.php', 'products_id=' . $pid),
      'href' => 'product_info.php?products_id=' . $pid, 'shop' => STORE_NAME];
    $json = htmlspecialchars(json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');

    // spesifikasi
    $specs = '';
    if ($hasSp) {
      $sq = tep_db_query("SELECT label, value FROM dw_product_specs WHERE products_id = " . $pid . " ORDER BY sort_order, spec_id");
      while ($sr = tep_db_fetch_array($sq)) { $specs .= '<div class="dw-spec"><dt>' . htmlspecialchars($sr['label']) . '</dt><dd>' . htmlspecialchars($sr['value']) . '</dd></div>'; }
    }
    $specs = '<div class="dw-spec"><dt>Stok</dt><dd>' . (int)$p['products_quantity'] . '</dd></div>' . $specs;

    // gambar deskripsi (diunggah dari admin: Katalog > Varian & Spesifikasi)
    $dimgs = '';
    if (tep_db_num_rows(tep_db_query("SHOW TABLES LIKE 'dw_desc_images'")) > 0) {
      $dq = tep_db_query("SELECT image FROM dw_desc_images WHERE products_id = " . $pid . " ORDER BY sort_order, img_id");
      while ($dr = tep_db_fetch_array($dq)) { $dimgs .= '<img loading="lazy" decoding="async" src="images/' . htmlspecialchars($dr['image']) . '" alt="' . $name . '">'; }
      if ($dimgs !== '') { $dimgs = '<div class="dw-desc-imgs">' . $dimgs . '</div>'; }
    }

    // ulasan
    $rv = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM reviews WHERE products_id = " . $pid));
    $nrev = (int)($rv['n'] ?? 0);
    $sold = (int)$p['products_ordered'];

    // pesan (mis. "ditambahkan ke keranjang")
    $msg = '';
    if (is_object($messageStack) && $messageStack->size('product_action') > 0) { $msg = '<div class="dw-pdp-msg">' . $messageStack->output('product_action') . '</div>'; }

    $chips = '';
    foreach ($opts as $oid => $o) {
      $chips .= '<div class="dw-opt" data-o="' . $oid . '"><div class="dw-opt-h">' . htmlspecialchars($o['name']) . ': <b class="dw-opt-sel"></b></div><div class="dw-vchips" role="radiogroup" aria-label="' . htmlspecialchars($o['name']) . '">';
      foreach ($o['vals'] as $vid => $v) {
        $thumb = $v['img'] ? '<img src="' . htmlspecialchars($v['img']) . '" alt="" width="28" height="28">' : '';
        $extra = $v['add'] ? '<small>' . ($v['add'] > 0 ? '+' : '−') . $currencies->format(abs($v['add'])) . '</small>' : '';
        $chips .= '<button type="button" class="dw-vchip" role="radio" aria-checked="false" data-o="' . $oid . '" data-v="' . $vid . '">' . $thumb . '<span>' . htmlspecialchars($v['n']) . $extra . '</span></button>';
      }
      $chips .= '</div></div>';
    }

    $tb = '';
    if (count($thumbs) > 1) {
      foreach ($thumbs as $src => $label) { $tb .= '<button type="button" class="dw-thumb" data-src="' . htmlspecialchars($src) . '" aria-label="' . htmlspecialchars($label) . '"><img src="' . htmlspecialchars($src) . '" alt="" width="64" height="64"></button>'; }
      $tb = '<div class="dw-thumbs">' . $tb . '</div>';
    }

    $discBadge = $old ? '<span class="dw-pdp-off">-' . round((1 - $base / max(1, $old)) * 100) . '%</span>' : '';
    $free = ($si = $this->ship_info()) ? ' &bull; Gratis ongkir min. ' . $currencies->format($si['over']) : '';
    $related = $this->related($pid, 10);

    $h = '<div class="dw-pdp" id="dw-pdp" data-cfg="' . $json . '">' . $msg
      . '<nav class="dw-pdp-tabs" aria-label="Bagian halaman"><a href="#ringkasan" class="on">Ringkasan</a><a href="#ulasan">Ulasan</a><a href="#spesifikasi">Spesifikasi</a><a href="#deskripsi">Deskripsi</a>' . ($related ? '<a href="#rekomendasi">Rekomendasi</a>' : '') . '</nav>'
      . '<nav class="dw-crumb" aria-label="Breadcrumb"><a href="' . $this->link('semua_produk.php') . '">Semua produk</a><i class="fas fa-chevron-right"></i>' . ($cat ? '<a href="' . $this->link('index.php', 'cPath=' . (int)$cat['categories_id']) . '">' . htmlspecialchars($cat['categories_name']) . '</a><i class="fas fa-chevron-right"></i>' : '') . '<span>' . $name . '</span></nav>'
      . '<div class="dw-pdp-grid" id="ringkasan">'
      // galeri
      . '<section class="dw-pdp-gallery"><div class="dw-pdp-main"><img id="dw-pdp-img" src="' . htmlspecialchars($main) . '" alt="' . $name . '">' . $discBadge . '</div>' . $tb . '</section>'
      // info
      . '<section class="dw-pdp-info">'
      . '<div class="dw-pdp-price"><strong id="dw-pdp-now"></strong><s id="dw-pdp-old"></s></div>'
      . '<h1 class="dw-pdp-title">' . $name . '</h1>'
      . '<p class="dw-pdp-meta"><span><i class="fas fa-star"></i> ' . ($nrev ? $nrev . ' ulasan' : 'Belum ada ulasan') . '</span>' . ($sold ? '<span>Terjual ' . $sold . '</span>' : '') . '<span><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($city) . '</span></p>'
      . $chips
      . '<div class="dw-ship"><i class="fas fa-truck"></i><div><b>Dikirim dari ' . htmlspecialchars($city) . '</b><span>Kurir mitra seluruh Indonesia &bull; Bayar di tempat (COD)' . $free . '</span></div></div>'
      . '<section class="dw-pdp-sec" id="ulasan"><h2>Ulasan</h2>' . ($nrev ? '<p>' . $nrev . ' ulasan dari pembeli.</p>' : '<p class="dw-muted">Belum ada ulasan. Ulasan pertama datang dari pembeli yang pesanannya sudah tiba.</p>') . '<a class="dw-link" href="' . $this->link('ext/modules/content/reviews/write.php', 'products_id=' . $pid) . '">Tulis ulasan</a></section>'
      . '<section class="dw-store"><div class="dw-store-logo"><img src="images/bilray-mark.svg" alt="" width="48" height="48"></div><div class="dw-store-t"><b>' . htmlspecialchars(STORE_NAME) . '</b><span><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($city) . ' &bull; Penjual resmi</span></div><a class="btn btn-light btn-sm" href="' . $this->link('semua_produk.php') . '">Kunjungi toko</a></section>'
      . '<section class="dw-pdp-sec" id="spesifikasi"><h2>Tentang produk</h2><dl class="dw-specs">' . $specs . '</dl></section>'
      . '<section class="dw-pdp-sec" id="deskripsi"><h2>Deskripsi</h2><div class="dw-desc" id="dw-desc">' . $dimgs . $p['products_description'] . '</div><button type="button" class="dw-link dw-desc-more" id="dw-desc-more" hidden>Lihat selengkapnya</button></section>'
      . '</section>'
      // kotak beli
      . '<aside class="dw-pdp-buy" aria-label="Pembelian"><h2>Atur jumlah</h2>'
      . '<div class="dw-buy-sum"><img id="dw-buy-img" src="' . htmlspecialchars($main) . '" alt="" width="56" height="56"><div><b id="dw-buy-var">' . $name . '</b><span id="dw-buy-stock"></span></div></div>'
      . '<div class="dw-qty-row"><span>Jumlah</span><div class="dw-qty"><button type="button" id="dw-qty-minus" aria-label="Kurangi">&minus;</button><input id="dw-qty" type="number" inputmode="numeric" min="1" value="1" aria-label="Jumlah"><button type="button" id="dw-qty-plus" aria-label="Tambah">+</button></div></div>'
      . '<div class="dw-sub-row"><span>Subtotal</span><b id="dw-sub"></b></div>'
      . '<div class="dw-buy-btns"><a class="btn btn-light" id="dw-chat" href="#" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><i class="fab fa-whatsapp"></i> Chat</a><button type="button" class="btn btn-light" id="dw-add"><i class="fas fa-shopping-bag"></i> Tambah ke keranjang</button></div>'
      . '<button type="button" class="btn btn-success btn-block" id="dw-now">Beli sekarang</button>'
      . '<div class="dw-buy-mini"><button type="button" id="dw-fav"><i class="far fa-heart"></i> <span>Simpan ke favorit</span></button><button type="button" id="dw-share"><i class="fas fa-share-alt"></i> Bagikan</button></div>'
      . '</aside></div>'
      . ($related ? '<section class="dw-section" id="rekomendasi"><div class="dw-sec-head"><h2>Anda mungkin juga suka</h2><a class="dw-link" href="' . $this->link('semua_produk.php') . '">Lihat semua <i class="fas fa-arrow-right"></i></a></div><div class="dw-rail">' . $related . '</div></section>' : '')
      . '<form id="dw-pdp-form" action="' . tep_href_link('product_info.php', 'products_id=' . $pid . '&action=add_product') . '" method="post" hidden><input type="hidden" name="products_id" value="' . $pid . '"><input type="hidden" name="qty" id="dw-f-qty" value="1"></form>'
      // bar bawah (HP)
      . '<div class="dw-pdp-bar"><a class="btn btn-light" id="dw-chat2" href="#" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><i class="fab fa-whatsapp"></i></a><button type="button" class="btn btn-light" id="dw-add2">Keranjang</button><button type="button" class="btn btn-success" id="dw-now2">Beli sekarang</button></div>'
      . '</div>';
    return $h;
  }

  function listen_injectBodyContentStart() {
    if (basename($_SERVER['SCRIPT_NAME']) === 'product_info.php') { return $this->pdp(); }
    if (!$this->is_home()) { return ''; }
    global $currencies;
    $cats = $this->categories();
    $wa = $this->wa_number();

    $r = tep_db_fetch_array(tep_db_query("SELECT MAX(ROUND((1 - s.specials_new_products_price / p.products_price) * 100)) m FROM specials s JOIN products p ON p.products_id = s.products_id WHERE s.status = 1 AND p.products_status = 1 AND p.products_price > 0"));
    $maxOff = (int)($r['m'] ?? 0);
    $cp = tep_db_fetch_array(tep_db_query("SELECT code, type, amount, min_subtotal FROM dw_coupons WHERE status = 1 AND (expires_at IS NULL OR expires_at > NOW()) ORDER BY coupon_id LIMIT 1"));
    $si = $this->ship_info();

    $h = '<div class="dw-home-block">';

    // pintasan
    $quick = [
      ['account_history.php', 'fas fa-box', 'Pesanan'], ['cek_pesanan.php', 'fas fa-search-location', 'Cek pesanan'],
      ['wishlist.php', 'far fa-heart', 'Favorit'], ['shopping_cart.php', 'fas fa-shopping-bag', 'Keranjang'],
      ['specials.php', 'fas fa-percent', 'Promo'], ['products_new.php', 'fas fa-bolt', 'Terbaru'],
      ['shipping.php', 'fas fa-truck', 'Pengiriman'], ['https://wa.me/' . $wa, 'fab fa-whatsapp', 'Bantuan'],
    ];
    $h .= '<nav class="dw-quick" aria-label="Pintasan">';
    foreach ($quick as $q) {
      $ext = strpos($q[0], 'http') === 0;
      $h .= '<a href="' . ($ext ? $q[0] : $this->link($q[0])) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') . '><i class="' . $q[1] . '"></i><span>' . $q[2] . '</span></a>';
    }
    $h .= '</nav>';

    // banner geser
    $h .= '<section class="dw-banners" aria-label="Promo"><div class="dw-ban-track">';
    $h .= '<a class="dw-ban dw-ban-1" href="' . $this->link('specials.php') . '"><div><small>PROMO</small><h3>' . ($maxOff ? 'Diskon hingga ' . $maxOff . '% untuk tas pilihan' : 'Tas pilihan, harga bersahabat') . '</h3><span class="dw-btn">Belanja sekarang</span></div><img src="images/bilray/hero-tote.svg" alt="" width="170" height="170"></a>';
    $h .= '<a class="dw-ban dw-ban-2" href="' . $this->link('semua_produk.php') . '"><div><small>ONGKIR</small><h3>' . ($si ? 'Gratis ongkir untuk belanja min. ' . $currencies->format($si['over']) : 'Ongkir tarif tetap ke seluruh Indonesia') . '</h3><span class="dw-btn">Lihat koleksi</span></div><img src="images/bilray/hero-sling.svg" alt="" width="170" height="170"></a>';
    if ($cp) {
      $val = $cp['type'] === 'percent' ? rtrim(rtrim(number_format((float)$cp['amount'], 2, '.', ''), '0'), '.') . '%' : $currencies->format((float)$cp['amount']);
      $h .= '<a class="dw-ban dw-ban-3" href="' . $this->link('semua_produk.php') . '"><div><small>KUPON</small><h3>Pakai kode <b>' . htmlspecialchars($cp['code']) . '</b>, diskon ' . $val . ((float)$cp['min_subtotal'] > 0 ? ' min. belanja ' . $currencies->format((float)$cp['min_subtotal']) : '') . '</h3><span class="dw-btn">Mulai belanja</span></div><img src="images/bilray/ransel-kampus-navy.svg" alt="" width="170" height="170"></a>';
    }
    $h .= '</div><button type="button" class="dw-ban-nav prev" aria-label="Sebelumnya"><i class="fas fa-chevron-left"></i></button><button type="button" class="dw-ban-nav next" aria-label="Berikutnya"><i class="fas fa-chevron-right"></i></button></section>';

    // kategori
    $h .= '<section class="dw-section dw-catsec"><div class="dw-sec-head"><h2>Kategori</h2></div><div class="dw-catrow">';
    foreach ($cats as $c) {
      $img = $c['img'] ? '<img loading="lazy" decoding="async" src="images/' . htmlspecialchars($c['img']) . '" alt="">' : '';
      $h .= '<a href="' . $this->link('index.php', 'cPath=' . (int)$c['categories_id']) . '"><span class="dw-cat-img">' . $img . '</span><span class="dw-cat-name">' . htmlspecialchars($c['categories_name']) . '</span></a>';
    }
    $h .= '</div></section>';

    // diskon & terlaris
    $sale = $this->products('sale', 10);
    if ($sale !== '') {
      $h .= '<section class="dw-section"><div class="dw-sec-head"><h2>Sedang diskon</h2><a class="dw-link" href="' . $this->link('specials.php') . '">Lihat semua <i class="fas fa-arrow-right"></i></a></div><div class="dw-rail">' . $sale . '</div></section>';
    }
    $h .= '<section class="dw-section"><div class="dw-sec-head"><h2>Terlaris</h2></div><div class="dw-rail">' . $this->products('best', 10) . '</div></section>';

    // semua produk
    $h .= '<section class="dw-section"><div class="dw-sec-head"><h2>Semua produk</h2><a class="dw-link" href="' . $this->link('semua_produk.php') . '">Lihat semua <i class="fas fa-arrow-right"></i></a></div>';
    $h .= '<div class="dw-tabs" role="tablist"><button class="on" data-cat="0" type="button">Semua</button>';
    foreach ($cats as $c) { $h .= '<button data-cat="' . (int)$c['categories_id'] . '" type="button">' . htmlspecialchars($c['categories_name']) . '</button>'; }
    $h .= '</div><div class="dw-grid" id="dw-all">' . $this->products('new', 60) . '</div></section>';
    return $h . '</div>';
  }

  // promo teks berjalan diambil dari data toko: produk yang sedang diskon dan merek yang terdaftar
  function promos() {
    global $currencies;
    $out = [];
    $q = tep_db_query("SELECT p.products_id, p.products_image, p.products_price, p.products_tax_class_id, s.specials_new_products_price, pd.products_name FROM specials s JOIN products p ON p.products_id = s.products_id JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = " . (int)$_SESSION['languages_id'] . " WHERE s.status = 1 AND p.products_status = 1 ORDER BY s.specials_id");
    while ($p = tep_db_fetch_array($q)) {
      $off = round((1 - $p['specials_new_products_price'] / $p['products_price']) * 100);
      $out[] = ['brand' => $p['products_name'], 'logo' => 'images/' . $p['products_image'], 'thumb' => true,
        'text' => 'Hemat ' . $off . '%, kini ' . $currencies->display_price($p['specials_new_products_price'], tep_get_tax_rate($p['products_tax_class_id'])),
        'href' => html_entity_decode($this->link('product_info.php', 'products_id=' . (int)$p['products_id']))];
    }
    $q = tep_db_query("SELECT m.manufacturers_id, m.manufacturers_name, m.manufacturers_image, COUNT(p.products_id) n FROM manufacturers m JOIN products p ON p.manufacturers_id = m.manufacturers_id AND p.products_status = 1 GROUP BY m.manufacturers_id ORDER BY m.manufacturers_name");
    while ($m = tep_db_fetch_array($q)) {
      $out[] = ['brand' => $m['manufacturers_name'], 'thumb' => true, 'logo' => $m['manufacturers_image'] ? 'images/' . $m['manufacturers_image'] : '',
        'text' => (int)$m['n'] . ' produk tersedia di BilRay Atelier', 'href' => html_entity_decode($this->link('index.php', 'manufacturers_id=' . (int)$m['manufacturers_id']))];
    }
    return $out;
  }

  function listen_injectBeforeFooter() {
    $ads = json_decode((string) @file_get_contents($this->dir() . 'iklan.json'), true) ?: [];
    $ads = array_merge($ads, $this->promos());
    $items = '';
    foreach ($ads as $a) {
      $logo = empty($a['logo']) ? '' : '<img' . (empty($a['thumb']) ? '' : ' class="dw-tk-thumb"') . ' src="' . htmlspecialchars($a['logo']) . '" alt="">';
      $ext = preg_match('#^https?://#', $a['href'] ?? '') && strpos($a['href'], HTTP_SERVER) !== 0 ? ' target="_blank" rel="noopener"' : '';
      $items .= '<a href="' . htmlspecialchars($a['href'] ?? '#') . '"' . $ext . '>' . $logo
        . '<b>' . htmlspecialchars($a['brand']) . '</b><span>' . htmlspecialchars($a['text']) . '</span>'
        . (empty($a['dummy']) ? '' : '<small>(contoh)</small>') . '</a>';
    }
    $html = '';
    if (basename($_SERVER['SCRIPT_NAME']) === 'product_info.php' && !empty($_GET['products_id'])) {
      $rel = $this->related((int)$_GET['products_id']);
      if ($rel) { $html .= '<section class="dw-section dw-related"><div class="dw-sec-head"><div><span class="dw-eyebrow">Rekomendasi</span><h2>Anda mungkin juga suka</h2></div><a class="dw-link" href="' . $this->link('semua_produk.php') . '">Lihat semua <i class="fas fa-arrow-right"></i></a></div><div class="dw-grid">' . $rel . '</div></section>'; }
    }
    $html .= '<div class="dw-ticker" aria-label="Iklan mitra"><div class="dw-ticker-track">' . $items . $items . '</div></div>';
    $html .= '<div class="dw-themebox" id="dw-themebox"><div class="dw-thememenu" id="dw-thememenu" role="menu" aria-label="Pilih tema" hidden>'
      . '<button type="button" role="menuitemradio" data-t="light"><i class="fas fa-sun"></i><span>Terang</span><em class="fas fa-check"></em></button>'
      . '<button type="button" role="menuitemradio" data-t="dark"><i class="fas fa-moon"></i><span>Gelap</span><em class="fas fa-check"></em></button>'
      . '<button type="button" role="menuitemradio" data-t="auto"><i class="fas fa-adjust"></i><span>Otomatis</span><em class="fas fa-check"></em></button></div>'
      . '<button id="dw-theme" type="button" aria-label="Pilih tema" aria-haspopup="menu" aria-expanded="false"><i class="fas fa-moon"></i></button></div>';
    // nama kategori per produk, untuk label kartu di daftar produk bawaan Phoenix
    global $languages_id;
    $cat = [];
    $q = tep_db_query("SELECT p2c.products_id, cd.categories_name FROM products_to_categories p2c JOIN products p ON p.products_id = p2c.products_id AND p.products_status = 1 JOIN categories_description cd ON cd.categories_id = p2c.categories_id AND cd.language_id = " . (int)$languages_id . " ORDER BY p2c.categories_id DESC");
    while ($r = tep_db_fetch_array($q)) { $cat[(int)$r['products_id']] = $r['categories_name']; }
    $html .= '<script>window.DW_CAT=' . json_encode($cat, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . ';window.DW_STOCK={low:' . (int)STOCK_REORDER_LEVEL . ',allow:' . (STOCK_ALLOW_CHECKOUT === 'true' ? 'true' : 'false') . '};window.DW_COUPON=' . json_encode($this->coupon_state(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . ';window.DW_SHIP=' . json_encode($this->ship_info()) . ';window.DW_WA=' . json_encode($this->wa_number()) . ';window.DW_PROMO=' . json_encode($this->promo_ends()) . ';window.DW_NOW=' . (time() * 1000) . ';window.DW_USER=' . json_encode($this->user_info(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . ';</script>';
    $html .= '<script>' . @file_get_contents($this->dir() . 'dwellco.js') . '</script>';
    return $html;
  }

  function listen_injectAfterFooter() {
    $in = isset($_SESSION['customer_id']);
    $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)STORE_ADDRESS)), function ($l) { return $l !== '' && $l !== STORE_NAME; }));
    $city = '';
    foreach ($lines as $l) { if (stripos($l, 'CP:') !== 0) { $city = $l; break; } }
    $wa = $this->wa_number();
    $col = function ($title, $links) {
      $h = '<div class="dw-f-col"><h3>' . $title . '</h3><ul>';
      foreach ($links as $l) { $h .= '<li><a href="' . $l[0] . '"' . (isset($l[2]) ? ' target="_blank" rel="noopener"' : '') . '>' . $l[1] . '</a></li>'; }
      return $h . '</ul></div>';
    };
    $shop = [[$this->link('semua_produk.php'), 'Semua produk'], [$this->link('products_new.php'), 'Produk terbaru']];
    foreach ($this->categories() as $c) { $shop[] = [$this->link('index.php', 'cPath=' . (int)$c['categories_id']), htmlspecialchars($c['categories_name'])]; }
    $svc = $in
      ? [[$this->link('account.php'), 'Akun saya'], [$this->link('account_history.php'), 'Riwayat pesanan'], [$this->link('address_book.php'), 'Buku alamat'], [$this->link('cek_pesanan.php'), 'Cek status pesanan'], [$this->link('wishlist.php'), 'Favorit'], [$this->link('shopping_cart.php'), 'Keranjang'], [$this->link('logoff.php'), 'Keluar']]
      : [[$this->link('login.php'), 'Masuk'], [$this->link('create_account.php'), 'Buat akun'], [$this->link('cek_pesanan.php'), 'Cek status pesanan'], [$this->link('wishlist.php'), 'Favorit'], [$this->link('shopping_cart.php'), 'Keranjang']];
    $info = [[$this->link('shipping.php'), 'Pengiriman &amp; Pengembalian'], [$this->link('conditions.php'), 'Syarat &amp; Ketentuan'], [$this->link('privacy.php'), 'Kebijakan Privasi &amp; Cookie'], [$this->link('contact_us.php'), 'Hubungi kami']];

    return '<footer class="dw-footer"><div class="dw-f-in">'
      . '<div class="dw-f-brand"><a class="dw-f-logo" href="' . $this->link('index.php') . '"><img src="images/bilray-mark.svg" alt="" width="52" height="52"><span><b>BilRay</b><small>Atelier</small></span></a>'
      . '<p>Tas pilihan untuk kerja, kuliah, dan bepergian: kuat, rapi, dan nyaman dipakai setiap hari.</p>'
      . '<ul class="dw-f-contact">'
      . ($city ? '<li><i class="fas fa-map-marker-alt"></i>' . htmlspecialchars($city) . '</li>' : '')
      . '<li><i class="fab fa-whatsapp"></i><a href="https://wa.me/' . $wa . '" target="_blank" rel="noopener">' . htmlspecialchars(STORE_PHONE) . '</a></li>'
      . '<li><i class="far fa-envelope"></i><a href="mailto:' . htmlspecialchars(STORE_OWNER_EMAIL_ADDRESS) . '">' . htmlspecialchars(STORE_OWNER_EMAIL_ADDRESS) . '</a></li></ul>'
      . '<a class="dw-f-cta" href="' . $this->link('contact_us.php') . '">Kirim pesan <i class="fas fa-arrow-right"></i></a></div>'
      . $col('Belanja', $shop) . $col('Layanan', $svc) . $col('Informasi', $info)
      . '</div><div class="dw-f-bottom"><span>&copy; ' . date('Y') . ' BilRay Atelier' . ($city ? ' &middot; ' . htmlspecialchars($city) : '') . '</span>'
      . '<span class="dw-f-pay"><i class="fas fa-hand-holding-usd"></i> Pembayaran: Bayar di tempat (COD)</span></div></footer>';
  }
}
