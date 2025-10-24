<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Delete User<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container my-5">
    <h1>Delete User</h1>

    <div class="alert alert-danger">
        <h4 class="alert-heading">Are you sure?</h4>
        <p>You are about to delete the user <strong><?= esc($user->name) ?></strong> (ID: <?= $user->id ?>). This action cannot be undone.</p>
    </div>

    <form action="<?= site_url('admin/users/delete/'.$user->id) ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash"></i> Yes, Delete
        </button>
        <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Cancel
        </a>
    </form>
</div>
<?= $this->endSection() ?>
