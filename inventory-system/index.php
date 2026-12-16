<?php
require __DIR__ . '/includes.php';
header('Location: ' . (empty($_SESSION['uid']) ? 'login.php' : 'dashboard.php'));
