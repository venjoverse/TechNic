<?php
require __DIR__ . '/../config.php';
$view = 'meds';
require __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$onlyStock = isset($_GET['stock']);
$search = trim((string)($_GET['q'] ?? ''));
$medicine = $id ? q('SELECT * FROM medicines WHERE id=?', [$id])->fetch() : null;
?>
<div class="p">
<?php if ($medicine) : ?>
    <a href="pages/medicines.php">← Medicines</a>
    <h2><?= e($medicine['name']) ?></h2>
    <div class="card">
        <p><?= e($medicine['description']) ?></p>
        <h3>Requirements and steps</h3>
        <p><?= e($medicine['requirements']) ?></p>
        <span class="tag"><?= $medicine['in_stock'] ? 'Available' : 'Out of stock' ?></span>
        <?php if ($medicine['rx']) : ?>
            <span class="tag">Prescription</span>
        <?php endif; ?>
        <p class="sm">Ask the nurse or doctor before taking any medicine.</p>
        <?php if ($medicine['in_stock']) : ?>
            <?= button('student', 'reqmed', 'Request this medicine', $id) ?>
        <?php endif; ?>
        <?php if (is_staff()) : ?>
            <?= button('staff', 'stock', $medicine['in_stock'] ? 'Mark out of stock' : 'Mark available', $id) ?>
            <?= button('staff', 'delmed', 'Delete', $id, 'Delete this medicine?') ?>
        <?php endif; ?>
    </div>
<?php else : ?>
    <form class="row" action="pages/medicines.php">
        <div class="sw">
            <input class="search" id="filter" name="q" placeholder="Medicine name" value="<?= e($search) ?>">
        </div>
        <a class="round flt <?= $onlyStock ? 'on' : '' ?>"
           href="pages/medicines.php<?= $onlyStock ? '' : '?stock=1' ?>"
           aria-label="Show available only">
            <svg viewBox="0 0 24 24"><path d="M3 7h10M19 7h2M3 17h2M11 17h10M16 4v6M8 14v6"/></svg>
        </a>
    </form>
    <a class="banner" href="pages/appointments.php">
        <img src="images/ban.svg" alt="">
        <span>Consult one of our experienced doctors for personalized advice.</span>
        <i>↗</i>
    </a>
    <h2>Hello, Student!</h2>
    <div class="row sb">
        <span><?= $onlyStock ? 'Available medicines' : 'All medicines' ?></span>
        <a class="more" href="pages/medicines.php">See All →</a>
    </div>
    <div class="meds">
        <?php
        $sql = 'SELECT * FROM medicines WHERE name LIKE ?' . ($onlyStock ? ' AND in_stock=1' : '');
        foreach (q($sql, ["%$search%"]) as $row) :
            $picture = image_url($row['image']);
            ?>
            <div data-name="<?= e($row['name']) ?>">
                <?php if ($row['image']) : ?>
                    <img src="<?= e($picture) ?>" alt="">
                <?php else : ?>
                    <div class="ph">✚</div>
                <?php endif; ?>
                <h3><?= e($row['name']) ?></h3>
                <p><?= e(substr($row['description'], 0, 70)) ?>…</p>
                <span class="tag"><?= $row['in_stock'] ? 'Available' : 'Out of stock' ?></span><br>
                <a class="more" href="pages/medicines.php?id=<?= $row['id'] ?>">Read More →</a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (is_staff()) : ?>
        <form class="card" method="post" action="actions/staff.php">
            <?= token() ?>
            <input type="hidden" name="do" value="addmed">
            <b>Add medicine</b>
            <input name="name" placeholder="Name" required>
            <input name="description" placeholder="What it is for" required>
            <input name="requirements" placeholder="Requirements and steps" required>
            <button class="mini">Add medicine</button>
        </form>
    <?php endif; ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
