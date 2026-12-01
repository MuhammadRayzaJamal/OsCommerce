<?php
/*
  Halaman katalog BilRay Atelier: semua produk dengan filter kategori dan urutan.
  Isi dibuat oleh hook tampilan (tema/dwellco.php).
*/
  require 'includes/application_top.php';
  if (!class_exists('hook_shop_siteWide_dwellco')) {
    require DIR_FS_CATALOG . 'templates/default/includes/hooks/shop/siteWide/dwellco.php';
  }
  $breadcrumb->add('Semua Produk', tep_href_link('semua_produk.php'));
  require $oscTemplate->map_to_template('template_top.php', 'component');
  echo (new hook_shop_siteWide_dwellco())->catalog();
  require $oscTemplate->map_to_template('template_bottom.php', 'component');
  require 'includes/application_bottom.php';
