<?php
require_once __DIR__ . '/config.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
if (($_SESSION['user']['role'] ?? '') !== 'noc') { http_response_code(403); exit('Akses hanya untuk NOC.'); }

if (empty($_SESSION['csrf_pelanggan'])) $_SESSION['csrf_pelanggan'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_pelanggan'];
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go(string $url): never { header('Location: '.$url); exit; }

$error = '';
$success = $_GET['msg'] ?? '';
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        if ($id < 1) { $error = 'ID pelanggan tidak valid.'; }
        else {
            $stmt = $conn->prepare('DELETE FROM pelanggan WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute() && $stmt->affected_rows > 0) go('manajemen-pelanggan.php?msg='.urlencode('Pelanggan berhasil dihapus.'));
            $error = 'Pelanggan tidak ditemukan atau gagal dihapus.';
            $stmt->close();
        }
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $kode = trim($_POST['kode_pelanggan'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $noHp = trim($_POST['no_hp'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $paket = trim($_POST['paket_internet'] ?? '');
        $bandwidthRaw = trim($_POST['bandwidth_mbps'] ?? '');
        $tanggal = trim($_POST['tanggal_pasang'] ?? '');
        $status = $_POST['status'] ?? 'Aktif';
        $catatan = trim($_POST['catatan'] ?? '');
        $allowed = ['Aktif','Isolir','Nonaktif'];
        if ($kode === '' || $nama === '' || $alamat === '') $error = 'Kode pelanggan, nama, dan alamat wajib diisi.';
        elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Format email tidak valid.';
        elseif (!in_array($status, $allowed, true)) $error = 'Status pelanggan tidak valid.';
        elseif ($bandwidthRaw !== '' && (!is_numeric($bandwidthRaw) || (float)$bandwidthRaw < 0)) $error = 'Bandwidth harus berupa angka nol atau lebih.';
        elseif ($tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $error = 'Format tanggal pemasangan tidak valid.';
        else {
            $bandwidth = $bandwidthRaw === '' ? null : (float)$bandwidthRaw;
            $tanggalDb = $tanggal === '' ? null : $tanggal;
            $noHpDb = $noHp === '' ? null : $noHp;
            $emailDb = $email === '' ? null : $email;
            $paketDb = $paket === '' ? null : $paket;
            $catatanDb = $catatan === '' ? null : $catatan;
            if ($id > 0) {
                $stmt = $conn->prepare('UPDATE pelanggan SET kode_pelanggan=?, nama=?, no_hp=?, email=?, alamat=?, paket_internet=?, bandwidth_mbps=?, tanggal_pasang=?, status=?, catatan=? WHERE id=?');
                if ($stmt) $stmt->bind_param('ssssssdsssi', $kode,$nama,$noHpDb,$emailDb,$alamat,$paketDb,$bandwidth,$tanggalDb,$status,$catatanDb,$id);
            } else {
                $stmt = $conn->prepare('INSERT INTO pelanggan (kode_pelanggan,nama,no_hp,email,alamat,paket_internet,bandwidth_mbps,tanggal_pasang,status,catatan) VALUES (?,?,?,?,?,?,?,?,?,?)');
                if ($stmt) $stmt->bind_param('ssssssdsss', $kode,$nama,$noHpDb,$emailDb,$alamat,$paketDb,$bandwidth,$tanggalDb,$status,$catatanDb);
            }
            if (!$stmt) $error = 'Tidak dapat menyiapkan query database: '.$conn->error;
            elseif ($stmt->execute()) go('manajemen-pelanggan.php?msg='.urlencode($id > 0 ? 'Data pelanggan berhasil diperbarui.' : 'Pelanggan berhasil ditambahkan.'));
            else $error = ($stmt->errno === 1062) ? 'Kode pelanggan sudah digunakan. Gunakan kode lain.' : 'Gagal menyimpan data: '.$stmt->error;
            if ($stmt) $stmt->close();
        }
        $edit = $_POST;
        $editId = $id;
    }
}

if ($editId > 0 && !$edit) {
    $stmt = $conn->prepare('SELECT * FROM pelanggan WHERE id=?');
    $stmt->bind_param('i', $editId); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if (!$edit) { $editId = 0; $error = 'Data pelanggan yang akan diedit tidak ditemukan.'; }
}
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%'.$q.'%';
    $stmt = $conn->prepare('SELECT id,kode_pelanggan,nama,no_hp,email,alamat,paket_internet,bandwidth_mbps,tanggal_pasang,status FROM pelanggan WHERE kode_pelanggan LIKE ? OR nama LIKE ? OR no_hp LIKE ? OR alamat LIKE ? ORDER BY id DESC');
    $stmt->bind_param('ssss', $like,$like,$like,$like); $stmt->execute(); $rows = $stmt->get_result();
} else {
    $stmt = $conn->prepare('SELECT id,kode_pelanggan,nama,no_hp,email,alamat,paket_internet,bandwidth_mbps,tanggal_pasang,status FROM pelanggan ORDER BY id DESC');
    $stmt->execute(); $rows = $stmt->get_result();
}
$total = (int)$conn->query('SELECT COUNT(*) AS n FROM pelanggan')->fetch_assoc()['n'];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Manajemen Pelanggan — Permana Net</title><script src="https://cdn.tailwindcss.com?plugins=forms"></script></head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
<header class="bg-sky-900 text-white"><div class="max-w-7xl mx-auto px-5 py-5 flex flex-wrap items-center justify-between gap-3"><div><p class="text-sky-200 text-sm">Permana Net · Dashboard NOC</p><h1 class="text-2xl font-bold">Manajemen Pelanggan</h1><p class="text-sm text-sky-100 mt-1">Tambah, cari, edit, dan hapus data pelanggan.</p></div><div class="flex gap-2"><a class="rounded-lg bg-white/15 px-4 py-2 hover:bg-white/25" href="noc.php">← Kembali ke NOC</a><a class="rounded-lg bg-white text-sky-900 px-4 py-2 font-semibold" href="logout.php">Keluar</a></div></div></header>
<main class="max-w-7xl mx-auto p-5 space-y-5">
<?php if ($success): ?><div class="rounded-lg bg-emerald-100 text-emerald-800 p-3"><?=e($success)?></div><?php endif; ?>
<?php if ($error): ?><div class="rounded-lg bg-red-100 text-red-800 p-3"><?=e($error)?></div><?php endif; ?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4"><div class="bg-white rounded-xl p-5 shadow-sm"><p class="text-sm text-slate-500">Total pelanggan</p><p class="text-3xl font-bold mt-1"><?=number_format($total)?></p></div><div class="bg-white rounded-xl p-5 shadow-sm"><p class="text-sm text-slate-500">Pelanggan aktif</p><p class="text-3xl font-bold mt-1"><?=number_format((int)$conn->query("SELECT COUNT(*) n FROM pelanggan WHERE status='Aktif'")->fetch_assoc()['n'])?></p></div><div class="bg-white rounded-xl p-5 shadow-sm"><p class="text-sm text-slate-500">Isolir / nonaktif</p><p class="text-3xl font-bold mt-1"><?=number_format((int)$conn->query("SELECT COUNT(*) n FROM pelanggan WHERE status IN ('Isolir','Nonaktif')")->fetch_assoc()['n'])?></p></div></div>
<section class="bg-white rounded-xl shadow-sm p-5"><div class="flex flex-wrap justify-between items-center gap-2 mb-4"><h2 class="text-lg font-bold"><?=$editId ? 'Edit Pelanggan' : 'Tambah Pelanggan Baru'?></h2><?php if($editId): ?><a class="text-sm text-sky-700 underline" href="manajemen-pelanggan.php">Batal edit</a><?php endif; ?></div>
<form method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e($editId)?>">
<label class="block"><span class="text-sm font-medium">Kode pelanggan *</span><input name="kode_pelanggan" required maxlength="40" value="<?=e($edit['kode_pelanggan']??'')?>" placeholder="PLG-0001" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Nama pelanggan *</span><input name="nama" required maxlength="120" value="<?=e($edit['nama']??'')?>" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Nomor HP</span><input name="no_hp" maxlength="30" value="<?=e($edit['no_hp']??'')?>" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Email</span><input type="email" name="email" maxlength="160" value="<?=e($edit['email']??'')?>" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Paket internet</span><input name="paket_internet" maxlength="100" value="<?=e($edit['paket_internet']??'')?>" placeholder="Contoh: 20 Mbps" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Bandwidth (Mbps)</span><input type="number" min="0" step="0.01" name="bandwidth_mbps" value="<?=e($edit['bandwidth_mbps']??'')?>" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Tanggal pemasangan</span><input type="date" name="tanggal_pasang" value="<?=e($edit['tanggal_pasang']??'')?>" class="mt-1 w-full rounded-lg border-slate-300"></label>
<label class="block"><span class="text-sm font-medium">Status</span><select name="status" class="mt-1 w-full rounded-lg border-slate-300"><?php foreach(['Aktif','Isolir','Nonaktif'] as $s): ?><option value="<?=e($s)?>" <?=($edit['status']??'Aktif')===$s?'selected':''?>><?=e($s)?></option><?php endforeach; ?></select></label>
<label class="block md:col-span-2 lg:col-span-1"><span class="text-sm font-medium">Alamat pemasangan *</span><textarea name="alamat" required rows="2" class="mt-1 w-full rounded-lg border-slate-300"><?=e($edit['alamat']??'')?></textarea></label>
<label class="block md:col-span-2 lg:col-span-3"><span class="text-sm font-medium">Catatan</span><textarea name="catatan" rows="2" class="mt-1 w-full rounded-lg border-slate-300"><?=e($edit['catatan']??'')?></textarea></label>
<div class="md:col-span-2 lg:col-span-3 flex gap-2"><button class="rounded-lg bg-sky-800 text-white px-5 py-2.5 font-semibold hover:bg-sky-900" type="submit"><?=$editId?'Simpan Perubahan':'Tambah Pelanggan'?></button><?php if($editId): ?><a href="manajemen-pelanggan.php" class="rounded-lg border px-5 py-2.5">Batal</a><?php endif; ?></div></form></section>
<section class="bg-white rounded-xl shadow-sm p-5"><div class="flex flex-wrap justify-between items-center gap-3 mb-4"><h2 class="text-lg font-bold">Daftar Pelanggan</h2><form method="get" class="flex gap-2"><input name="q" value="<?=e($q)?>" placeholder="Cari kode, nama, HP, alamat" class="rounded-lg border-slate-300 w-64"><button class="rounded-lg bg-slate-800 text-white px-4">Cari</button><?php if($q!==''): ?><a href="manajemen-pelanggan.php" class="rounded-lg border px-3 py-2">Reset</a><?php endif; ?></form></div>
<div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead class="bg-slate-50 text-slate-600"><tr><?php foreach(['Kode','Nama','Kontak','Paket','Tanggal pasang','Status','Aksi'] as $h): ?><th class="p-3 whitespace-nowrap"><?=e($h)?></th><?php endforeach; ?></tr></thead><tbody class="divide-y">
<?php if($rows->num_rows===0): ?><tr><td colspan="7" class="p-8 text-center text-slate-500">Belum ada data pelanggan. Tambahkan pelanggan melalui formulir di atas.</td></tr><?php endif; ?>
<?php while($r=$rows->fetch_assoc()): ?><tr class="hover:bg-slate-50"><td class="p-3 font-mono"><?=e($r['kode_pelanggan'])?></td><td class="p-3"><div class="font-semibold"><?=e($r['nama'])?></div><div class="text-slate-500 text-xs"><?=e($r['alamat'])?></div></td><td class="p-3"><?=e($r['no_hp']?:'-')?><div class="text-slate-500 text-xs"><?=e($r['email']?:'')?></div></td><td class="p-3"><?=e($r['paket_internet']?:'-')?><?= $r['bandwidth_mbps']!==null ? ' · '.e($r['bandwidth_mbps']).' Mbps' : '' ?></td><td class="p-3 whitespace-nowrap"><?=e($r['tanggal_pasang']?:'-')?></td><td class="p-3"><span class="rounded-full px-2 py-1 text-xs <?= $r['status']==='Aktif'?'bg-emerald-100 text-emerald-800':($r['status']==='Isolir'?'bg-amber-100 text-amber-800':'bg-slate-200 text-slate-700') ?>"><?=e($r['status'])?></span></td><td class="p-3 whitespace-nowrap"><a class="text-sky-700 font-semibold hover:underline" href="manajemen-pelanggan.php?edit=<?=(int)$r['id']?>">Edit</a><form method="post" class="inline" onsubmit="return confirm('Hapus pelanggan <?=e($r['kode_pelanggan'])?>? Laporan terkait tetap ada, tetapi relasi pelanggan akan dikosongkan.');"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="ml-3 text-red-700 font-semibold hover:underline" type="submit">Hapus</button></form></td></tr><?php endwhile; ?>
</tbody></table></div></section>
</main></body></html>
