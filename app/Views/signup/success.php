<?= $this->extend('layouts/default') ?>
<?= $this->section('title') ?>Registro Exitoso<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100vh; font-family:sans-serif; background-color:#ebf2ff;">

    <div style="background:white; padding:2rem; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:320px; text-align:center;">
        <h2 style="margin-bottom:1rem; color:#2563eb;">¡Cuenta Creada!</h2>
        <p style="margin-bottom:1.5rem; color:#1e40af;">Tu cuenta ha sido registrada correctamente. Ya puedes iniciar sesión.</p>

        <a href="<?= site_url('login') ?>" style="padding:0.6rem 1.2rem; background-color:#1e40af; color:white; border-radius:6px; text-decoration:none; font-weight:bold; transition:background 0.3s; display:inline-block;">
            Ir a Iniciar Sesión
        </a>
    </div>

</div>
<?= $this->endSection() ?>
