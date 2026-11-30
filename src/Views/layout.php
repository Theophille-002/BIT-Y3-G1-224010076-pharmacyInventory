<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title ?? 'Pharmacy Inventory') ?> | Pharmacy Inventory</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<?php $message=take_flash(); ?>
<?php if (\App\Support\Auth::check()): ?>
<header class="topbar"><a class="brand" href="index.php">＋ Pharmacy Inventory</a><nav><a href="index.php">Dashboard</a><a href="index.php?route=medicines">Medicines</a><a href="index.php?route=suppliers">Suppliers</a><a href="index.php?route=sales">Sales</a></nav><div class="account"><span><?= e(\App\Support\Auth::user()['username']) ?> · <?= e(\App\Support\Auth::user()['role']) ?></span><form method="post" action="index.php?route=logout"><input type="hidden" name="_csrf" value="<?= e(\App\Support\Csrf::token()) ?>"><button class="link-button" type="submit">Sign out</button></form></div></header>
<?php endif; ?>
<main class="container">
<?php if ($message): ?><div class="alert <?= e($message['type']) ?>" role="status"><?= e($message['message']) ?></div><?php endif; ?>
<?php require $viewFile; ?>
</main><footer class="footer"></footer><script src="assets/js/app.js" defer></script></body></html>
