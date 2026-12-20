<?php use Lakbay\Core\{Csrf, View}; echo View::partial('admin/_tabs'); ?>
<p><a class="btn sun" href="/admin/flights/create">Add flight</a></p>
<div class="card scroll"><table>
  <tr><th>Route</th><th>Departure</th><th>Economy</th><th>Business</th><th>Booked</th><th></th></tr>
  <?php foreach ($flights as $f): ?>
  <tr><td><?= e($f['origin']) ?> → <?= e($f['destination']) ?></td><td><?= e(date('Y-m-d H:i', strtotime($f['departure_at']))) ?></td><td><?= money($f['price']) ?></td><td><?= money($f['business_price']) ?></td><td><?= (int)$f['booked'] ?>/<?= $capacity ?></td>
    <td class="acts"><a class="btn ghost" href="/admin/flights/<?= (int)$f['id'] ?>/edit">Edit</a>
      <form method="post" action="/admin/flights/<?= (int)$f['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this flight and all its bookings?')"><?= Csrf::field() ?><button class="danger">Delete</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$flights): ?><tr><td colspan="6" class="mut">No flights yet. Add your first one.</td></tr><?php endif; ?>
</table></div>
