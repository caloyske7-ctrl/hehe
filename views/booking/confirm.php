<div class="hero">
  <h1><?= $b['status'] === 'Confirmed' ? "You're booked!" : ($b['status'] === 'Pending' ? 'Request received!' : 'Booking update') ?></h1>
  <p><?php
    echo match ($b['status']) {
      'Pending'   => 'Your seat request is pending admin approval. We will reserve the seats while you wait.',
      'Confirmed' => 'Your seats are confirmed. Keep your booking reference for check-in.',
      'Denied'    => 'This request was denied by the admin. The seats have been released.',
      'Cancelled' => 'This booking was cancelled. The seats have been released.',
      default     => '',
    };
  ?></p>
</div>
<div class="card pass">
  <div class="mut">Booking reference</div><div class="big"><?= e($b['reference']) ?></div>
  <div class="route"><?= e($b['origin']) ?><i>✈</i><?= e($b['destination']) ?></div>
  <div class="mut"><?= e(fdate($b['departure_at'])) ?></div>
  <p><b>Passenger:</b> <?= e($b['passenger_name']) ?><br>
     <b>Seats:</b> <?= e($b['seats']) ?><br>
     <b>Total:</b> <?= money($b['total']) ?><br>
     <b>Status:</b> <span class="tag <?= $b['status'] === 'Confirmed' ? 'okt' : ($b['status'] === 'Pending' ? 'warn' : 'bad') ?>"><?= e($b['status']) ?></span></p>
</div>
<a class="btn" href="/my-bookings">View my bookings</a> <a class="btn ghost" href="/">Book another flight</a>
