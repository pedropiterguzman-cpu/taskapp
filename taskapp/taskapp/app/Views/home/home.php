<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Home<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1>Bienvenido a TaskApp</h1>

<?php if ($user): ?>
    <p>Hola, <?= esc($user->username) ?> 👋</p>
    <p><a href="<?= site_url('tasks') ?>">Ver mis tareas</a></p>
<?php else: ?>
    <p>Bienvenido invitado. <a href="<?= site_url('login') ?>">Inicia sesión</a> o <a href="<?= site_url('signup') ?>">crea una cuenta</a>.</p>
<?php endif; ?>

<?= $this->endSection() ?>
