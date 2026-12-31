<?php
$route = $_GET['page'] ?? 'home';
?>
<!doctype html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'GanuTrip') ?> · GanuTrip</title>
    <link rel="stylesheet" href="<?= esc(asset_url('assets/css/app.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-row">
        <a class="brand" href="<?= esc(url('?page=home')) ?>">GanuTrip</a>
        <nav class="nav">
            <a class="<?= $route === 'home' ? 'active' : '' ?>" href="<?= esc(url('?page=home')) ?>">Packages</a>
            <?php if ($user): ?>
                <?php if ($user['role'] === 'customer'): ?>
                    <a href="<?= esc(url('?page=my-bookings')) ?>">My Bookings</a>
                <?php else: ?>
                    <a href="<?= esc(url('?page=staff-packages')) ?>">Staff Portal</a>
                <?php endif; ?>
                <span class="muted"><?= esc($user['name']) ?></span>
                <a href="<?= esc(url('?page=logout')) ?>">Log Out</a>
            <?php else: ?>
                <a href="<?= esc(url('?page=login')) ?>">Log In</a>
                <a href="<?= esc(url('?page=register')) ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main container">
    <?php if (!empty($flash)): ?>
        <div class="alert <?= esc($flash['type']) ?>"><?= esc($flash['message']) ?></div>
    <?php endif; ?>
    <?php require __DIR__ . '/' . $view . '.php'; ?>
</main>
<footer class="footer">
    <div class="container footer-row">
        <span>GanuTrip Boat Tour Management System · Kuala Terengganu, Malaysia</span>
        <span>University Final-Year Project Prototype</span>
    </div>
</footer>
</body>
</html>
