<?php
require __DIR__ . '/../config.php';
require_login();
if (role() !== 'doctor') {
    go('dashboard.php', 'Doctors and nurses only.');
}
$view = 'doctor';
require __DIR__ . '/../includes/header.php';

$rows = q(
    'SELECT a.*, u.name, u.student_id, u.email, u.photo FROM appointments a '
    . 'JOIN users u ON u.id=a.user_id JOIN staff_members s ON s.id=a.staff_id '
    . 'WHERE s.user_id=? ORDER BY a.visit_date, a.visit_time',
    [user()['id']]
)->fetchAll();
?>
<div class="p">
    <h2>Appointments booked with you</h2>
    <?php if (!$rows) : ?>
        <p class="card">No one has booked you yet.</p>
    <?php endif; ?>
    <?php foreach ($rows as $row) : ?>
        <div class="card row">
            <img class="av" src="<?= e($row['photo'] ?: 'images/av.svg') ?>" alt="">
            <div>
                <b><?= e($row['name'] ?: 'Student ' . $row['student_id']) ?></b>
                <span class="tag"><?= e($row['status']) ?></span>
                <div class="sm">ID <?= e($row['student_id']) ?>, <?= e($row['email']) ?></div>
                <div><?= e("{$row['visit_date']} {$row['visit_time']}") ?></div>
                <div><?= e($row['reason']) ?></div>
                <?= button('doctor', 'approve', 'Approve', $row['id']) ?>
                <?= button('doctor', 'decline', 'Decline', $row['id']) ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
