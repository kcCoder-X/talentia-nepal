<?php use Talentia\Csrf; /** @var array $target */ /** @var array $errors */ ?>
<h1>Message <?= e($target['name']) ?></h1>
<form method="post" action="/scout/contact/<?= (int)$target['id'] ?>" class="form-wide">
  <?= Csrf::field() ?>
  <label>Message<textarea name="body" rows="6" maxlength="2000" required><?= old('body') ?></textarea></label>
  <?php if (!empty($errors['body'])): ?><p class="err"><?= e($errors['body']) ?></p><?php endif; ?>
  <button class="btn btn-primary btn-lg">Send</button>
</form>
