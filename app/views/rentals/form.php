<section class="narrow">
    <h1><?= e($title) ?></h1>
    <form method="post" action="<?= e($action) ?>" data-validate data-quote="<?= e(url('api/quote')) ?>" novalidate>
        <?= Csrf::field() ?>
        <?php if (!empty($old['rental_id'])): ?>
            <input type="hidden" name="id" value="<?= (int) $old['rental_id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="dress_id">Dress</label>
            <select id="dress_id" name="dress_id" required>
                <option value="">Choose a dress</option>
                <?php foreach ($dresses as $d): ?>
                    <option value="<?= (int) $d['dress_id'] ?>" <?= (string) ($old['dress_id'] ?? '') === (string) $d['dress_id'] ? 'selected' : '' ?>>
                        <?= e($d['name']) ?> (<?= e($d['size']) ?>) &ndash; <?= e(money($d['rental_price'])) ?>/day
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="error" data-error-for="dress_id"><?= e($errors['dress_id'] ?? '') ?></small>
        </div>

        <?php if (Auth::isAdmin()): ?>
        <div class="field">
            <label for="customer_id">Customer</label>
            <select id="customer_id" name="customer_id" required>
                <option value="">Choose a customer</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= (int) $c['user_id'] ?>" <?= (string) ($old['customer_id'] ?? '') === (string) $c['user_id'] ? 'selected' : '' ?>><?= e($c['username']) ?></option>
                <?php endforeach; ?>
            </select>
            <small class="error" data-error-for="customer_id"><?= e($errors['customer_id'] ?? '') ?></small>
        </div>
        <?php endif; ?>

        <div class="field">
            <label for="start_date">Start date</label>
            <input id="start_date" name="start_date" type="date" value="<?= e($old['start_date'] ?? '') ?>" required>
            <small class="error" data-error-for="start_date"><?= e($errors['start_date'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="end_date">End date</label>
            <input id="end_date" name="end_date" type="date" value="<?= e($old['end_date'] ?? '') ?>" required data-not-before="start_date">
            <small class="error" data-error-for="end_date"><?= e($errors['end_date'] ?? '') ?></small>
        </div>

        <?php if (Auth::isAdmin()): ?>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= e($s) ?>" <?= ($old['status'] ?? 'pending') === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
                <?php endforeach; ?>
            </select>
            <small class="error" data-error-for="status"><?= e($errors['status'] ?? '') ?></small>
        </div>
        <?php endif; ?>

        <p class="quote" id="quote" aria-live="polite">Choose a dress and dates to see the total.</p>

        <button class="btn" type="submit">Save rental</button>
        <a class="btn btn-outline" href="<?= e(url('rentals')) ?>">Cancel</a>
    </form>
</section>
