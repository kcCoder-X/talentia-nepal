<?php /** @var array $latest */ /** @var array $trending */ /** @var array $recommend */ ?>
<section class="hero hero-image">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Scout Nepal's next champions.</h1>
    <p>Talentia connects grassroots athletes from every corner of Nepal with scouts and clubs. Upload your highlights. Get discovered.</p>
    <div class="cta">
      <a href="/register?role=athlete" class="btn btn-primary btn-lg">Join as Athlete</a>
      <a href="/register?role=scout" class="btn btn-primary btn-lg">Join as Scout</a>
      <a href="/scout" class="btn btn-ghost btn-lg">Browse Athletes</a>
    </div>
    <p class="muted" style="margin-top:.75rem">Already a member? <a href="/login">Log in</a></p>
  </div>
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
  <h2><?= e($heading ?? 'Latest uploads') ?></h2>
  <?php if (empty($latest)): ?>
    <p class="muted">No videos yet — be the first to upload!</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($latest as $v) { require __DIR__ . '/../partials/video-card.php'; } ?>
    </div>
  <?php endif; ?>
</section>

<?php if (!empty($recommend)): ?>
<section>
  <h2>Recommended athletes</h2>
  <div class="grid people">
    <?php foreach ($recommend as $u): ?>
      <a class="card person-card" href="/profile/<?= (int)$u['id'] ?>">
        <div class="avatar"><?php if (!empty($u['avatar_path'])): ?><img src="<?= e($u['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($u['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($u['name']) ?></h3>
        <p class="muted"><?= e($u['sport'] ?? '—') ?> · <?= e($u['location'] ?? 'Nepal') ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
