<h2 style="color:#0d6efd;">Forgot Password</h2>

<form action="<?= site_url('password/processForgot') ?>" method="post" style="display:flex; flex-direction:column; width:300px;">
    
    <?= csrf_field() ?> <!-- 🔑 Campo CSRF obligatorio -->

    <label for="email" style="margin-bottom:0.5rem;">Correo electrónico</label>
    <input type="email" name="email" id="email" required style="margin-bottom:1rem; padding:0.5rem;">

    <button type="submit" style="padding:0.5rem; background-color:#0d6efd; color:white; border:none; cursor:pointer;">
        Enviar enlace de restablecimiento
    </button>
</form>

<p style="margin-top:1rem;">
    <a href="<?= site_url('login') ?>" style="color:#0d6efd;">Volver al inicio de sesión</a>
</p>
