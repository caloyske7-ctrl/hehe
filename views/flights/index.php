<?php $count = count($flights); ?>
<div class="section-head" id="search">
  <div>
    <p class="eyebrow">Book a flight</p>
    <h2>Search available flights</h2>
    <p class="mut">Type your origin and destination, then pick a travel date.</p>
  </div>
</div>
<form class="card row" method="get" action="/flights#search">
  <label>From<input type="text" name="from" list="city-list" placeholder="Any origin" autocomplete="off" value="<?= e($q['from']) ?>"></label>
  <label>To<input type="text" name="to" list="city-list" placeholder="Any destination" autocomplete="off" value="<?= e($q['to']) ?>"></label>
  <label>Date<input type="date" name="date" value="<?= e($q['date']) ?>"></label>
  <button class="sun">Search flights</button>
</form>
<datalist id="city-list">
  <?php foreach (cities() as $c): ?><option value="<?= e($c) ?>"></option><?php endforeach; ?>
</datalist>
<?php if (!$flights): ?>
  <div class="card">No flights match your search. Try a different city or clear the date.</div>
<?php else: ?>
  <p class="mut"><?= $count ?> <?= $count === 1 ? 'flight' : 'flights' ?> found.</p>
<?php endif; ?>
<?php foreach ($flights as $f): $left = $capacity - $f['booked']; ?>
  <div class="card flight">
    <div>
      <div class="route"><?= e($f['origin']) ?><i>&#9992;</i><?= e($f['destination']) ?></div>
      <div class="mut"><?= e(fdate($f['departure_at'])) ?> &middot; <span class="tag <?= $left ? 'okt' : 'bad' ?>"><?= $left ? "$left seats left" : 'Sold out' ?></span></div>
    </div>
    <div class="right">
      <div class="price"><?= money($f['price']) ?></div>
      <div class="mut">Business <?= money($f['business_price'] ?? $f['price']) ?></div>
      <?php if ($left): ?><a class="btn" href="/flights/<?= (int)$f['id'] ?>/seats">Select seats</a><?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
<p><a class="btn ghost" href="/">&larr; Back to home</a></p>
