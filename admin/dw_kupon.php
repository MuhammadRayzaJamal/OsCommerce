<?php
/*
  Admin BilRay Atelier: Katalog → Kupon (tabel dw_coupons). Disambung ke admin/dw_kupon.php.
  Tambah/ubah kupon, atur tanggal berlaku, aktif/nonaktif, hapus (hanya bila belum pernah dipakai).
  Formulir dilindungi token sesi admin (dw_kupon_token).
*/
  require 'includes/application_top.php';
  require_once DIR_FS_CATALOG . 'ext/dwellco/tema/dw_kupon_lib.php';

  if (empty($_SESSION['dw_kupon_token'])) {
    $_SESSION['dw_kupon_token'] = bin2hex(random_bytes(16));
  }
  $tok = $_SESSION['dw_kupon_token'];
  $self = 'dw_kupon.php';
  $e = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };
  $rp = function ($s) { return (float)preg_replace('/[^\d]/', '', (string)$s); };
  $form = null;
  $errors = [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['tok'] ?? '') !== $tok) {
      $messageStack->add_session('Formulir kedaluwarsa. Silakan coba lagi.', 'error');
      tep_redirect(tep_href_link($self));
    }
    $id = (int)($_POST['id'] ?? 0);
    switch ($_POST['aksi'] ?? '') {
      case 'status':
        tep_db_query("UPDATE dw_coupons SET status = 1 - status WHERE coupon_id = " . $id);
        $messageStack->add_session('Status kupon diubah.', 'success');
        tep_redirect(tep_href_link($self));
        break;
      case 'hapus':
        $used = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM dw_coupon_redemptions WHERE coupon_id = " . $id));
        if ((int)$used['n'] > 0) {
          $messageStack->add_session('Kupon yang sudah pernah dipakai tidak bisa dihapus agar riwayat pesanan tetap utuh. Nonaktifkan saja.', 'error');
        } else {
          tep_db_query("DELETE FROM dw_coupons WHERE coupon_id = " . $id);
          $messageStack->add_session('Kupon dihapus.', 'success');
        }
        tep_redirect(tep_href_link($self));
        break;
      case 'simpan':
        $f = [
          'code' => dw_coupon::normalize($_POST['code'] ?? ''),
          'type' => ($_POST['type'] ?? '') === 'fixed' ? 'fixed' : 'percent',
          'amount' => ($_POST['type'] ?? '') === 'fixed' ? $rp($_POST['amount'] ?? '') : (float)str_replace(',', '.', (string)($_POST['amount'] ?? '')),
          'min_subtotal' => $rp($_POST['min_subtotal'] ?? ''),
          'max_discount' => trim((string)($_POST['max_discount'] ?? '')) === '' ? null : $rp($_POST['max_discount']),
          'usage_limit' => trim((string)($_POST['usage_limit'] ?? '')) === '' ? null : (int)$_POST['usage_limit'],
          'per_customer_limit' => max(1, (int)($_POST['per_customer_limit'] ?? 1)),
          'first_order_only' => isset($_POST['first_order_only']) ? 1 : 0,
          'starts_at' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['starts_at'] ?? '') ? $_POST['starts_at'] . ' 00:00:00' : null,
          'expires_at' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['expires_at'] ?? '') ? $_POST['expires_at'] . ' 23:59:59' : null,
          'status' => isset($_POST['status']) ? 1 : 0,
        ];
        if (!preg_match('/^[A-Z0-9_-]{3,32}$/', $f['code'])) { $errors[] = 'Kode kupon 3–32 karakter: huruf, angka, - atau _.'; }
        if ($f['amount'] <= 0) { $errors[] = 'Besar potongan harus lebih dari 0.'; }
        if ($f['type'] === 'percent' && $f['amount'] > 100) { $errors[] = 'Potongan persen maksimal 100%.'; }
        if ($f['type'] === 'fixed') { $f['max_discount'] = null; }
        if ($f['starts_at'] && $f['expires_at'] && $f['starts_at'] > $f['expires_at']) { $errors[] = 'Tanggal berakhir harus setelah tanggal mulai.'; }
        $dup = tep_db_fetch_array(tep_db_query("SELECT coupon_id FROM dw_coupons WHERE code = '" . tep_db_input($f['code']) . "' AND coupon_id <> " . $id));
        if ($dup) { $errors[] = 'Kode ' . $f['code'] . ' sudah dipakai kupon lain.'; }
        if (!$errors) {
          $set = [];
          foreach ($f as $k => $v) { $set[] = $k . ' = ' . ($v === null ? 'NULL' : "'" . tep_db_input((string)$v) . "'"); }
          if ($id) {
            tep_db_query("UPDATE dw_coupons SET " . implode(', ', $set) . " WHERE coupon_id = " . $id);
            $messageStack->add_session('Kupon ' . $f['code'] . ' disimpan.', 'success');
          } else {
            tep_db_query("INSERT INTO dw_coupons SET " . implode(', ', $set) . ", date_added = NOW()");
            $messageStack->add_session('Kupon ' . $f['code'] . ' dibuat.', 'success');
          }
          tep_redirect(tep_href_link($self));
        }
        $form = $f + ['coupon_id' => $id];
        break;
    }
  }

  if (!$form && isset($_GET['ubah'])) {
    $form = tep_db_fetch_array(tep_db_query("SELECT * FROM dw_coupons WHERE coupon_id = " . (int)$_GET['ubah'])) ?: null;
  }
  if (!$form && isset($_GET['baru'])) {
    $form = ['coupon_id' => 0, 'code' => '', 'type' => 'percent', 'amount' => '', 'min_subtotal' => 0, 'max_discount' => null, 'usage_limit' => null, 'per_customer_limit' => 1, 'first_order_only' => 0, 'starts_at' => null, 'expires_at' => null, 'status' => 1];
  }

  require 'includes/template_top.php';

  $num = function ($v) { return $v === null || $v === '' ? '' : number_format((float)$v, 0, ',', '.'); };
  $date = function ($v) { return $v ? substr($v, 0, 10) : ''; };
  $tgl = function ($v) {
    if (!$v) { return ''; }
    $b = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($v);
    return date('j', $t) . ' ' . $b[(int)date('n', $t)] . ' ' . date('Y', $t);
  };
