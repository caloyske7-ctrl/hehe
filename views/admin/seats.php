<?php use Lakbay\Core\View; use Lakbay\Services\SeatLayout; echo View::partial('admin/_tabs'); ?>
<?php if (!$flight): ?><div class="card">Add a flight first.</div><?php else: ?>
<form class="card row" method="get" action="/admin/seats"><label>Flight
  <select name="flight" onchange="this.form.submit()"><?php foreach ($all as $x): ?>
    <option value="<?= (int)$x['id'] ?>" <?= $x['id'] == $flight['id'] ? 'selected' : '' ?>><?= e($x['origin']) ?> → <?= e($x['destination']) ?> · <?= e(date('Y-m-d H:i', strtotime($x['departure_at']))) ?></option>
  <?php endforeach; ?></select></label></form>
<div class="split">
  <div class="card">
    <h3>Seat map</h3>
    <p class="mut">Economy <?= money($flight['price']) ?> · Business <?= money($flight['business_price']) ?></p>
    <?= View::partial('booking/seatmap', ['taken' => $taken, 'interactive' => false]) ?>
  </div>
  <div class="card"><h3><?= $capacity - count($taken) ?> available · <?= count($taken) ?> reserved</h3>
    <table><tr><th>Seat</th><th>Class</th><th>Passenger</th><th>Status</th><th>Ref</th></tr>
    <?php foreach ($reservations as $r): ?>
      <tr>
        <td><?= e($r['seat_code']) ?></td>
        <td><?= e(SeatLayout::classOf($r['seat_code'])) ?></td>
        <td><?= e($r['passenger_name']) ?></td>
        <td><span class="tag <?= $r['status'] === 'Confirmed' ? 'okt' : ($r['status'] === 'Pending' ? 'warn' : 'bad') ?>"><?= e($r['status']) ?></span></td>
        <td><?= e($r['reference']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$reservations): ?><tr><td colspan="5" class="mut">No reservations yet.</td></tr><?php endif; ?></table></div>
</div>
<?php endif; ?>
