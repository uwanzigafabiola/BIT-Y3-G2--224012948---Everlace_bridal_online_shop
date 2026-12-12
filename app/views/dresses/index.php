<div class="page-head">
    <h1>Dresses</h1>
    <?php if (Auth::isAdmin()): ?>
        <a class="btn" href="<?= e(url('admin/dresses')) ?>">Manage dresses</a>
    <?php endif; ?>
</div>

<form class="filters" method="get" action="index.php" data-live-filters>
    <input type="hidden" name="r" value="dresses">
    <div class="field">
        <label for="q">Search by name</label>
        <input id="q" name="q" type="search" value="<?= e($filters['q']) ?>" placeholder="e.g. lace" autocomplete="off">
    </div>
    <div class="field">
        <label for="size">Size</label>
        <select id="size" name="size">
            <option value="">All</option>
            <?php foreach ($sizes as $s): ?>
                <option value="<?= e($s) ?>" <?= $filters['size'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="color">Color</label>
        <select id="color" name="color">
            <option value="">All</option>
            <?php foreach ($colors as $c): ?>
                <option value="<?= e($c) ?>" <?= $filters['color'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field check">
        <label><input type="checkbox" name="available" value="1" <?= $filters['only'] ? 'checked' : '' ?>> Available only</label>
    </div>
    <noscript><button class="btn" type="submit">Filter</button></noscript>
</form>

<p class="muted" id="result-count" aria-live="polite"><?= count($dresses) ?> dress(es) found</p>

<div class="grid" id="dress-results" data-can-rent="<?= Auth::isAdmin() ? '0' : '1' ?>"
     data-api="<?= e(url('api/dresses')) ?>" data-rent="<?= e(url('rentals/create')) ?>">
    <?php foreach ($dresses as $d): ?>
        <article class="card" data-dress-id="<?= (int) $d['dress_id'] ?>">
            <?php if ($img = Dress::imageUrl($d['image'])): ?>
                <img class="card-img" src="<?= e($img) ?>" alt="<?= e($d['name']) ?>" loading="lazy">
            <?php else: ?>
                <div class="card-img placeholder">No photo</div>
            <?php endif; ?>
            <h3><?= e($d['name']) ?></h3>
            <p class="muted">Size <?= e($d['size']) ?> &middot; <?= e($d['color']) ?></p>
            <?php if ($d['description']): ?><p class="desc"><?= e($d['description']) ?></p><?php endif; ?>
            <p class="price"><?= e(money($d['rental_price'])) ?> <span class="muted">/ day</span></p>
            <p><span class="badge <?= $d['available'] ? 'badge-ok' : 'badge-off' ?>"><?= $d['available'] ? 'Available' : 'Unavailable' ?></span></p>
            <?php if ($d['available'] && !Auth::isAdmin()): ?>
                <div class="actions">
                    <a class="btn btn-small" href="<?= e(url('rentals/create', ['dress_id' => $d['dress_id']])) ?>">Rent this dress</a>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
