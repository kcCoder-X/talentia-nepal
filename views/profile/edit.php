<?php use Talentia\Csrf; /** @var array $profileUser */ /** @var array $sports */ /** @var array $errors */ ?>
<h1>Edit profile</h1>
<form method="post" action="/me/edit" enctype="multipart/form-data" class="form-wide">
  <?= Csrf::field() ?>
  <div class="grid-2">
    <label>Name<input type="text" name="name" value="<?= e($profileUser['name']) ?>" required maxlength="120"></label>
    <label>Phone<input type="text" name="phone" value="<?= e($profileUser['phone'] ?? '') ?>" maxlength="40"></label>
    <label>Location<input type="text" name="location" value="<?= e($profileUser['location'] ?? '') ?>" maxlength="120" placeholder="e.g. Pokhara, Nepal"></label>
    <label>Date of birth<input type="date" name="dob" value="<?= e($profileUser['dob'] ?? '') ?>"></label>
    <label>Sport
      <select name="sport_id">
        <option value="">— Select —</option>
        <?php foreach ($sports as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= ((int)($profileUser['sport_id']??0) === (int)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Avatar (JPG/PNG/WEBP, ≤8 MB)<input type="file" name="avatar" accept="image/*"></label>
    <label>Cover image<input type="file" name="cover" accept="image/*"></label>
  </div>
  <label>Bio<textarea name="bio" rows="4" maxlength="2000"><?= e($profileUser['bio'] ?? '') ?></textarea></label>
  <label>Achievements<textarea name="achievements" rows="4" maxlength="4000" placeholder="Tournaments, awards, clubs..."><?= e($profileUser['achievements'] ?? '') ?></textarea></label>
  <button class="btn btn-primary btn-lg" type="submit">Save profile</button>
</form>
