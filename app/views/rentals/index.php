<div class="page-head">
    <h1><?= Auth::isAdmin() ? 'All rentals' : 'My rentals' ?></h1>
    <a class="btn" href="<?= e(url('rentals/create')) ?>">New rental</a>
</div>

<?php if (!$rentals): ?>
    <p class="muted">No rentals yet.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>#</th><th>Dress</th>
            <?php if (Auth::isAdmin()): ?><th>Customer</th><?php endif; ?>
            <th>From</th><th>To</th><th>Total</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rentals as $r): ?>
        <tr>
            <td><?= (int) $r['rental_id'] ?></td>
            <td><?= e($r['dress_name']) ?></td>
            <?php if (Auth::isAdmin()): ?><td><?= e($r['customer_name']) ?></td><?php endif; ?>
            <td><?= e($r['start_date']) ?></td>
            <td><?= e($r['end_date']) ?></td>
            <td><?= e(money($r['total'])) ?></td>
            <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="<?= e(url('fittings/create', ['rental_id' => $r['rental_id']])) ?>">Book fitting</a>
                <?php if (Auth::isAdmin()): ?>
                    <a class="btn btn-small btn-outline" href="<?= e(url('rentals/edit', ['id' => $r['rental_id']])) ?>">Edit</a>
                    <form method="post" action="<?= e(url('rentals/delete')) ?>" class="inline-form" data-confirm="Delete this rental and its fittings?">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['rental_id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                <?php endif; ?>
                <?php if ($r['status'] === 'pending'): ?>
                    <form method="post" action="<?= e(url('rentals/cancel')) ?>" class="inline-form" data-confirm="Cancel this rental?">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['rental_id'] ?>">
                        <button type="submit" class="btn btn-small btn-outline">Cancel</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
