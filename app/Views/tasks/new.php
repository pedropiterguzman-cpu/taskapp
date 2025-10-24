<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Create Task<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Create New Task</h1>

<?php if(session()->getFlashdata('info')): ?>
    <div class="flash-info"><?= esc(session('info')) ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('warning')): ?>
    <div class="flash-warning"><?= esc(session('warning')) ?></div>
<?php endif; ?>

<form action="<?= site_url('/tasks/create') ?>" method="post">
    <?= csrf_field() ?>

    <div>
        <label for="description">Description</label>
        <input type="text" name="description" id="description" value="<?= esc(old('description')) ?>" required>
    </div>

    <button type="submit">Create</button>
</form>

<a href="<?= site_url('/tasks') ?>">Back to Index</a>

<?= $this->endSection() ?>
