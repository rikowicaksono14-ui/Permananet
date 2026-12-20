<?php
require_once __DIR__ . '/../config.php'; header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['user'])) { http_response_code(401); echo json_encode(['error'=>'Belum login']); exit; }
echo json_encode(['user'=>$_SESSION['user']]);
