<?php use Talentia\Auth; use Talentia\Csrf; use Talentia\Models\Message;
$unread = Auth::check() ? Message::unreadCount((int)Auth::id()) : 0;
$isScout = Auth::check() && Auth::isScout();
$isPlayer = Auth::check() && ($_SESSION['user']['role'] ?? '') === 'athlete';
?>
<header class="site-nav">
  <div class="container row">
    <a href="/" class="brand">Talentia</a>
    <form class="search" method="get" action="/search">
      <input type="search" name="q" placeholder="Search athletes, sports, videos" value="<?= e($_GET['q'] ?? '') ?>" maxlength="100">
    </form>
    <nav class="links">
      <?php if ($isScout): ?>
        <a href="/">Dashboard</a>
        <a href="/discover">Discover</a>
        <a href="/watchlist">Watchlist</a>
        <a href="/reports">Reports</a>
        <a href="/messages" class="nav-msg">Inbox<?php if ($unread > 0): ?> <span class="badge"><?= (int)$unread ?></span><?php endif; ?></a>
        <a href="/profile/<?= (int)Auth::id() ?>"><?= e(Auth::user()['name']) ?></a>
      <?php elseif ($isPlayer): ?>
        <a href="/">Dashboard</a>
        <a href="/upload" class="btn btn-primary">Upload Highlight</a>
        <a href="/profile/<?= (int)Auth::id() ?>">View Profile</a>
        <a href="/scout-activity">Scout Activity</a>
        <a href="/messages" class="nav-msg">Inbox<?php if ($unread > 0): ?> <span class="badge"><?= (int)$unread ?></span><?php endif; ?></a>
      <?php elseif (Auth::check()): ?>
        <a href="/">Feed</a>
        <a href="/trending">Trending</a>
        <a href="/messages" class="nav-msg">Inbox<?php if ($unread > 0): ?> <span class="badge"><?= (int)$unread ?></span><?php endif; ?></a>
        <a href="/profile/<?= (int)Auth::id() ?>"><?= e(Auth::user()['name']) ?></a>
        <?php if (Auth::isAdmin()): ?><a href="/admin">Admin</a><?php endif; ?>
      <?php else: ?>
        <a href="/">Home</a>
        <a href="/trending">Trending</a>
        <a href="/login">Log in</a>
        <a href="/register" class="btn btn-primary">Sign up</a>
      <?php endif; ?>
      <?php if (Auth::check()): ?>
        <form method="post" action="/logout" class="inline">
          <?= Csrf::field() ?>
          <button type="submit" class="btn btn-ghost">Log out</button>
        </form>
      <?php endif; ?>
    </nav>
  </div>
</header>
