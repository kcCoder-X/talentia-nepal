<?php /** @var string $__content */ /** @var string $title */ ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Talentia') ?> · Talentia</title>
<meta name="description" content="Talentia — scout grassroots sports talent across Nepal. Football, Cricket, Volleyball.">
<link rel="stylesheet" href="/assets/css/theme.css">
</head>
<body>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<main class="container">
  <?php require __DIR__ . '/../partials/flash.php'; ?>
  <?= $__content ?>
</main>
<footer class="site-footer">
  <div class="container">
    <p>© <?= date('Y') ?> Talentia · Scouting Nepal's next generation.</p>
  </div>
</footer>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
