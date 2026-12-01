<?php
/*
  Menu admin: Katalog → Varian & Spesifikasi (halaman admin/dw_varian.php).
*/

  foreach ( $cl_box_groups as &$group ) {
    if ( $group['heading'] == BOX_HEADING_CATALOG ) {
      $group['apps'][] = ['code' => 'dw_varian.php',
                          'title' => 'Varian & Spesifikasi',
                          'link' => tep_href_link('dw_varian.php')];

      break;
    }
  }
