<?= $this->extend('layouts/default') ?>
<?= $this->section('title') ?>Registrarse<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100vh; font-family:sans-serif;">

    <div style="background:white; padding:2rem; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:320px;">
        <h2 style="margin-bottom:1.5rem; text-align:center; color:#1e40af;">Crear Cuenta</h2>

        <!-- Mensajes flash -->
        <?php foreach (['success' => '#16a34a', 'warning' => '#f97316', 'info' => '#2563eb', 'error' => '#dc2626'] as $type => $color): ?>
            <?php if ($msg = session()->getFlashdata($type)): ?>
                <div style="margin-bottom:1rem; color:white; background-color:<?= $color ?>; padding:0.5rem 1rem; border-radius:6px;">
                    <?= $msg ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <form action="<?= site_url('signup/create') ?>" method="post" style="display:flex; flex-direction:column;">
            <?= csrf_field() ?>

            <label for="name" style="margin-bottom:0.5rem; font-weight:500; color:#1e40af;">Nombre</label>
            <input type="text" name="name" id="name" required value="<?= old('name') ?>" style="margin-bottom:1rem; padding:0.5rem; border:1px solid #ccc; border-radius:6px;">

            <label for="email" style="margin-bottom:0.5rem; font-weight:500; color:#1e40af;">Correo electrónico</label>
            <input type="email" name="email" id="email" required value="<?= old('email') ?>" style="margin-bottom:1rem; padding:0.5rem; border:1px solid #ccc; border-radius:6px;">

            <label for="password" style="margin-bottom:0.5rem; font-weight:500; color:#1e40af;">Contraseña</label>
            <input type="password" name="password" id="password" required style="margin-bottom:1rem; padding:0.5rem; border:1px solid #ccc; border-radius:6px;">

            <!-- Checkboxes para Admin y Active -->
            <div style="margin-bottom:1rem;">
                <label style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" name="is_admin" value="1" <?= old('is_admin') ? 'checked' : '' ?>>
                    Admin
                </label>
                <label style="display:flex; align-items:center; gap:0.5rem; margin-left:1rem;">
                    <input type="checkbox" name="is_active" value="1" <?= old('is_active', 1) ? 'checked' : '' ?>>
                    Active
                </label>
            </div>

            <button type="submit" style="padding:0.6rem; background-color:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">
                Registrarse
            </button>
        </form>

        <p style="margin-top:1rem; text-align:center; font-size:0.9rem; color:#1e3a8a;">
            ¿Ya tienes cuenta? 
            <a href="<?= site_url('login') ?>" style="color:#2563eb; font-weight:500;">Inicia sesión aquí</a>
        </p>
    </div>

</div>
<?= $this->endSection() ?>
