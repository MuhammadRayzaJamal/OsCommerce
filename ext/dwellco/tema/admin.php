<?php
/**
 * Tampilan panel admin BilRay Atelier (osCommerce Phoenix): sidebar, tema gading/tinta/emas,
 * dan dashboard ringkas berbahasa Indonesia dengan grafik serta persentase perubahan.
 * Disambung ke includes/hooks/admin/siteWide/ toko. Gaya ada di admin.css, perilaku di admin.js.
 */
class hook_admin_siteWide_dwellco {

  private function dir() { return DIR_FS_CATALOG . 'ext/dwellco/tema/'; }

  private function page() { return basename($_SERVER['SCRIPT_NAME']); }

  private function rp($v) { return 'Rp ' . number_format((float)$v, 0, ',', '.'); }

  private function one($sql) { $r = tep_db_fetch_array(tep_db_query($sql)); return $r ? reset($r) : 0; }

  /** Persentase perubahan dari periode sebelumnya, dengan tanda dan warna. */
  private function delta($now, $before) {
    if ($before == 0) {
      return $now > 0 ? '<span class="dwa-delta up"><i class="fas fa-arrow-up"></i> Baru</span>' : '<span class="dwa-delta flat">0% dari 30 hari sebelumnya</span>';
    }
    $p = ($now - $before) / $before * 100;
    $cls = $p > 0 ? 'up' : ($p < 0 ? 'down' : 'flat');
    $ico = $p > 0 ? 'arrow-up' : ($p < 0 ? 'arrow-down' : 'minus');
    return '<span class="dwa-delta ' . $cls . '"><i class="fas fa-' . $ico . '"></i> ' . number_format(abs($p), 1, ',', '.') . '%</span> <span class="dwa-delta-note">vs 30 hari sebelumnya</span>';
  }

  /** Grafik area SVG untuk deret harian. */
  private function area_chart(array $vals, array $labels) {
    $w = 760; $h = 240; $pl = 8; $pr = 8; $pt = 16; $pb = 28;
    $max = max(1, max($vals));
    $n = count($vals);
    $x = function ($i) use ($w, $pl, $pr, $n) { return $pl + ($w - $pl - $pr) * ($n > 1 ? $i / ($n - 1) : 0); };
    $y = function ($v) use ($h, $pt, $pb, $max) { return $pt + ($h - $pt - $pb) * (1 - $v / $max); };
    $line = ''; foreach ($vals as $i => $v) { $line .= ($i ? 'L' : 'M') . round($x($i), 1) . ' ' . round($y($v), 1) . ' '; }
    $area = $line . 'L' . round($x($n - 1), 1) . ' ' . ($h - $pb) . ' L' . $pl . ' ' . ($h - $pb) . ' Z';
    $grid = '';
    for ($g = 0; $g <= 3; $g++) { $gy = $pt + ($h - $pt - $pb) * $g / 3; $grid .= '<line x1="0" x2="' . $w . '" y1="' . $gy . '" y2="' . $gy . '" class="dwa-grid"/>'; }
    $ticks = '';
    foreach ([0, (int)floor(($n - 1) / 2), $n - 1] as $i) {
      $anchor = $i === 0 ? 'start' : ($i === $n - 1 ? 'end' : 'middle');
      $ticks .= '<text x="' . round($x($i), 1) . '" y="' . ($h - 8) . '" text-anchor="' . $anchor . '" class="dwa-tick">' . $labels[$i] . '</text>';
    }
    $dots = '';
    foreach ($vals as $i => $v) {
      if ($v > 0) { $dots .= '<circle cx="' . round($x($i), 1) . '" cy="' . round($y($v), 1) . '" r="3.5" class="dwa-dot"><title>' . $labels[$i] . ': ' . $this->rp($v) . '</title></circle>'; }
    }
    return '<svg class="dwa-chart" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" role="img" aria-label="Pendapatan harian 30 hari terakhir">'
      . '<defs><linearGradient id="dwaFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" style="stop-color:var(--gold);stop-opacity:.28"/><stop offset="1" style="stop-color:var(--gold);stop-opacity:0"/></linearGradient></defs>'
      . $grid . '<path d="' . $area . '" fill="url(#dwaFill)"/><path d="' . $line . '" class="dwa-line"/>' . $dots . $ticks . '</svg>';
  }

