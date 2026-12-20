<?php
require __DIR__ . '/../config.php';
$view = 'feedback';
require_login();
require __DIR__ . '/../includes/header.php';

$rows = is_staff()
    ? q('SELECT * FROM feedback ORDER BY id DESC')
    : q('SELECT * FROM feedback WHERE user_id=? ORDER BY id DESC', [user()['id']]);
?>
<div class="p">
    <h2>Feedback</h2>
    <form class="card" method="post" action="actions/student.php">
        <?= token() ?>
        <input type="hidden" name="do" value="feedback">
        <select name="rating">
            <?php for ($n = 5; $n; $n--) : ?>
                <option value="<?= $n ?>"><?= str_repeat('★', $n) ?></option>
            <?php endfor; ?>
        </select>
        <textarea name="body" placeholder="What should the clinic know?" maxlength="1000" required></textarea>
        <button class="mini">Send feedback</button>
    </form>
    <?php foreach ($rows as $row) : ?>
        <div class="card">
            <?= str_repeat('★', (int)$row['rating']) ?>
            <div><?= e($row['body']) ?></div>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
