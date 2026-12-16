<?php
// Shared helpers and page layout used by every page.
session_start();
require __DIR__ . '/config.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }   // stops XSS
function require_login() { if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; } }
function csrf_field() {                                                         // stops forged form posts
    if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="t" value="' . e($_SESSION['t']) . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? '')) { http_response_code(400); exit('Invalid request.'); }
}

// The logo: three stacked crates, the top one in gold.
function logo($w = 40) {
    $h = round($w * 56 / 64);
    return '<svg class="logo" viewBox="0 0 64 56" width="' . $w . '" height="' . $h . '" aria-hidden="true">'
         . '<g fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"><rect x="6" y="30" width="22" height="22" rx="3"/><rect x="36" y="30" width="22" height="22" rx="3"/></g>'
         . '<rect x="21" y="4" width="22" height="22" rx="3" fill="#d4a72c"/>'
         . '<path d="M27 15h10" stroke="#0b0b0c" stroke-width="3" stroke-linecap="round"/>'
         . '<path d="M12 41h10M42 41h10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>';
}
function icon($n) {
    $p = [
     'dash' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
     'box'  => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/>',
     'swap' => '<path d="M7 7h13l-3-3M17 17H4l3 3"/>',
     'out'  => '<path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/>',
     'plus' => '<path d="M12 5v14M5 12h14"/>',
    ];
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[$n] . '</svg>';
}
function page_head($title, $body) { ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Campus Inventory</title>
<link rel="icon" type="image/svg+xml" href="favicon.svg"><link rel="stylesheet" href="style.css">
</head><body class="<?= e($body) ?>">
<?php }

// Page layout with a top navigation bar.
function layout_start($title, $active) {
    $u = $_SESSION['uname'] ?? ''; $ini = strtoupper(substr($u, 0, 1));
    page_head($title, 'app'); ?>
<header class="top"><div class="top-in">
  <a class="brand" href="dashboard.php"><?= logo(40) ?><span><b>Campus Inventory</b><small>Asset management</small></span></a>
  <nav class="tnav" aria-label="Main">
    <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'on' : '' ?>"><?= icon('dash') ?>Dashboard</a>
    <a href="equipment.php" class="<?= $active === 'equipment' ? 'on' : '' ?>"><?= icon('box') ?>Equipment</a>
    <a href="loans.php" class="<?= $active === 'loans' ? 'on' : '' ?>"><?= icon('swap') ?>Loans</a>
  </nav>
  <div class="me"><span class="av"><?= e($ini) ?></span><b><?= e($u) ?></b><a href="logout.php"><?= icon('out') ?><span>Sign out</span></a></div>
</div></header>
<main class="page">
<div class="pagehead"><h1><?= e($title) ?></h1><span class="date"><?= date('l, j F Y') ?></span></div>
<?php }
function layout_end() { echo "</main></body></html>"; }

// Sign-in and setup: a card that hangs from a strap like an asset tag.
function auth_start($title, $heading, $sub) {
    page_head($title, 'tagpage'); ?>
<div class="stage">
  <div class="strap" aria-hidden="true"></div>
  <div class="tag">
    <span class="hole" aria-hidden="true"></span>
    <div class="tag-head"><?= logo(46) ?><span><b>Campus Inventory</b><small>Access tag</small></span></div>
    <div class="barcode" aria-hidden="true"></div>
    <h1><?= e($heading) ?></h1><p class="sub"><?= e($sub) ?></p>
<?php }
function auth_end() { echo "<p class=\"secure\">Tag CI-0001 · Authorised users only</p></div><p class=\"tagline\">Know where every <em>asset</em> is.</p></div></body></html>"; }
