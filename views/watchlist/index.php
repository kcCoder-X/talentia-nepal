<?php /** @var array $items */ /** @var ?string $status */ ?>
<h1>My Watchlist</h1>
<nav class="tabs">
  <a href="/watchlist" class="<?= !$status ? 'active' : '' ?>">All</a>
  <a href="/watchlist?status=saved" class="<?= $status==='saved' ? 'active' : '' ?>">Saved</a>
  <a href="/watchlist?status=under_review" class="<?= $status==='under_review' ? 'active' : '' ?>">Under Review</a>
  <a href="/watchlist?status=contacted" class="<?= $status==='contacted' ? 'active' : '' ?>">Contacted</a>
  <a href="/watchlist?status=rejected" class="<?= $status==='rejected' ? 'active' : '' ?>">Rejected</a>
</nav>
<?php if (empty($items)): ?>
  <p class="muted">No players yet. Visit <a href="/discover">Discover</a> and save promising players.</p>
<?php else: ?>
<table class="data">
  <thead><tr><th>Player</th><th>Sport</th><th>Location</th><th>Status</th><th>Saved</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($items as $u): ?>
    <tr>
      <td><a href="/profile/<?= (int)$u['id'] ?>"><?= e($u['name']) ?></a></td>
      <td><?= e($u['sport'] ?? '—') ?></td>
      <td><?= e($u['location'] ?? '—') ?></td>
      <td>
        <form method="post" action="/watchlist/<?= (int)$u['id'] ?>/status" class="inline">
          <?= \Talentia\Csrf::field() ?>
          <select name="status" onchange="this.form.submit()">
            <?php foreach (['saved','under_review','contacted','rejected'] as $s): ?>
              <option value="<?= $s ?>" <?= $u['status']===$s ? 'selected' : '' ?>><?= e(str_replace('_',' ',$s)) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </td>
      <td><?= e(substr((string)$u['saved_at'], 0, 10)) ?></td>
      <td>
        <form method="post" action="/watchlist/<?= (int)$u['id'] ?>/toggle" class="inline">
          <?= \Talentia\Csrf::field() ?>
          <button class="btn btn-ghost btn-sm" type="submit">Remove</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
