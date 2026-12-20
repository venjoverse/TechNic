<?php
require __DIR__ . '/../config.php';
$view = 'doctors';
require __DIR__ . '/../includes/header.php';
?>
<div class="p">
    <h2>Doctors and nurses</h2>
    <?php require __DIR__ . '/../includes/staff_cards.php'; ?>
    <?php if (is_staff()) : ?>
        <form class="card" method="post" action="actions/staff.php">
            <?= token() ?>
            <input type="hidden" name="do" value="adddoc">
            <input name="name" placeholder="Name" required>
            <input name="position" placeholder="Position" required>
            <input name="days" placeholder="Days on duty" required>
            <button class="mini">Add staff member</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
