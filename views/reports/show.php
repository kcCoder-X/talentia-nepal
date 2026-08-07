<?php /** @var array $report */ /** @var array $spec */ ?>
<article class="report">
  <header>
    <h1>Scouting report</h1>
    <p class="muted">Player: <a href="/profile/<?= (int)$report['player_id'] ?>"><?= e($report['player_name']) ?></a>
       · Scout: <?= e($report['scout_name']) ?>
       · Created: <?= e(substr((string)$report['created_at'], 0, 16)) ?></p>
    <p>
      <span class="badge badge-lg">Potential: <?= e(ucfirst($report['potential'])) ?></span>
      <span class="badge badge-lg">Recommendation: <?= e(ucwords(str_replace('_',' ',$report['recommendation']))) ?></span>
      <?php if (!empty($report['pdf_path'])): ?>
        <a class="btn btn-primary" href="<?= e($report['pdf_path']) ?>" target="_blank" rel="noopener">View report PDF</a>
      <?php endif; ?>
      <?php if ((int)$report['scout_id'] === (int)\Talentia\Auth::id() || \Talentia\Auth::isAdmin()): ?>
        <form method="post" action="/reports/<?= (int)$report['id'] ?>/delete" class="inline" onsubmit="return confirm('Delete this report? This cannot be undone.')">
          <?= \Talentia\Csrf::field() ?>
          <button class="btn btn-ghost danger" type="submit">Delete report</button>
        </form>
      <?php endif; ?>
    </p>
  </header>

  <?php foreach ($spec as $section => $def): ?>
    <section>
      <h2><?= e($def['label']) ?></h2>
      <?php if (!empty($def['textarea'])): ?>
        <?php foreach ($def['fields'] as $field => $label): $val = $report['payload'][$section][$field] ?? ''; if ($val === '' || $val === null) continue; ?>
          <h3><?= e($label) ?></h3>
          <p><?= nl2br(e((string)$val)) ?></p>
        <?php endforeach; ?>
      <?php else: ?>
        <table class="kv">
          <?php foreach ($def['fields'] as $field => $label): $val = $report['payload'][$section][$field] ?? ''; ?>
            <tr>
              <th><?= e($label) ?></th>
              <td>
                <?php if (!empty($def['rating'])): ?>
                  <span class="rating-bar"><span style="width:<?= (int)$val * 10 ?>%"></span></span> <?= (int)$val ?>/10
                <?php else: ?>
                  <?= e((string)$val) ?: '—' ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</article>