  /** Diagram donat SVG + legenda berpersentase. */
  private function donut(array $rows, $center, $centerLabel) {
    $colors = ['var(--c1)', 'var(--c2)', 'var(--c3)', 'var(--c4)', 'var(--c5)', 'var(--c6)', 'var(--c7)', 'var(--c8)'];
    $total = array_sum(array_column($rows, 'v'));
    $r = 70; $c = 2 * M_PI * $r; $off = 0; $arcs = ''; $legend = '';
    foreach ($rows as $i => $row) {
      $col = $colors[$i % count($colors)];
      $share = $total ? $row['v'] / $total : 0;
      if ($share > 0) {
        $arcs .= '<circle r="' . $r . '" cx="90" cy="90" fill="none" style="stroke:' . $col . '" stroke-width="22" stroke-dasharray="' . round($share * $c, 2) . ' ' . round($c, 2) . '" stroke-dashoffset="' . round(-$off * $c, 2) . '" transform="rotate(-90 90 90)"><title>' . htmlspecialchars($row['k']) . '</title></circle>';
      }
      $off += $share;
      $legend .= '<li><i style="background:' . $col . '"></i><span>' . htmlspecialchars($row['k']) . '</span><b>' . ($total ? number_format($share * 100, 1, ',', '.') : '0') . '%</b></li>';
    }
    if (!$total) { $arcs = '<circle r="' . $r . '" cx="90" cy="90" fill="none" class="dwa-donut-empty" stroke-width="22"/>'; }
    return '<div class="dwa-donut"><svg viewBox="0 0 180 180" role="img"><circle r="' . $r . '" cx="90" cy="90" fill="none" class="dwa-donut-track" stroke-width="22"/>' . $arcs
      . '<text x="90" y="88" text-anchor="middle" class="dwa-donut-num">' . $center . '</text><text x="90" y="108" text-anchor="middle" class="dwa-donut-lbl">' . $centerLabel . '</text></svg><ul>' . $legend . '</ul></div>';
  }

