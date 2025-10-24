<?= $this->extend('layouts/default') ?>
<?= $this->section('title') ?>Lista de usuarios<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>Lista de usuarios</h1>

<p>
    <a href="<?= site_url('admin/users/new') ?>" class="button is-primary">Agregar usuario</a>
</p>

<table class="table is-fullwidth is-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Email</th>
            <th>Admin</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= esc($user->id) ?></td>
            <td><?= esc($user->username) ?></td>
            <td><?= esc($user->email) ?></td>
            <td><?= $user->is_admin ? 'Sí' : 'No' ?></td>
            <td><?= $user->is_active ? 'Sí' : 'No' ?></td>
            <td>
                <a href="<?= site_url("admin/users/show/{$user->id}") ?>">Ver</a> |
                <a href="<?= site_url("admin/users/edit/{$user->id}") ?>">Editar</a> |
                <a href="<?= site_url("admin/users/delete/{$user->id}") ?>">Borrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Paginador completo -->
<?php if ($pager && $pager->getPageCount() > 1): ?>
<nav class="pagination" role="navigation" aria-label="paginación de usuarios">
    <ul class="pager pagination-list">
        <!-- Botón anterior -->
        <li <?= $pager->hasPrevious() ? '' : 'class="disabled"' ?>>
            <a class="pagination-previous" href="<?= $pager->getPrevious() ?? '#' ?>">Anterior</a>
        </li>

        <!-- Números de página -->
        <?php foreach ($pager->links() as $link): ?>
        <li <?= $link['active'] ? 'class="active"' : '' ?>>
            <a href="<?= $link['uri'] ?>"><?= $link['title'] ?></a>
        </li>
        <?php endforeach; ?>

        <!-- Botón siguiente -->
        <li <?= $pager->hasNext() ? '' : 'class="disabled"' ?>>
            <a class="pagination-next" href="<?= $pager->getNext() ?? '#' ?>">Siguiente</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?= $this->endSection() ?>
