<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Registro exitoso<?= $this->endSection() ?>

<?= $this->section("content") ?>
<h2>¡Tu cuenta se ha creado correctamente!</h2>
<p><a href="<?= site_url('login') ?>">Ir al login</a></p>
<?= $this->endSection() ?>
