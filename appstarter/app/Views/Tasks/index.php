<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tasks</title>
</head>
<body>
    <h1>Tasks</h1>

    <?php if(!empty($tasks) && is_array($tasks)): ?>
        <?php foreach($tasks as $task): ?>
            &#8226; <?= esc($task['id']) ?> - <?= esc($task['description']) ?><br>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No tasks found.</p>
    <?php endif; ?>
</body>
</html>
