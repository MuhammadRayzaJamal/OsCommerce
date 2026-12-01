<?php
/*
  Hook pipeline "after" (berjalan setelah pesanan & totalnya tersimpan di checkout_process):
  catat pemakaian kupon ke dw_coupon_redemptions, lalu kosongkan kupon di sesi.
  Disambung ke templates/default/includes/hooks/shop/after/dw_kupon.php.
*/

  require_once DIR_FS_CATALOG . 'ext/dwellco/tema/dw_kupon_lib.php';

  class hook_shop_after_dw_kupon {

    function listen_afterStart() {
      if (empty($_SESSION['dw_coupon'])) {
        return;
      }

      $oid = (int)($GLOBALS['order_id'] ?? 0);
      $c = dw_coupon::find($_SESSION['dw_coupon']);
      $line = $oid ? tep_db_fetch_array(tep_db_query("SELECT value FROM orders_total WHERE orders_id = " . $oid . " AND class = 'ot_dw_coupon'")) : null;

      if ($c && $line) {
        $o = tep_db_fetch_array(tep_db_query("SELECT customers_id, customers_email_address FROM orders WHERE orders_id = " . $oid));
        tep_db_perform('dw_coupon_redemptions', [
          'coupon_id' => (int)$c['coupon_id'],
          'orders_id' => $oid,
          'customers_id' => (int)$o['customers_id'],
          'customers_email_address' => $o['customers_email_address'],
          'discount_value' => abs((float)$line['value']),
          'date_redeemed' => 'now()',
        ]);
      }

      unset($_SESSION['dw_coupon'], $_SESSION['dw_coupon_msg']);
    }

  }
