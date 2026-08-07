<?php /** @var array $reports */ ?>
<h1>My scouting reports</h1>
<?php if (empty($reports)): ?>
  <p class="muted">No reports yet. Open a video and click "Generate scouting report".</p>
<?php else: ?>
<table class="data">
  <thead><tr><th>Player</th><th>Recommendation</th><th>Potential</th><th>Status</th><th>Created</th><th>Report PDF</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($reports as $r): ?>
      <tr>
        <td><a href="/reports/<?= (int)$r['id'] ?>"><?= e($r['player_name']) ?></a></td>
        <td><?= e(ucwords(str_replace('_',' ',$r['recommendation']))) ?></td>
        <td><?= e(ucfirst($r['potential'])) ?></td>
        <td><?= empty($r['reviewed_at']) ? '<span class="badge">NEW</span>' : 'Reviewed' ?></td>
        <td><?= e(substr((string)$r['created_at'], 0, 10)) ?></td>
        <td>
          <?php if (!empty($r['pdf_path'])): ?>
            <a class="btn btn-ghost" href="<?= e($r['pdf_path']) ?>" target="_blank" rel="noopener">View PDF</a>
          <?php else: ?>
            <span class="muted">—</span>
          <?php endif; ?>
        </td>
        <td>
          <form method="post" action="/reports/<?= (int)$r['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this report? This cannot be undone.')">
            <?= \Talentia\Csrf::field() ?>
            <button class="btn btn-ghost danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
