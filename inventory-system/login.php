<?php
require __DIR__ . '/includes.php';
if ($pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() == 0) { header('Location: setup.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $s = $pdo->prepare('SELECT * FROM users WHERE username = ?'); $s->execute([trim($_POST['username'] ?? '')]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id']; $_SESSION['uname'] = $u['username'];
        header('Location: index.php'); exit;
    }
    $err = 'Wrong username or password.';
}
head('Sign in', false); ?>
<div class="card narrow"><h1>Sign in</h1>
<?php if ($err): ?><p class="alert err"><?= e($err) ?></p><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label>Username<input name="username" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button>Sign in</button></form></div>
<?php foot();
