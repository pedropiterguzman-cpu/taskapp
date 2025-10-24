<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Autenticarse<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="max-width:400px; margin:50px auto; font-family:sans-serif;">
    <h2 style="color:#0d6efd; margin-bottom:20px;">Autenticarse para editar el perfil</h2>

    <!-- Mensajes flash -->
    <?php if($msg = session()->getFlashdata('warning')): ?>
        <div style="color:orange; font-weight:bold; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>
    <?php if($msg = session()->getFlashdata('info')): ?>
        <div style="color:green; font-weight:bold; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>

    <!-- Formulario de autenticación -->
    <form method="post" action="<?= site_url('profile/processAuthenticate') ?>" style="display:flex; flex-direction:column;">
        <?= csrf_field() ?>

        <label style="margin-bottom:5px;">Contraseña</label>
        <input type="password" name="password" class="form-control" style="margin-bottom:20px; padding:8px;">

        <button type="submit" class="btn btn-primary" style="background-color:#0d6efd; color:white; border:none; padding:10px;">Autenticarse</button>
    </form>

    <div style="margin-top:15px;">
        <a href="<?= site_url('profile/show') ?>" style="color:#0d6efd; text-decoration:none;">Volver al Perfil</a>
    </div>
</div>
<?= $this->endSection() ?>
