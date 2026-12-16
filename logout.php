<?php
require __DIR__ . '/includes/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
csrf_check();
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Anda telah logout.');
redirect('index.php');
