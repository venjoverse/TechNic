<?php
require __DIR__ . '/../config.php';
require_login();
$view = 'profile';
require __DIR__ . '/../includes/header.php';
$u = user();
$photo = ($u['photo'] ?? '') ?: 'images/av.svg';
?>
<div class="p">
    <h2>My profile</h2>
    <div class="profile">
        <aside class="card profile-side">
            <form class="photo-form" method="post" enctype="multipart/form-data" action="actions/profile.php">
                <?= token() ?>
                <input type="hidden" name="do" value="photo">
                <label class="avatar-pick" title="Change profile picture">
                    <img class="avatar" src="<?= e($photo) ?>" alt="Profile picture">
                    <span class="badge">+</span>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                </label>
            </form>
            <b><?= e($u['name'] ?: 'No name yet') ?></b>
            <span class="sm"><?= e(ucfirst(role())) ?> · <?= e($u['student_id']) ?></span>
            <span class="sm">Click your picture to change it</span>
            <a class="mini" href="logout.php">Log out</a>
        </aside>
        <div>
            <form class="card" method="post" enctype="multipart/form-data" action="actions/profile.php">
                <?= token() ?>
                <input type="hidden" name="do" value="info">
                <b>Edit information</b>
                <div class="fields">
                    <label>Name
                        <input name="name" maxlength="80" value="<?= e($u['name']) ?>">
                    </label>
                    <label>Email
                        <input type="email" name="email" value="<?= e($u['email']) ?>" required>
                    </label>
                    <label><?= role() === 'student' ? 'Student ID' : 'Username' ?>
                        <input name="sid" maxlength="30" value="<?= e($u['student_id']) ?>" required>
                    </label>
                    <label>Date of birth
                        <input type="date" name="dob" value="<?= e($u['dob']) ?>" required>
                    </label>
                </div>
                <button class="mini">Save changes</button>
            </form>
            <form class="card" method="post" action="actions/profile.php">
                <?= token() ?>
                <input type="hidden" name="do" value="password">
                <b>Change password</b>
                <div class="fields">
                    <label>Current password
                        <input type="password" name="current" required>
                    </label>
                    <label>New password
                        <input type="password" name="new" minlength="6" required>
                    </label>
                </div>
                <button class="mini">Change password</button>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
