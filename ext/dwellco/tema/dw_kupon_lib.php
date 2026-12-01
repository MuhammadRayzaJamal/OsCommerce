<?php
/*
  Aturan kupon BilRay Atelier (tabel dw_coupons & dw_coupon_redemptions, lihat docs/ERD-frontend.md bagian C).
  Dipakai oleh modul total pesanan ot_dw_coupon, endpoint dw_kupon.php, hook after/dw_kupon.php, dan halaman admin.
*/
if (!class_exists('dw_coupon')) {
  class dw_coupon {

    public static function normalize($code) {
      return strtoupper(preg_replace('/\s+/', '', (string)$code));
    }

    public static function find($code) {
      $code = self::normalize($code);
      if ($code === '' || strlen($code) > 32) { return null; }
      $r = tep_db_fetch_array(tep_db_query("SELECT * FROM dw_coupons WHERE code = '" . tep_db_input($code) . "'"));
      return $r ?: null;
    }

    public static function rupiah($v) {
      return 'Rp ' . number_format((float)$v, 0, ',', '.');
    }

    /** Besar potongan untuk subtotal tertentu (dibulatkan ke bawah, tidak melebihi subtotal). */
    public static function amount_for($c, $subtotal) {
      $d = $c['type'] === 'percent' ? $subtotal * (float)$c['amount'] / 100 : (float)$c['amount'];
      if ($c['type'] === 'percent' && $c['max_discount'] !== null && (float)$c['max_discount'] > 0) { $d = min($d, (float)$c['max_discount']); }
      return floor(min($d, $subtotal));
    }

    /**
     * Periksa kupon untuk pelanggan & subtotal. Mengembalikan ['ok' => bool, 'msg' => string, 'discount' => float].
     * Pemakaian dihitung per customers_id ATAU email, agar akun baru dengan email lama tetap terhitung.
     */
    public static function check($c, $subtotal, $customer_id, $email) {
      $no = function ($msg) { return ['ok' => false, 'msg' => $msg, 'discount' => 0]; };
      if (!$c || (int)$c['status'] !== 1) { return $no('Kode kupon tidak dikenal atau sudah tidak aktif.'); }
      $now = time();
      if ($c['starts_at'] && strtotime($c['starts_at']) > $now) { return $no('Kupon ini belum bisa dipakai.'); }
      if ($c['expires_at'] && strtotime($c['expires_at']) <= $now) { return $no('Masa berlaku kupon ini sudah habis.'); }
      if ($subtotal < (float)$c['min_subtotal']) {
        return $no('Kupon ini berlaku untuk belanja minimal ' . self::rupiah($c['min_subtotal']) . '. Tambah ' . self::rupiah((float)$c['min_subtotal'] - $subtotal) . ' lagi.');
      }
      $id = (int)$c['coupon_id'];
      $who = "(customers_id = " . (int)$customer_id . " OR LOWER(customers_email_address) = '" . tep_db_input(strtolower((string)$email)) . "')";
      if ($c['usage_limit'] !== null && (int)$c['usage_limit'] > 0) {
        $u = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM dw_coupon_redemptions WHERE coupon_id = " . $id));
        if ((int)$u['n'] >= (int)$c['usage_limit']) { return $no('Kuota kupon ini sudah habis.'); }
      }
      $mine = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM dw_coupon_redemptions WHERE coupon_id = " . $id . " AND " . $who));
      if ((int)$mine['n'] >= max(1, (int)$c['per_customer_limit'])) { return $no('Anda sudah memakai kupon ini.'); }
      if ((int)$c['first_order_only'] === 1) {
        $o = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM orders WHERE " . $who));
        if ((int)$o['n'] > 0) { return $no('Kupon ini khusus untuk pesanan pertama.'); }
      }
      $d = self::amount_for($c, $subtotal);
      if ($d <= 0) { return $no('Kupon ini tidak memberi potongan untuk keranjang Anda.'); }
      return ['ok' => true, 'msg' => 'Kupon ' . $c['code'] . ' dipakai, Anda hemat ' . self::rupiah($d) . '.', 'discount' => $d];
    }

    /** Ringkasan aturan untuk ditampilkan (admin & pembeli). */
    public static function describe($c) {
      $t = $c['type'] === 'percent'
        ? 'Potongan ' . rtrim(rtrim(number_format((float)$c['amount'], 2, ',', '.'), '0'), ',') . '%' . ($c['max_discount'] !== null && (float)$c['max_discount'] > 0 ? ' (maks. ' . self::rupiah($c['max_discount']) . ')' : '')
        : 'Potongan ' . self::rupiah($c['amount']);
      if ((float)$c['min_subtotal'] > 0) { $t .= ', min. belanja ' . self::rupiah($c['min_subtotal']); }
      if ((int)$c['first_order_only'] === 1) { $t .= ', khusus pesanan pertama'; }
      return $t;
    }
  }
}
