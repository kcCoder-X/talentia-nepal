<?php use Talentia\Csrf; /** @var array $errors */ ?>
<div class="auth-card">
  <h1>Welcome back</h1>
  <form method="post" action="/login" autocomplete="off" novalidate>
    <?= Csrf::field() ?>
    <!-- Hidden decoy fields to defeat aggressive browser autofill -->
    <input type="text" name="prevent_autofill" value="" style="display:none" tabindex="-1" autocomplete="off">
    <input type="password" name="password_fake" value="" style="display:none" tabindex="-1" autocomplete="off">

    <label>Email<input type="email" name="email" value="" required autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"></label>
    <?php if (!empty($errors['email'])): ?><p class="err"><?= e($errors['email']) ?></p><?php endif; ?>
    <label>Password<input type="password" name="password" required autocomplete="new-password"></label>
    <label class="row"><input type="checkbox" name="remember" value="1"> <span>Remember me for 30 days</span></label>
    <button class="btn btn-primary btn-lg" type="submit">Log in</button>
  </form>
  <p class="muted">New to Talentia? <a href="/register">Create an account</a></p>
</div>