?>

<div class="dwk">
  <div class="dwk-head">
    <div>
      <h1 class="display-4 mb-1">Kupon</h1>
      <p class="dwk-sub">Kode potongan yang bisa dipakai pembeli di halaman konfirmasi checkout.</p>
    </div>
    <?php if (!$form) { ?><a class="btn btn-danger dwa-add" href="<?= tep_href_link($self, 'baru=1') ?>"><i class="fas fa-plus"></i> Kupon baru</a><?php } ?>
  </div>

<?php if ($form) { ?>
  <form class="dwk-form" method="post" action="<?= tep_href_link($self) ?>">
    <input type="hidden" name="tok" value="<?= $e($tok) ?>">
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id" value="<?= (int)$form['coupon_id'] ?>">
    <h2><?= $form['coupon_id'] ? 'Ubah kupon ' . $e($form['code']) : 'Kupon baru' ?></h2>
    <?php if ($errors) { ?><div class="alert alert-danger"><?= implode('<br>', array_map($e, $errors)) ?></div><?php } ?>
    <div class="dwk-grid">
      <label>Kode kupon<input class="form-control" name="code" required maxlength="32" value="<?= $e($form['code']) ?>" placeholder="Contoh: SELAMATDATANG10" style="text-transform:uppercase"><small>Huruf, angka, - atau _. Pembeli boleh mengetik huruf kecil.</small></label>
      <label>Jenis potongan
        <select class="form-control" name="type" id="dwk-type">
          <option value="percent"<?= $form['type'] === 'percent' ? ' selected' : '' ?>>Persen (%)</option>
          <option value="fixed"<?= $form['type'] === 'fixed' ? ' selected' : '' ?>>Nominal (Rp)</option>
        </select></label>
      <label>Besar potongan<input class="form-control" name="amount" required inputmode="decimal" value="<?= $e($form['type'] === 'fixed' ? $num($form['amount']) : ($form['amount'] === '' ? '' : rtrim(rtrim(number_format((float)$form['amount'], 2, ',', ''), '0'), ','))) ?>" placeholder="10 atau 25.000"><small>Persen: 10 = 10%. Nominal: dalam Rupiah.</small></label>
      <label id="dwk-max">Potongan maksimal (Rp)<input class="form-control" name="max_discount" inputmode="numeric" value="<?= $e($num($form['max_discount'])) ?>" placeholder="Kosongkan bila tanpa batas"><small>Hanya untuk potongan persen.</small></label>
      <label>Minimal belanja (Rp)<input class="form-control" name="min_subtotal" inputmode="numeric" value="<?= $e($num($form['min_subtotal'])) ?>" placeholder="0"><small>Dihitung dari subtotal produk.</small></label>
      <label>Kuota total<input class="form-control" name="usage_limit" type="number" min="1" value="<?= $e($form['usage_limit']) ?>" placeholder="Kosongkan bila tanpa batas"><small>Berapa kali kupon boleh dipakai seluruh pembeli.</small></label>
      <label>Batas per pembeli<input class="form-control" name="per_customer_limit" type="number" min="1" value="<?= (int)$form['per_customer_limit'] ?>"><small>Dihitung per akun dan per email.</small></label>
      <label>Mulai berlaku<input class="form-control" name="starts_at" type="date" value="<?= $e($date($form['starts_at'])) ?>"><small>Kosongkan agar langsung berlaku.</small></label>
      <label>Berakhir<input class="form-control" name="expires_at" type="date" value="<?= $e($date($form['expires_at'])) ?>"><small>Berlaku sampai pukul 23.59. Kosongkan bila tanpa batas waktu.</small></label>
    </div>
    <div class="dwk-checks">
      <label><input type="checkbox" name="first_order_only"<?= (int)$form['first_order_only'] ? ' checked' : '' ?>> Khusus pesanan pertama (pembeli baru)</label>
      <label><input type="checkbox" name="status"<?= (int)$form['status'] ? ' checked' : '' ?>> Aktif</label>
    </div>
    <div class="dwk-actions">
      <button class="btn btn-danger dwa-add" type="submit"><i class="fas fa-save"></i> Simpan</button>
      <a class="btn btn-light" href="<?= tep_href_link($self) ?>">Batal</a>
    </div>
  </form>
  <script>(function(){var t=document.getElementById('dwk-type'),m=document.getElementById('dwk-max');function s(){m.style.display=t.value==='percent'?'':'none'}t.onchange=s;s()})();</script>
<?php } ?>

