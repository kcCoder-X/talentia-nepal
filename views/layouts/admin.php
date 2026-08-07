<?php /** @var string $__content */ ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Admin') ?> · Talentia Admin</title>
<link rel="stylesheet" href="/assets/css/theme.css">
<link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin">
<header class="admin-header">
  <div class="container row">
    <a href="/admin" class="brand">Talentia <span>Admin</span></a>
    <nav>
      <a href="/admin">Dashboard</a>
      <a href="/admin/users">Users</a>
      <a href="/admin/videos">Videos</a>
      <a href="/">← Back to site</a>
    </nav>
  </div>
</header>
<main class="container">
  <?php require __DIR__ . '/../partials/flash.php'; ?>
  <?= $__content ?>
</main>
</body>
</html>
