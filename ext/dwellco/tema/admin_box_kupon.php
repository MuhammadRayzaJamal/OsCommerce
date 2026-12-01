<?php
/*
  Menu admin: Katalog → Kupon (halaman admin/dw_kupon.php). Disambung ke admin/includes/boxes/catalog_dw_kupon.php.
*/

  foreach ( $cl_box_groups as &$group ) {
    if ( $group['heading'] == BOX_HEADING_CATALOG ) {
      $group['apps'][] = ['code' => 'dw_kupon.php',
                          'title' => 'Kupon',
                          'link' => tep_href_link('dw_kupon.php')];

      break;
    }
  }
