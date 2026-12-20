<?php use Lakbay\Core\{Csrf, View}; use Lakbay\Services\SeatLayout; $max = SeatLayout::max(); $bizRows = SeatLayout::businessRows(); ?>
<a class="btn ghost" href="/">Back to flights</a>
<form method="post" action="/book" class="split" id="bookform"
      data-max="<?= $max ?>" data-price="<?= (float)$flight['price'] ?>" data-biz-price="<?= (float)($flight['business_price'] ?? $flight['price']) ?>">
  <?= Csrf::field() ?><input type="hidden" name="flight_id" value="<?= (int)$flight['id'] ?>">
  <div class="card">
    <h2>Choose your seats</h2>
    <p class="mut">Pick up to <?= $max ?> seats on the plane. Front rows are <b>Business Class</b> (higher fare).</p>
    <div class="fare-cards">
      <div class="fare-card eco"><span class="fare-label">Economy</span><span class="fare-price"><?= money($flight['price']) ?></span><span class="mut">Rows <?= $bizRows + 1 ?>–<?= SeatLayout::rows() ?></span></div>
      <div class="fare-card biz"><span class="fare-label">Business</span><span class="fare-price"><?= money($flight['business_price']) ?></span><span class="mut">Rows 1–<?= $bizRows ?></span></div>
    </div>
    <?= View::partial('booking/seatmap', ['taken' => $taken, 'interactive' => true]) ?>
  </div>
  <div>
    <div class="card">
      <div class="route"><?= e($flight['origin']) ?><i>✈</i><?= e($flight['destination']) ?></div>
      <div class="mut"><?= e(fdate($flight['departure_at'])) ?></div>
    </div>
    <div class="card">
      <label>Passenger name<input name="passenger" value="<?= e($user['name']) ?>" required></label>
      <p><b>Seats:</b> <span id="sum-seats">none selected</span></p>
      <p class="mut" id="sum-breakdown">No seats selected yet.</p>
      <p><b>Total:</b> <span class="price" id="sum-total">₱0</span></p>
      <button class="sun" id="go" disabled>Submit booking request</button>
      <p class="mut" style="margin-top:8px">Your request will be sent to admin for approval.</p>
    </div>
  </div>
</form>
<script>
const f=document.getElementById('bookform'),max=+f.dataset.max,eco=+f.dataset.price,biz=+f.dataset.bizPrice,go=document.getElementById('go');
function fmt(n){return '₱'+Number(n).toLocaleString();}
f.addEventListener('change',e=>{
  const on=[...f.querySelectorAll('input[name="seats[]"]:checked')];
  if(on.length>max){e.target.checked=false;alert('You can book up to '+max+' seats.');return}
  let total=0, ecoN=0, bizN=0;
  const names=on.map(i=>{
    const isBiz=i.dataset.class==='Business';
    const p=isBiz?biz:eco;
    total+=p; if(isBiz) bizN++; else ecoN++;
    return i.value+' ('+(isBiz?'Business':'Economy')+')';
  });
  document.getElementById('sum-seats').textContent=names.join(', ')||'none selected';
  const parts=[];
  if(ecoN) parts.push(ecoN+' Economy × '+fmt(eco));
  if(bizN) parts.push(bizN+' Business × '+fmt(biz));
  document.getElementById('sum-breakdown').textContent=parts.join('  +  ') || 'No seats selected yet.';
  document.getElementById('sum-total').textContent=fmt(total);
  go.disabled=!on.length;
});
</script>
