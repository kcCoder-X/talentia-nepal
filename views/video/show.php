<?php use Talentia\Auth; use Talentia\Csrf;
/** @var array $video */ /** @var array $comments */ /** @var int $likes */ /** @var bool $liked */
?>
<article class="video-page">
  <video controls preload="metadata" <?= !empty($video['thumb_path']) ? 'poster="' . e($video['thumb_path']) . '"' : '' ?>>
    <source src="<?= e($video['file_path']) ?>" type="video/mp4">
  </video>
  <header>
    <h1><?= e($video['title']) ?></h1>
    <p class="muted">
      by <a href="/profile/<?= (int)$video['user_id'] ?>"><?= e($video['author_name']) ?></a> ·
      <?= (int)$video['views'] ?> views ·
      <?= e(date('M j, Y', strtotime($video['created_at']))) ?>
    </p>
  </header>

  <?php if (!empty($video['description'])): ?>
    <p class="desc"><?= nl2br(e($video['description'])) ?></p>
  <?php endif; ?>

  <div class="video-actions">
    <?php if (Auth::check()): ?>
      <form method="post" action="/video/<?= (int)$video['id'] ?>/like" class="inline">
        <?= Csrf::field() ?>
        <button class="btn <?= $liked ? 'btn-primary' : 'btn-ghost' ?>"><?= $liked ? '♥' : '♡' ?> <?= (int)$likes ?></button>
      </form>
    <?php else: ?>
      <a class="btn btn-ghost" href="/login">♡ <?= (int)$likes ?></a>
    <?php endif; ?>
    <button class="btn btn-ghost" data-share data-url="<?= e(url('/video/' . (int)$video['id'])) ?>">Share</button>
    <?php if (Auth::check() && Auth::isScout()): ?>
      <a class="btn btn-primary" href="/video/<?= (int)$video['id'] ?>/scout-report/new">Generate scouting report</a>
    <?php endif; ?>

    <?php if (Auth::check() && ((int)Auth::id() === (int)$video['user_id'] || Auth::isAdmin())): ?>
      <form method="post" action="/video/<?= (int)$video['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this video?')">
        <?= Csrf::field() ?>
        <button class="btn btn-ghost danger">Delete</button>
      </form>
    <?php endif; ?>
  </div>

  <section id="comments">
    <h2>Comments (<?= count($comments) ?>)</h2>
    <?php if (Auth::check()): ?>
      <form method="post" action="/video/<?= (int)$video['id'] ?>/comment" class="comment-form">
        <?= Csrf::field() ?>
        <textarea name="body" rows="2" maxlength="1000" placeholder="Add a comment..." required></textarea>
        <button class="btn btn-primary">Post</button>
      </form>
    <?php else: ?>
      <p class="muted"><a href="/login">Log in</a> to comment.</p>
    <?php endif; ?>
    <ul class="comments">
      <?php foreach ($comments as $c): ?>
        <li>
          <div class="avatar"><?php if (!empty($c['avatar_path'])): ?><img src="<?= e($c['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($c['name'],0,1)) ?></span><?php endif; ?></div>
          <div>
            <p><strong><a href="/profile/<?= (int)$c['user_id'] ?>"><?= e($c['name']) ?></a></strong>
              <span class="muted"><?= e(date('M j, Y', strtotime($c['created_at']))) ?></span></p>
            <p><?= nl2br(e($c['body'])) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</article>