<?php
  $rows = tep_db_query("SELECT c.*, (SELECT COUNT(*) FROM dw_coupon_redemptions r WHERE r.coupon_id = c.coupon_id) used, (SELECT COALESCE(SUM(discount_value), 0) FROM dw_coupon_redemptions r WHERE r.coupon_id = c.coupon_id) given FROM dw_coupons c ORDER BY c.status DESC, c.date_added DESC");
?>
  <div class="table-responsive">
    <table class="table dwk-table">
      <thead><tr><th>Kode</th><th>Aturan</th><th>Berlaku</th><th class="text-right">Dipakai</th><th class="text-right">Total potongan</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
      <tbody>
<?php
  $any = false;
  while ($c = tep_db_fetch_array($rows)) {
    $any = true;
    $now = date('Y-m-d H:i:s');
    if (!(int)$c['status']) { $st = ['Nonaktif', 'off']; }
    elseif ($c['expires_at'] && $c['expires_at'] < $now) { $st = ['Kedaluwarsa', 'off']; }
    elseif ($c['starts_at'] && $c['starts_at'] > $now) { $st = ['Terjadwal', 'wait']; }
    else { $st = ['Aktif', 'on']; }
    $period = ($c['starts_at'] ? $tgl($c['starts_at']) : 'Sekarang') . ' – ' . ($c['expires_at'] ? $tgl($c['expires_at']) : 'tanpa batas waktu');
?>
        <tr>
          <td><b class="dwk-code"><?= $e($c['code']) ?></b></td>
          <td><?= $e(dw_coupon::describe($c)) ?><?= (int)$c['per_customer_limit'] > 1 ? '<br><small>' . (int)$c['per_customer_limit'] . '× per pembeli</small>' : '' ?></td>
          <td><?= $e($period) ?></td>
          <td class="text-right"><?= (int)$c['used'] ?><?= $c['usage_limit'] !== null ? ' / ' . (int)$c['usage_limit'] : '' ?></td>
          <td class="text-right"><?= $e(dw_coupon::rupiah($c['given'])) ?></td>
          <td><span class="dwk-st <?= $st[1] ?>"><?= $st[0] ?></span></td>
          <td class="text-right dwk-act">
            <a class="btn btn-sm btn-light" href="<?= tep_href_link($self, 'ubah=' . (int)$c['coupon_id']) ?>">Ubah</a>
            <form method="post" action="<?= tep_href_link($self) ?>"><input type="hidden" name="tok" value="<?= $e($tok) ?>"><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?= (int)$c['coupon_id'] ?>"><button class="btn btn-sm btn-light" type="submit"><?= (int)$c['status'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
            <?php if (!(int)$c['used']) { ?><form method="post" action="<?= tep_href_link($self) ?>" onsubmit="return confirm('Hapus kupon <?= $e($c['code']) ?>?')"><input type="hidden" name="tok" value="<?= $e($tok) ?>"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$c['coupon_id'] ?>"><button class="btn btn-sm btn-danger dwa-del" type="submit">Hapus</button></form><?php } ?>
          </td>
        </tr>
<?php } ?>
<?php if (!$any) { ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada kupon. Klik "Kupon baru" untuk membuat.</td></tr>
<?php } ?>
      </tbody>
    </table>
  </div>
</div>

<style>
.dwk-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;margin-bottom:24px}
.dwk-sub{color:var(--muted);margin:0}
.dwk-form{background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:24px 26px;margin-bottom:28px}
.dwk-form h2{font-size:24px;margin:0 0 18px}
.dwk-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px 20px}
.dwk-grid label{display:flex;flex-direction:column;gap:6px;font-size:12px;letter-spacing:.06em;font-weight:500;margin:0}
.dwk-grid small{font-weight:400;letter-spacing:0;color:var(--muted);font-size:12px}
.dwk-checks{display:flex;gap:28px;margin:20px 0 6px;flex-wrap:wrap}
.dwk-checks label{display:flex;gap:8px;align-items:center;margin:0;font-size:14px}
.dwk-actions{display:flex;gap:10px;margin-top:18px}
.dwk-code{font-family:ui-monospace,Menlo,monospace;letter-spacing:.06em}
.dwk-st{display:inline-block;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:500}
.dwk-st.on{background:var(--soft);color:var(--ok)}.dwk-st.off{background:var(--soft);color:var(--muted)}.dwk-st.wait{background:var(--soft);color:var(--warn)}
.dwk-act{white-space:nowrap}.dwk-act form{display:inline}
@media(max-width:900px){.dwk-grid{grid-template-columns:1fr}}
</style>

<?php
  require 'includes/template_bottom.php';
  require 'includes/application_bottom.php';
