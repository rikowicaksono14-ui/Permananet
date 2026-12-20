<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['user'])) { http_response_code(401); echo json_encode(['error'=>'Silakan login terlebih dahulu']); exit; }
$actor = $_SESSION['user'];
if ($actor['role'] === 'pelanggan' && $_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(403); echo json_encode(['error'=>'Akses ditolak']); exit; }
if ($actor['role'] === 'teknisi' && $_SERVER['REQUEST_METHOD'] === 'DELETE') { http_response_code(403); echo json_encode(['error'=>'Teknisi tidak dapat menghapus laporan']); exit; }

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $status = $_GET['status'] ?? 'Semua';
    $q = trim($_GET['q'] ?? '');

    $sql = "SELECT * FROM laporan_gangguan WHERE 1=1";
    if ($actor['role'] === 'pelanggan') { $sql .= ' AND user_id = ' . (int)$actor['id']; }
    if ($actor['role'] === 'teknisi') { $sql .= ' AND id IN (SELECT laporan_id FROM penugasan_teknisi WHERE teknisi_user_id = ' . (int)$actor['id'] . ')'; }
    $params = [];
    $types = "";

    if ($status !== '' && $status !== 'Semua') {
        $sql .= " AND status = ?";
        $params[] = $status;
        $types .= "s";
    }
    if ($q !== '') {
        $sql .= " AND (id_laporan LIKE ? OR judul LIKE ? OR lokasi LIKE ? OR pelapor LIKE ?)";
        $like = "%{$q}%";
        $params = array_merge($params, [$like, $like, $like, $like]);
        $types .= "ssss";
    }
    $sql .= " ORDER BY tanggal_lapor DESC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'POST') {
    $judul = trim($input['judul'] ?? '');
    $deskripsi = trim($input['deskripsi'] ?? '');
    $lokasi = trim($input['lokasi'] ?? '');
    $pelapor = $actor['nama'];

    if ($judul === '' || $deskripsi === '' || $lokasi === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Judul, deskripsi, dan lokasi wajib diisi']);
        exit;
    }

    $id = 'LPG-' . rand(100000, 999999);
    $status = 'Terbuka';
    $tgl = date('d/m/Y H:i');

    $stmt = $conn->prepare("INSERT INTO laporan_gangguan (id_laporan, user_id, judul, deskripsi, lokasi, pelapor, status, tanggal_lapor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $uid = (int)$actor['id'];
    $stmt->bind_param("sissssss", $id, $uid, $judul, $deskripsi, $lokasi, $pelapor, $status, $tgl);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => $stmt->error]);
        exit;
    }

    http_response_code(201);
    echo json_encode(['id_laporan' => $id, 'judul' => $judul, 'deskripsi' => $deskripsi, 'lokasi' => $lokasi, 'pelapor' => $pelapor, 'status' => $status, 'tanggal_lapor' => $tgl]);
    exit;
}

if ($method === 'PUT') {
    if (!in_array($actor['role'], ['noc','teknisi'], true)) { http_response_code(403); echo json_encode(['error'=>'Akses ditolak']); exit; }
    $id = trim($_GET['id'] ?? ($input['id_laporan'] ?? ''));
    if ($id === '') {
        http_response_code(400);
        echo json_encode(['error' => 'id_laporan wajib diisi']);
        exit;
    }

    if ($actor['role'] === 'teknisi') {
        $cek = $conn->prepare("SELECT l.* FROM laporan_gangguan l JOIN penugasan_teknisi p ON p.laporan_id=l.id WHERE l.id_laporan=? AND p.teknisi_user_id=?");
        $cek->bind_param("si", $id, $actor['id']);
    } else {
        $cek = $conn->prepare("SELECT * FROM laporan_gangguan WHERE id_laporan = ?");
        $cek->bind_param("s", $id);
    }
    $cek->execute();
    $existing = $cek->get_result()->fetch_assoc();
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['error' => 'Data tidak ditemukan']);
        exit;
    }

    $status = trim($input['status'] ?? $existing['status']);
    $judul = trim($input['judul'] ?? $existing['judul']);
    $deskripsi = trim($input['deskripsi'] ?? $existing['deskripsi']);
    $lokasi = trim($input['lokasi'] ?? $existing['lokasi']);

    $stmt = $conn->prepare("UPDATE laporan_gangguan SET status = ?, judul = ?, deskripsi = ?, lokasi = ? WHERE id_laporan = ?");
    $stmt->bind_param("sssss", $status, $judul, $deskripsi, $lokasi, $id);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => $stmt->error]);
        exit;
    }

    echo json_encode(['message' => 'Berhasil diperbarui', 'id_laporan' => $id, 'status' => $status]);
    exit;
}

if ($method === 'DELETE') {
    if ($actor['role'] !== 'noc') { http_response_code(403); echo json_encode(['error'=>'Hanya NOC yang dapat menghapus laporan']); exit; }
    $id = trim($_GET['id'] ?? ($input['id_laporan'] ?? ''));
    if ($id === '') {
        http_response_code(400);
        echo json_encode(['error' => 'id_laporan wajib diisi']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM laporan_gangguan WHERE id_laporan = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    if ($stmt->affected_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Data tidak ditemukan']);
        exit;
    }

    echo json_encode(['message' => 'Berhasil dihapus', 'id_laporan' => $id]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method tidak diizinkan']);

