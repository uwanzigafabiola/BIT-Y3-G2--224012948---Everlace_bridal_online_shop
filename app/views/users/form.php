<?php $editing = !empty($old['user_id']); ?>
<section class="narrow">
    <h1><?= e($title) ?></h1>
    <form method="post" action="<?= e($action) ?>" data-validate novalidate>
        <?= Csrf::field() ?>
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= (int) $old['user_id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="<?= e($old['username'] ?? '') ?>"
                   required pattern="[A-Za-z0-9_]{3,50}" data-msg-pattern="3-50 letters, numbers or underscore.">
            <small class="error" data-error-for="username"><?= e($errors['username'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="120">
            <small class="error" data-error-for="email"><?= e($errors['email'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= e($r) ?>" <?= ($old['role'] ?? 'customer') === $r ? 'selected' : '' ?>><?= e(ucfirst($r)) ?></option>
                <?php endforeach; ?>
            </select>
            <small class="error" data-error-for="role"><?= e($errors['role'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="password"><?= $editing ? 'New password (leave blank to keep current)' : 'Password' ?></label>
            <input id="password" name="password" type="password" <?= $editing ? '' : 'required' ?>
                   pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" data-msg-pattern="Use 8+ characters with letters and numbers." autocomplete="new-password">
            <small class="error" data-error-for="password"><?= e($errors['password'] ?? '') ?></small>
        </div>
        <button class="btn" type="submit">Save</button>
        <a class="btn btn-outline" href="<?= e(url('users')) ?>">Cancel</a>
    </form>
</section>
