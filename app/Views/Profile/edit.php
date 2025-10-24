<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Edit Profile<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="margin-top:50px; max-width:500px;">
    <h1>Edit Profile</h1>

    <!-- Mensajes de error -->
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger" style="background-color:#fee2e2; padding:10px; border-radius:5px; margin-bottom:1rem;">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <p style="margin:0; color:#b91c1c;"><?= esc($error) ?></p>
            <?php endforeach ?>
        </div>
    <?php endif; ?>

    <!-- Mensaje de advertencia -->
    <?php if(session()->getFlashdata('warning')): ?>
        <div class="alert alert-warning" style="background-color:#fff7ed; padding:10px; border-radius:5px; margin-bottom:1rem; color:#c2410c;">
            <?= esc(session()->getFlashdata('warning')) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('profile/update') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input 
                type="text" 
                name="username" 
                id="username"
                value="<?= old('username', $user->username) ?>" 
                class="form-control" 
                required
            >
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                value="<?= old('email', $user->email) ?>" 
                class="form-control" 
                required
            >
        </div>
        <button type="submit" class="btn btn-primary" style="background-color:#2563eb; border:none; padding:0.5rem 1rem;">Save</button>
    </form>
</div>
<?= $this->endSection() ?>
