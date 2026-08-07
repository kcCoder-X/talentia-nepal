<?php /** @var array $video */ /** @var array $player */ /** @var array $spec */ ?>
<h1>New scouting report</h1>
<p class="muted">Player: <a href="/profile/<?= (int)$player['id'] ?>"><?= e($player['name']) ?></a> · Video: <a href="/video/<?= (int)$video['id'] ?>"><?= e($video['title']) ?></a></p>

<form method="post" action="/video/<?= (int)$video['id'] ?>/scout-report" class="report-form">

  <?= \Talentia\Csrf::field() ?>

  <?php foreach ($spec as $section => $def): ?>
    <fieldset>
      <legend><?= e($def['label']) ?></legend>
      <div class="grid-2">
        <?php foreach ($def['fields'] as $field => $label): ?>
          <label>
            <span><?= e($label) ?></span>
            <?php if (!empty($def['rating'])): ?>
              <input type="number" name="<?= $section ?>[<?= $field ?>]" min="0" max="10" step="1" value="0">
            <?php elseif (!empty($def['textarea'])): ?>
              <textarea name="<?= $section ?>[<?= $field ?>]" rows="3" maxlength="4000"></textarea>
            <?php else: ?>
              <input type="text" name="<?= $section ?>[<?= $field ?>]" maxlength="200"
                     value="<?= $field==='name' ? e($player['name']) : '' ?>">
            <?php endif; ?>
          </label>
        <?php endforeach; ?>
      </div>
    </fieldset>
  <?php endforeach; ?>

  <fieldset>
    <legend>Verdict</legend>
    <div class="grid-2">
      <label>
        <span>Development Potential</span>
        <select name="potential">
          <option value="low">Low</option>
          <option value="medium" selected>Medium</option>
          <option value="high">High</option>
          <option value="elite">Elite</option>
        </select>
      </label>
      <label>
        <span>Recruitment Recommendation</span>
        <select name="recommendation">
          <option value="not_suitable">Not Suitable</option>
          <option value="monitor" selected>Monitor</option>
          <option value="under_review">Under Review</option>
          <option value="trial_recommended">Trial Recommended</option>
          <option value="immediate_recruitment">Immediate Recruitment</option>
        </select>
      </label>
    </div>
  </fieldset>

  <button type="submit" class="btn btn-primary btn-lg">Generate Report</button>
</form>
