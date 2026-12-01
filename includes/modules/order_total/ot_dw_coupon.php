<?php
/*
  Modul total pesanan "Kupon BilRay Atelier": potongan dari kode kupon yang dipakai pembeli di halaman konfirmasi.
  Kode disimpan di $_SESSION['dw_coupon'] oleh dw_kupon.php; aturan di dw_kupon_lib.php.
  Kupon diperiksa ulang setiap kali total dihitung (konfirmasi & proses pesanan).
*/

  require_once DIR_FS_CATALOG . 'ext/dwellco/tema/dw_kupon_lib.php';

  class ot_dw_coupon extends abstract_module {

    const CONFIG_KEY_BASE = 'MODULE_ORDER_TOTAL_DW_COUPON_';

    public $output = [];

    function process() {
      global $order, $currencies;

      if (empty($_SESSION['dw_coupon']) || !isset($_SESSION['customer_id'])) {
        return;
      }

      $c = dw_coupon::find($_SESSION['dw_coupon']);
      $r = dw_coupon::check($c, (float)$order->info['subtotal'], (int)$_SESSION['customer_id'], $order->customer['email_address'] ?? '');
      if (!$r['ok']) {
        $_SESSION['dw_coupon_msg'] = ['ok' => false, 'text' => $r['msg']];
        unset($_SESSION['dw_coupon']);
        return;
      }

      $order->info['total'] -= $r['discount'];
      $this->output[] = [
        'title' => 'Kupon ' . $c['code'] . ':',
        'text' => '-' . $currencies->format($r['discount'], true, $order->info['currency'], $order->info['currency_value']),
        'value' => -$r['discount'],
      ];
    }

    public function get_parameters() {
      return [
        'MODULE_ORDER_TOTAL_DW_COUPON_STATUS' => [
          'title' => 'Aktifkan Kupon',
          'value' => 'True',
          'desc' => 'Tampilkan potongan kupon di total pesanan?',
          'set_func' => "tep_cfg_select_option(['True', 'False'], ",
        ],
        'MODULE_ORDER_TOTAL_DW_COUPON_SORT_ORDER' => [
          'title' => 'Urutan Tampil',
          'value' => '15',
          'desc' => 'Urutan tampil (setelah Sub-Total, sebelum Ongkir).',
        ],
      ];
    }

  }
