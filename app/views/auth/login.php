<section class="narrow">
    <h1>Log in</h1>
    <form method="post" action="<?= e(url('auth/login')) ?>" data-validate novalidate>
        <?= Csrf::field() ?>
        <div class="field">
            <label for="login">Username or email</label>
            <input id="login" name="login" type="text" value="<?= e($old['login'] ?? '') ?>" required autocomplete="username">
            <small class="error" data-error-for="login"><?= e($errors['login'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <small class="error" data-error-for="password"><?= e($errors['password'] ?? '') ?></small>
        </div>
        <button class="btn" type="submit">Log in</button>
        <p class="muted">No account? <a href="<?= e(url('auth/register')) ?>">Register</a></p>
    </form>
</section>
