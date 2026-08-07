<?php /** @var array $stats */ /** @var array $signups */ ?>
<h1>Dashboard</h1>
<div class="stat-grid">
  <div class="stat"><span><?= (int)$stats['users'] ?></span>Users</div>
  <div class="stat"><span><?= (int)$stats['athletes'] ?></span>Athletes</div>
  <div class="stat"><span><?= (int)$stats['scouts'] ?></span>Scouts</div>
  <div class="stat"><span><?= (int)$stats['videos'] ?></span>Videos</div>
  <div class="stat"><span><?= (int)$stats['likes'] ?></span>Likes</div>
  <div class="stat"><span><?= (int)$stats['comments'] ?></span>Comments</div>
</div>
<h2>Signups (last 14 days)</h2>
<table>
  <thead><tr><th>Date</th><th>New users</th></tr></thead>
  <tbody>
    <?php foreach ($signups as $row): ?>
      <tr><td><?= e($row['d']) ?></td><td><?= (int)$row['c'] ?></td></tr>
    <?php endforeach; ?>
    <?php if (empty($signups)): ?><tr><td colspan="2" class="muted">No recent signups.</td></tr><?php endif; ?>
  </tbody>
</table>
