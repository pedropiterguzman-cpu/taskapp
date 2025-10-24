<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>User Details<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container my-5">
    <h1>User Details</h1>

    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            User #<?= $user->id ?>
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= esc($user->name) ?></p>
            <p><strong>Username:</strong> <?= esc($user->username) ?></p>
            <p><strong>Email:</strong> <?= esc($user->email) ?></p>
            <p><strong>Admin:</strong> <?= $user->is_admin ? 'Yes' : 'No' ?></p>
            <p><strong>Active:</strong> <?= $user->is_active ? 'Yes' : 'No' ?></p>
            <?php if($user->profile_image): ?>
                <p><strong>Profile Image:</strong><br>
                    <img src="<?= base_url('uploads/' . $user->profile_image) ?>" alt="Profile Image" class="img-thumbnail" style="max-width:150px;">
                </p>
            <?php endif; ?>
        </div>
        <div class="card-footer text-end">
            <a href="<?= site_url('admin/users/edit/'.$user->id) ?>" class="btn btn-warning me-2">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
