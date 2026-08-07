<?php use Talentia\Csrf; /** @var array $errors */ ?>
<h1>Upload video</h1>
<p class="muted">MP4 only · max 100 MB · keep it under 3 minutes for best results.</p>
<form method="post" action="/upload" enctype="multipart/form-data" class="form-wide" id="upload-form">
  <?= Csrf::field() ?>
  <label>Title<input type="text" name="title" value="<?= old('title') ?>" required maxlength="180"></label>
  <?php if (!empty($errors['title'])): ?><p class="err"><?= e($errors['title']) ?></p><?php endif; ?>
  <label>Description<textarea name="description" rows="4" maxlength="4000"><?= old('description') ?></textarea></label>
  <label>Video file (MP4)<input type="file" name="video" accept="video/mp4" required></label>
  <?php if (!empty($errors['video'])): ?><p class="err"><?= e($errors['video']) ?></p><?php endif; ?>
  <button class="btn btn-primary btn-lg" type="submit">Upload</button>
</form>
<script src="/assets/js/upload.js" defer></script>
