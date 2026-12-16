<?php
// Shared helpers used by every page.
session_start();
require __DIR__ . '/config.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }   // stops XSS

function require_login() {
    if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
}
function csrf_field() {                                                         // stops forged form posts
    if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="t" value="' . e($_SESSION['t']) . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? '')) { http_response_code(400); exit('Invalid request.'); }
}
function head($title, $nav = true) { ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Campus Inventory</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="top"><a class="brand" href="index.php">Campus Inventory</a>
<?php if ($nav): ?><nav><a href="index.php">Equipment</a><a href="loans.php">Loans</a><a href="logout.php">Sign out (<?= e($_SESSION['uname'] ?? '') ?>)</a></nav><?php endif; ?>
</header><main>
<?php }
function foot() { echo "</main></body></html>"; }
