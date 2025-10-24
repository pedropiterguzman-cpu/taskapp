<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Tasks<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Tasks</h1>

<a href="<?= site_url('/tasks/new') ?>">Create New Task</a>

<?php if(session()->getFlashdata('info')): ?>
    <div class="flash-info"><?= esc(session('info')) ?></div>
<?php endif; ?>

<?php if(!empty($tasks)): ?>
    <ul style="margin-top:15px;">
        <?php foreach($tasks as $task): ?>
            <li>
                
                <a href="<?= site_url('/tasks/' . $task->id) ?>">
                    <?= esc($task->description) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No tasks found.</p>
<?php endif; ?>

<?= $this->endSection() ?>

