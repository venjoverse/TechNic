<?php
require __DIR__ . '/../config.php';
require_staff();

$do = post('do');
$id = (int)post('id');
$tabs = [
    'savemed' => 'medicines', 'delmed' => 'medicines', 'stock' => 'medicines',
    'savedoc' => 'staff', 'deldoc' => 'staff',
    'approve' => 'overview', 'decline' => 'overview',
];
$list = 'pages/admin.php?tab=' . ($tabs[$do] ?? 'info');
$form = $list . '&edit=' . ($id ?: 'new'); // where to return when a form has a mistake

switch ($do) {
    case 'savemed':
        if (!post('name') || !post('description') || !post('requirements')) {
            go($form, 'Fill in the name, use and requirements.');
        }
        $image = save_image('image', $form);
        $data = [
            post('name'),
            post('description'),
            post('requirements'),
            isset($_POST['rx']) ? 1 : 0,
            isset($_POST['in_stock']) ? 1 : 0,
        ];
        if ($id) {
            q('UPDATE medicines SET name=?, description=?, requirements=?, rx=?, in_stock=? WHERE id=?', [...$data, $id]);
        } else {
            q('INSERT INTO medicines(name,description,requirements,rx,in_stock) VALUES(?,?,?,?,?)', $data);
            $id = $db->lastInsertId();
        }
        if ($image) {
            q('UPDATE medicines SET image=? WHERE id=?', [$image, $id]);
        }
        go($list, 'Medicine saved.');

    case 'stock':
        q('UPDATE medicines SET in_stock=1-in_stock WHERE id=?', [$id]);
        go($list, 'Stock updated.');

    case 'delmed':
        q('DELETE FROM medicines WHERE id=?', [$id]);
        go($list, 'Medicine deleted.');

    case 'savedoc':
        if (!post('name') || !post('position') || !post('days')) {
            go($form, 'Fill in the name, position and days on duty.');
        }
        $old = $id ? q('SELECT * FROM staff_members WHERE id=?', [$id])->fetch() : null;
        $uid = $old['user_id'] ?? null;
        $login = post('username');
        $pw = post('password');
        if ($uid && $pw && strlen($pw) < 6) {
            go($form, 'The new password needs 6 or more characters.');
        }
        if (!$uid && ($login || $pw)) {
            if (!$login || strlen($pw) < 6 || !filter_var(post('email'), FILTER_VALIDATE_EMAIL)) {
                go($form, 'A login needs a username, a valid email and a password of 6 or more characters.');
            }
            if (q('SELECT 1 FROM users WHERE student_id=? OR email=?', [$login, post('email')])->fetch()) {
                go($form, 'That username or email is already used.');
            }
        }
        $image = save_image('image', $form);
        if ($uid && $pw) {
            q('UPDATE users SET password=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $uid]);
        }
        if (!$uid && $login) {
            q(
                "INSERT INTO users(email,student_id,password,dob,name,role) VALUES(?,?,?,'2000-01-01',?,'doctor')",
                [post('email'), $login, password_hash($pw, PASSWORD_DEFAULT), post('name')]
            );
            $uid = $db->lastInsertId();
        }
        if ($id) {
            q(
                'UPDATE staff_members SET name=?, position=?, days=?, user_id=? WHERE id=?',
                [post('name'), post('position'), post('days'), $uid, $id]
            );
        } else {
            q(
                'INSERT INTO staff_members(name,position,days,user_id) VALUES(?,?,?,?)',
                [post('name'), post('position'), post('days'), $uid]
            );
            $id = $db->lastInsertId();
        }
        if ($image) {
            q('UPDATE staff_members SET image=? WHERE id=?', [$image, $id]);
        }
        go($list, 'Saved.');

    case 'deldoc':
        q("DELETE FROM users WHERE role='doctor' AND id=(SELECT user_id FROM staff_members WHERE id=?)", [$id]);
        q('DELETE FROM staff_members WHERE id=?', [$id]);
        go($list, 'Removed.');

    case 'approve':
    case 'decline':
        q('UPDATE appointments SET status=? WHERE id=?', [$do === 'approve' ? 'Approved' : 'Declined', $id]);
        go($list, 'Request updated.');

    case 'addservice':
        if (post('name')) {
            q('INSERT INTO services(name) VALUES(?)', [post('name')]);
        }
        go($list, 'Service added.');

    case 'delservice':
        q('DELETE FROM services WHERE id=?', [$id]);
        go($list, 'Service removed.');

    case 'hours':
        q("REPLACE INTO settings VALUES('hours',?)", [post('hours')]);
        go($list, 'Hours saved.');

    case 'news':
        if (post('body')) {
            q('INSERT INTO announcements(body) VALUES(?)', [post('body')]);
        }
        go($list, 'Announcement posted.');

    case 'delnews':
        q('DELETE FROM announcements WHERE id=?', [$id]);
        go($list, 'Announcement removed.');
}
go($list);
