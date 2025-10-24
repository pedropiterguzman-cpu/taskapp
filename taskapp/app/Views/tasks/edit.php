<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Edit Task<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Edit Task</h1>

<?php if(session()->getFlashdata('warning')): ?>
    <div class="flash-warning"><?= esc(session('warning')) ?></div>
<?php endif; ?>

<form action="<?= site_url('/tasks/update/' . $task->id) ?>" method="post">
    <?= csrf_field() ?>
    <div>
        <label for="description">Description</label>
        <input type="text" name="description" id="description" value="<?= esc(old('description', $task->description)) ?>" required>
    </div>
    <button type="submit">Update</button>
</form>

<a href="<?= site_url('/tasks/' . $task->id) ?>">Back to Task</a> |
<a href="<?= site_url('/tasks') ?>">Back to Index</a>

<?= $this->endSection() ?>

