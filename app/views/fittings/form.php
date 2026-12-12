<section class="narrow">
    <h1><?= e($title) ?></h1>
    <?php if (!$rentals): ?>
        <p class="muted">You need a rental before you can book a fitting.</p>
        <a class="btn" href="<?= e(url('rentals/create')) ?>">Create a rental</a>
    <?php else: ?>
    <form method="post" action="<?= e($action) ?>" data-validate novalidate>
        <?= Csrf::field() ?>
        <?php if (!empty($old['fitting_id'])): ?>
            <input type="hidden" name="id" value="<?= (int) $old['fitting_id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="rental_id">Rental</label>
            <select id="rental_id" name="rental_id" required>
                <option value="">Choose a rental</option>
                <?php foreach ($rentals as $r): ?>
                    <option value="<?= (int) $r['rental_id'] ?>" <?= (string) ($old['rental_id'] ?? '') === (string) $r['rental_id'] ? 'selected' : '' ?>>
                        #<?= (int) $r['rental_id'] ?> &ndash; <?= e($r['dress_name']) ?><?= Auth::isAdmin() ? ' (' . e($r['customer_name']) . ')' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="error" data-error-for="rental_id"><?= e($errors['rental_id'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="fitting_date">Date and time</label>
            <input id="fitting_date" name="fitting_date" type="datetime-local" value="<?= e($old['fitting_date'] ?? '') ?>" required>
            <small class="error" data-error-for="fitting_date"><?= e($errors['fitting_date'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="notes">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="3" maxlength="255"><?= e($old['notes'] ?? '') ?></textarea>
            <small class="error" data-error-for="notes"><?= e($errors['notes'] ?? '') ?></small>
        </div>
        <?php if (Auth::isAdmin()): ?>
        <div class="field check">
            <label><input type="checkbox" name="completed" value="1" <?= !empty($old['completed']) ? 'checked' : '' ?>> Fitting completed</label>
        </div>
        <?php endif; ?>
        <button class="btn" type="submit">Save</button>
        <a class="btn btn-outline" href="<?= e(url('fittings')) ?>">Cancel</a>
    </form>
    <?php endif; ?>
</section>
