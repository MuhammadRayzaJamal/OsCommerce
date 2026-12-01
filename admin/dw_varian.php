<?php
/*
  Admin BilRay Atelier: Katalog → Varian & Spesifikasi (halaman admin/dw_varian.php).
  Per produk: varian (opsi produk bawaan Phoenix: Warna, Ukuran, ... lengkap dengan harga tambahan dan gambar),
  spesifikasi (tabel dw_product_specs), gambar deskripsi (tabel dw_desc_images, bisa diunggah) dan teks deskripsi.
  Semua formulir dilindungi token sesi (dw_varian_token). Unggahan: hanya JPG/PNG/WEBP/GIF asli, maks. 5 MB.
*/
  require 'includes/application_top.php';

  if (empty($_SESSION['dw_varian_token'])) {
    $_SESSION['dw_varian_token'] = bin2hex(random_bytes(16));
  }
  $tok = $_SESSION['dw_varian_token'];
  $self = 'dw_varian.php';
  $L = isset($languages_id) ? (int)$languages_id : 1;
  $e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };

  // tabel pendukung (aman dijalankan berulang)
  tep_db_query("CREATE TABLE IF NOT EXISTS dw_product_specs (spec_id int(11) NOT NULL AUTO_INCREMENT, products_id int(11) NOT NULL, label varchar(120) NOT NULL, value varchar(255) NOT NULL, sort_order int(11) NOT NULL DEFAULT 0, PRIMARY KEY (spec_id), KEY idx_products (products_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  tep_db_query("CREATE TABLE IF NOT EXISTS dw_variant_images (products_id int(11) NOT NULL, options_values_id int(11) NOT NULL, image varchar(255) NOT NULL, PRIMARY KEY (products_id, options_values_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  tep_db_query("CREATE TABLE IF NOT EXISTS dw_desc_images (img_id int(11) NOT NULL AUTO_INCREMENT, products_id int(11) NOT NULL, image varchar(255) NOT NULL, sort_order int(11) NOT NULL DEFAULT 0, PRIMARY KEY (img_id), KEY idx_products (products_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $imgRoot = rtrim(DIR_FS_CATALOG, '/') . '/images/';

  /** Simpan satu unggahan gambar; kembalikan path relatif terhadap images/ atau null. */
  function dwv_upload($file, $subdir, $prefix, &$err) {
    global $imgRoot;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) { return null; }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) { $err[] = 'Unggahan gagal (kode ' . (int)$file['error'] . ').'; return null; }
    if ($file['size'] > 5 * 1024 * 1024) { $err[] = 'Gambar terlalu besar (maksimal 5 MB).'; return null; }
    $info = @getimagesize($file['tmp_name']);
    $map = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', 18 => 'webp'];
    if (!$info || !isset($map[$info[2]])) { $err[] = 'File bukan gambar JPG, PNG, WEBP, atau GIF yang valid.'; return null; }
    $rel = 'bilray/' . ($subdir !== '' ? $subdir . '/' : '');
    $dir = $imgRoot . $rel;
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) { $err[] = 'Folder gambar tidak bisa dibuat.'; return null; }
    $name = preg_replace('/[^a-z0-9]+/', '-', strtolower($prefix)) . '-' . bin2hex(random_bytes(4)) . '.' . $map[$info[2]];
    if (!@move_uploaded_file($file['tmp_name'], $dir . $name)) { $err[] = 'Gambar tidak bisa disimpan (periksa izin folder images/).'; return null; }
    return $rel . $name;
  }
  /** Path gambar dari formulir harus sah dan file-nya ada. */
  function dwv_img_ok($rel) {
    global $imgRoot;
    return is_string($rel) && preg_match('#^bilray/(desc/)?[A-Za-z0-9._-]+\.(svg|jpg|jpeg|png|webp|gif)$#', $rel) && is_file($imgRoot . $rel);
  }
  /** Cari / buat nilai opsi (mis. "Merah") pada sebuah opsi; kembalikan id-nya. */
  function dwv_value_id($optId, $name) {
    $name = trim($name);
    if ($name === '') { return 0; }
    $r = tep_db_fetch_array(tep_db_query("SELECT pov.products_options_values_id id FROM products_options_values pov JOIN products_options_values_to_products_options l ON l.products_options_values_id = pov.products_options_values_id WHERE l.products_options_id = " . (int)$optId . " AND LOWER(pov.products_options_values_name) = LOWER('" . tep_db_input($name) . "') LIMIT 1"));
    if ($r) { return (int)$r['id']; }
    $m = tep_db_fetch_array(tep_db_query("SELECT COALESCE(MAX(products_options_values_id), 0) + 1 n FROM products_options_values"));
    $id = (int)$m['n'];
    $ls = tep_db_query("SELECT languages_id FROM languages");
    while ($l = tep_db_fetch_array($ls)) {
      tep_db_query("INSERT INTO products_options_values (products_options_values_id, language_id, products_options_values_name, sort_order) VALUES (" . $id . ", " . (int)$l['languages_id'] . ", '" . tep_db_input($name) . "', " . $id . ")");
    }
    tep_db_query("INSERT INTO products_options_values_to_products_options (products_options_id, products_options_values_id) VALUES (" . (int)$optId . ", " . $id . ")");
    return $id;
  }

  $pid = (int)($_GET['pid'] ?? $_POST['pid'] ?? 0);
  $back = tep_href_link($self, $pid ? 'pid=' . $pid : '');

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['tok'] ?? '') !== $tok || $pid < 1) {
      $messageStack->add_session('Formulir kedaluwarsa. Silakan coba lagi.', 'error');
      tep_redirect($back);
    }
    $err = []; $ok = '';
    switch ($_POST['aksi'] ?? '') {
      case 'spek':
        tep_db_query("DELETE FROM dw_product_specs WHERE products_id = " . $pid);
        $i = 0;
        foreach (preg_split('/\r\n|\r|\n/', (string)($_POST['spek'] ?? '')) as $line) {
          $p = strpos($line, ':');
          if ($p === false) { continue; }
          $label = trim(substr($line, 0, $p)); $val = trim(substr($line, $p + 1));
          if ($label === '' || $val === '') { continue; }
          tep_db_query("INSERT INTO dw_product_specs (products_id, label, value, sort_order) VALUES (" . $pid . ", '" . tep_db_input(mb_substr($label, 0, 120)) . "', '" . tep_db_input(mb_substr($val, 0, 255)) . "', " . (++$i) . ")");
        }
        $ok = 'Spesifikasi disimpan (' . $i . ' baris).';
        break;

      case 'varian':
        foreach ((array)($_POST['ex'] ?? []) as $opt => $vals) {
          foreach ((array)$vals as $vid => $row) {
            $opt = (int)$opt; $vid = (int)$vid;
            if (!empty($row['del'])) {
              tep_db_query("DELETE FROM products_attributes WHERE products_id = " . $pid . " AND options_id = " . $opt . " AND options_values_id = " . $vid);
              tep_db_query("DELETE FROM dw_variant_images WHERE products_id = " . $pid . " AND options_values_id = " . $vid);
              continue;
            }
            $price = abs((float)str_replace(',', '.', preg_replace('/[^\d,.]/', '', (string)($row['price'] ?? '0'))));
            $pre = ($row['prefix'] ?? '+') === '-' ? '-' : '+';
            tep_db_query("UPDATE products_attributes SET options_values_price = " . $price . ", price_prefix = '" . $pre . "' WHERE products_id = " . $pid . " AND options_id = " . $opt . " AND options_values_id = " . $vid);
            $img = null;
            if (isset($_FILES['exf']['name'][$opt][$vid]) && $_FILES['exf']['name'][$opt][$vid] !== '') {
              $f = ['name' => $_FILES['exf']['name'][$opt][$vid], 'tmp_name' => $_FILES['exf']['tmp_name'][$opt][$vid], 'error' => $_FILES['exf']['error'][$opt][$vid], 'size' => $_FILES['exf']['size'][$opt][$vid]];
              $img = dwv_upload($f, '', 'varian-' . $pid, $err);
            }
            if ($img === null && dwv_img_ok($row['img'] ?? '')) { $img = $row['img']; }
            if ($img !== null) {
              tep_db_query("REPLACE INTO dw_variant_images (products_id, options_values_id, image) VALUES (" . $pid . ", " . $vid . ", '" . tep_db_input($img) . "')");
            } elseif (($row['img'] ?? '') === '') {
              tep_db_query("DELETE FROM dw_variant_images WHERE products_id = " . $pid . " AND options_values_id = " . $vid);
            }
          }
        }
        $added = 0;
        foreach ((array)($_POST['nw'] ?? []) as $opt => $row) {
          $opt = (int)$opt; $name = trim((string)($row['name'] ?? ''));
          if ($name === '') { continue; }
          $vid = dwv_value_id($opt, $name);
          if ($vid < 1) { continue; }
          $price = abs((float)str_replace(',', '.', preg_replace('/[^\d,.]/', '', (string)($row['price'] ?? '0'))));
          $pre = ($row['prefix'] ?? '+') === '-' ? '-' : '+';
          $has = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM products_attributes WHERE products_id = " . $pid . " AND options_id = " . $opt . " AND options_values_id = " . $vid));
          if ((int)$has['n'] === 0) {
            tep_db_query("INSERT INTO products_attributes (products_id, options_id, options_values_id, options_values_price, price_prefix) VALUES (" . $pid . ", " . $opt . ", " . $vid . ", " . $price . ", '" . $pre . "')");
            $added++;
          }
          $img = null;
          if (isset($_FILES['nwf']['name'][$opt]) && $_FILES['nwf']['name'][$opt] !== '') {
            $f = ['name' => $_FILES['nwf']['name'][$opt], 'tmp_name' => $_FILES['nwf']['tmp_name'][$opt], 'error' => $_FILES['nwf']['error'][$opt], 'size' => $_FILES['nwf']['size'][$opt]];
            $img = dwv_upload($f, '', 'varian-' . $pid, $err);
          }
          if ($img === null && dwv_img_ok($row['img'] ?? '')) { $img = $row['img']; }
          if ($img !== null) { tep_db_query("REPLACE INTO dw_variant_images (products_id, options_values_id, image) VALUES (" . $pid . ", " . $vid . ", '" . tep_db_input($img) . "')"); }
        }
        $ok = 'Varian disimpan' . ($added ? ' (' . $added . ' varian baru)' : '') . '.';
        break;

      case 'gambar':
        foreach ((array)($_POST['del'] ?? []) as $iid) {
          $r = tep_db_fetch_array(tep_db_query("SELECT image FROM dw_desc_images WHERE img_id = " . (int)$iid . " AND products_id = " . $pid));
          if ($r) {
            tep_db_query("DELETE FROM dw_desc_images WHERE img_id = " . (int)$iid);
            // hapus file hanya bila hasil unggahan (bukan gambar contoh) dan tidak dipakai di tempat lain
            $used = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM dw_desc_images WHERE image = '" . tep_db_input($r['image']) . "'"));
            if ((int)$used['n'] === 0 && preg_match('#^bilray/desc/[a-z0-9-]+-[0-9a-f]{8}\.(jpg|png|gif|webp)$#', $r['image']) && is_file($imgRoot . $r['image'])) { @unlink($imgRoot . $r['image']); }
          }
        }
        foreach ((array)($_POST['ord'] ?? []) as $iid => $n) {
          tep_db_query("UPDATE dw_desc_images SET sort_order = " . (int)$n . " WHERE img_id = " . (int)$iid . " AND products_id = " . $pid);
        }
        $n = 0;
        if (!empty($_FILES['gbr']['name'][0] ?? '')) {
          $max = tep_db_fetch_array(tep_db_query("SELECT COALESCE(MAX(sort_order), 0) m FROM dw_desc_images WHERE products_id = " . $pid));
          $so = (int)$max['m'];
          foreach ($_FILES['gbr']['name'] as $k => $nm) {
            if ($nm === '') { continue; }
            $f = ['name' => $nm, 'tmp_name' => $_FILES['gbr']['tmp_name'][$k], 'error' => $_FILES['gbr']['error'][$k], 'size' => $_FILES['gbr']['size'][$k]];
            $path = dwv_upload($f, 'desc', 'deskripsi-' . $pid, $err);
            if ($path !== null) { tep_db_query("INSERT INTO dw_desc_images (products_id, image, sort_order) VALUES (" . $pid . ", '" . tep_db_input($path) . "', " . (++$so) . ")"); $n++; }
          }
        }
        $ok = 'Gambar deskripsi disimpan' . ($n ? ' (' . $n . ' gambar diunggah)' : '') . '.';
        break;

      case 'teks':
        $html = (string)($_POST['teks'] ?? '');
        $path = dwv_upload($_FILES['ins'] ?? null, 'desc', 'deskripsi-' . $pid, $err);
        if ($path !== null) { $html .= "\n<p><img src=\"images/" . $path . "\" alt=\"\"></p>"; }
        $ls = tep_db_query("SELECT languages_id FROM languages");
        while ($l = tep_db_fetch_array($ls)) {
          tep_db_query("UPDATE products_description SET products_description = '" . tep_db_input($html) . "' WHERE products_id = " . $pid . " AND language_id = " . (int)$l['languages_id']);
        }
        $ok = 'Teks deskripsi disimpan' . ($path ? ' (gambar disisipkan di akhir)' : '') . '.';
        break;
    }
    foreach ($err as $m) { $messageStack->add_session($m, 'error'); }
    if ($ok !== '') { $messageStack->add_session($ok, 'success'); }
    tep_redirect($back);
  }

  // ---------- data untuk tampilan ----------
  $products = [];
  $q = tep_db_query("SELECT p.products_id, pd.products_name FROM products p JOIN products_description pd ON pd.products_id = p.products_id AND pd.language_id = " . $L . " ORDER BY pd.products_name");
  while ($r = tep_db_fetch_array($q)) { $products[(int)$r['products_id']] = $r['products_name']; }

  $images = [];
  foreach ((array)glob($imgRoot . 'bilray/*.{svg,jpg,jpeg,png,webp,gif}', GLOB_BRACE) as $f) { $images[] = 'bilray/' . basename($f); }
  sort($images);

  $opts = []; $specText = ''; $descImgs = []; $descText = '';
  if ($pid && isset($products[$pid])) {
    $q = tep_db_query("SELECT products_options_id id, products_options_name name FROM products_options WHERE language_id = " . $L . " ORDER BY sort_order, products_options_id");
    while ($r = tep_db_fetch_array($q)) {
      $opts[(int)$r['id']] = ['name' => $r['name'], 'rows' => []];
    }
    $q = tep_db_query("SELECT pa.options_id, pa.options_values_id vid, pa.options_values_price price, pa.price_prefix prefix, pov.products_options_values_name vname, vi.image
      FROM products_attributes pa JOIN products_options_values pov ON pov.products_options_values_id = pa.options_values_id AND pov.language_id = " . $L . "
      LEFT JOIN dw_variant_images vi ON vi.products_id = pa.products_id AND vi.options_values_id = pa.options_values_id
      WHERE pa.products_id = " . $pid . " ORDER BY pa.products_attributes_id");
    while ($r = tep_db_fetch_array($q)) { if (isset($opts[(int)$r['options_id']])) { $opts[(int)$r['options_id']]['rows'][] = $r; } }
    $q = tep_db_query("SELECT label, value FROM dw_product_specs WHERE products_id = " . $pid . " ORDER BY sort_order, spec_id");
    while ($r = tep_db_fetch_array($q)) { $specText .= $r['label'] . ': ' . $r['value'] . "\n"; }
    $q = tep_db_query("SELECT img_id, image, sort_order FROM dw_desc_images WHERE products_id = " . $pid . " ORDER BY sort_order, img_id");
    while ($r = tep_db_fetch_array($q)) { $descImgs[] = $r; }
    $d = tep_db_fetch_array(tep_db_query("SELECT products_description FROM products_description WHERE products_id = " . $pid . " AND language_id = " . $L));
    $descText = $d['products_description'] ?? '';
  }

  require 'includes/template_top.php';
  $imgOpts = function ($sel) use ($images, $e) {
    $h = '<option value="">(pakai gambar produk)</option>';
    foreach ($images as $im) { $h .= '<option value="' . $e($im) . '"' . ($im === $sel ? ' selected' : '') . '>' . $e(basename($im)) . '</option>'; }
    return $h;
  };
  $catalogUrl = rtrim(HTTP_CATALOG_SERVER . DIR_WS_CATALOG, '/') . '/';
?>

<div class="dwv">
  <div class="dwv-head">
    <div>
      <h1 class="display-4 mb-1">Varian &amp; Spesifikasi</h1>
      <p class="dwv-sub">Atur pilihan model (warna, ukuran), tabel spesifikasi, dan gambar deskripsi yang tampil di halaman produk.</p>
    </div>
    <form method="get" action="<?= tep_href_link($self) ?>" class="dwv-pick">
      <label for="dwv-pid">Produk</label>
      <select id="dwv-pid" name="pid" class="form-control" onchange="this.form.submit()">
        <option value="">— pilih produk —</option>
        <?php foreach ($products as $id => $nm) { ?><option value="<?= $id ?>"<?= $id === $pid ? ' selected' : '' ?>><?= $e($nm) ?></option><?php } ?>
      </select>
      <noscript><button class="btn btn-light btn-sm">Buka</button></noscript>
    </form>
  </div>

<?php if (!$pid || !isset($products[$pid])) { ?>
  <div class="dwv-card"><p class="mb-0">Pilih produk di kanan atas untuk mengatur varian, spesifikasi, dan gambar deskripsinya.</p></div>
<?php } else { ?>
  <p class="dwv-view"><a href="<?= $e($catalogUrl . 'product_info.php?products_id=' . $pid) ?>" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i> Lihat halaman produk di toko</a></p>

  <!-- VARIAN -->
  <form class="dwv-card" method="post" enctype="multipart/form-data" action="<?= tep_href_link($self, 'pid=' . $pid) ?>">
    <input type="hidden" name="tok" value="<?= $e($tok) ?>"><input type="hidden" name="pid" value="<?= $pid ?>"><input type="hidden" name="aksi" value="varian">
    <h2>Varian (pilihan model)</h2>
    <p class="dwv-hint">Harga tambahan dihitung dari harga dasar produk. Gambar varian akan ditampilkan saat pembeli memilih varian itu. Opsi baru (mis. Bahan) dibuat lewat <a href="<?= tep_href_link('products_attributes.php') ?>">Atribut Produk</a>.</p>
    <?php foreach ($opts as $oid => $o) { ?>
      <h3><?= $e($o['name']) ?></h3>
      <div class="dwv-table">
        <?php if (!$o['rows']) { ?><p class="dwv-empty">Belum ada pilihan <?= $e(strtolower($o['name'])) ?> untuk produk ini.</p><?php } ?>
        <?php foreach ($o['rows'] as $r) { $vid = (int)$r['vid']; ?>
          <div class="dwv-row">
            <div class="dwv-thumb"><?php if ($r['image']) { ?><img src="<?= $e($catalogUrl . 'images/' . $r['image']) ?>" alt=""><?php } ?></div>
            <div class="dwv-name"><b><?= $e($r['vname']) ?></b></div>
            <label>Harga tambahan<span class="dwv-price"><select class="form-control" name="ex[<?= $oid ?>][<?= $vid ?>][prefix]"><option value="+"<?= $r['prefix'] !== '-' ? ' selected' : '' ?>>+</option><option value="-"<?= $r['prefix'] === '-' ? ' selected' : '' ?>>−</option></select><input class="form-control" name="ex[<?= $oid ?>][<?= $vid ?>][price]" inputmode="numeric" value="<?= (float)$r['price'] > 0 ? (int)$r['price'] : '0' ?>"></span></label>
            <label>Gambar<select class="form-control" name="ex[<?= $oid ?>][<?= $vid ?>][img]"><?= $imgOpts($r['image']) ?></select><input type="file" name="exf[<?= $oid ?>][<?= $vid ?>]" accept="image/jpeg,image/png,image/webp,image/gif" class="dwv-file"></label>
            <label class="dwv-del"><input type="checkbox" name="ex[<?= $oid ?>][<?= $vid ?>][del]" value="1"> Hapus</label>
          </div>
        <?php } ?>
        <div class="dwv-row dwv-new">
          <div class="dwv-thumb dwv-plus"><i class="fas fa-plus"></i></div>
          <label class="dwv-name">Tambah <?= $e(strtolower($o['name'])) ?> baru<input class="form-control" name="nw[<?= $oid ?>][name]" placeholder="Contoh: <?= $oid === 1 ? 'Merah Marun' : '16 inci' ?>"></label>
          <label>Harga tambahan<span class="dwv-price"><select class="form-control" name="nw[<?= $oid ?>][prefix]"><option value="+">+</option><option value="-">−</option></select><input class="form-control" name="nw[<?= $oid ?>][price]" inputmode="numeric" value="0"></span></label>
          <label>Gambar<select class="form-control" name="nw[<?= $oid ?>][img]"><?= $imgOpts('') ?></select><input type="file" name="nwf[<?= $oid ?>]" accept="image/jpeg,image/png,image/webp,image/gif" class="dwv-file"></label>
        </div>
      </div>
    <?php } ?>
    <div class="dwv-actions"><button class="btn btn-danger dwa-add" type="submit"><i class="fas fa-save"></i> Simpan varian</button></div>
  </form>

  <!-- SPESIFIKASI -->
  <form class="dwv-card" method="post" action="<?= tep_href_link($self, 'pid=' . $pid) ?>">
    <input type="hidden" name="tok" value="<?= $e($tok) ?>"><input type="hidden" name="pid" value="<?= $pid ?>"><input type="hidden" name="aksi" value="spek">
    <h2>Tentang produk (spesifikasi)</h2>
    <p class="dwv-hint">Satu baris satu spesifikasi, dengan format <code>Label: nilai</code>. Contoh: <code>Bahan: Kulit sintetis premium</code>. Baris tanpa tanda titik dua diabaikan.</p>
    <textarea class="form-control" name="spek" rows="10" spellcheck="false"><?= $e($specText) ?></textarea>
    <div class="dwv-actions"><button class="btn btn-danger dwa-add" type="submit"><i class="fas fa-save"></i> Simpan spesifikasi</button></div>
  </form>

  <!-- GAMBAR DESKRIPSI -->
  <form class="dwv-card" method="post" enctype="multipart/form-data" action="<?= tep_href_link($self, 'pid=' . $pid) ?>">
    <input type="hidden" name="tok" value="<?= $e($tok) ?>"><input type="hidden" name="pid" value="<?= $pid ?>"><input type="hidden" name="aksi" value="gambar">
    <h2>Gambar deskripsi</h2>
    <p class="dwv-hint">Ditampilkan berurutan di atas teks deskripsi, memanjang ke bawah (cocok untuk foto detail, diagram ukuran, atau infografis). Unggah JPG, PNG, WEBP, atau GIF, maks. 5 MB per gambar.</p>
    <?php if ($descImgs) { ?>
      <div class="dwv-gallery">
        <?php foreach ($descImgs as $im) { ?>
          <div class="dwv-g">
            <img src="<?= $e($catalogUrl . 'images/' . $im['image']) ?>" alt="">
            <label>Urutan<input class="form-control" name="ord[<?= (int)$im['img_id'] ?>]" type="number" value="<?= (int)$im['sort_order'] ?>"></label>
            <label class="dwv-del"><input type="checkbox" name="del[]" value="<?= (int)$im['img_id'] ?>"> Hapus</label>
          </div>
        <?php } ?>
      </div>
    <?php } else { ?><p class="dwv-empty">Belum ada gambar deskripsi.</p><?php } ?>
    <label class="dwv-up">Tambah gambar (boleh pilih beberapa)<input type="file" name="gbr[]" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="dwv-file"></label>
    <div class="dwv-actions"><button class="btn btn-danger dwa-add" type="submit"><i class="fas fa-save"></i> Simpan gambar</button></div>
  </form>

  <!-- TEKS DESKRIPSI -->
  <form class="dwv-card" method="post" enctype="multipart/form-data" action="<?= tep_href_link($self, 'pid=' . $pid) ?>">
    <input type="hidden" name="tok" value="<?= $e($tok) ?>"><input type="hidden" name="pid" value="<?= $pid ?>"><input type="hidden" name="aksi" value="teks">
    <h2>Teks deskripsi</h2>
    <p class="dwv-hint">Boleh memakai HTML sederhana (<code>&lt;h4&gt;</code>, <code>&lt;ul&gt;&lt;li&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;img&gt;</code>). Berlaku untuk semua bahasa toko.</p>
    <textarea class="form-control dwv-code" id="dwv-teks" name="teks" rows="12" spellcheck="false"><?= $e($descText) ?></textarea>
    <div class="dwv-insert">
      <label>Sisipkan gambar yang sudah ada<select class="form-control" id="dwv-ins-sel"><?= $imgOpts('') ?></select></label>
      <button type="button" class="btn btn-light btn-sm" id="dwv-ins-btn"><i class="fas fa-image"></i> Sisipkan di kursor</button>
      <label>…atau unggah gambar baru (disisipkan di akhir)<input type="file" name="ins" accept="image/jpeg,image/png,image/webp,image/gif" class="dwv-file"></label>
    </div>
    <div class="dwv-actions"><button class="btn btn-danger dwa-add" type="submit"><i class="fas fa-save"></i> Simpan teks deskripsi</button></div>
  </form>
<?php } ?>
</div>

<style>
.dwv-head{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:18px}
.dwv-sub{color:var(--muted);margin:0}
.dwv-pick{min-width:260px}.dwv-pick label{display:block;font-size:12px;font-weight:700;color:var(--muted);margin:0 0 4px;text-transform:uppercase;letter-spacing:.08em}
.dwv-view{margin:0 0 14px}
.dwv-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:22px 24px;margin-bottom:18px}
.dwv-card h2{font-size:18px;margin:0 0 6px}.dwv-card h3{font-size:15px;margin:18px 0 8px;color:var(--ink2)}
.dwv-hint{color:var(--muted);font-size:13.5px;margin:0 0 12px}.dwv-hint code{background:var(--soft);padding:1px 6px;border-radius:4px}
.dwv-empty{color:var(--muted);font-size:14px;margin:6px 0}
.dwv-table{display:grid;gap:8px}
.dwv-row{display:grid;grid-template-columns:56px minmax(120px,1fr) 190px minmax(220px,1.2fr) auto;gap:12px;align-items:center;padding:10px;border:1px solid var(--border);border-radius:10px;background:var(--bg)}
.dwv-row label{display:block;margin:0;font-size:11.5px;font-weight:700;color:var(--muted)}
.dwv-row .form-control{height:38px;font-size:13.5px;margin-top:3px}
.dwv-thumb{width:56px;height:56px;border-radius:8px;overflow:hidden;background:var(--soft);display:flex;align-items:center;justify-content:center;color:var(--muted)}
.dwv-thumb img{width:100%;height:100%;object-fit:cover}
.dwv-price{display:grid;grid-template-columns:64px 1fr;gap:6px}
.dwv-file{margin-top:6px;font-size:12px;max-width:100%}
.dwv-del{white-space:nowrap;display:flex!important;align-items:center;gap:6px;font-size:13px!important;color:var(--bad)!important}
.dwv-new{border-style:dashed;background:transparent}
.dwv-gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px;margin:12px 0}
.dwv-g{border:1px solid var(--border);border-radius:10px;padding:8px;background:var(--bg)}
.dwv-g img{width:100%;aspect-ratio:4/5;object-fit:cover;border-radius:6px;background:var(--soft);display:block;margin-bottom:8px}
.dwv-g label{font-size:11.5px;font-weight:700;color:var(--muted);margin:0 0 6px;display:block}
.dwv-g .form-control{height:34px}
.dwv-up{display:block;font-size:13px;font-weight:700;color:var(--ink2);margin-top:8px}
.dwv-code{font-family:ui-monospace,Menlo,monospace;font-size:13px;line-height:1.55}
.dwv-insert{display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;margin-top:12px}
.dwv-insert label{margin:0;font-size:12px;font-weight:700;color:var(--muted)}
.dwv-insert select{min-width:220px;height:38px}
.dwv-actions{margin-top:16px}
@media(max-width:1100px){.dwv-row{grid-template-columns:56px 1fr;}.dwv-row>*{grid-column:auto}}
</style>
<script>
(function(){
  var b=document.getElementById('dwv-ins-btn');if(!b)return;
  b.onclick=function(){
    var s=document.getElementById('dwv-ins-sel'),t=document.getElementById('dwv-teks');if(!s.value)return;
    var tag='<p><img src="images/'+s.value+'" alt=""></p>',a=t.selectionStart||t.value.length;
    t.value=t.value.slice(0,a)+tag+t.value.slice(a);t.focus();t.selectionStart=t.selectionEnd=a+tag.length;
  };
})();
</script>

<?php
  require 'includes/template_bottom.php';
  require 'includes/application_bottom.php';
