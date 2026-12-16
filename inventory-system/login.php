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
        header('Location: dashboard.php'); exit;
    }
    $err = 'Wrong username or password.';
}
auth_start('Sign in', 'Welcome back', 'Sign in to access your inventory dashboard.'); ?>
<?php if ($err): ?><p class="alert err"><?= e($err) ?></p><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label>Username<input name="username" placeholder="Enter your username" required autocomplete="username" autofocus></label>
<label>Password<span class="pwrap"><input type="password" id="pw" name="password" placeholder="Enter your password" required autocomplete="current-password"><button type="button" id="sp">Show</button></span></label>
<button class="btn">Sign in →</button></form>
<script>document.getElementById('sp').addEventListener('click',function(){var i=document.getElementById('pw');i.type=i.type==='password'?'text':'password';this.textContent=i.type==='password'?'Show':'Hide'})</script>
<?php auth_end();
