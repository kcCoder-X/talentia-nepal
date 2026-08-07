<?php use Talentia\Csrf; use Talentia\Database;
/** @var array $errors */
$sports = Database::all('SELECT id, name FROM sports ORDER BY name');
$roleQ  = $_SESSION['__old']['role'] ?? ($_GET['role'] ?? 'athlete');
if (!in_array($roleQ, ['athlete','scout'], true)) $roleQ = 'athlete';
?>
<div class="auth-card auth-card-wide">
  <h1>Create your Talentia account</h1>
  <p class="muted">Athletes get discovered. Scouts discover talent.</p>
  <form method="post" action="/register" autocomplete="off" novalidate>
    <input type="text" name="prevent_autofill" value="" style="display:none" tabindex="-1" autocomplete="off">
    <input type="password" name="password_fake" value="" style="display:none" tabindex="-1" autocomplete="off">
    <?= Csrf::field() ?>

    <div class="role-toggle">
      <label><input type="radio" name="role" value="athlete" <?= $roleQ==='athlete'?'checked':'' ?>> I'm an Athlete</label>
      <label><input type="radio" name="role" value="scout"   <?= $roleQ==='scout'  ?'checked':'' ?>> I'm a Scout</label>
    </div>

    <h3 class="section-title">Account</h3>
    <div class="grid-2">
      <label>Full name<input type="text" name="name" value="<?= old('name') ?>" required maxlength="120"></label>
      <label>Email<input type="email" name="email" value="<?= old('email') ?>" required maxlength="190" autocomplete="off"></label>
      <label>Password<input type="password" name="password" required minlength="8" maxlength="200" autocomplete="new-password"></label>
      <label>Confirm password<input type="password" name="password_confirm" required minlength="8" maxlength="200" autocomplete="new-password"></label>
    </div>
    <?php foreach (['name','email','password','password_confirm','role'] as $k): if (!empty($errors[$k])): ?>
      <p class="err"><?= e($errors[$k]) ?></p>
    <?php endif; endforeach; ?>

    <h3 class="section-title">Contact &amp; Location</h3>
    <div class="grid-2">
      <label>Phone<input type="text" name="phone" value="<?= old('phone') ?>" maxlength="40" placeholder="+977 9..."></label>
      <label>Location<input type="text" name="location" value="<?= old('location') ?>" maxlength="120" placeholder="e.g. Pokhara, Nepal"></label>
    </div>

    <div data-role-section="athlete">
      <h3 class="section-title">Athlete details</h3>
      <div class="grid-2">
        <label>Date of birth<input type="date" name="dob" value="<?= old('dob') ?>"></label>
        <label>Primary sport
          <select name="sport_id">
            <option value="">— Select —</option>
            <?php foreach ($sports as $s): ?>
              <option value="<?= (int)$s['id'] ?>" <?= (string)($_SESSION['__old']['sport_id'] ?? '') === (string)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Position / Role<input type="text" name="position" value="<?= old('position') ?>" maxlength="80" placeholder="e.g. Striker, Batsman, Setter"></label>
        <label>Current club / school<input type="text" name="club" value="<?= old('club') ?>" maxlength="120"></label>
        <label>Height (cm)<input type="number" name="height_cm" value="<?= old('height_cm') ?>" min="80" max="250"></label>
        <label>Weight (kg)<input type="number" name="weight_kg" value="<?= old('weight_kg') ?>" min="20" max="200"></label>
        <label>Dominant side
          <select name="dominant">
            <option value="">—</option>
            <?php foreach (['Right','Left','Both'] as $d): ?>
              <option value="<?= $d ?>" <?= ($_SESSION['__old']['dominant'] ?? '')===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Years playing<input type="number" name="years_experience" value="<?= old('years_experience') ?>" min="0" max="60"></label>
      </div>
      <label>Achievements<textarea name="achievements" rows="3" maxlength="4000" placeholder="Tournaments, awards, representative teams..."><?= old('achievements') ?></textarea></label>
    </div>

    <div data-role-section="scout">
      <h3 class="section-title">Scout details</h3>
      <div class="grid-2">
        <label>Organisation / Club<input type="text" name="organization" value="<?= old('organization') ?>" maxlength="120"></label>
        <label>Role / Title<input type="text" name="position" value="<?= old('position') ?>" maxlength="80" placeholder="e.g. Head Scout, Technical Director"></label>
        <label>Sports of interest
          <select name="sport_id">
            <option value="">— Any —</option>
            <?php foreach ($sports as $s): ?>
              <option value="<?= (int)$s['id'] ?>" <?= (string)($_SESSION['__old']['sport_id'] ?? '') === (string)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Website<input type="url" name="website" value="<?= old('website') ?>" maxlength="190" placeholder="https://"></label>
      </div>
      <label>About you / your organisation<textarea name="bio" rows="3" maxlength="2000"><?= old('bio') ?></textarea></label>
    </div>

    <label class="check"><input type="checkbox" name="terms" value="1" required> I agree to the Terms &amp; Privacy Policy.</label>

    <button class="btn btn-primary btn-lg" type="submit">Create account</button>
  </form>
  <p class="muted">Have an account? <a href="/login">Log in</a></p>
</div>

<script>
(function () {
  const radios = document.querySelectorAll('input[name="role"]');
  const sections = document.querySelectorAll('[data-role-section]');
  function sync() {
    const r = document.querySelector('input[name="role"]:checked')?.value || 'athlete';
    sections.forEach(s => s.style.display = (s.dataset.roleSection === r) ? '' : 'none');
  }
  radios.forEach(r => r.addEventListener('change', sync));
  sync();
})();
</script>
