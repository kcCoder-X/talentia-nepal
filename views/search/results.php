<?php /** @var string $q */ /** @var array $athletes */ /** @var array $sports */ /** @var array $videos */ ?>
<h1>Search</h1>
<form method="get" action="/search" class="search big">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Athletes, sports, videos..." autofocus maxlength="100">
  <button class="btn btn-primary">Search</button>
</form>

<?php if ($q === ''): ?>
  <p class="muted">Type a name, sport, or location to search.</p>
<?php else: ?>
  <h2>People (<?= count($athletes) ?>)</h2>
  <?php if (empty($athletes)): ?><p class="muted">No people found.</p><?php else: ?>
    <div class="grid people">
      <?php foreach ($athletes as $a): ?>
        <a class="card person-card" href="/profile/<?= (int)$a['id'] ?>">
          <div class="avatar"><?php if (!empty($a['avatar_path'])): ?><img src="<?= e($a['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($a['name'],0,1)) ?></span><?php endif; ?></div>
          <h3><?= e($a['name']) ?></h3>
          <p class="muted"><?= e($a['sport'] ?? '—') ?> · <?= e($a['location'] ?? 'Nepal') ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <h2>Sports</h2>
  <?php if (empty($sports)): ?><p class="muted">—</p><?php else: ?>
    <ul class="chips">
      <?php foreach ($sports as $s): ?>
        <li><a class="chip" href="/scout?sport=<?= (int)$s['id'] ?>"><?= e($s['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <h2>Videos (<?= count($videos) ?>)</h2>
  <?php if (empty($videos)): ?><p class="muted">No videos found.</p><?php else: ?>
    <div class="grid">
      <?php foreach ($videos as $v) { require __DIR__ . '/../partials/video-card.php'; } ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
