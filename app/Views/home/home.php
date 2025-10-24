<?= $this->extend('layouts/default') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="font-family:sans-serif; background-color:#ebf2ff; min-height:100vh; padding:2rem;">

    <!-- Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
        <h1 style="color:#1e40af;">TaskApp</h1>
        <div>
            <span style="margin-right:1rem; color:#2563eb; font-weight:500;">
                <?= session()->get('user_email') ?>
            </span>
            <a href="<?= site_url('login/logout') ?>" style="padding:0.4rem 0.8rem; background-color:#2563eb; color:white; text-decoration:none; border-radius:6px; font-weight:bold; transition:background 0.3s;">
                Cerrar sesión
            </a>
        </div>
    </div>

    <!-- Welcome -->
    <div style="margin-bottom:2rem; text-align:center;">
        <h2 style="color:#1e40af;">Bienvenido, <?= session()->get('user_name') ?></h2>
        <p style="color:#1e3a8a;">Aquí están tus tareas actuales</p>
    </div>

    <!-- Mis tareas -->
    <div style="display:flex; flex-direction:column; gap:1rem; max-width:600px; margin:0 auto;">
        <?php if(!empty($tasks)): ?>
            <?php foreach($tasks as $task): ?>
                <div style="background:white; padding:1rem 1.5rem; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); display:flex; justify-content:space-between; align-items:center;">
                    <span style="color:#1e40af; font-weight:500;"><?= esc($task['title']) ?></span>
                    <span style="color:#6b7280; font-size:0.85rem;"><?= date('d/m/Y', strtotime($task['created_at'])) ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; color:#6b7280; font-style:italic;">No tienes tareas aún.</p>
        <?php endif; ?>
    </div>

    <!-- Botón agregar nueva tarea -->
    <div style="text-align:center; margin-top:2rem;">
        <a href="<?= site_url('tasks/new') ?>" style="padding:0.6rem 1.2rem; background-color:#2563eb; color:white; border-radius:6px; text-decoration:none; font-weight:bold; transition:background 0.3s;">
            + Nueva Tarea
        </a>
    </div>

</div>
<?= $this->endSection() ?>
