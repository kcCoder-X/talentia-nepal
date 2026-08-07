<?php /** @var array $athletes */ /** @var array $sports */ /** @var array $filters */ ?>
<h1>Scout athletes</h1>
<form method="get" action="/scout" class="filters">
  <select name="sport">
    <option value="0">All sports</option>
    <?php foreach ($sports as $s): ?>
      <option value="<?= (int)$s['id'] ?>" <?= $filters['sportId']===(int)$s['id']?'selected':'' ?>><?= e($s['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="location" value="<?= e($filters['location']) ?>" placeholder="Location (e.g. Pokhara)" maxlength="120">
  <input type="number" name="min_age" value="<?= $filters['minAge']?:'' ?>" placeholder="Min age" min="5" max="60">
  <input type="number" name="max_age" value="<?= $filters['maxAge']?:'' ?>" placeholder="Max age" min="5" max="60">
  <button class="btn btn-primary">Filter</button>
</form>

<?php if (empty($athletes)): ?>
  <p class="muted">No athletes match those filters yet.</p>
<?php else: ?>
  <div class="grid people">
    <?php foreach ($athletes as $a):
      $age = !empty($a['dob']) ? (int)((time() - strtotime($a['dob'])) / 31557600) : null; ?>
      <a class="card person-card" href="/profile/<?= (int)$a['id'] ?>">
        <div class="avatar"><?php if (!empty($a['avatar_path'])): ?><img src="<?= e($a['avatar_path']) ?>" alt=""><?php else: ?><span><?= e(mb_substr($a['name'],0,1)) ?></span><?php endif; ?></div>
        <h3><?= e($a['name']) ?></h3>
        <p class="muted"><?= e($a['sport'] ?? '—') ?> · <?= e($a['location'] ?? 'Nepal') ?><?php if ($age): ?> · <?= (int)$age ?> yrs<?php endif; ?></p>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
