<?php /** @var array $threads */ ?>
<section class="container">
  <h1>Inbox</h1>
  <?php if (empty($threads)): ?>
    <p class="muted">No conversations yet. Visit an athlete's profile and tap <em>Message</em>.</p>
  <?php else: ?>
    <ul class="thread-list">
      <?php foreach ($threads as $t): ?>
        <li>
          <a href="/messages/<?= (int)$t['id'] ?>" class="thread-row">
            <div class="avatar">
              <?php if (!empty($t['avatar_path'])): ?><img src="<?= e($t['avatar_path']) ?>" alt="">
              <?php else: ?><span><?= e(mb_substr($t['name'],0,1)) ?></span><?php endif; ?>
            </div>
            <div class="thread-meta">
              <p><strong><?= e($t['name']) ?></strong> <span class="muted">· <?= e(ucfirst($t['role'])) ?></span></p>
              <p class="muted"><?= e(mb_strimwidth((string)$t['last_body'], 0, 80, '…')) ?></p>
            </div>
            <?php if ((int)$t['unread'] > 0): ?>
              <span class="badge"><?= (int)$t['unread'] ?></span>
            <?php endif; ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
