<?php use Lakbay\Core\{Csrf, View}; echo View::partial('admin/_tabs');
$dep = $f['departure_at'] ? date('Y-m-d\TH:i', strtotime($f['departure_at'])) : ''; ?>
<form class="card row" method="post" action="/admin/flights<?= $f['id'] ? '/' . (int)$f['id'] : '' ?>"><?= Csrf::field() ?>
  <label>From<select name="origin"><?php foreach (cities() as $c): ?><option <?= $f['origin'] === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></label>
  <label>To<select name="destination"><?php foreach (cities() as $c): ?><option <?= $f['destination'] === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></label>
  <label>Departure<input type="datetime-local" name="departure_at" value="<?= e($dep) ?>" required></label>
  <label>Economy price (₱)<input type="number" name="price" min="1" step="0.01" value="<?= e($f['price']) ?>" required></label>
  <label>Business price (₱)<input type="number" name="business_price" min="1" step="0.01" value="<?= e($f['business_price'] ?? '') ?>" required></label>
  <button class="sun"><?= $f['id'] ? 'Save changes' : 'Add flight' ?></button><a class="btn ghost" href="/admin/flights">Cancel</a>
</form>
<p class="mut">Tip: Business class is priced higher and applies to the front (business) rows on the seat map.</p>
