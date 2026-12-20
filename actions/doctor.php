<?php

require __DIR__ . '/../config.php';
require_login();
if (role() !== 'doctor') {
    go('dashboard.php');
}
if (in_array(post('do'), ['approve', 'decline'])) {
    q(
        'UPDATE appointments SET status=? WHERE id=? AND staff_id IN (SELECT id FROM staff_members WHERE user_id=?)',
        [post('do') === 'approve' ? 'Approved' : 'Declined', (int)post('id'), user()['id']]
    );
}
go('pages/doctor.php', 'Appointment updated.');
