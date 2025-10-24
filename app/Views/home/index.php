<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Home<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="font-family:sans-serif; background-color:#ebf2ff; min-height:100vh; padding:2rem;">

    <!-- Header -->
    <div style="display:flex; justify-content-between; align-items:center; margin-bottom:2rem;">
        <h1 style="color:#1e40af;">TaskApp</h1>
        <div>
            <?php if ($isLoggedIn): ?>
                <span style="margin-right:1rem; color:#2563eb; font-weight:500;"><?= esc($user_name) ?></span>
                <a href="<?= site_url('logout') ?>" style="padding:0.4rem 0.8rem; background-color:#2563eb; color:white; text-decoration:none; border-radius:6px; font-weight:bold; transition:background 0.3s;">
                    Cerrar sesión
                </a>
            <?php else: ?>
                <a href="<?= site_url('signup') ?>" style="padding:0.4rem 0.8rem; background-color:#16a34a; color:white; text-decoration:none; border-radius:6px; font-weight:bold; margin-right:0.5rem;">Registrarse</a>
                <a href="<?= site_url('login') ?>" style="padding:0.4rem 0.8rem; background-color:#2563eb; color:white; text-decoration:none; border-radius:6px; font-weight:bold;">Iniciar sesión</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Welcome -->
    <div style="text-align:center; margin-bottom:2rem;">
        <h2 style="color:#1e40af;">Welcome</h2>
        <?php if ($isLoggedIn): ?>
            <p style="color:#1e3a8a;">User is logged in: <strong><?= esc($user_name) ?></strong></p>
        <?php else: ?>
            <p style="color:#6b7280;">User is not logged in</p>
        <?php endif; ?>
    </div>

    <!-- Botones de acciones -->
    <?php if ($isLoggedIn): ?>
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap; margin-bottom:2rem;">
            <a href="<?= site_url('tasks') ?>" style="padding:0.6rem 1.2rem; background-color:#2563eb; color:white; border-radius:6px; text-decoration:none; font-weight:bold; transition:background 0.3s;">Mis tareas</a>
            <a href="<?= site_url('logout') ?>" style="padding:0.6rem 1.2rem; background-color:#dc2626; color:white; border-radius:6px; text-decoration:none; font-weight:bold; transition:background 0.3s;">Cerrar sesión</a>
        </div>
    <?php endif; ?>

    <!-- Flash messages -->
    <?php foreach (['success' => '#16a34a', 'info' => '#2563eb', 'warning' => '#f97316', 'error' => '#dc2626'] as $type => $color): ?>
        <?php if ($msg = session()->getFlashdata($type)): ?>
            <div style="margin:1rem auto; max-width:400px; padding:0.8rem 1rem; border-radius:6px; background-color:<?= $color ?>; color:white; font-weight:bold; text-align:center;">
                <?= esc($msg) ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

</div>
<?= $this->endSection() ?>
