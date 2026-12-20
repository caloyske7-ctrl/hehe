<?php use Lakbay\Core\{Csrf, PasswordPolicy}; ?>
<div class="card narrow"><h2>Create your account</h2>
<form method="post" action="/register"><?= Csrf::field() ?>
  <label>Full name<input name="name" value="<?= e($old['name'] ?? '') ?>" autocomplete="name" required></label>
  <label>Email<input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" autocomplete="email" required></label>
  <label>Password<input type="password" name="password" minlength="<?= PasswordPolicy::MIN_LENGTH ?>" maxlength="<?= PasswordPolicy::MAX_LENGTH ?>" autocomplete="new-password" required></label>
  <label>Confirm password<input type="password" name="password_confirm" minlength="<?= PasswordPolicy::MIN_LENGTH ?>" maxlength="<?= PasswordPolicy::MAX_LENGTH ?>" autocomplete="new-password" required></label>
 
  <button class="sun">Create account</button>
</form>
<p class="mut">Already registered? <a href="/login">Log in</a></p></div>
