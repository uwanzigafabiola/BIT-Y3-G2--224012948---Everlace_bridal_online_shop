<section class="narrow">
    <h1>Create account</h1>
    <form method="post" action="<?= e(url('auth/register')) ?>" data-validate novalidate>
        <?= Csrf::field() ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="<?= e($old['username'] ?? '') ?>"
                   required pattern="[A-Za-z0-9_]{3,50}" data-msg-pattern="3-50 letters, numbers or underscore." autocomplete="username">
            <small class="error" data-error-for="username"><?= e($errors['username'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="120" autocomplete="email">
            <small class="error" data-error-for="email"><?= e($errors['email'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8"
                   pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" data-msg-pattern="Use 8+ characters with letters and numbers." autocomplete="new-password">
            <small class="error" data-error-for="password"><?= e($errors['password'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="confirm">Confirm password</label>
            <input id="confirm" name="confirm" type="password" required data-match="password" autocomplete="new-password">
            <small class="error" data-error-for="confirm"><?= e($errors['confirm'] ?? '') ?></small>
        </div>
        <button class="btn" type="submit">Register</button>
        <p class="muted">Already registered? <a href="<?= e(url('auth/login')) ?>">Log in</a></p>
    </form>
</section>
