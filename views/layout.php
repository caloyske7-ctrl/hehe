<?php use Lakbay\Core\Csrf; $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$on = fn(string $p) => str_starts_with($path, $p) ? 'on' : ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lakbay Flights</title>
<link rel="stylesheet" href="/style.css">
</head>
<body>
<header><div class="bar">
  <a class="brand" href="/">Lakbay <span>Flights</span></a>
  <nav>
    <a class="<?= $path === '/' ? 'on' : '' ?>" href="/">Home</a>
    <a class="<?= $on('/flights') ?>" href="/flights">Flights</a>
    <?php if ($user): ?>
      <a class="<?= $on('/my-bookings') ?>" href="/my-bookings">My bookings</a>
      <?php if ($user['role'] === 'admin'): ?><a class="<?= $on('/admin') ?>" href="/admin">Admin</a><?php endif; ?>
      <form method="post" action="/logout" class="inline"><?= Csrf::field() ?><button class="link">Log out (<?= e(explode(' ', $user['name'])[0]) ?>)</button></form>
    <?php else: ?>
      <a class="<?= $on('/login') ?>" href="/login">Log in</a>
      <a class="<?= $on('/register') ?>" href="/register">Register</a>
    <?php endif; ?>
  </nav>
</div></header>
<main>
  <?php if ($flash): ?><div class="flash <?= e($flash[0]) ?>" role="status"><?= e($flash[1]) ?></div><?php endif; ?>
  <?= $content ?>
</main>
</body>
</html>
