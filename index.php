<?php
require_once __DIR__ . '/config.php';
if (!empty($_SESSION['user'])) {
  $pages=['noc'=>'noc.php','teknisi'=>'teknisi.php','pelanggan'=>'pelanggan.php'];
  header('Location: '.($pages[$_SESSION['user']['role']] ?? 'login.php'));
} else { header('Location: login.php'); }
exit;
