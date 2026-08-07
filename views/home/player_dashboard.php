<?php /** @var array $user */ /** @var array $stats */ /** @var array $trending */ /** @var array $latest */ /** @var array $scouts */ ?>
<section class="dash-hero">
  <div>
    <h1>Welcome back, <?= e($user['name']) ?> 👋</h1>
    <p class="muted">Here's how your profile is performing.</p>
  </div>
  <div class="dash-actions">
    <a href="/upload" class="btn btn-primary">Upload Highlight</a>
    <a href="/profile/<?= (int)$user['id'] ?>" class="btn btn-ghost">View Profile</a>
  </div>
</section>

<section class="stat-grid">
  <div class="stat"><span class="stat-num"><?= (int)$stats['profile_views'] ?></span><span class="stat-label">Profile Views</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['scout_visits'] ?></span><span class="stat-label">Scout Visits</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['videos_uploaded'] ?></span><span class="stat-label">Videos Uploaded</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['followers'] ?></span><span class="stat-label">Followers</span></div>
  <div class="stat"><span class="stat-num"><?= (int)$stats['unread'] ?></span><span class="stat-label">New Messages</span></div>
</section>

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
    <p class="muted">No videos yet — be the first to upload!</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($latest as $v) { require __DIR__ . '/../partials/video-card.php'; } ?>
    </div>
  <?php endif; ?>
</section>

<?php if (!empty($scouts)): ?>
<section>
  <h2>Recommended scouts</h2>
  <div class="grid people">
    <?php foreach ($scouts as $u): ?>
      <a class="card person-card" href="/profile/<?= (int)$u['id'] ?>">
        <div class="avatar"><?php if (!empty($u['avatar_path'])): ?><img src="<?= e($u['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($u['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($u['name']) ?></h3>
        <p class="muted">Scout · <?= e($u['location'] ?? 'Nepal') ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
