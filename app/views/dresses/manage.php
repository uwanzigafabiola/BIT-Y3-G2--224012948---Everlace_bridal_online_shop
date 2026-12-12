<div class="page-head">
    <div>
        <h1>Manage dresses</h1>
        <p class="muted">Your inventory: add new dresses, change prices and details, or take a dress off the shelf.</p>
    </div>
    <a class="btn" href="<?= e(url('dresses/create')) ?>">+ Add new dress</a>
</div>

<form class="filters filters-simple" method="get" action="index.php">
    <input type="hidden" name="r" value="admin/dresses">
    <div class="field">
        <label for="q">Search inventory</label>
        <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Dress name">
    </div>
    <button class="btn" type="submit">Search</button>
</form>

<?php if (!$dresses): ?>
    <p class="muted">No dresses found. <a href="<?= e(url('dresses/create')) ?>">Add the first one.</a></p>
<?php else: ?>
<div class="table-wrap">
<table data-toggle="<?= e(url('api/dresses/toggle')) ?>">
    <thead>
        <tr><th>Photo</th><th>Name</th><th>Size</th><th>Color</th><th>Price / day</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($dresses as $d): ?>
        <tr>
            <td>
                <?php if ($img = Dress::imageUrl($d['image'])): ?>
                    <img class="thumb" src="<?= e($img) ?>" alt="<?= e($d['name']) ?>" loading="lazy">
                <?php else: ?>
                    <span class="thumb placeholder">None</span>
                <?php endif; ?>
            </td>
            <td><strong><?= e($d['name']) ?></strong><?php if ($d['description']): ?><br><span class="muted small"><?= e(mb_strimwidth($d['description'], 0, 70, '...')) ?></span><?php endif; ?></td>
            <td><?= e($d['size']) ?></td>
            <td><?= e($d['color']) ?></td>
            <td><?= e(money($d['rental_price'])) ?></td>
            <td><span class="badge <?= $d['available'] ? 'badge-ok' : 'badge-off' ?>"><?= $d['available'] ? 'Available' : 'Unavailable' ?></span></td>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="<?= e(url('dresses/edit', ['id' => $d['dress_id']])) ?>">Edit</a>
                <button type="button" class="btn btn-small btn-outline" data-toggle-dress="<?= (int) $d['dress_id'] ?>">
                    <?= $d['available'] ? 'Mark unavailable' : 'Mark available' ?>
                </button>
                <form method="post" action="<?= e(url('dresses/delete')) ?>" class="inline-form" data-confirm="Delete this dress?">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $d['dress_id'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
