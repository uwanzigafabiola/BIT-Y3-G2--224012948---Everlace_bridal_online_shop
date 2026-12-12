<div class="page-head">
    <h1>Users</h1>
    <a class="btn" href="<?= e(url('users/create')) ?>">Add user</a>
</div>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int) $u['user_id'] ?></td>
            <td><?= e($u['username']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-confirmed' : 'badge-pending' ?>"><?= e($u['role']) ?></span></td>
            <td><?= e(substr($u['created_at'], 0, 10)) ?></td>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="<?= e(url('users/edit', ['id' => $u['user_id']])) ?>">Edit</a>
                <?php if ((int) $u['user_id'] !== Auth::id()): ?>
                <form method="post" action="<?= e(url('users/delete')) ?>" class="inline-form" data-confirm="Delete this user?">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $u['user_id'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
