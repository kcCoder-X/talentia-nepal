<?php
use Talentia\Auth; use Talentia\Csrf;
/** @var array $profileUser */ /** @var array $videos */
/** @var int $followers */ /** @var int $following */ /** @var bool $isFollowing */
/** @var array $rating */
$age = !empty($profileUser['dob']) ? (int)((time() - strtotime($profileUser['dob'])) / 31557600) : null;
?>
<article class="profile">
  <div class="cover" <?= !empty($profileUser['cover_path']) ? 'style="background-image:url(' . e($profileUser['cover_path']) . ')"' : '' ?>></div>
  <header class="profile-head">
    <div class="avatar lg">
      <?php if (!empty($profileUser['avatar_path'])): ?>
        <img src="<?= e($profileUser['avatar_path']) ?>" alt="">
      <?php else: ?>
        <span><?= e(mb_substr($profileUser['name'],0,1)) ?></span>
      <?php endif; ?>
    </div>
    <div class="head-meta">
      <h1><?= e($profileUser['name']) ?> <span class="role-pill role-<?= e($profileUser['role']) ?>"><?= e(ucfirst($profileUser['role'])) ?></span></h1>
      <p class="muted">
        <?= e($profileUser['sport_name'] ?? '—') ?> ·
        <?= e($profileUser['location'] ?? 'Nepal') ?>
        <?php if ($age): ?> · <?= (int)$age ?> yrs<?php endif; ?>
      </p>
      <?php $role = $profileUser['role'] ?? ''; ?>
      <?php if ($role === 'athlete'): ?>
        <p class="stats">
          <strong><?= count($videos) ?></strong> videos ·
          <strong><?= (int)$followers ?></strong> followers ·
          <strong><?= (int)$following ?></strong> following
        </p>
      <?php elseif ($role === 'scout'): ?>
        <p class="stats">
          <strong><?= (int)$followers ?></strong> followers ·
          <strong><?= (int)$following ?></strong> following
        </p>
      <?php endif; ?>
      <?php if ($role !== 'admin'): ?>
      <div class="rating-block">
        <?php
          $avg = (float)($rating['avg'] ?? 0);
          $full = (int)floor($avg);
        ?>
        <div class="stars-static" title="<?= e(number_format($avg,2)) ?> / 5">
          <?php for ($i=1; $i<=5; $i++): ?>
            <span class="<?= $i <= $full ? 'on' : '' ?>">★</span>
          <?php endfor; ?>
          <span class="muted">&nbsp;<?= number_format($avg,1) ?> · <?= (int)$rating['count'] ?> rating<?= $rating['count'] == 1 ? '' : 's' ?></span>
        </div>
        <?php if (Auth::check() && (int)Auth::id() !== (int)$profileUser['id']): ?>
          <form method="post" action="/rate/<?= (int)$profileUser['id'] ?>" class="rate-form" autocomplete="off">
            <?= Csrf::field() ?>
            <span class="muted">Your rating:</span>
            <span class="stars-input">
              <?php for ($i=5; $i>=1; $i--): ?>
                <input type="radio" name="stars" id="star<?= $i ?>" value="<?= $i ?>" <?= ($rating['mine'] === $i) ? 'checked' : '' ?>>
                <label for="star<?= $i ?>" title="<?= $i ?> stars">★</label>
              <?php endfor; ?>
            </span>
            <button class="btn btn-ghost btn-sm">Submit</button>
          </form>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if ($role === 'admin'): ?>
        <div class="profile-actions">
          <?php if (Auth::check() && (int)Auth::id() !== (int)$profileUser['id']): ?>
            <a class="btn btn-ghost" href="/messages/<?= (int)$profileUser['id'] ?>">Message</a>
          <?php elseif (Auth::check() && (int)Auth::id() === (int)$profileUser['id']): ?>
            <a class="btn btn-ghost" href="/me/edit">Edit profile</a>
          <?php endif; ?>
        </div>
      <?php else: ?>
      <div class="profile-actions">
        <?php if (Auth::check() && (int)Auth::id() !== (int)$profileUser['id']): ?>
          <form method="post" action="/follow/<?= (int)$profileUser['id'] ?>" class="inline">
            <?= Csrf::field() ?>
            <button class="btn <?= $isFollowing ? 'btn-ghost' : 'btn-primary' ?>"><?= $isFollowing ? 'Following ✓' : 'Follow' ?></button>
          </form>
          <a class="btn btn-ghost" href="/messages/<?= (int)$profileUser['id'] ?>">Message</a>
          <?php if (Auth::isScout() && ($profileUser['role'] ?? '') === 'athlete'): ?>
            <form method="post" action="/watchlist/<?= (int)$profileUser['id'] ?>/toggle" class="inline">
              <?= Csrf::field() ?>
              <button class="btn <?= !empty($onWatchlist) ? 'btn-ghost' : 'btn-primary' ?>">
                <?= !empty($onWatchlist) ? 'On Watchlist ✓' : '+ Save to Watchlist' ?>
              </button>
            </form>
          <?php endif; ?>
        <?php elseif (Auth::check() && (int)Auth::id() === (int)$profileUser['id']): ?>
          <a class="btn btn-ghost" href="/me/edit">Edit profile</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if (($profileUser['role'] ?? '') === 'athlete' && (Auth::check() && ((int)Auth::id() === (int)$profileUser['id'] || Auth::isAdmin()))): ?>
        <p class="muted small">Profile views: <strong><?= (int)($profileViews ?? 0) ?></strong> · Scout visits: <strong><?= (int)($scoutVisits ?? 0) ?></strong></p>
      <?php endif; ?>
    </div>
  </header>


  <?php if (!empty($profileUser['bio'])): ?>
    <section class="bio"><h2>About</h2><p><?= nl2br(e($profileUser['bio'])) ?></p></section>
  <?php endif; ?>

  <?php if (!empty($profileUser['achievements'])): ?>
    <section><h2>Achievements</h2><p><?= nl2br(e($profileUser['achievements'])) ?></p></section>
  <?php endif; ?>

  <?php if (!empty($profileUser['phone']) || !empty($profileUser['email'])): ?>
    <section><h2>Contact</h2>
      <p class="muted">
        <?php if (!empty($profileUser['email'])): ?>✉ <?= e($profileUser['email']) ?><?php endif; ?>
        <?php if (!empty($profileUser['phone'])): ?> · ☎ <?= e($profileUser['phone']) ?><?php endif; ?>
      </p>
    </section>
  <?php endif; ?>

  <?php if ($role === 'athlete'): ?>
  <section>
    <h2>Videos</h2>
    <?php if (empty($videos)): ?>
      <p class="muted">No videos yet.</p>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($videos as $v) { $v['author_name'] = $profileUser['name']; require __DIR__ . '/../partials/video-card.php'; } ?>
      </div>
    <?php endif; ?>
  </section>
  <?php endif; ?>
</article>
