<?php
require __DIR__ . '/../config.php';
$view = 'consult';
require __DIR__ . '/../includes/header.php';
?>
<div class="p">
    <h2>Clinic services</h2>
    <?php foreach (q('SELECT name FROM services') as $service) : ?>
        <div class="card"><?= e($service['name']) ?></div>
    <?php endforeach; ?>
    <a class="btn" href="pages/appointments.php">Book a consultation</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
