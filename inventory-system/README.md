# Campus Inventory System

A small web app that tracks school equipment: what exists, who has borrowed it, and what is overdue.
Built by Charles Ngugi with PHP and MySQL.

## Features
- Admin login (passwords stored as hashes) with a one-time setup page
- Add, search and remove equipment
- Check items out to a borrower with a due date, and mark them returned
- Dashboard counts: total, available, on loan and overdue

## Built with
PHP (PDO) · MySQL · HTML · CSS · XAMPP

## Run it locally
1. Start **Apache** and **MySQL** in XAMPP.
2. Copy this folder to `C:\xampp\htdocs\inventory_system`.
3. In phpMyAdmin, open **Import** and choose `database/inventory_system.sql`.
4. Copy `config.example.php` to `config.php` if it isn't there already, and edit it if your MySQL settings differ.
5. Visit `http://localhost/inventory_system/setup.php` and create the admin account.
6. Sign in at `http://localhost/inventory_system/`.

## How it is protected
- SQL injection: every query uses prepared statements.
- XSS: all output goes through `htmlspecialchars` (the `e()` helper).
- Forged requests: every form carries a CSRF token.
- Passwords: `password_hash` and `password_verify`, and the session ID is renewed at login.
- Loans use database transactions so an item's status and its loan record never disagree.

## Database
`users` · `equipment` · `loans` (a loan belongs to one equipment item)
