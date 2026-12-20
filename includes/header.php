<?php
$auth = $auth ?? false;
$class = ($auth ? 'auth ' : ($view === 'meds' ? 'dk ' : 'lt ')) . "v-$view";

// Menu items: key => [label, link, icon path]. Items without an icon are desktop-only.
$links = [
    'home' => ['Home', 'dashboard.php', 'M3 11L12 3l9 8M6 9v12h12V9'],
    'meds' => ['Medicines', 'pages/medicines.php'],
    'consult' => ['Services', 'pages/services.php'],
    'hours' => ['Hours', 'pages/hours.php'],
    'doctors' => [
        'Doctors',
        'pages/doctors.php',
        'M5 3v6a5 5 0 0010 0V3M10 14v2a5 5 0 0010 0v-2M20 14a2 2 0 100-4 2 2 0 000 4',
    ],
    'appt' => ['Appointment', 'pages/appointments.php', 'M4 5h16v16H4zM4 10h16M8 2v5M16 2v5'],
    'profile' => [
        user() ? 'Profile' : 'Log in',
        user() ? 'pages/profile.php' : 'index.php',
        'M12 12a4 4 0 100-8 4 4 0 000 8M4 21c1-8 15-8 16 0',
    ],
];
if (role() === 'admin') {
    $links['appt'] = ['Admin', 'pages/admin.php', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'];
}
if (role() === 'doctor') {
    $links['appt'] = ['Patients', 'pages/doctor.php', 'M4 5h16v16H4zM4 10h16M8 2v5M16 2v5'];
}
if (in_array($view, ['admin', 'doctor'])) {
    $view = 'appt';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?= e($base) ?>">
    <title>TechNic</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
    <script src="script.js" defer></script>
</head>
<body>
<div id="app">
<main class="<?= $class ?>">
<?php if (!empty($_SESSION['flash'])) : ?>
    <p class="flash" role="status"><?= e($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
