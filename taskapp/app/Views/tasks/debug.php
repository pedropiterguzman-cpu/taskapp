<h1>Debug Tasks</h1>

<?php foreach ($tasks as $task): ?>
    <p><?= esc($task['title']) ?> - <?= esc($task['description']) ?></p>
<?php endforeach; ?>
