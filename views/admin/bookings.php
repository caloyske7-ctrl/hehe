<?php use Lakbay\Core\{Csrf, View}; echo View::partial('admin/_tabs'); ?>
<div class="card scroll"><table>
  <tr><th>Ref</th><th>Passenger</th><th>Account</th><th>Flight</th><th>Seats</th><th>Total</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($bookings as $b): $st = $b['status']; ?>
  <tr>
    <td><?= e($b['reference']) ?></td>
    <td><?= e($b['passenger_name']) ?></td>
    <td><?= e($b['account_name']) ?></td>
    <td><?= e($b['origin']) ?> → <?= e($b['destination']) ?><div class="mut"><?= e(date('Y-m-d H:i', strtotime($b['departure_at']))) ?></div></td>
    <td><?= e($b['seats']) ?></td>
    <td><?= money($b['total']) ?></td>
    <td><span class="tag <?= $st === 'Confirmed' ? 'okt' : ($st === 'Pending' ? 'warn' : 'bad') ?>"><?= e($st) ?></span></td>
    <td class="acts">
      <?php if ($st === 'Pending'): ?>
        <form method="post" action="/admin/bookings/<?= (int)$b['id'] ?>/approve" class="inline"><?= Csrf::field() ?><button class="sun">Approve</button></form>
        <form method="post" action="/admin/bookings/<?= (int)$b['id'] ?>/deny" class="inline" onsubmit="return confirm('Deny this request? The seats will be released.')"><?= Csrf::field() ?><button class="danger">Deny</button></form>
      <?php else: ?><span class="mut">—</span><?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$bookings): ?><tr><td colspan="8" class="mut">No bookings yet.</td></tr><?php endif; ?>
</table></div>
