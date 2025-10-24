<div style="font-family:sans-serif; max-width:600px; margin:50px auto;">
    <h2 style="color:#0d6efd;">Perfil de Usuario</h2>

    <!-- Mensajes flash -->
    <?php if($msg = session()->getFlashdata('info')): ?>
        <div style="color:green; font-weight:bold; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>
    <?php if($msg = session()->getFlashdata('warning')): ?>
        <div style="color:orange; font-weight:bold; margin-bottom:1rem;"><?= esc($msg) ?></div>
    <?php endif; ?>

    <!-- Datos del usuario -->
    <p><strong>Nombre:</strong> <?= esc($user->name) ?></p>
    <p><strong>Usuario:</strong> <?= esc($user->username) ?></p>
    <p><strong>Email:</strong> <?= esc($user->email) ?></p>

    <!-- Imagen de perfil -->
    <p><strong>Imagen:</strong></p>
    <img 
        src="<?= site_url('profile/image') ?>" 
        alt="Profile" 
        width="150" 
        style="border-radius:8px; border:1px solid #ccc;"
    >

    <!-- Botones de acción -->
    <div style="margin-top:20px;">
        <a href="<?= site_url('profile/edit') ?>" style="color:#0d6efd; margin-right:15px; text-decoration:none; font-weight:bold;">Editar Perfil</a>
        <a href="<?= site_url('profile/editPassword') ?>" style="color:#0d6efd; text-decoration:none; font-weight:bold;">Cambiar Contraseña</a>
    </div>
</div>

