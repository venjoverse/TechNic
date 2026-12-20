# TechNic

## Setup (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\technic`.
2. Start Apache and MySQL.
3. In phpMyAdmin, delete the old `technic` database if you have one, then import `database.sql`.
4. Open http://localhost/technic/

Hosted server: import `database.sql` into your database (remove the first two lines) and edit `config.php`.

## Accounts
- Admin: username `admin`, password `Admin@123`. Change it in Profile. Admins are created only in the database.
- Student: use Signup.
- Doctor or nurse: Admin panel > open a person > fill in the login fields.
