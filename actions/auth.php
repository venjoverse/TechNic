<?php

require __DIR__ . '/../config.php';
function sign_in($id)
{
    session_regenerate_id(true);
    $_SESSION['uid'] = $id;
    $r = user()['role'];
    go($r === 'admin' ? 'pages/admin.php' : ($r === 'doctor' ? 'pages/doctor.php' : 'dashboard.php'));
}
switch (post('do')) {
    case 'register':
        if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL) || !post('sid') || strlen(post('pw')) < 6 || !post('dob')) {
            go('register.php', 'Fill in every field. Password needs 6 or more characters.');
        }
        if (q('SELECT 1 FROM users WHERE email=? OR student_id=?', [post('email'), post('sid')])->fetch()) {
            go('register.php', 'That email or student ID is already registered.');
        }
        q(
            'INSERT INTO users(email,student_id,password,dob) VALUES(?,?,?,?)',
            [post('email'), post('sid'), password_hash(post('pw'), PASSWORD_DEFAULT), post('dob')]
        );
        sign_in($db->lastInsertId());
    case 'login':
        $u = q('SELECT * FROM users WHERE student_id=?', [post('sid')])->fetch();
        if ($u && password_verify(post('pw'), $u['password'])) {
            sign_in($u['id']);
        }
        go('index.php', 'Student ID or password is incorrect.');
    case 'reset':
        $u = q("SELECT id FROM users WHERE student_id=? AND dob=? AND role='student'", [post('sid'), post('dob')])->fetch();
        if (!$u || strlen(post('pw')) < 6) {
            go('pages/forgot.php', 'Check your ID and birth date. Password needs 6 or more characters.');
        }
        q('UPDATE users SET password=? WHERE id=?', [password_hash(post('pw'), PASSWORD_DEFAULT), $u['id']]);
        go('index.php', 'Password saved.');
}
go('index.php');
