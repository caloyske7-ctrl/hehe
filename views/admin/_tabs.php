<?php $p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$tab = fn(string $href, string $label, bool $on) => '<a class="btn' . ($on ? '' : ' ghost') . '" href="' . $href . '">' . $label . '</a>'; ?>
<h2 class="pt">Admin</h2>
<div class="tabs">
  <?= $tab('/admin/flights', 'Flight management', !str_starts_with($p, '/admin/seats') && !str_starts_with($p, '/admin/bookings')) ?>
  <?= $tab('/admin/seats', 'Seat monitor', str_starts_with($p, '/admin/seats')) ?>
  <?= $tab('/admin/bookings', 'All bookings', str_starts_with($p, '/admin/bookings')) ?>
</div>
