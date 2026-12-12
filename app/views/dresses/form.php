<section class="narrow wide">
    <h1><?= e($title) ?></h1>
    <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" data-validate novalidate>
        <?= Csrf::field() ?>
        <?php if (!empty($old['dress_id'])): ?>
            <input type="hidden" name="id" value="<?= (int) $old['dress_id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="name">Dress name</label>
            <input id="name" name="name" type="text" value="<?= e($old['name'] ?? '') ?>" required minlength="2" maxlength="100">
            <small class="error" data-error-for="name"><?= e($errors['name'] ?? '') ?></small>
        </div>
        <div class="two-col">
            <div class="field">
                <label for="size">Size</label>
                <select id="size" name="size" required>
                    <option value="">Choose size</option>
                    <?php foreach ($sizes as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($old['size'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="error" data-error-for="size"><?= e($errors['size'] ?? '') ?></small>
            </div>
            <div class="field">
                <label for="color">Color</label>
                <input id="color" name="color" type="text" value="<?= e($old['color'] ?? '') ?>" required minlength="2" maxlength="40">
                <small class="error" data-error-for="color"><?= e($errors['color'] ?? '') ?></small>
            </div>
        </div>
        <div class="field">
            <label for="rental_price">Rental price per day (RWF)</label>
            <input id="rental_price" name="rental_price" type="number" min="0" max="99999999.99" step="0.01" value="<?= e($old['rental_price'] ?? '') ?>" required>
            <small class="error" data-error-for="rental_price"><?= e($errors['rental_price'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="description">Description (optional)</label>
            <textarea id="description" name="description" rows="3" maxlength="500" placeholder="Fabric, style, train length, alterations..."><?= e($old['description'] ?? '') ?></textarea>
            <small class="error" data-error-for="description"><?= e($errors['description'] ?? '') ?></small>
        </div>
        <div class="field">
            <label for="image">Photo (optional, JPG / PNG / WEBP, max 2 MB)</label>
            <?php if (!empty($old['image'])): ?>
                <p><img class="thumb thumb-lg" src="<?= e(Dress::imageUrl($old['image'])) ?>" alt="Current photo"></p>
                <label class="inline-check"><input type="checkbox" name="remove_image" value="1"> Remove current photo</label>
            <?php endif; ?>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <small class="error" data-error-for="image"><?= e($errors['image'] ?? '') ?></small>
        </div>
        <div class="field check">
            <label><input type="checkbox" name="available" value="1" <?= !empty($old['available']) ? 'checked' : '' ?>> Available for rent</label>
        </div>
        <button class="btn" type="submit">Save dress</button>
        <a class="btn btn-outline" href="<?= e(url('admin/dresses')) ?>">Cancel</a>
    </form>
</section>
