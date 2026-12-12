<div class="page-head">
    <h1><?= Auth::isAdmin() ? 'All fittings' : 'My fittings' ?></h1>
    <a class="btn" href="<?= e(url('fittings/create')) ?>">Book a fitting</a>
</div>

<?php if (!$fittings): ?>
    <p class="muted">No fittings booked yet.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>#</th><th>Rental</th><th>Dress</th>
            <?php if (Auth::isAdmin()): ?><th>Customer</th><?php endif; ?>
            <th>Date and time</th><th>Notes</th><th>Done</th>
            <?php if (Auth::isAdmin()): ?><th>Actions</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($fittings as $f): ?>
        <tr>
            <td><?= (int) $f['fitting_id'] ?></td>
            <td>#<?= (int) $f['rental_id'] ?></td>
            <td><?= e($f['dress_name']) ?></td>
            <?php if (Auth::isAdmin()): ?><td><?= e($f['customer_name']) ?></td><?php endif; ?>
            <td><?= e(substr($f['fitting_date'], 0, 16)) ?></td>
            <td><?= e($f['notes'] ?? '') ?></td>
            <td><span class="badge <?= $f['completed'] ? 'badge-ok' : 'badge-pending' ?>"><?= $f['completed'] ? 'Yes' : 'No' ?></span></td>
            <?php if (Auth::isAdmin()): ?>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="<?= e(url('fittings/edit', ['id' => $f['fitting_id']])) ?>">Edit</a>
                <form method="post" action="<?= e(url('fittings/delete')) ?>" class="inline-form" data-confirm="Delete this fitting?">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $f['fitting_id'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Delete</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
