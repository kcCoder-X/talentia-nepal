<?php /** @var array $user */ /** @var array $stats */ /** @var array $trending */ /** @var array $latest */ /** @var array $athletes */ /** @var array $recentSaved */ ?>
<section class="dash-hero">
  <div>
    <h1>Welcome back, <?= e($user['name']) ?> 👋</h1>
    <p class="muted">Your scouting dashboard.</p>
  </div>
  <div class="dash-actions">
    <a href="/discover" class="btn btn-primary">Discover Players</a>
    <a href="/watchlist" class="btn btn-ghost">My Watchlist</a>
  </div>
</section>

<section class="stat-grid">
  <div class="stat"><span class="stat-num"><?= (int)$stats['recommended'] ?></span><span class="stat-label">Recommended Players</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['under_review'] ?></span><span class="stat-label">Players Under Review</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['saved'] ?></span><span class="stat-label">Saved Players</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['new_reports'] ?></span><span class="stat-label">New Reports</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['unread'] ?></span><span class="stat-label">Inbox</span></div>
</section>

<?php if (!empty($recentSaved)): ?>
<section>
  <h2>Recently saved</h2>
  <div class="grid people">
    <?php foreach ($recentSaved as $u): ?>
      <a class="card person-card" href="/profile/<?= (int)$u['id'] ?>">
        <div class="avatar"><?php if (!empty($u['avatar_path'])): ?><img src="<?= e($u['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($u['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($u['name']) ?></h3>
        <p class="muted"><?= e($u['sport'] ?? '—') ?> · <span class="badge"><?= e(str_replace('_',' ',$u['status'])) ?></span></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($trending)): ?>
<section>
  <h2>Trending this week</h2>
  <div class="grid">
    <?php foreach ($trending as $v) { require __DIR__ . '/../partials/video-card.php'; } ?>
  </div>
</section>
<?php endif; ?>

<section>
  <h2>Latest uploads</h2>
  <?php if (empty($latest)): ?>
    <p class="muted">No videos yet.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($latest as $v) { require __DIR__ . '/../partials/video-card.php'; } ?>
    </div>
  <?php endif; ?>
</section>

<?php if (!empty($athletes)): ?>
<section>
  <h2>Recommended athletes</h2>
  <div class="grid people">
    <?php foreach ($athletes as $u): ?>
      <a class="card person-card" href="/profile/<?= (int)$u['id'] ?>">
        <div class="avatar"><?php if (!empty($u['avatar_path'])): ?><img src="<?= e($u['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($u['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($u['name']) ?></h3>
        <p class="muted"><?= e($u['sport'] ?? '—') ?> · <?= e($u['location'] ?? 'Nepal') ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
