<?php use Lakbay\Core\Csrf; ?>
<div class="card narrow"><h2>Log in</h2>
<form method="post" action="/login"><?= Csrf::field() ?>
  <label>Email<input type="email" name="email" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button class="sun">Log in</button>
</form>
<p class="mut">New here? <a href="/register">Create an account</a>
