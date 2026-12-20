<?php use Lakbay\Core\Csrf; ?>
<h2 class="pt">My bookings</h2>
<?php if (!$bookings): ?><div class="card">No bookings yet. <a href="/">Search for a flight</a> to make your first reservation.</div><?php endif; ?>
<?php foreach ($bookings as $b): $st = $b['status']; $canCancel = in_array($st, ['Pending','Confirmed'], true); ?>
  <div class="card flight">
    <div><div class="route"><?= e($b['origin']) ?><i>✈</i><?= e($b['destination']) ?></div>
      <div class="mut"><?= e(fdate($b['departure_at'])) ?> · Seats <?= e($b['seats']) ?> · <?= e($b['passenger_name']) ?></div>
      <div class="mut">Ref <?= e($b['reference']) ?> · Booked <?= e(date('M j, Y', strtotime($b['created_at']))) ?></div></div>
    <div class="right"><span class="tag <?= $st === 'Confirmed' ? 'okt' : ($st === 'Pending' ? 'warn' : 'bad') ?>"><?= e($st) ?></span><div class="price"><?= money($b['total']) ?></div>
      <?php if ($canCancel): ?><form method="post" action="/my-bookings/<?= (int)$b['id'] ?>/cancel" onsubmit="return confirm('Cancel this booking? Your seats will be released.')"><?= Csrf::field() ?><button class="ghost">Cancel</button></form><?php endif; ?></div>
  </div>
<?php endforeach; ?>
