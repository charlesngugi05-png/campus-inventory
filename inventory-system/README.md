# Campus Inventory System

A modern web app that tracks school equipment: what exists, who has borrowed it, and what is overdue.
Built by Charles Ngugi with PHP and MySQL.

![Dashboard](docs/screenshots/dashboard.png)

## Features
- A sign-in page designed as a hanging asset tag, with hashed passwords and a one-time setup page
- **Dashboard** with a summary band (available, on loan, overdue), items needing attention, returns due this week, a visual shelf of categories and recent activity
- **Equipment** register: add, search and remove items
- **Loans**: check items out with a due date, mark them returned, and see overdue items flagged
- Black, gold and white design with a top navigation bar that works on phones

## Screenshots
| Sign in | Equipment | Loans |
|---|---|---|
| ![](docs/screenshots/login.png) | ![](docs/screenshots/equipment.png) | ![](docs/screenshots/loans.png) |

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

## Pages
`login.php` · `dashboard.php` · `equipment.php` · `loans.php` · `setup.php` (first run only)

## Database
`users` · `equipment` · `loans` (a loan belongs to one equipment item)

## Author
Charles Ngugi · [GitHub](https://github.com/charlesngugi05-png) · charlesngugi05@gmail.com
