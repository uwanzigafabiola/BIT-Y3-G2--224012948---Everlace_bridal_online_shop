<div class="page-head">
    <div>
        <h1>Admin dashboard</h1>
        <p class="muted">Welcome, <?= e(Auth::user()['username']) ?>. Here is how the shop is doing.</p>
    </div>
    <a class="btn" href="<?= e(url('dresses/create')) ?>">+ Add new dress</a>
</div>

<div class="stats">
    <div class="stat"><span class="stat-num"><?= (int) $stats['dresses'] ?></span><span class="stat-label">Dresses (<?= (int) $stats['available'] ?> available)</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $stats['pending'] ?></span><span class="stat-label">Pending rentals</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $stats['active'] ?></span><span class="stat-label">Confirmed / active rentals</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $stats['fittings'] ?></span><span class="stat-label">Upcoming fittings</span></div>
    <div class="stat"><span class="stat-num"><?= (int) $stats['customers'] ?></span><span class="stat-label">Customers</span></div>
    <div class="stat"><span class="stat-num stat-money"><?= e(money($stats['revenue'])) ?></span><span class="stat-label">Booked revenue</span></div>
</div>

<h2>Quick actions</h2>
<div class="quick">
    <a class="btn" href="<?= e(url('dresses/create')) ?>">Add dress</a>
    <a class="btn btn-outline" href="<?= e(url('admin/dresses')) ?>">Manage dresses</a>
    <a class="btn btn-outline" href="<?= e(url('rentals/create')) ?>">New rental</a>
    <a class="btn btn-outline" href="<?= e(url('fittings/create')) ?>">New fitting</a>
    <a class="btn btn-outline" href="<?= e(url('users')) ?>">Manage users</a>
</div>

<h2>Rentals waiting for approval</h2>
<?php if (!$pending): ?>
    <p class="muted">Nothing waiting. All caught up.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead><tr><th>#</th><th>Dress</th><th>Customer</th><th>Dates</th><th>Total</th><th>Decision</th></tr></thead>
    <tbody>
    <?php foreach ($pending as $r): ?>
        <tr>
            <td><?= (int) $r['rental_id'] ?></td>
            <td><?= e($r['dress_name']) ?></td>
            <td><?= e($r['customer_name']) ?></td>
            <td><?= e($r['start_date']) ?> to <?= e($r['end_date']) ?></td>
            <td><?= e(money($r['total'])) ?></td>
            <td class="actions">
                <?php foreach (['confirmed' => ['Confirm', 'btn-small'], 'cancelled' => ['Reject', 'btn-small btn-danger']] as $st => [$label, $cls]): ?>
                <form method="post" action="<?= e(url('rentals/status')) ?>" class="inline-form"
                      <?= $st === 'cancelled' ? 'data-confirm="Reject this rental?"' : '' ?>>
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $r['rental_id'] ?>">
                    <input type="hidden" name="status" value="<?= e($st) ?>">
                    <input type="hidden" name="back" value="admin">
                    <button type="submit" class="btn <?= e($cls) ?>"><?= e($label) ?></button>
                </form>
                <?php endforeach; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<h2>Upcoming fittings</h2>
<?php if (!$fittings): ?>
    <p class="muted">No upcoming fittings.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead><tr><th>When</th><th>Customer</th><th>Dress</th><th>Notes</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($fittings as $f): ?>
        <tr>
            <td><?= e(substr($f['fitting_date'], 0, 16)) ?></td>
            <td><?= e($f['customer_name']) ?></td>
            <td><?= e($f['dress_name']) ?></td>
            <td><?= e($f['notes'] ?? '') ?></td>
            <td><a class="btn btn-small btn-outline" href="<?= e(url('fittings/edit', ['id' => $f['fitting_id']])) ?>">Edit</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
