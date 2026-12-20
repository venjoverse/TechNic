<?php

require __DIR__ . '/../config.php';
require_staff();
$id = (int)post('id');
switch (post('do')) {
    case 'approve': case 'decline':
        q(
            'UPDATE appointments SET status=? WHERE id=?',
            [post('do') === 'approve' ? 'Approved' : 'Declined', $id]
        );
        go('pages/appointments.php', 'Request updated.');
    case 'addmed':
        q(
            'INSERT INTO medicines(name,description,requirements) VALUES(?,?,?)',
            [post('name'), post('description'), post('requirements')]
        );
        go('pages/admin.php', 'Medicine added.');
    case 'stock': q('UPDATE medicines SET in_stock=1-in_stock WHERE id=?', [$id]);
        go("pages/medicines.php?id=$id", 'Stock updated.');
    case 'delmed': q('DELETE FROM medicines WHERE id=?', [$id]);
        go('pages/admin.php', 'Medicine deleted.');
    case 'adddoc':
        q(
            'INSERT INTO staff_members(name,position,days) VALUES(?,?,?)',
            [post('name'), post('position'), post('days')]
        );
        go('pages/admin.php', 'Staff member added.');
    case 'deldoc': q("DELETE FROM users WHERE role='doctor' AND id=(SELECT user_id FROM staff_members WHERE id=?)", [$id]);
        q('DELETE FROM staff_members WHERE id=?', [$id]);
        go('pages/admin.php', 'Removed.');
    case 'hours': q("REPLACE INTO settings VALUES('hours',?)", [post('hours')]);
        go('pages/admin.php', 'Hours saved.');
    case 'news': q('INSERT INTO announcements(body) VALUES(?)', [post('body')]);
        go('pages/admin.php', 'Announcement posted.');
}
go('dashboard.php');
