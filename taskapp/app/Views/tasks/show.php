<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Task Details<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Task Details</h1>

<?php if(session()->getFlashdata('info')): ?>
    <div class="flash-info"><?= esc(session('info')) ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('warning')): ?>
    <div class="flash-warning"><?= esc(session('warning')) ?></div>
<?php endif; ?>

<ul>
    <li><strong>ID:</strong> <?= esc($task->id) ?></li>
    <li><strong>Description:</strong> <?= esc($task->description) ?></li>
    <li><strong>Created at:</strong> <?= esc($task->created_at) ?></li>
    <li><strong>Updated at:</strong> <?= esc($task->updated_at) ?></li>
</ul>

<a href="<?= site_url('/tasks') ?>">Back to Index</a> |
<a href="<?= site_url('/tasks/edit/' . $task->id) ?>">Edit</a> |
<a href="<?= site_url('/tasks/delete/' . $task->id) ?>">Delete</a>

<?= $this->endSection() ?>
