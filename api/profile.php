<?php
require_once __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');
function reply($d,$c=200){http_response_code($c);echo json_encode($d,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;}
if(empty($_SESSION['user'])) reply(['error'=>'Silakan login terlebih dahulu'],401);
$me=$_SESSION['user']; $isNoc=($me['role']??'')==='noc';
$input=json_decode(file_get_contents('php://input'),true)?:[];
$action=$_GET['action']??($input['action']??'mine');
$dir=dirname(__DIR__).'/storage/profiles';
if(!is_dir($dir) && !@mkdir($dir,0775,true)) reply(['error'=>'Folder penyimpanan profil tidak dapat dibuat'],500);
function readProfile($dir,$id){$f=$dir.'/'.$id.'.json';if(!is_file($f))return []; $v=json_decode(file_get_contents($f),true);return is_array($v)?$v:[];}
function clean($v,$max=255){return mb_substr(trim((string)$v),0,$max);}
function getCustomer($db,$id){
 $s=$db->prepare('SELECT kode_pelanggan,nama,no_hp,email,alamat,paket_internet,bandwidth_mbps,tanggal_pasang,status,catatan FROM pelanggan WHERE user_id=? LIMIT 1');
 if(!$s)return null; $s->bind_param('i',$id);if(!$s->execute())return null;return $s->get_result()->fetch_assoc()?:null;
}
if($action==='mine' && $_SERVER['REQUEST_METHOD']==='GET'){
 $id=(int)$me['id'];$role=$me['role'];
 $profile=$role==='pelanggan'?getCustomer($conn,$id):readProfile($dir,$id);
 reply(['user'=>['id'=>$id,'nama'=>$me['nama'],'username'=>$me['username'],'role'=>$role],'profile'=>$profile]);
}
if($action==='get' && $_SERVER['REQUEST_METHOD']==='GET'){
 if(!$isNoc)reply(['error'=>'Akses ditolak'],403);
 $id=(int)($_GET['id']??0);if(!$id)reply(['error'=>'ID akun tidak valid'],422);
 $s=$conn->prepare('SELECT id,nama,username,role FROM users WHERE id=? LIMIT 1');$s->bind_param('i',$id);$s->execute();$u=$s->get_result()->fetch_assoc();if(!$u)reply(['error'=>'Akun tidak ditemukan'],404);
 $profile=$u['role']==='pelanggan'?getCustomer($conn,$id):readProfile($dir,$id);
 reply(['user'=>$u,'profile'=>$profile]);
}
if($action==='save' && $_SERVER['REQUEST_METHOD']==='POST'){
 if(!$isNoc)reply(['error'=>'Hanya NOC yang dapat mengubah profil dashboard'],403);
 $id=(int)($input['id']??0);if(!$id)reply(['error'=>'ID akun tidak valid'],422);
 $s=$conn->prepare('SELECT id,nama,username,role FROM users WHERE id=? LIMIT 1');$s->bind_param('i',$id);$s->execute();$u=$s->get_result()->fetch_assoc();if(!$u)reply(['error'=>'Akun tidak ditemukan'],404);
 $nama=clean($input['nama']??$u['nama'],120);$username=clean($input['username']??$u['username'],60);
 if($nama===''||$username==='')reply(['error'=>'Nama dan username wajib diisi'],422);
 $up=$conn->prepare('UPDATE users SET nama=?,username=? WHERE id=?');$up->bind_param('ssi',$nama,$username,$id);if(!$up->execute())reply(['error'=>$up->errno===1062?'Username sudah digunakan':$up->error],409);
 $role=$u['role'];$v=$input['profile']??[];
 if($role==='pelanggan'){
  $kode=clean($v['kode_pelanggan']??'',40); if($kode==='')$kode='PLG-'.str_pad((string)$id,6,'0',STR_PAD_LEFT);$nohp=clean($v['no_hp']??'',30);$email=clean($v['email']??'',150);$alamat=clean($v['alamat']??'Belum diisi',255);
  $paket=clean($v['paket_internet']??'',100);$bw=($v['bandwidth_mbps']??'')===''?null:(float)$v['bandwidth_mbps'];
  $tgl=clean($v['tanggal_pasang']??'',10); if($tgl==='')$tgl=null;$status=clean($v['status']??'Aktif',20);$cat=clean($v['catatan']??'',2000);
  if(!in_array($status,['Aktif','Isolir','Nonaktif'],true))reply(['error'=>'Status layanan tidak valid'],422);
  $check=$conn->prepare('SELECT id FROM pelanggan WHERE user_id=? LIMIT 1');$check->bind_param('i',$id);$check->execute();$exists=$check->get_result()->fetch_assoc();
  if($exists){
   $q=$conn->prepare('UPDATE pelanggan SET kode_pelanggan=?,nama=?,no_hp=?,email=?,alamat=?,paket_internet=?,bandwidth_mbps=?,tanggal_pasang=?,status=?,catatan=? WHERE user_id=?');
   $q->bind_param('ssssssdsssi',$kode,$nama,$nohp,$email,$alamat,$paket,$bw,$tgl,$status,$cat,$id);
  }else{
   if($kode==='')$kode='PLG-'.str_pad((string)$id,6,'0',STR_PAD_LEFT);
   $q=$conn->prepare('INSERT INTO pelanggan(kode_pelanggan,nama,no_hp,email,alamat,paket_internet,bandwidth_mbps,tanggal_pasang,status,catatan,user_id) VALUES(?,?,?,?,?,?,?,?,?,?,?)');
   $q->bind_param('ssssssdsssi',$kode,$nama,$nohp,$email,$alamat,$paket,$bw,$tgl,$status,$cat,$id);
  }
  if(!$q->execute())reply(['error'=>'Gagal menyimpan profil pelanggan: '.$q->error],500);
 }else{
  $allowed=$role==='noc'?['jabatan','kontak','email','lokasi_tugas','catatan_dashboard']:['kontak','email','keahlian','wilayah_kerja','status_petugas','catatan_dashboard'];
  $profile=readProfile($dir,$id);
  foreach($allowed as $key){$profile[$key]=clean($v[$key]??'',1000);}
  $tmp=$dir.'/'.$id.'.json.tmp';$json=json_encode($profile,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
  if(file_put_contents($tmp,$json,LOCK_EX)===false||!@rename($tmp,$dir.'/'.$id.'.json'))reply(['error'=>'Gagal menyimpan profil. Periksa izin folder storage/profiles.'],500);
 }
 $_SESSION['user']['nama']=$nama;$_SESSION['user']['username']=$username;
 reply(['message'=>'Profil dashboard berhasil disimpan','user'=>['id'=>$id,'nama'=>$nama,'username'=>$username,'role'=>$role]]);
}
reply(['error'=>'Aksi tidak dikenal'],404);
