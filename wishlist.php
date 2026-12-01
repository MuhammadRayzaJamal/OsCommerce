<?php
/*
  Halaman Favorit BilRay Atelier (daftar disimpan di browser pembeli).
*/
  require 'includes/application_top.php';
  require $oscTemplate->map_to_template('template_top.php', 'component');
?>
  <h1 class="dw-h1">Favorit</h1>
  <div id="dw-wishlist"></div>
<?php
  require $oscTemplate->map_to_template('template_bottom.php', 'component');
  require 'includes/application_bottom.php';
