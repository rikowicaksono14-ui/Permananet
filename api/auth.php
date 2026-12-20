<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method tidak diizinkan']); exit; }
$input=json_decode(file_get_contents('php://input'), true) ?: [];
$username=trim((string)($input['username'] ?? '')); $password=(string)($input['password'] ?? '');
if ($username==='' || $password==='') { http_response_code(400); echo json_encode(['error'=>'Username dan password wajib diisi']); exit; }
$stmt=$conn->prepare('SELECT id,nama,username,password,role FROM users WHERE username=? AND aktif=1 LIMIT 1');
$stmt->bind_param('s',$username); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
// Mode demo lokal: password disimpan dan dibandingkan sebagai teks biasa.
$storedPassword=(string)($user['password'] ?? '');
$passwordOk=$user && hash_equals($storedPassword,$password);
if (!$passwordOk) { http_response_code(401); echo json_encode(['error'=>'Username atau password salah']); exit; }
if (!in_array($user['role'],['noc','teknisi','pelanggan'],true)) { http_response_code(403); echo json_encode(['error'=>'Role akun tidak valid']); exit; }
session_regenerate_id(true);
$_SESSION['user']=['id'=>(int)$user['id'],'nama'=>$user['nama'],'username'=>$user['username'],'role'=>$user['role']];
$map=['noc'=>'noc.php','teknisi'=>'teknisi.php','pelanggan'=>'pelanggan.php'];
echo json_encode(['user'=>$_SESSION['user'],'redirect'=>$map[$user['role']]]);
