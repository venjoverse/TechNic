<?php

// Adds the columns used by newer pages when an older database is still in use.
function upgrade_schema(PDO $db): void
{
    if ($db->query("SHOW COLUMNS FROM users LIKE 'photo'")->fetch()) {
        return;
    }
    $steps = [
        "ALTER TABLE users MODIFY role ENUM('student','staff','doctor','admin') NOT NULL DEFAULT 'student'",
        "ALTER TABLE users ADD photo VARCHAR(150) NOT NULL DEFAULT ''",
        "UPDATE users SET role='admin' WHERE role='staff'",
        'ALTER TABLE staff_members ADD user_id INT NULL',
        'ALTER TABLE appointments ADD staff_id INT NULL',
        "UPDATE appointments a JOIN staff_members s ON a.title=CONCAT(s.name,' (',s.position,')') SET a.staff_id=s.id",
    ];
    foreach ($steps as $sql) {
        try {
            $db->exec($sql);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
    }
}
