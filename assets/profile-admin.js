(()=>{'use strict';
const $=id=>document.getElementById(id), modal=$('dashboard-profile-modal'), fields=$('profile-fields');
if(!modal||!fields)return;
let currentRole='';
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const field=(key,label,value='',type='text',hint='')=>`<label class="text-sm font-semibold">${label}<input data-profile-field="${key}" type="${type}" value="${esc(value)}" ${type==='number'?'min="0" step="0.01"':''} class="mt-1 w-full rounded-lg border p-2 font-normal" placeholder="${hint}"></label>`;
function draw(role,p){
 let html='';
 if(role==='pelanggan'){
  html=field('kode_pelanggan','Kode pelanggan',p.kode_pelanggan)+field('paket_internet','Paket internet',p.paket_internet)+field('bandwidth_mbps','Bandwidth (Mbps)',p.bandwidth_mbps||'','number')+field('tanggal_pasang','Tanggal pemasangan',p.tanggal_pasang||'','date')+field('alamat','Alamat layanan',p.alamat)+field('no_hp','Nomor kontak',p.no_hp)+field('email','Email',p.email,'email')+
  `<label class="text-sm font-semibold">Status layanan<select data-profile-field="status" class="mt-1 w-full rounded-lg border p-2 font-normal">${['Aktif','Isolir','Nonaktif'].map(x=>`<option ${p.status===x?'selected':''}>${x}</option>`).join('')}</select></label>`+field('catatan','Catatan layanan',p.catatan);
 }else if(role==='teknisi'){
  html=field('kontak','Nomor kontak',p.kontak)+field('email','Email',p.email,'email')+field('keahlian','Keahlian',p.keahlian)+field('wilayah_kerja','Wilayah kerja',p.wilayah_kerja)+field('status_petugas','Status petugas',p.status_petugas)+field('catatan_dashboard','Catatan dashboard',p.catatan_dashboard);
 }else{
  html=field('jabatan','Jabatan',p.jabatan)+field('kontak','Nomor kontak',p.kontak)+field('email','Email',p.email,'email')+field('lokasi_tugas','Lokasi/area kerja',p.lokasi_tugas)+field('catatan_dashboard','Catatan dashboard',p.catatan_dashboard);
 }
 fields.innerHTML=html;
}
async function openEditor(id){
 const res=await fetch('api/profile.php?action=get&id='+encodeURIComponent(id),{cache:'no-store'});const data=await res.json();if(!res.ok)throw Error(data.error||'Gagal memuat profil');
 currentRole=data.user.role;$('profile-user-id').value=id;$('profile-account-name').value=data.user.nama;$('profile-account-username').value=data.user.username;
 $('profile-modal-title').textContent='Edit Dashboard — '+data.user.nama;
 $('profile-modal-subtitle').textContent='Jenis akun: '+({noc:'NOC',teknisi:'Teknisi',pelanggan:'Pelanggan'}[currentRole]||currentRole);
 draw(currentRole,data.profile||{});modal.classList.remove('hidden');modal.classList.add('flex');
}
document.addEventListener('click',e=>{
 const b=e.target.closest('[data-user-edit]');if(b){e.preventDefault();e.stopImmediatePropagation();openEditor(b.dataset.userEdit).catch(err=>alert(err.message));}
});
function close(){modal.classList.add('hidden');modal.classList.remove('flex')}
$('profile-modal-close').addEventListener('click',close);$('profile-modal-cancel').addEventListener('click',close);
$('dashboard-profile-form').addEventListener('submit',async e=>{
 e.preventDefault();const profile={};fields.querySelectorAll('[data-profile-field]').forEach(el=>profile[el.dataset.profileField]=el.value);
 const payload={action:'save',id:Number($('profile-user-id').value),nama:$('profile-account-name').value,username:$('profile-account-username').value,profile};
 try{const r=await fetch('api/profile.php?action=save',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});const d=await r.json();if(!r.ok)throw Error(d.error||'Gagal menyimpan');alert(d.message);close();location.reload();}catch(err){alert(err.message);}
});
// tampilkan ringkasan profil pada dashboard NOC sendiri
fetch('api/profile.php?action=mine',{cache:'no-store'}).then(r=>r.json()).then(d=>{
 const main=document.querySelector('main');if(!main||!d.profile)return;
 const p=d.profile;const el=document.createElement('section');el.className='mx-4 mt-3 rounded-lg border bg-white p-3 text-sm text-slate-700';
 el.innerHTML='<b>Profil NOC</b><div class="mt-1">'+esc(p.jabatan||'Jabatan belum diatur')+' · '+esc(p.kontak||'Kontak belum diatur')+' · '+esc(p.lokasi_tugas||'Area kerja belum diatur')+'</div>';main.prepend(el);
 }).catch(()=>{});
})();