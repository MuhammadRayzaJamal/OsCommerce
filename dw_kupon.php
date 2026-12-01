<?php
/*
  Pakai / hapus kupon dari halaman konfirmasi checkout (POST: formid, aksi=pakai|hapus, kode).
  Hasilnya disimpan di sesi (dw_coupon, dw_coupon_msg) lalu kembali ke checkout_confirmation.php.
  Batas: 10 kode salah per pelanggan dalam 15 menit (action_recorder, module dw_kupon).
*/
  require 'includes/application_top.php';
  require_once DIR_FS_CATALOG . 'ext/dwellco/tema/dw_kupon_lib.php';

  if (!isset($_SESSION['customer_id'])) {
    tep_redirect(tep_href_link('login.php'));
  }

  $back = tep_href_link('checkout_confirmation.php');
  if (!isset($_POST['formid']) || $_POST['formid'] !== $_SESSION['sessiontoken']) {
    tep_redirect($back);
  }

  $cid = (int)$_SESSION['customer_id'];
  if (($_POST['aksi'] ?? '') === 'hapus') {
    unset($_SESSION['dw_coupon']);
    $_SESSION['dw_coupon_msg'] = ['ok' => true, 'text' => 'Kupon dilepas.'];
    tep_redirect($back);
  }

  $fails = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM action_recorder WHERE module = 'dw_kupon' AND user_id = " . $cid . " AND success = 0 AND date_added > DATE_SUB(NOW(), INTERVAL 15 MINUTE)"));
  if ((int)$fails['n'] >= 10) {
    $_SESSION['dw_coupon_msg'] = ['ok' => false, 'text' => 'Terlalu banyak percobaan kode kupon. Coba lagi dalam 15 menit.'];
    tep_redirect($back);
  }

  $code = dw_coupon::normalize($_POST['kode'] ?? '');
  $c = dw_coupon::find($code);
  $email = tep_db_fetch_array(tep_db_query("SELECT customers_email_address FROM customers WHERE customers_id = " . $cid));
  $r = dw_coupon::check($c, (float)$cart->show_total(), $cid, $email['customers_email_address'] ?? '');

  tep_db_perform('action_recorder', ['module' => 'dw_kupon', 'user_id' => $cid, 'user_name' => '', 'identifier' => tep_get_ip_address(), 'success' => $r['ok'] ? 1 : 0, 'date_added' => 'now()']);

  if ($r['ok']) {
    $_SESSION['dw_coupon'] = $c['code'];
  } else {
    unset($_SESSION['dw_coupon']);
  }
  $_SESSION['dw_coupon_msg'] = ['ok' => $r['ok'], 'text' => $code === '' ? 'Masukkan kode kupon.' : $r['msg']];

  tep_redirect($back);
