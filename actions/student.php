<?php

require __DIR__ . '/../config.php';
require_login();
$uid = user()['id'];
$id = (int)post('id');
switch (post('do')) {
    case 'book':
        $d = q('SELECT * FROM staff_members WHERE id=?', [(int)post('staff_id')])->fetch();
        if (!$d || !post('reason') || !post('time') || post('date') < date('Y-m-d')) {
            go('pages/appointments.php', 'Add a date from today onward, a time and a reason.');
        }
        q(
            'INSERT INTO appointments(user_id,staff_id,title,visit_date,visit_time,reason) VALUES(?,?,?,?,?,?)',
            [$uid, $d['id'], "{$d['name']} ({$d['position']})", post('date'), post('time'), post('reason')]
        );
        go('pages/appointments.php', 'Request sent.');
    case 'reqmed':
        $m = q('SELECT name FROM medicines WHERE id=? AND in_stock=1', [$id])->fetch();
        if (!$m) {
            go('pages/medicines.php', 'This medicine is out of stock.');
        }
        q(
            'INSERT INTO appointments(user_id,title,visit_date,reason) VALUES(?,?,CURDATE(),?)',
            [$uid, 'Medicine: ' . $m['name'], 'Pick up at the clinic after approval']
        );
        go('pages/appointments.php', 'Request sent.');
    case 'cancel':
        q("DELETE FROM appointments WHERE id=? AND user_id=? AND status='Pending'", [$id, $uid]);
        go('pages/appointments.php', 'Request cancelled.');
    case 'feedback':
        if (post('body')) {
            q(
                'INSERT INTO feedback(user_id,rating,body) VALUES(?,?,?)',
                [$uid, max(1, min(5, (int)post('rating'))), post('body')]
            );
        }
        go('pages/feedback.php', 'Feedback sent.');
    case 'name':
        q('UPDATE users SET name=? WHERE id=?', [post('name'), $uid]);
        go('pages/profile.php', 'Name saved.');
}
go('dashboard.php');
