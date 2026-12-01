<?php
/*
  Saran pencarian BilRay Atelier (JSON) untuk kotak cari di header.
  dw_cari.php?q=gel -> {"q":"gel","total":1,"items":[{"id":2,"name":"...","img":"...","price":"Rp 149.000","old":"","href":"..."}]}
  Hanya produk aktif, nama dalam bahasa yang sedang dipakai, maksimal 6 hasil.
*/
  require 'includes/application_top.php';

  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store');

  $q = trim((string)($_GET['q'] ?? ''));
  $q = mb_substr($q, 0, 64);
  $out = ['q' => $q, 'total' => 0, 'items' => []];

  if (mb_strlen($q) >= 2) {
    $like = tep_db_input(addcslashes(tep_db_prepare_input($q), '%_\\'));
    $where = "p.products_status = 1 AND pd.language_id = " . (int)$languages_id . " AND pd.products_name LIKE '%" . $like . "%'";

    $total = tep_db_fetch_array(tep_db_query("SELECT COUNT(*) n FROM products p JOIN products_description pd ON pd.products_id = p.products_id WHERE " . $where));
    $out['total'] = (int)$total['n'];

    $rows = tep_db_query("SELECT p.products_id, p.products_image, p.products_price, p.products_tax_class_id, pd.products_name
      FROM products p JOIN products_description pd ON pd.products_id = p.products_id
      WHERE " . $where . "
      ORDER BY (pd.products_name LIKE '" . $like . "%') DESC, p.products_ordered DESC, pd.products_name
      LIMIT 6");
    while ($p = tep_db_fetch_array($rows)) {
      $rate = tep_get_tax_rate($p['products_tax_class_id']);
      $special = tep_get_products_special_price($p['products_id']);
      $out['items'][] = [
        'id' => (int)$p['products_id'],
        'name' => $p['products_name'],
        'img' => 'images/' . $p['products_image'],
        'price' => $currencies->display_price($special ?: $p['products_price'], $rate),
        'old' => $special ? $currencies->display_price($p['products_price'], $rate) : '',
        'href' => tep_href_link('product_info.php', 'products_id=' . (int)$p['products_id'], 'NONSSL', false),
      ];
    }
  }

  echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  require 'includes/application_bottom.php';