  private function dashboard() {
    $lang = (int)$GLOBALS['languages_id'];
    $rev = function ($from, $to) { return (float)$this->one("SELECT COALESCE(SUM(ot.value),0) FROM orders o JOIN orders_total ot ON ot.orders_id = o.orders_id AND ot.class = 'ot_total' WHERE o.date_purchased >= DATE_SUB(CURDATE(), INTERVAL $from DAY) AND o.date_purchased < DATE_SUB(CURDATE(), INTERVAL $to DAY)"); };
    $cnt = function ($from, $to) { return (int)$this->one("SELECT COUNT(*) FROM orders WHERE date_purchased >= DATE_SUB(CURDATE(), INTERVAL $from DAY) AND date_purchased < DATE_SUB(CURDATE(), INTERVAL $to DAY)"); };
    $cus = function ($from, $to) { return (int)$this->one("SELECT COUNT(*) FROM customers_info WHERE customers_info_date_account_created >= DATE_SUB(CURDATE(), INTERVAL $from DAY) AND customers_info_date_account_created < DATE_SUB(CURDATE(), INTERVAL $to DAY)"); };

    $r30 = $rev(29, -1); $r60 = $rev(59, 29);
    $o30 = $cnt(29, -1); $o60 = $cnt(59, 29);
    $c30 = $cus(29, -1); $c60 = $cus(59, 29);
    $a30 = $o30 ? $r30 / $o30 : 0; $a60 = $o60 ? $r60 / $o60 : 0;

    // pendapatan harian 30 hari
    $daily = []; $labels = [];
    for ($d = 29; $d >= 0; $d--) { $key = date('Y-m-d', strtotime("-$d day")); $daily[$key] = 0; $labels[] = date('j/n', strtotime("-$d day")); }
    $q = tep_db_query("SELECT DATE(o.date_purchased) d, SUM(ot.value) v FROM orders o JOIN orders_total ot ON ot.orders_id = o.orders_id AND ot.class = 'ot_total' WHERE o.date_purchased >= DATE_SUB(CURDATE(), INTERVAL 29 DAY) GROUP BY DATE(o.date_purchased)");
    while ($r = tep_db_fetch_array($q)) { if (isset($daily[$r['d']])) { $daily[$r['d']] = (float)$r['v']; } }

    // status pesanan
    $status = [];
    $q = tep_db_query("SELECT s.orders_status_name k, COUNT(o.orders_id) v FROM orders_status s LEFT JOIN orders o ON o.orders_status = s.orders_status_id WHERE s.language_id = $lang GROUP BY s.orders_status_id ORDER BY s.orders_status_id");
    while ($r = tep_db_fetch_array($q)) { $status[] = ['k' => $r['k'], 'v' => (int)$r['v']]; }
    $statusTotal = array_sum(array_column($status, 'v'));

    // komposisi katalog per kategori
    $cats = [];
    $q = tep_db_query("SELECT cd.categories_name k, COUNT(DISTINCT p2c.products_id) v FROM categories c JOIN categories_description cd ON cd.categories_id = c.categories_id AND cd.language_id = $lang LEFT JOIN products_to_categories p2c ON p2c.categories_id = c.categories_id WHERE c.parent_id = 0 GROUP BY c.categories_id ORDER BY v DESC");
    while ($r = tep_db_fetch_array($q)) { $cats[] = ['k' => $r['k'], 'v' => (int)$r['v']]; }
    $prodActive = (int)$this->one("SELECT COUNT(*) FROM products WHERE products_status = 1");
    $prodAll = (int)$this->one("SELECT COUNT(*) FROM products");
    $stockVal = (float)$this->one("SELECT COALESCE(SUM(products_price * GREATEST(products_quantity,0)),0) FROM products WHERE products_status = 1");
    $custAll = (int)$this->one("SELECT COUNT(*) FROM customers");

    // produk terlaris
    $top = ''; $q = tep_db_query("SELECT op.products_name n, SUM(op.products_quantity) q, SUM(op.final_price * op.products_quantity) v FROM orders_products op GROUP BY op.products_id, op.products_name ORDER BY q DESC LIMIT 5");
    $topRows = []; while ($r = tep_db_fetch_array($q)) { $topRows[] = $r; }
    $topMax = $topRows ? max(array_column($topRows, 'q')) : 1;
    foreach ($topRows as $r) { $top .= '<li><div><span>' . htmlspecialchars($r['n']) . '</span><b>' . (int)$r['q'] . ' terjual</b></div><div class="dwa-bar"><i style="width:' . round($r['q'] / $topMax * 100) . '%"></i></div></li>'; }
    if ($top === '') { $top = '<li class="dwa-empty">Belum ada produk terjual. Data muncul setelah pesanan pertama.</li>'; }

    // stok menipis
    $low = ''; $q = tep_db_query("SELECT p.products_id, pd.products_name n, p.products_quantity s FROM products p JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = $lang WHERE p.products_status = 1 ORDER BY p.products_quantity ASC LIMIT 5");
    while ($r = tep_db_fetch_array($q)) {
      $cls = $r['s'] <= 5 ? 'bad' : ($r['s'] <= 20 ? 'warn' : 'ok');
      $low .= '<li><a href="' . tep_href_link('categories.php', 'pID=' . (int)$r['products_id'] . '&action=new_product') . '">' . htmlspecialchars($r['n']) . '</a><span class="dwa-pill ' . $cls . '">' . (int)$r['s'] . ' stok</span></li>';
    }

    // pesanan terbaru
    $recent = ''; $q = tep_db_query("SELECT o.orders_id, o.customers_name, o.date_purchased, s.orders_status_name, ot.value FROM orders o LEFT JOIN orders_status s ON s.orders_status_id = o.orders_status AND s.language_id = $lang LEFT JOIN orders_total ot ON ot.orders_id = o.orders_id AND ot.class = 'ot_total' ORDER BY o.date_purchased DESC LIMIT 6");
    while ($r = tep_db_fetch_array($q)) {
      $recent .= '<tr><td><a href="' . tep_href_link('orders.php', 'oID=' . (int)$r['orders_id'] . '&action=edit') . '">#' . (int)$r['orders_id'] . '</a></td><td>' . htmlspecialchars($r['customers_name']) . '</td><td>' . date('j M Y, H:i', strtotime($r['date_purchased'])) . '</td><td><span class="dwa-pill">' . htmlspecialchars((string)$r['orders_status_name']) . '</span></td><td class="r">' . $this->rp($r['value']) . '</td></tr>';
    }
    if ($recent === '') { $recent = '<tr><td colspan="5" class="dwa-empty">Belum ada pesanan. Pesanan baru dari toko akan tampil di sini.</td></tr>'; }

    $kpi = function ($icon, $label, $value, $delta) {
      return '<div class="dwa-kpi"><div class="dwa-kpi-top"><span>' . $label . '</span><i class="fas fa-' . $icon . '"></i></div><b>' . $value . '</b><div>' . $delta . '</div></div>';
    };
    $hour = (int)date('G');
    $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
    $name = htmlspecialchars($GLOBALS['admin']['username'] ?? 'admin');
    $activeShare = $prodAll ? round($prodActive / $prodAll * 100) : 0;

    return '<div class="dwa-dash">'
      . '<div class="dwa-hello"><div><span class="dwa-eyebrow">' . dwa_tanggal_id() . '</span><h1>' . $greet . ', ' . $name . '</h1><p>Ringkasan toko BilRay Atelier selama 30 hari terakhir.</p></div>'
      . '<div class="dwa-hello-actions"><a class="dwa-btn ghost" href="' . tep_catalog_href_link() . '" target="_blank" rel="noopener"><i class="fas fa-store"></i> Lihat toko</a><a class="dwa-btn" href="' . tep_href_link('categories.php', 'action=new_product') . '"><i class="fas fa-plus"></i> Tambah produk</a></div></div>'
      . '<div class="dwa-kpis">'
      . $kpi('wallet', 'Pendapatan', $this->rp($r30), $this->delta($r30, $r60))
      . $kpi('receipt', 'Pesanan', number_format($o30, 0, ',', '.'), $this->delta($o30, $o60))
      . $kpi('shopping-bag', 'Rata-rata per pesanan', $this->rp($a30), $this->delta($a30, $a60))
      . $kpi('user-plus', 'Pelanggan baru', number_format($c30, 0, ',', '.'), $this->delta($c30, $c60))
      . '</div>'
      . '<div class="dwa-row">'
      . '<section class="dwa-card dwa-span2"><header><div><h2>Pendapatan harian</h2><p>30 hari terakhir &middot; total ' . $this->rp($r30) . '</p></div></header>' . $this->area_chart(array_values($daily), $labels) . ($r30 ? '' : '<p class="dwa-chart-note">Belum ada penjualan dalam 30 hari terakhir.</p>') . '</section>'
      . '<section class="dwa-card"><header><div><h2>Status pesanan</h2><p>Semua pesanan</p></div></header>' . $this->donut($status, $statusTotal, 'pesanan') . '</section>'
      . '</div>'
      . '<div class="dwa-row">'
      . '<section class="dwa-card"><header><div><h2>Komposisi katalog</h2><p>Persentase produk per kategori</p></div></header>' . $this->donut($cats, $prodAll, 'produk') . '</section>'
      . '<section class="dwa-card"><header><div><h2>Kesehatan katalog</h2><p>Ringkasan produk &amp; stok</p></div></header><div class="dwa-stats">'
      . '<div><span>Produk aktif</span><b>' . $prodActive . ' / ' . $prodAll . '</b><div class="dwa-bar"><i style="width:' . $activeShare . '%"></i></div><small>' . $activeShare . '% tampil di toko</small></div>'
      . '<div><span>Nilai stok</span><b>' . $this->rp($stockVal) . '</b><small>harga &times; stok produk aktif</small></div>'
      . '<div><span>Total pelanggan</span><b>' . number_format($custAll, 0, ',', '.') . '</b><small>akun terdaftar</small></div></div>'
      . '<h3 class="dwa-sub">Stok paling sedikit</h3><ul class="dwa-list">' . $low . '</ul></section>'
      . '<section class="dwa-card"><header><div><h2>Produk terlaris</h2><p>Berdasarkan jumlah terjual</p></div></header><ul class="dwa-toplist">' . $top . '</ul></section>'
      . '</div>'
      . '<section class="dwa-card"><header><div><h2>Pesanan terbaru</h2><p>Pesanan yang paling baru masuk</p></div><a class="dwa-link" href="' . tep_href_link('orders.php') . '">Semua pesanan <i class="fas fa-arrow-right"></i></a></header>'
      . '<div class="dwa-table-wrap"><table class="dwa-table"><thead><tr><th>No.</th><th>Pelanggan</th><th>Tanggal</th><th>Status</th><th class="r">Total</th></tr></thead><tbody>' . $recent . '</tbody></table></div></section>'
      . '</div>';
  }

