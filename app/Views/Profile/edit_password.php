<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Cambiar Contraseña<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="max-width:500px; margin:50px auto; font-family:sans-serif;">
    <h2 style="color:#0d6efd; margin-bottom:20px;">Cambiar Contraseña</h2>

    <!-- Mensajes flash -->
    <?php if(session()->getFlashdata('errors')): ?>
        <div style="color:red; font-weight:bold; margin-bottom:1rem;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <p><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if($msg = session()->getFlashdata('warning')): ?>
        <div style="color:orange; font-weight:bold; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>
    <?php if($msg = session()->getFlashdata('info')): ?>
        <div style="color:green; font-weight:bold; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="post" action="<?= site_url('profile/updatePassword') ?>" style="display:flex; flex-direction:column;">
        <?= csrf_field() ?>

        <label style="margin-bottom:5px;">Contraseña Actual</label>
        <input type="password" name="current_password" class="form-control" style="margin-bottom:15px; padding:8px;">

        <label style="margin-bottom:5px;">Nueva Contraseña</label>
        <input type="password" name="new_password" class="form-control" style="margin-bottom:15px; padding:8px;">

        <label style="margin-bottom:5px;">Confirmar Nueva Contraseña</label>
        <input type="password" name="confirm_password" class="form-control" style="margin-bottom:20px; padding:8px;">

        <button type="submit" class="btn btn-primary" style="background-color:#0d6efd; color:white; border:none; padding:10px;">Cambiar Contraseña</button>
    </form>

    <div style="margin-top:15px;">
        <a href="<?= site_url('profile/show') ?>" style="color:#0d6efd; text-decoration:none;">Volver al Perfil</a>
    </div>
</div>
<?= $this->endSection() ?>
