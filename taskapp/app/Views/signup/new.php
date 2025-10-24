<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Registro<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1 style="text-align:center;">Crear cuenta</h1>

<form action="<?= site_url('/signup/create') ?>" method="post" style="max-width:400px; margin:auto;">
    <?= csrf_field() ?>

    <label>Nombre</label>
    <input type="text" name="name" value="<?= old('name') ?>" required style="width:100%; padding:0.5rem; margin-bottom:1rem;">

    <label>Email</label>
    <input type="email" name="email" value="<?= old('email') ?>" required style="width:100%; padding:0.5rem; margin-bottom:1rem;">

    <label>Contraseña</label>
    <input type="password" name="password" required style="width:100%; padding:0.5rem; margin-bottom:1rem;">

    <button type="submit" style="width:100%; padding:0.5rem; background:#2563eb; color:white; border:none; border-radius:4px;">
        Registrarse
    </button>

    <p style="text-align:center; margin-top:1rem;">
        ¿Ya tienes cuenta? <a href="<?= site_url('login') ?>" style="color:#2563eb;">Inicia sesión</a>
    </p>
</form>

<?= $this->endSection() ?>
