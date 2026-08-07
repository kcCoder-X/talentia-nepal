<?php /** @var array $v */ ?>
<a class="card video-card" href="/video/<?= (int)$v['id'] ?>">
  <div class="thumb">
    <?php if (!empty($v['thumb_path'])): ?>
      <img src="<?= e($v['thumb_path']) ?>" alt="<?= e($v['title']) ?>" loading="lazy">
    <?php else: ?>
      <div class="thumb-fallback">▶</div>
    <?php endif; ?>
  </div>
  <div class="meta">
    <h3><?= e($v['title']) ?></h3>
    <p class="muted">
      <?= e($v['author_name'] ?? '') ?> ·
      <?= e(date('M j', strtotime($v['created_at']))) ?> ·
      <?= (int)($v['views'] ?? 0) ?> views
      <?php if (isset($v['likes'])): ?> · ♥ <?= (int)$v['likes'] ?><?php endif; ?>
    </p>
  </div>
</a>
