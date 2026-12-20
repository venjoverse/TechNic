<?php

require __DIR__ . '/../config.php';
require_login();
$id = user()['id'];
$back = 'pages/profile.php';
if (post('do') === 'photo') {
    $photo = save_image('photo', $back);
    if ($photo) {
        $old = user()['photo'] ?? '';
        q('UPDATE users SET photo=? WHERE id=?', [$photo, $id]);
        if (strpos($old, 'uploads/') === 0) {
            @unlink(__DIR__ . '/../' . $old);
        }
    }
    go($back, $photo ? 'Profile picture updated.' : 'Choose a picture first.');
}
if (post('do') === 'info') {
    if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL) || !post('sid') || !post('dob')) {
        go($back, 'Enter a valid email, ID and birth date.');
    }
    if (q('SELECT 1 FROM users WHERE (email=? OR student_id=?) AND id<>?', [post('email'), post('sid'), $id])->fetch()) {
        go($back, 'That email or ID belongs to another account.');
    }
    $photo = save_image('photo', $back);
    q(
        'UPDATE users SET name=?, email=?, student_id=?, dob=? WHERE id=?',
        [post('name'), post('email'), post('sid'), post('dob'), $id]
    );
    if ($photo) {
        q('UPDATE users SET photo=? WHERE id=?', [$photo, $id]);
    }
    go($back, 'Profile saved.');
}
if (post('do') === 'password') {
    if (!password_verify(post('current'), user()['password']) || strlen(post('new')) < 6) {
        go($back, 'Current password is wrong, or the new one is shorter than 6 characters.');
    }
    q('UPDATE users SET password=? WHERE id=?', [password_hash(post('new'), PASSWORD_DEFAULT), $id]);
    go($back, 'Password changed.');
}
go($back);
