<?php
require __DIR__ . '/config.php';
$view = 'home';
require __DIR__ . '/includes/header.php';

$search = trim((string)($_GET['q'] ?? ''));
$like = "%$search%";
$name = (user()['name'] ?? '') ?: 'Student Name';
$photo = (user()['photo'] ?? '') ?: 'images/av.svg';
$categories = [
    ['services', 'Consultation', 1],
    ['medicines', 'Medicine', 2],
    ['hours', 'Operating<br>Hours', 3],
    ['doctors', 'Doctors', 4],
    ['emergency', 'Emergency', 5],
    ['feedback', 'Feedback', 6],
];
?>
<section class="hero dt">
    <div>
        <h1>Check the clinic before you go</h1>
        <p>See medicines, requirements, services and operating hours, then request an appointment.</p>
        <a href="pages/appointments.php">Book appointment</a>
        <a href="pages/medicines.php">View medicines</a>
    </div>
    <img src="images/ban.svg" alt="">
</section>
<header>
    <div class="row sb">
        <div class="row">
            <img class="av" src="<?= e($photo) ?>" alt="">
            <div>
                <b>Welcome,</b>
                <div><?= e($name) ?>!</div>
            </div>
        </div>
        <img src="images/hl.svg" alt="TechNic" style="width:76px">
    </div>
    <form class="sw" action="dashboard.php">
        <input class="search" name="q" placeholder="Search" value="<?= e($search) ?>">
    </form>
</header>
<div class="p">
    <?php if ($search !== '') : ?>
        <?php
        $hits = q(
            "SELECT name, CONCAT('pages/medicines.php?id=', id) url FROM medicines WHERE name LIKE ? "
            . "UNION SELECT name, 'pages/services.php' FROM services WHERE name LIKE ? "
            . "UNION SELECT CONCAT(name, ', ', position), 'pages/doctors.php' FROM staff_members "
            . "WHERE CONCAT(name, ' ', position) LIKE ?",
            [$like, $like, $like]
        )->fetchAll();
        ?>
        <?php foreach ($hits as $hit) : ?>
            <a class="card" style="display:block" href="<?= e($hit['url']) ?>"><?= e($hit['name']) ?></a>
        <?php endforeach; ?>
        <?php if (!$hits) : ?>
            <p class="card">Nothing found. Try another word.</p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row sb">
        <span>Categories</span>
        <a href="pages/services.php">Show All</a>
    </div>
    <div class="grid">
        <?php foreach ($categories as [$page, $label, $icon]) : ?>
            <a class="cat" href="pages/<?= $page ?>.php">
                <img src="images/i<?= $icon ?>.svg" alt=""><?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php foreach (q('SELECT body FROM announcements ORDER BY id DESC LIMIT 2') as $news) : ?>
        <div class="card sm">📢 <?= e($news['body']) ?></div>
    <?php endforeach; ?>

    <h2>Who's on duty?</h2>
    <?php require __DIR__ . '/includes/staff_cards.php'; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
