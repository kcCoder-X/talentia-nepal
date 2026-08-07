<?php $messages = flash(); if (!empty($messages)): ?>
  <div class="flashes">
    <?php foreach ($messages as $m): ?>
      <div class="flash flash-<?= e($m['type']) ?>"><?= e($m['msg']) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
