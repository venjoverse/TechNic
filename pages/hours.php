<?php
require __DIR__ . '/../config.php';
$view = 'hours';
require __DIR__ . '/../includes/header.php';
$hours = q("SELECT v FROM settings WHERE k='hours'")->fetchColumn();
?>
<div class="p">
    <h2>Operating hours</h2>
    <div class="card"><?= e($hours) ?></div>
    <?php if (is_staff()) : ?>
        <form class="card" method="post" action="actions/staff.php">
            <?= token() ?>
            <input type="hidden" name="do" value="hours">
            <input name="hours" value="<?= e($hours) ?>" required>
            <button class="mini">Save hours</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
