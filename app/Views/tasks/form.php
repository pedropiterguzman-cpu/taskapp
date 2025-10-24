<div>
    <label for="description">Description</label>
    <input type="text" name="description" id="description"
           value="<?= esc(old('description', $task['description'] ?? '')) ?>">

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color:red;">
            <?= esc(session()->getFlashdata('errors')['description'] ?? '') ?>
        </div>
    <?php endif; ?>
</div>
