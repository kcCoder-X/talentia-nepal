<?php /** @var array $visits */ /** @var array $watchers */ ?>
<h1>Scout activity</h1>
<p class="muted">Who's been looking at you.</p>

<section>
  <h2>Scouts who recently visited your profile</h2>
  <?php if (empty($visits)): ?>
    <p class="muted">No scout visits yet. Upload more highlights to get noticed.</p>
  <?php else: ?>
  <div class="grid people">
    <?php foreach ($visits as $u): ?>
      <a class="card person-card" href="/profile/<?= (int)$u['id'] ?>">
        <div class="avatar"><?php if (!empty($u['avatar_path'])): ?><img src="<?= e($u['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($u['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($u['name']) ?></h3>
        <p class="muted">Scout · <?= e(substr((string)$u['visited_at'], 0, 10)) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<section>
  <h2>Scouts who have you on their watchlist</h2>
  <?php if (empty($watchers)): ?>
    <p class="muted">No one yet.</p>
  <?php else: ?>
  <div class="grid people">
    <?php foreach ($watchers as $u): ?>
      <a class="card person-card" href="/profile/<?= (int)$u['id'] ?>">
        <div class="avatar"><?php if (!empty($u['avatar_path'])): ?><img src="<?= e($u['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($u['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($u['name']) ?></h3>
        <p class="muted">Scout · status: <?= e(str_replace('_',' ', (string)$u['status'])) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
