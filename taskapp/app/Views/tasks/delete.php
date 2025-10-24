<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Delete Task<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Delete Task</h1>

<?php if(session()->getFlashdata('info')): ?>
    <div class="flash-info"><?= esc(session('info')) ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('warning')): ?>
    <div class="flash-warning"><?= esc(session('warning')) ?></div>
<?php endif; ?>

<p>Are you sure you want to delete this task?</p>
<p><strong><?= esc($task->description) ?></strong></p>

<form action="<?= site_url('/tasks/destroy/' . $task->id) ?>" method="post">
    <?= csrf_field() ?>
    <button type="submit">Yes, Delete</button>
    <a href="<?= site_url('/tasks/' . $task->id) ?>">Cancel</a>
</form>

<?= $this->endSection() ?>

