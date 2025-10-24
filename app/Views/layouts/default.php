<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $this->renderSection('title') ?></title>
    <style>
        body { font-family: sans-serif; background: #f6f7f8; padding: 2rem; color: #111827; }
        header { display:flex; justify-content:space-between; align-items:center; background:#fff; padding:1rem 2rem; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1); margin-bottom:1.5rem; }
        header h1 { margin:0; font-size:1.25rem; color:#2563eb; }
        nav a { margin-left:1rem; color:#2563eb; text-decoration:none; font-weight:bold; }
        nav a.logout { color:#dc2626; }
        nav a:hover { text-decoration:underline; }
        .flash-info { background:#d1fae5; color:#065f46; padding:0.75rem; border-radius:6px; margin-bottom:1rem; }
        .flash-success { background:#dcfce7; color:#166534; padding:0.75rem; border-radius:6px; margin-bottom:1rem; }
        .flash-error { background:#fee2e2; color:#991b1b; padding:0.75rem; border-radius:6px; margin-bottom:1rem; }
        main { background:#fff; border-radius:10px; padding:2rem; box-shadow:0 2px 6px rgba(0,0,0,0.1); max-width:600px; margin:2rem auto; }
    </style>
</head>
<body>

<header>
    <h1>TaskApp</h1>
    <nav>
        <a href="<?= site_url('/') ?>">Home</a>

        <?php if (session()->has('user_id')): ?>
            <a href="<?= site_url('tasks') ?>">Tasks</a>
            <a href="<?= site_url('profile/show') ?>">Profile</a>
            <a href="<?= site_url('profileimage/edit') ?>">Change Image</a>

            <?php if (session()->get('is_admin')): ?>
                <a href="<?= site_url('admin/users') ?>">Admin Panel</a>
            <?php endif; ?>

            <span><?= esc(session('user_name')) ?></span>
            <a href="<?= site_url('login/logout') ?>" class="logout">Log out</a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Log in</a>
            <a href="<?= site_url('signup') ?>">Sign up</a>
        <?php endif; ?>
    </nav>
</header>

<?php if ($msg = session()->getFlashdata('info')): ?>
    <div class="flash-info"><?= esc($msg) ?></div>
<?php elseif ($msg = session()->getFlashdata('success')): ?>
    <div class="flash-success"><?= esc($msg) ?></div>
<?php elseif ($msg = session()->getFlashdata('error')): ?>
    <div class="flash-error"><?= esc($msg) ?></div>
<?php endif; ?>

<main>
    <?= $this->renderSection('content') ?>
</main>

</body>
</html>
