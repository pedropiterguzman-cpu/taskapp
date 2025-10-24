<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Login<?= $this->endSection() ?>

<?= $this->section("content") ?>

<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100vh; max-width:400px; margin:auto; font-family:sans-serif;">
    <h1 style="margin-bottom:1rem; text-align:center;">Iniciar Sesión</h1>

    <!-- Mensajes flash -->
    <?php if ($msg = session()->getFlashdata('error')): ?>
        <div style="color:red; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php elseif ($msg = session()->getFlashdata('success')): ?>
        <div style="color:green; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php elseif ($msg = session()->getFlashdata('info')): ?>
        <div style="color:blue; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('login/create') ?>" method="post" style="width:100%;">
        <?= csrf_field() ?>
        <label>Email</label>
        <input type="email" name="email" value="<?= old('email') ?>" required style="width:100%; padding:0.5rem; margin-bottom:1rem;">
        <label>Contraseña</label>
        <input type="password" name="password" required style="width:100%; padding:0.5rem; margin-bottom:1rem;">
        <button type="submit" style="width:100%; padding:0.5rem; background:#2563eb; color:white; border:none; border-radius:4px;">
            Entrar
        </button>
        <p style="margin-top:1rem; text-align:center;">
            ¿No tienes cuenta? <a href="<?= site_url('signup') ?>" style="color:#2563eb; font-weight:bold;">Regístrate</a>
        </p>
    </form>
</div>

<?= $this->endSection() ?>
