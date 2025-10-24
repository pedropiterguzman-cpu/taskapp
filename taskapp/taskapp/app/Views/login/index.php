<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>
Login
<?= $this->endSection() ?>

<?= $this->section("content") ?>

<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100vh; max-width:400px; margin:auto; font-family:sans-serif;">

    <h1 style="margin-bottom:1rem; text-align:center;">Login</h1>

    <!-- Flash messages -->
    <?php if ($msg = session()->getFlashdata('error')): ?>
        <div style="margin-bottom:1rem; color:red; font-weight:bold; text-align:center;"><?= $msg ?></div>
    <?php elseif ($msg = session()->getFlashdata('success')): ?>
        <div style="margin-bottom:1rem; color:green; font-weight:bold; text-align:center;"><?= $msg ?></div>
    <?php elseif ($msg = session()->getFlashdata('info')): ?>
        <div style="margin-bottom:1rem; color:blue; font-weight:bold; text-align:center;"><?= $msg ?></div>
    <?php endif; ?>

    <?= form_open("/login") ?>

    <div style="margin-bottom:1rem; width:100%;">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?= old('email') ?>" required style="width:100%; padding:0.5rem;">
    </div>

    <div style="margin-bottom:1rem; width:100%;">
        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" required style="width:100%; padding:0.5rem;">
    </div>

    <button type="submit" style="width:100%; padding:0.5rem; background:#2563eb; color:white; border:none; border-radius:4px; font-weight:bold;">
        Iniciar sesión
    </button>

    <?= form_close() ?>

    <a href="<?= site_url('signup') ?>" style="margin-top:1rem; text-decoration:none; color:#2563eb; font-weight:bold; text-align:center;">
        Registrarse
    </a>
</div>

<?= $this->endSection() ?>
