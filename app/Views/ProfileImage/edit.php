<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Edit Profile Image<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="margin-top:50px;">
    <h1>Edit Profile Image</h1>

    <!-- Mensajes de éxito o advertencia -->
    <?php if(session()->getFlashdata('info')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('info') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('warning')): ?>
        <div class="alert alert-warning"><?= session()->getFlashdata('warning') ?></div>
    <?php endif; ?>

    <!-- Imagen actual -->
    <p>Current Image:</p>
    <img src="<?= site_url('profile/image') ?>" alt="Profile Image" width="150">

    <!-- Subir nueva imagen -->
    <form method="post" action="<?= site_url('profile-image/update') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Upload New Image</label>
            <input type="file" name="profile_image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <!-- Eliminar imagen -->
    <form method="post" action="<?= site_url('profile-image/delete') ?>" style="margin-top:10px;">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete your profile image?')">
            Delete Current Image
        </button>
    </form>

    <!-- Volver al perfil -->
    <a href="<?= site_url('profile/edit') ?>" class="btn btn-secondary" style="margin-top:15px;">Back to Edit Profile</a>
</div>
<?= $this->endSection() ?>
