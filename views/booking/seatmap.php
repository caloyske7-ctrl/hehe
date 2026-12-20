<?php use Lakbay\Services\SeatLayout;
$cols = SeatLayout::cols(); $half = intdiv(count($cols), 2); $bizRows = SeatLayout::businessRows(); ?>
<div class="plane">
  <div class="plane-nose"><div class="cockpit-window"></div><span class="plane-label">Front</span></div>
  <div class="plane-cabin">
    <div class="cabin-head">
      <span class="window-mark">window</span>
      <span class="aisle-mark">aisle</span>
      <span class="window-mark">window</span>
    </div>
    <?php for ($r = 1; $r <= SeatLayout::rows(); $r++): ?>
      <?php if ($r === 1 && $bizRows > 0): ?><div class="cabin-section biz">Business Class</div><?php endif; ?>
      <?php if ($r === $bizRows + 1): ?><div class="cabin-section eco">Economy Class</div><?php endif; ?>
      <div class="srow <?= $r <= $bizRows ? 'biz-row' : 'eco-row' ?>"><small class="rownum"><?= $r ?></small>
      <?php foreach ($cols as $i => $c): $code = $r . $c; $tk = isset($taken[$code]); $isBiz = $r <= $bizRows;
        if ($i === $half): ?><span class="aisle"></span><?php endif; ?>
        <?php if ($interactive): ?>
          <label class="seat <?= $tk ? 'taken' : '' ?> <?= $isBiz ? 'biz' : 'eco' ?>" title="<?= $isBiz ? 'Business' : 'Economy' ?> seat <?= $code ?>">
            <input type="checkbox" name="seats[]" value="<?= $code ?>" data-class="<?= $isBiz ? 'Business' : 'Economy' ?>" data-price="" <?= $tk ? 'disabled' : '' ?>>
            <span><?= $code ?></span>
          </label>
        <?php else: ?>
          <span class="seat <?= $tk ? 'taken' : '' ?> <?= $isBiz ? 'biz' : 'eco' ?>" title="<?= $tk ? e($taken[$code]) . ' · ' : '' ?><?= $isBiz ? 'Business' : 'Economy' ?> <?= $code ?>"><span><?= $code ?></span></span>
        <?php endif; ?>
      <?php endforeach; ?></div>
    <?php endfor; ?>
  </div>
  <div class="plane-tail"><div class="tail-fin"></div></div>
</div>
<div class="legend">
  <span><b class="lg-free"></b>Economy</span>
  <span><b class="lg-biz"></b>Business</span>
  <span><b class="lg-sel"></b><?= $interactive ? 'Selected' : 'Yours' ?></span>
  <span><b class="lg-taken"></b>Reserved</span>
</div>
