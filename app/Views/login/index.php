<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Iniciar Sesión<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100vh; font-family:sans-serif;">

    <h2 style="margin-bottom:1rem;">Iniciar Sesión</h2>

    <!-- Flash messages -->
    <?php if ($msg = session()->getFlashdata('warning')): ?>
        <div style="margin-bottom:1rem; color:orange; font-weight:bold;"><?= $msg ?></div>
    <?php endif; ?>

    <?php if ($msg = session()->getFlashdata('info')): ?>
        <div style="margin-bottom:1rem; color:#2563eb; font-weight:bold;"><?= $msg ?></div>
    <?php endif; ?>

    <form action="<?= site_url('login/create') ?>" method="post" 
          style="display:flex; flex-direction:column; width:300px; background:white; padding:2rem; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">

        <?= csrf_field() ?>

        <label for="email" style="margin-bottom:0.5rem;">Correo electrónico</label>
        <input type="email" name="email" id="email" required 
               value="<?= old('email') ?>" 
               style="margin-bottom:1rem; padding:0.5rem; border:1px solid #ccc; border-radius:5px;">

        <label for="password" style="margin-bottom:0.5rem;">Contraseña</label>
        <input type="password" name="password" id="password" required 
               style="margin-bottom:1rem; padding:0.5rem; border:1px solid #ccc; border-radius:5px;">

        <button type="submit" 
                style="padding:0.5rem; background-color:#2563eb; color:white; border:none; border-radius:5px; cursor:pointer; transition:background-color 0.3s;">
            Entrar
        </button>

        <a href="<?= site_url('password/forgot') ?>" 
           style="margin-top:0.8rem; text-align:center; color:#0d6efd; text-decoration:none; font-weight:bold; transition:color 0.3s;"
           onmouseover="this.style.color='#003c99'" 
           onmouseout="this.style.color='#0d6efd'">
           ¿Olvidaste tu contraseña?
        </a>
    </form>

    <p style="margin-top:1.5rem;">
        ¿No tienes cuenta?
        <a href="<?= site_url('signup') ?>" 
           style="color:#0d6efd; font-weight:bold; text-decoration:none; transition:color 0.3s;"
           onmouseover="this.style.color='#003c99'" 
           onmouseout="this.style.color='#0d6efd'">
           Regístrate aquí
        </a>
    </p>

</div>

<?= $this->endSection() ?>
