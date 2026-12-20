<?php
require __DIR__ . '/../config.php';
$view = 'appt';
require_login();
if (role() === 'doctor') {
    go('pages/doctor.php');
}
require __DIR__ . '/../includes/header.php';

$sql = 'SELECT a.*, u.student_id FROM appointments a JOIN users u ON u.id=a.user_id';
$rows = is_staff()
    ? q("$sql ORDER BY visit_date")
    : q("$sql WHERE user_id=? ORDER BY visit_date", [user()['id']]);
?>
<div class="p">
    <h2>Appointment</h2>
    <form class="card" method="post" action="actions/student.php">
        <?= token() ?>
        <input type="hidden" name="do" value="book">
        <select name="staff_id">
            <?php foreach (q('SELECT id, name, position FROM staff_members') as $doctor) : ?>
                <option value="<?= $doctor['id'] ?>"><?= e("{$doctor['name']} ({$doctor['position']})") ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
        <input type="time" name="time" required>
        <textarea name="reason" placeholder="Reason for visit" maxlength="500" required></textarea>
        <button class="mini">Request appointment</button>
    </form>

    <h2><?= is_staff() ? 'Student requests' : 'My requests' ?></h2>
    <?php foreach ($rows as $row) : ?>
        <div class="card">
            <b><?= e($row['title']) ?></b>
            <span class="tag"><?= e($row['status']) ?></span>
            <div><?= e("{$row['visit_date']} {$row['visit_time']}") ?></div>
            <div class="sm">
                <?= e($row['reason']) ?><?= is_staff() ? ' · Student ID ' . e($row['student_id']) : '' ?>
            </div>
            <?php if (is_staff()) : ?>
                <?= button('staff', 'approve', 'Approve', $row['id']) ?>
                <?= button('staff', 'decline', 'Decline', $row['id']) ?>
            <?php elseif ($row['status'] === 'Pending') : ?>
                <?= button('student', 'cancel', 'Cancel request', $row['id'], 'Cancel this request?') ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