  function listen_injectSiteStart() {
    $css = @file_get_contents($this->dir() . 'admin.css');
    return '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
      . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">'
      . '<link rel="icon" type="image/svg+xml" href="' . tep_catalog_href_link('images/bilray-icon.svg') . '">'
      . "<script>try{var p=localStorage.getItem('dw-admin-theme')||'auto',d=p==='dark'||(p==='auto'&&window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches);document.documentElement.classList.toggle('dark',d);document.documentElement.style.colorScheme=d?'dark':'light'}catch(e){}</script>"
      . '<style id="dwellco-admin">' . $css . '</style>' . PHP_EOL;
  }

  function listen_injectBodyStart() {
    $page = preg_replace('/[^a-z0-9_]/', '', basename($this->page(), '.php'));
    $out = "<script>document.body.classList.add('dwa','dwa-p-" . $page . "'" . (isset($_SESSION['admin']) ? ",'dwa-in'" : '') . ")</script>";
    if ($page === 'index' && isset($_SESSION['admin'])) {
      $out .= '<template id="dwa-dashboard">' . $this->dashboard() . '</template>';
    }
    return $out;
  }

  function listen_injectSiteEnd() {
    $user = isset($_SESSION['admin']['username']) ? htmlspecialchars($_SESSION['admin']['username']) : '';
    return '<script>window.DWA={logo:' . json_encode(tep_catalog_href_link('images/bilray-mark.svg')) . ',home:' . json_encode(tep_href_link('index.php')) . ',shop:' . json_encode(tep_catalog_href_link()) . ',logoff:' . json_encode(tep_href_link('login.php', 'action=logoff')) . ',user:' . json_encode($user) . '};'
      . @file_get_contents($this->dir() . 'admin.js') . '</script>';
  }
}

/** Tanggal hari ini dalam bahasa Indonesia, mis. "Jumat, 16 Oktober 2026". */
if (!function_exists('dwa_tanggal_id')) {
function dwa_tanggal_id() {
  $h = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  $b = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  return $h[(int)date('w')] . ', ' . date('j') . ' ' . $b[(int)date('n')] . ' ' . date('Y');
}
}
