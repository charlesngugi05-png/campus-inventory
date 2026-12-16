<?php
// Run once to create the first admin. It locks itself after an account exists.
require __DIR__ . '/includes.php';
if ($pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) { header('Location: login.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) $err = 'Username: 3 to 30 letters, numbers or underscores.';
    elseif (strlen($p) < 8) $err = 'Password must be at least 8 characters.';
    else {
        $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
        header('Location: login.php'); exit;
    }
}
head('Setup', false); ?>
<div class="card narrow"><h1>Create the admin account</h1>
<p class="muted">This page only works once. After this, sign in on the login page.</p>
<?php if ($err): ?><p class="alert err"><?= e($err) ?></p><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label>Username<input name="username" required autocomplete="username"></label>
<label>Password (8+ characters)<input type="password" name="password" required autocomplete="new-password"></label>
<button>Create admin</button></form></div>
<?php foot();
