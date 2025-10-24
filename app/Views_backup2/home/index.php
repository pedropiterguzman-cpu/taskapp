<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Home<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100vh; font-family:sans-serif;">

    <h1 style="margin-bottom:0.5rem;">Welcome</h1>

    <a href="<?= site_url('signup') ?>" style="margin-top:1rem; text-decoration:none; color:#2563eb; font-weight:bold;">Sign Up</a>

    <?php if ($user = current_user()): ?>
        <p style="margin-top:1rem;">User is logged in: <strong><?= esc($user->username) ?></strong></p>
        <a href="<?= site_url('logout') ?>" style="margin-top:1rem; text-decoration:none; color:#dc2626; font-weight:bold;">Log out</a>
    <?php else: ?>
        <p style="margin-top:1rem;">User is not logged in</p>
        <a href="<?= site_url('login') ?>" style="margin-top:1rem; text-decoration:none; color:#2563eb; font-weight:bold;">Log in</a>
    <?php endif; ?>

    <!-- Flash messages -->
    <?php if ($msg = session()->getFlashdata('info')): ?>
        <div style="margin-top:1rem; color:#2563eb; font-weight:bold;"><?= $msg ?></div>
    <?php elseif ($msg = session()->getFlashdata('success')): ?>
        <div style="margin-top:1rem; color:green; font-weight:bold;"><?= $msg ?></div>
    <?php elseif ($msg = session()->getFlashdata('error')): ?>
        <div style="margin-top:1rem; color:red; font-weight:bold;"><?= $msg ?></div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>
