<?php
require_once __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');

function out($data, int $code=200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function dbRows(mysqli $db, string $sql): array {
    $res = $db->query($sql);
    if (!$res) throw new RuntimeException($db->error);
    return $res->fetch_all(MYSQLI_ASSOC);
}
function notifyUser(mysqli $db, int $uid, string $title, string $message, ?int $lid=null): void {
    $s=$db->prepare('INSERT INTO notifikasi (user_id, laporan_id, judul, pesan) VALUES (?,?,?,?)');
    if (!$s) throw new RuntimeException($db->error);
    $s->bind_param('iiss',$uid,$lid,$title,$message);
    if (!$s->execute()) throw new RuntimeException($s->error);
}
function addHistory(mysqli $db, int $lid, ?int $uid, string $activity, string $note=''): void {
    $s=$db->prepare('INSERT INTO riwayat (laporan_id,user_id,aktivitas,keterangan) VALUES (?,?,?,?)');
    if (!$s) throw new RuntimeException($db->error);
    $s->bind_param('iiss',$lid,$uid,$activity,$note);
    if (!$s->execute()) throw new RuntimeException($s->error);
}
function addFollowup(mysqli $db,int $lid,int $uid,string $note,string $before,string $after):void {
    $s=$db->prepare('INSERT INTO tindak_lanjut (laporan_id,user_id,tindakan,status_sebelum,status_sesudah) VALUES (?,?,?,?,?)');
    if (!$s) throw new RuntimeException($db->error);
    $s->bind_param('iisss',$lid,$uid,$note,$before,$after);
    if (!$s->execute()) throw new RuntimeException($s->error);
}

if (empty($_SESSION['user'])) out(['error'=>'Silakan login terlebih dahulu'],401);
$me=$_SESSION['user']; $role=$me['role']; $uid=(int)$me['id'];
$method=$_SERVER['REQUEST_METHOD'];
$in=json_decode(file_get_contents('php://input'),true) ?: [];
$action=$_GET['action'] ?? ($in['action'] ?? 'dashboard');

try {
if ($method==='GET' && $action==='dashboard') {
    $where='';
    if ($role==='pelanggan') $where=' WHERE l.user_id='.$uid;
    elseif ($role==='teknisi') $where=' WHERE (p.teknisi_id='.$uid.' OR l.teknisi_id='.$uid.')';
    $sql="SELECT l.*, COALESCE(u.nama,'') AS teknisi, COALESCE(p.teknisi_id,l.teknisi_id) AS teknisi_user_id,
          (SELECT t.tindakan FROM tindak_lanjut t WHERE t.laporan_id=l.id ORDER BY t.id DESC LIMIT 1) AS tindakan_terakhir,
          (SELECT t.status_sesudah FROM tindak_lanjut t WHERE t.laporan_id=l.id ORDER BY t.id DESC LIMIT 1) AS status_tindakan,
          (SELECT t.created_at FROM tindak_lanjut t WHERE t.laporan_id=l.id ORDER BY t.id DESC LIMIT 1) AS waktu_tindakan
          FROM laporan_gangguan l
          LEFT JOIN penugasan p ON p.id=(SELECT MAX(p2.id) FROM penugasan p2 WHERE p2.laporan_id=l.id)
          LEFT JOIN users u ON u.id=COALESCE(p.teknisi_id,l.teknisi_id)".$where." ORDER BY l.created_at DESC";
    $reports=dbRows($conn,$sql);

    $n=$conn->prepare('SELECT id,judul,pesan,dibaca,created_at FROM notifikasi WHERE user_id=? ORDER BY id DESC LIMIT 100');
    $n->bind_param('i',$uid); $n->execute(); $notifs=$n->get_result()->fetch_all(MYSQLI_ASSOC);

    $tlSql="SELECT t.id,l.id_laporan,t.tindakan AS deskripsi,u.nama AS petugas,u.role AS peran_petugas,
            t.status_sesudah AS status_baru,t.created_at
            FROM tindak_lanjut t JOIN laporan_gangguan l ON l.id=t.laporan_id
            LEFT JOIN users u ON u.id=t.user_id";
    if ($role==='pelanggan') $tlSql.=' WHERE l.user_id='.$uid;
    elseif ($role==='teknisi') $tlSql.=' WHERE t.user_id='.$uid.' OR EXISTS(SELECT 1 FROM penugasan p2 WHERE p2.laporan_id=l.id AND p2.teknisi_id='.$uid.')';
    $tlSql.=' ORDER BY t.id DESC LIMIT 100';
    $tl=dbRows($conn,$tlSql);

    $histSql="SELECT r.id,l.id_laporan,r.aktivitas,r.keterangan AS catatan,u.nama AS pengguna,r.created_at
              FROM riwayat r JOIN laporan_gangguan l ON l.id=r.laporan_id
              LEFT JOIN users u ON u.id=r.user_id";
    if ($role==='pelanggan') $histSql.=' WHERE l.user_id='.$uid;
    elseif ($role==='teknisi') $histSql.=' WHERE EXISTS(SELECT 1 FROM penugasan p2 WHERE p2.laporan_id=l.id AND p2.teknisi_id='.$uid.') OR l.teknisi_id='.$uid;
    $histSql.=' ORDER BY r.id DESC LIMIT 150';
    $hist=dbRows($conn,$histSql);

    $users=[]; $tech=[]; $serviceProfile=null;
    if ($role==='noc') {
        $users=dbRows($conn,"SELECT id,nama,username,role,aktif,created_at FROM users ORDER BY id DESC");
        $tech=dbRows($conn,"SELECT id,nama,username,aktif FROM users WHERE role='teknisi' ORDER BY nama");
    }
    if ($role==='pelanggan') {
        $sp=$conn->prepare('SELECT kode_pelanggan,nama,no_hp,email,alamat,paket_internet,bandwidth_mbps,tanggal_pasang,status,catatan FROM pelanggan WHERE user_id=? LIMIT 1');
        $sp->bind_param('i',$uid); $sp->execute(); $serviceProfile=$sp->get_result()->fetch_assoc() ?: null;
    }
    out(['reports'=>$reports,'notifications'=>$notifs,'followups'=>$tl,'history'=>$hist,'users'=>$users,'technicians'=>$tech,'service_profile'=>$serviceProfile]);
}

if ($method==='POST' && $action==='user_create') {
    if ($role!=='noc') out(['error'=>'Hanya NOC yang dapat membuat akun'],403);
    $name=trim((string)($in['nama']??'')); $username=trim((string)($in['username']??''));
    $password=(string)($in['password']??''); $newRole=(string)($in['role']??'');
    if ($name==='' || $username==='' || strlen($password)<8 || !in_array($newRole,['noc','teknisi','pelanggan'],true)) out(['error'=>'Nama, username, role, dan password minimal 8 karakter wajib diisi'],422);
    $conn->begin_transaction();
    try {
        $s=$conn->prepare('INSERT INTO users(nama,username,password,role,aktif) VALUES(?,?,?,?,1)');
        $s->bind_param('ssss',$name,$username,$password,$newRole);
        if (!$s->execute()) throw new RuntimeException($s->errno===1062?'Username sudah digunakan':$s->error);
        $newId=(int)$s->insert_id;
        if ($newRole==='pelanggan') {
            $code='PLG-'.str_pad((string)$newId,6,'0',STR_PAD_LEFT);
            $p=$conn->prepare("INSERT INTO pelanggan(user_id,kode_pelanggan,nama,alamat) VALUES(?,?,?,'Belum diisi')");
            $p->bind_param('iss',$newId,$code,$name);
            if (!$p->execute()) throw new RuntimeException('Akun pelanggan dibuat tetapi profil gagal dibuat: '.$p->error);
        }
        $conn->commit();
        out(['message'=>'Akun berhasil dibuat','id'=>$newId],201);
    } catch(Throwable $e) { $conn->rollback(); out(['error'=>$e->getMessage()],409); }
}

if ($method==='POST' && $action==='user_update') {
    if ($role!=='noc') out(['error'=>'Hanya NOC yang dapat mengubah akun'],403);
    $id=(int)($in['id']??0); $name=trim((string)($in['nama']??'')); $username=trim((string)($in['username']??'')); $newRole=(string)($in['role']??'');
    if(!$id || $name==='' || $username==='' || !in_array($newRole,['noc','teknisi','pelanggan'],true)) out(['error'=>'Data akun tidak valid'],422);
    $s=$conn->prepare('UPDATE users SET nama=?,username=?,role=? WHERE id=?'); $s->bind_param('sssi',$name,$username,$newRole,$id);
    if(!$s->execute()) out(['error'=>$s->errno===1062?'Username sudah digunakan':$s->error],409);
    out(['message'=>'Data akun berhasil diperbarui']);
}
if ($method==='POST' && $action==='user_password') {
    if ($role!=='noc') out(['error'=>'Hanya NOC yang dapat mengganti kata sandi'],403);
    $id=(int)($in['id']??0); $password=(string)($in['password']??'');
    if(!$id || strlen($password)<8) out(['error'=>'Kata sandi minimal 8 karakter'],422);
    $s=$conn->prepare('UPDATE users SET password=? WHERE id=?'); $s->bind_param('si',$password,$id);
    if(!$s->execute()) out(['error'=>$s->error],500);
    out(['message'=>'Kata sandi berhasil diganti']);
}

if ($method==='POST' && $action==='assign') {
    if ($role!=='noc') out(['error'=>'Hanya NOC yang dapat menugaskan teknisi'],403);
    $ticket=trim((string)($in['id_laporan']??'')); $techId=(int)($in['teknisi_id']??0);
    $s=$conn->prepare("SELECT id,user_id,status FROM laporan_gangguan WHERE id_laporan=? AND status<>'Selesai'");
    $s->bind_param('s',$ticket); $s->execute(); $lap=$s->get_result()->fetch_assoc();
    $t=$conn->prepare("SELECT id,nama FROM users WHERE id=? AND role='teknisi' AND aktif=1");
    $t->bind_param('i',$techId); $t->execute(); $technician=$t->get_result()->fetch_assoc();
    if (!$lap || !$technician) out(['error'=>'Laporan atau teknisi tidak valid'],404);
    $lid=(int)$lap['id']; $before=$lap['status'];
    $conn->begin_transaction();
    try {
        $q=$conn->prepare('SELECT id FROM penugasan WHERE laporan_id=? ORDER BY id DESC LIMIT 1');
        $q->bind_param('i',$lid); $q->execute(); $existing=$q->get_result()->fetch_assoc();
        if ($existing) {
            $x=$conn->prepare("UPDATE penugasan SET teknisi_id=?,ditugaskan_oleh=?,status='Ditugaskan',ditugaskan_pada=NOW(),selesai_pada=NULL WHERE id=?");
            $x->bind_param('iii',$techId,$uid,$existing['id']);
        } else {
            $x=$conn->prepare("INSERT INTO penugasan(laporan_id,teknisi_id,ditugaskan_oleh,status,ditugaskan_pada) VALUES(?,?,?,'Ditugaskan',NOW())");
            $x->bind_param('iii',$lid,$techId,$uid);
        }
        if (!$x->execute()) throw new RuntimeException($x->error);
        $u=$conn->prepare("UPDATE laporan_gangguan SET teknisi_id=?,status='Diproses',updated_at=NOW() WHERE id=?");
        $u->bind_param('ii',$techId,$lid); if(!$u->execute()) throw new RuntimeException($u->error);
        addHistory($conn,$lid,$uid,'Ditugaskan ke teknisi',$technician['nama']);
        notifyUser($conn,$techId,'Tugas gangguan baru',$ticket.' ditugaskan kepada Anda.',$lid);
        if (!empty($lap['user_id'])) notifyUser($conn,(int)$lap['user_id'],'Laporan sedang diproses',$ticket.' telah ditugaskan kepada '.$technician['nama'].'.',$lid);
        $conn->commit();
    } catch(Throwable $e) { $conn->rollback(); out(['error'=>'Gagal menugaskan teknisi: '.$e->getMessage()],500); }
    out(['message'=>'Teknisi berhasil ditugaskan']);
}

if ($method==='POST' && $action==='report_create') {
    if (!in_array($role,['pelanggan','noc'],true)) out(['error'=>'Role ini tidak dapat membuat laporan'],403);
    $title=trim((string)($in['judul']??'')); $desc=trim((string)($in['deskripsi']??'')); $loc=trim((string)($in['lokasi']??''));
    if (!$title || !$desc || !$loc) out(['error'=>'Judul, deskripsi, dan lokasi wajib diisi'],422);
    $customerId=null;
    if ($role==='pelanggan') {
        $p=$conn->prepare('SELECT id FROM pelanggan WHERE user_id=? LIMIT 1'); $p->bind_param('i',$uid); $p->execute();
        $pr=$p->get_result()->fetch_assoc(); if($pr) $customerId=(int)$pr['id'];
    }
    $ticket='LPG-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
    $category=trim((string)($in['kategori']??'Gangguan Internet')) ?: 'Gangguan Internet';
    $priority=trim((string)($in['prioritas']??'Normal')) ?: 'Normal';
    $reporter=$me['nama']; $status='Terbuka'; $techId=null;
    $s=$conn->prepare('INSERT INTO laporan_gangguan(id_laporan,user_id,pelanggan_id,teknisi_id,judul,kategori,prioritas,deskripsi,lokasi,pelapor,status,tanggal_lapor) VALUES(?,?,?,?,?,?,?,?,?,?,?,NOW())');
    $s->bind_param('siiisssssss',$ticket,$uid,$customerId,$techId,$title,$category,$priority,$desc,$loc,$reporter,$status);
    if (!$s->execute()) out(['error'=>'Gagal menyimpan laporan: '.$s->error],500);
    $lid=(int)$s->insert_id;
    addHistory($conn,$lid,$uid,'Laporan dibuat','Laporan gangguan dikirim oleh '.$reporter.'.');
    $noc=dbRows($conn,"SELECT id FROM users WHERE role='noc' AND aktif=1");
    foreach($noc as $n) notifyUser($conn,(int)$n['id'],'Laporan gangguan baru',$ticket.' — '.$title,$lid);
    notifyUser($conn,$uid,'Laporan berhasil dikirim',$ticket.' berhasil diterima NOC.',$lid);
    out(['message'=>'Laporan berhasil dikirim','id_laporan'=>$ticket],201);
}

if ($method==='POST' && $action==='noc_followup') {
    if ($role!=='noc') out(['error'=>'Hanya NOC yang dapat menambahkan catatan tindak lanjut'],403);
    $ticket=trim((string)($in['id_laporan']??'')); $desc=trim((string)($in['deskripsi']??''));
    if (!$ticket || !$desc) out(['error'=>'Pilih laporan dan isi deskripsi tindak lanjut'],422);
    $s=$conn->prepare("SELECT id,user_id,status,teknisi_id FROM laporan_gangguan WHERE id_laporan=? AND status<>'Selesai'");
    $s->bind_param('s',$ticket); $s->execute(); $lap=$s->get_result()->fetch_assoc();
    if (!$lap) out(['error'=>'Laporan tidak ditemukan atau sudah selesai'],404);
    $lid=(int)$lap['id']; $before=$lap['status'];
    addFollowup($conn,$lid,$uid,$desc,$before,$before);
    addHistory($conn,$lid,$uid,'Catatan tindak lanjut NOC',$desc);
    if (!empty($lap['user_id'])) notifyUser($conn,(int)$lap['user_id'],'Pembaruan laporan dari NOC',$ticket.': '.$desc,$lid);
    if (!empty($lap['teknisi_id'])) notifyUser($conn,(int)$lap['teknisi_id'],'Catatan dari NOC',$ticket.': '.$desc,$lid);
    out(['message'=>'Catatan tindak lanjut NOC berhasil disimpan']);
}

if ($method==='POST' && $action==='followup') {
    if ($role!=='teknisi') out(['error'=>'Hanya teknisi yang dapat mengisi tindak lanjut'],403);
    $ticket=trim((string)($in['id_laporan']??'')); $desc=trim((string)($in['deskripsi']??'')); $status=(string)($in['status']??'Diproses');
    if (!$ticket) out(['error'=>'ID laporan belum dipilih'],422);
    if (!$desc) out(['error'=>'Deskripsi tindakan wajib diisi'],422);
    if (!in_array($status,['Diproses','Selesai'],true)) out(['error'=>'Status tindak lanjut tidak valid'],422);
    $s=$conn->prepare('SELECT l.id,l.user_id,l.status,p.id AS assignment_id FROM laporan_gangguan l JOIN penugasan p ON p.laporan_id=l.id WHERE l.id_laporan=? AND p.teknisi_id=? ORDER BY p.id DESC LIMIT 1');
    $s->bind_param('si',$ticket,$uid); $s->execute(); $lap=$s->get_result()->fetch_assoc();
    if (!$lap) out(['error'=>'Tiket tidak ditugaskan kepada akun teknisi ini'],403);
    $lid=(int)$lap['id']; $before=$lap['status'];
    $conn->begin_transaction();
    try {
        addFollowup($conn,$lid,$uid,$desc,$before,$status);
        $u=$conn->prepare('UPDATE laporan_gangguan SET status=?,tanggal_selesai=IF(?=\'Selesai\',NOW(),tanggal_selesai),updated_at=NOW() WHERE id=?');
        $u->bind_param('ssi',$status,$status,$lid); if(!$u->execute()) throw new RuntimeException($u->error);
        $assignmentStatus=$status==='Selesai'?'Selesai':'Dikerjakan';
        $a=$conn->prepare('UPDATE penugasan SET status=?,selesai_pada=IF(?=\'Selesai\',NOW(),NULL) WHERE id=?');
        $a->bind_param('ssi',$assignmentStatus,$status,$lap['assignment_id']); if(!$a->execute()) throw new RuntimeException($a->error);
        addHistory($conn,$lid,$uid,'Tindak lanjut teknisi',$desc.' | Status: '.$status);
        if (!empty($lap['user_id'])) notifyUser($conn,(int)$lap['user_id'],'Pembaruan laporan',$ticket.': '.$desc.' ('.$status.')',$lid);
        $noc=dbRows($conn,"SELECT id FROM users WHERE role='noc' AND aktif=1");
        foreach($noc as $n) notifyUser($conn,(int)$n['id'],'Tindak lanjut teknisi',$ticket.' diperbarui: '.$desc,$lid);
        $conn->commit();
    } catch(Throwable $e) { $conn->rollback(); out(['error'=>'Gagal menyimpan tindak lanjut: '.$e->getMessage()],500); }
    out(['message'=>'Tindak lanjut berhasil disimpan']);
}

if ($method==='POST' && $action==='read_notifications') {
    $s=$conn->prepare('UPDATE notifikasi SET dibaca=1,dibaca_pada=NOW() WHERE user_id=?');
    $s->bind_param('i',$uid); if(!$s->execute()) out(['error'=>$s->error],500);
    out(['message'=>'Notifikasi ditandai dibaca']);
}
out(['error'=>'Aksi tidak dikenali'],400);
} catch(Throwable $e) {
    out(['error'=>'Kesalahan server: '.$e->getMessage()],500);
}
