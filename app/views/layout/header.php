<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <title><?= e(($title ?? 'Welcome') . ' | ' . config('app.name')) ?></title>
    <link rel="stylesheet" href="css/style.css?v=3">
    <script src="js/validation.js" defer></script>
    <script src="js/app.js" defer></script>
</head>
<body>
<header class="site-header<?= Auth::isAdmin() ? ' is-admin' : '' ?>">
    <div class="container header-row">
        <a class="brand" href="<?= e(url(Auth::isAdmin() ? 'admin' : 'home')) ?>"><?= e(config('app.name')) ?><?php if (Auth::isAdmin()): ?> <span class="admin-tag">Admin</span><?php endif; ?></a>
        <button class="nav-toggle" type="button" aria-label="Toggle menu" aria-expanded="false" data-nav-toggle>Menu</button>
        <nav class="nav" data-nav>
<?php if (Auth::isAdmin()): ?>
                <a href="<?= e(url('admin')) ?>">Dashboard</a>
                <a href="<?= e(url('admin/dresses')) ?>">Dresses</a>
                <a href="<?= e(url('rentals')) ?>">Rentals</a>
                <a href="<?= e(url('fittings')) ?>">Fittings</a>
                <a href="<?= e(url('users')) ?>">Users</a>
                <a href="<?= e(url('dresses')) ?>">View shop</a>
            <?php else: ?>
                <a href="<?= e(url('home')) ?>">Home</a>
                <a href="<?= e(url('dresses')) ?>">Dresses</a>
                <?php if (Auth::check()): ?>
                    <a href="<?= e(url('rentals')) ?>">My rentals</a>
                    <a href="<?= e(url('fittings')) ?>">My fittings</a>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (Auth::check()): ?>
                <span class="nav-user"><?= e(Auth::user()['username']) ?> (<?= e(Auth::user()['role']) ?>)</span>
                <form method="post" action="<?= e(url('auth/logout')) ?>" class="inline-form">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-small btn-outline">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('auth/login')) ?>">Log in</a>
                <a class="btn btn-small" href="<?= e(url('auth/register')) ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main">
<?php if ($f = flash()): ?>
    <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['message']) ?></div>
<?php endif; ?>
