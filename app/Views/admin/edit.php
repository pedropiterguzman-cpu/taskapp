<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Edit User<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container my-5">
    <h1>Edit User</h1>

    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/users/update/'.$user->id) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" id="name" value="<?= old('name', $user->name) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" value="<?= old('username', $user->username) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" value="<?= old('email', $user->email) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="password" id="password" class="form-control">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input" <?= old('is_admin', $user->is_admin) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_admin">Admin</label>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" <?= old('is_active', $user->is_active) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Save Changes
        </button>
        <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Cancel
        </a>
    </form>
</div>
<?= $this->endSection() ?>
