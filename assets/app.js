(()=>{'use strict';
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

// Audio global Permana Net: efek untuk klik, sukses, error, dan notifikasi.
const PermanaSound = (() => {
 let enabled = localStorage.getItem('permananet_sound') !== 'off';
 let ctx = null;
 function context() {
  const AC = window.AudioContext || window.webkitAudioContext;
  if (!AC) return null;
  if (!ctx) ctx = new AC();
  if (ctx.state === 'suspended') ctx.resume().catch(() => {});
  return ctx;
 }
 function tone(freq, start, duration, type='sine', volume=0.075, endFreq=null) {
  const c=context(); if (!enabled || !c) return;
  const osc=c.createOscillator(), gain=c.createGain();
  osc.type=type; osc.frequency.setValueAtTime(freq,start);
  if(endFreq) osc.frequency.exponentialRampToValueAtTime(endFreq,start+duration);
  gain.gain.setValueAtTime(0.001,start);
  gain.gain.linearRampToValueAtTime(volume,start+0.012);
  gain.gain.exponentialRampToValueAtTime(0.001,start+duration);
  osc.connect(gain); gain.connect(c.destination);
  osc.start(start); osc.stop(start+duration+0.015);
 }
 function play(kind='click') {
  if (!enabled) return;
  const c=context(); if(!c) return;
  const now=c.currentTime;
  if(kind==='success') [523.25,659.25,783.99].forEach((f,i)=>tone(f,now+i*.075,.22,'triangle',.10));
  else if(kind==='error') { tone(220,now,.18,'sawtooth',.07,150); tone(165,now+.16,.22,'sawtooth',.065,110); }
  else if(kind==='notification') { tone(880,now,.13,'sine',.075); tone(1174.66,now+.15,.22,'sine',.085); }
  else tone(420,now,.045,'sine',.045,260);
 }
 function setEnabled(value) {
  enabled=!!value;
  try { localStorage.setItem('permananet_sound',enabled?'on':'off'); } catch(e) {}
  if(enabled) play('success');
 }
 return {play,setEnabled,isEnabled:()=>enabled};
})();
window.PermanaSound = PermanaSound;

const soundToggle=$('sound-toggle-btn');
if(soundToggle){
 const on=PermanaSound.isEnabled();
 soundToggle.setAttribute('aria-pressed',String(on));
 const icon=$('sound-toggle-icon'),label=$('sound-toggle-label');
 if(icon)icon.textContent=on?'volume_up':'volume_off';
 if(label)label.textContent=on?'Suara Aktif':'Suara Nonaktif';
}


const api=async(action,data={},method='POST')=>{
 const r=await fetch('api/workflow.php?action='+encodeURIComponent(action),{method,headers:{'Content-Type':'application/json'},body:method==='GET'?undefined:JSON.stringify(data),cache:'no-store'});
 let j={};try{j=await r.json()}catch{}
 if(!r.ok)throw Error(j.error||'Permintaan gagal');return j;
};
let state={},firstLoad=true,lastNotifId=0,activeFilter='Semua',searchQuery='';
window.PermanaLiveData=true;
const role=location.pathname.endsWith('noc.php')?'noc':location.pathname.endsWith('teknisi.php')?'teknisi':'pelanggan';
const toast=m=>{const t=$('success-toast'),x=$('toast-message');if(t&&x){x.textContent=m;t.hidden=false;clearTimeout(toast.timer);toast.timer=setTimeout(()=>t.hidden=true,3500)}else console.log(m)};
const badge=s=>`<span class="rounded-full px-2 py-1 text-xs ${s==='Selesai'?'bg-emerald-100 text-emerald-800':s==='Diproses'?'bg-amber-100 text-amber-800':'bg-red-100 text-red-800'}">${esc(s||'Terbuka')}</span>`;
const fmt=x=>x?esc(x):'-';
function render(){
 const reports=state.reports||[],notifs=state.notifications||[];
 // Badge menu menampilkan jumlah seluruh laporan/tugas yang dapat diakses role ini, termasuk yang sudah selesai.
 const menuCount=role==='noc'?'nav-open-count':role==='teknisi'?'nav-task-count':null;
 const menuBadge=menuCount?$(menuCount):null;
 if(menuBadge){menuBadge.textContent=String(reports.length);menuBadge.hidden=reports.length===0;}
 // Pertahankan pilihan form penugasan saat dashboard melakukan refresh otomatis.
 const previousAssignReport=$('assign-report-id')?.value||'';
 const previousAssignTech=$('assign-tech-id')?.value||'';
 const body=role==='noc'?'laporan-tbody':role==='teknisi'?'teknisi-tbody':'cust-tbody';
 const wanted=String(activeFilter||'Semua').trim().toLocaleLowerCase('id');
 const query=String(searchQuery||'').trim().toLocaleLowerCase('id');
 const visibleReports=reports.filter(r=>{
  const status=String(r.status||'').trim().toLocaleLowerCase('id');
  const statusMatch=wanted==='semua'||status===wanted;
  const haystack=[r.id_laporan,r.judul,r.deskripsi,r.lokasi,r.pelapor,r.teknisi].map(x=>String(x??'')).join(' ').toLocaleLowerCase('id');
  const searchMatch=!query||haystack.includes(query);
  return statusMatch&&searchMatch;
 });
 if($(body))$(body).innerHTML=visibleReports.map(r=>{
  let action='';
  if(role==='noc'){
   action=`<td class="p-3"><span class="inline-flex rounded-full px-2 py-1 text-xs ${r.teknisi?'bg-emerald-100 text-emerald-800':'bg-amber-100 text-amber-800'}">${esc(r.teknisi||'Belum ditugaskan')}</span></td>`;
  }else if(role==='teknisi'){
   action=`<td class="p-3">${esc(r.tindakan_terakhir||'Belum ada tindakan')}</td><td class="p-3">${r.status_tindakan?badge(r.status_tindakan):badge(r.status)}</td>`;
  }else{
   action=`<td class="p-3">${esc(r.tindakan_terakhir||'Menunggu penugasan teknisi')}</td>`;
  }
  const detail=`<div class="text-xs text-slate-500 mt-1">${esc(r.deskripsi)}</div>`;
  if(role==='teknisi')return `<tr class="border-b"><td class="p-3 font-mono">${esc(r.id_laporan)}</td><td class="p-3"><b>${esc(r.judul)}</b>${detail}<div class="text-xs text-slate-500">${esc(r.lokasi)}</div><div class="text-xs text-slate-500">Pelapor: ${esc(r.pelapor)}</div></td>${action}<td class="p-3"><button type="button" class="rounded bg-sky-700 text-white px-2 py-1 text-xs" data-fill-task="${esc(r.id_laporan)}">Tindak lanjut</button></td></tr>`;
  if(role==='pelanggan')return `<tr class="border-b"><td class="p-3 font-mono">${esc(r.id_laporan)}</td><td class="p-3"><b>${esc(r.judul)}</b>${detail}<div class="text-xs text-slate-500">Lokasi: ${esc(r.lokasi)}</div></td>${action}<td class="p-3">${badge(r.status)}</td><td class="p-3">${esc(r.tanggal_lapor)}</td></tr>`;
  return `<tr class="border-b"><td class="p-3 font-mono">${esc(r.id_laporan)}</td><td class="p-3"><b>${esc(r.judul)}</b>${detail}</td><td class="p-3">${esc(r.lokasi)}</td><td class="p-3">${esc(r.pelapor)}</td><td class="p-3">${badge(r.status)}</td><td class="p-3">${esc(r.tanggal_lapor)}</td>${action}</tr>`;
 }).join('')||`<tr><td class="p-5 text-center text-slate-500" colspan="${role==='noc'?7:role==='teknisi'?4:5}">${reports.length?'Tidak ada laporan yang cocok dengan filter.':'Belum ada laporan gangguan.'}</td></tr>`;
 if(role==='noc'){
  const reportSelect=$('assign-report-id');
  if(reportSelect && document.activeElement!==reportSelect){
   reportSelect.innerHTML='<option value="">Pilih laporan</option>'+reports.filter(r=>r.status!=='Selesai').map(r=>`<option value="${esc(r.id_laporan)}">${esc(r.id_laporan)} — ${esc(r.judul)} (${esc(r.status)})</option>`).join('');
   if(previousAssignReport && reports.some(r=>String(r.id_laporan)===String(previousAssignReport))) reportSelect.value=previousAssignReport;
  }
  const techSelect=$('assign-tech-id');
  if(techSelect && document.activeElement!==techSelect){
   techSelect.innerHTML='<option value="">Pilih teknisi</option>'+(state.technicians||[]).map(t=>`<option value="${esc(t.id)}" ${Number(t.aktif)===1?'':'disabled'}>${esc(t.nama)}${Number(t.aktif)===1?'':' (Nonaktif)'}</option>`).join('');
   if(!(state.technicians||[]).length) techSelect.innerHTML='<option value="">Belum ada akun teknisi</option>';
   if(previousAssignTech && (state.technicians||[]).some(t=>String(t.id)===String(previousAssignTech))) techSelect.value=previousAssignTech;
  }
 }
 if(role==='noc'||role==='teknisi'){
  $('kpi-total')&&($('kpi-total').textContent=reports.length);
  $('kpi-terbuka')&&($('kpi-terbuka').textContent=reports.filter(x=>x.status==='Terbuka').length);
  $('kpi-diproses')&&($('kpi-diproses').textContent=reports.filter(x=>x.status==='Diproses').length);
  $('kpi-selesai')&&($('kpi-selesai').textContent=reports.filter(x=>x.status==='Selesai').length);
 }
 if(role==='pelanggan'){
  $('kpi-aktif')&&($('kpi-aktif').textContent=reports.filter(x=>x.status==='Terbuka').length);
  $('kpi-diproses')&&($('kpi-diproses').textContent=reports.filter(x=>x.status==='Diproses').length);
  $('kpi-selesai')&&($('kpi-selesai').textContent=reports.filter(x=>x.status==='Selesai').length);
 }
 if(role==='noc'){
  $('kpi-total')&&($('kpi-total').textContent=reports.length);
  $('kpi-terbuka')&&($('kpi-terbuka').textContent=reports.filter(x=>x.status==='Terbuka').length);
  $('kpi-diproses')&&($('kpi-diproses').textContent=reports.filter(x=>x.status==='Diproses').length);
  $('kpi-selesai')&&($('kpi-selesai').textContent=reports.filter(x=>x.status==='Selesai').length);
  const users=$('users-tbody');
  if(users){
   const q=String($('user-search')?.value||'').trim().toLocaleLowerCase('id');
   const roleName={noc:'Leader',teknisi:'Teknisi',pelanggan:'Customer'};
   const rows=(state.users||[]).filter(u=>[u.id,u.nama,u.username,roleName[u.role]||u.role].join(' ').toLocaleLowerCase('id').includes(q));
   users.innerHTML=rows.map(u=>`<tr class="border-b border-light-outline-variant hover:bg-light-surface-container-low">
    <td class="px-gutter-md py-gutter-sm font-mono text-body-sm text-light-on-surface">USR-${String(u.id).padStart(3,'0')}</td>
    <td class="px-gutter-md py-gutter-sm font-semibold text-light-on-surface">${esc(u.nama)}</td>
    <td class="px-gutter-md py-gutter-sm font-mono text-body-sm text-light-on-surface-variant">@${esc(u.username)}</td>
    <td class="px-gutter-md py-gutter-sm"><span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold bg-cyan-100 text-cyan-900">${esc(roleName[u.role]||u.role)}</span></td>
    <td class="px-gutter-md py-gutter-sm text-right whitespace-nowrap"><button type="button" class="rounded-full border border-light-outline-variant px-3 py-1 text-sm font-semibold hover:bg-light-surface-container" data-user-edit="${u.id}">✎ Edit</button> <button type="button" class="rounded-full bg-sky-100 text-sky-900 px-3 py-1 text-sm font-semibold hover:bg-sky-200" data-user-password="${u.id}">◉ Ganti Sandi</button></td>
   </tr>`).join('')||'<tr><td colspan="5" class="p-4 text-center text-light-on-surface-variant">Tidak ada akun yang cocok.</td></tr>';
  }
  const userSearch=$('user-search');
  if(userSearch&&!userSearch.dataset.bound){userSearch.dataset.bound='1';userSearch.addEventListener('input',()=>{const ev=new Event('input'); /* filtering is applied on next data refresh */ const q=userSearch.value.toLocaleLowerCase('id');document.querySelectorAll('#users-tbody tr').forEach(tr=>tr.hidden=!tr.textContent.toLocaleLowerCase('id').includes(q));});}
  
  const sel=$('noc-tl-id');if(sel&&document.activeElement!==sel){
   const previous=sel.value;
   sel.innerHTML='<option value="">Pilih laporan</option>'+reports.map(r=>`<option value="${esc(r.id_laporan)}">${esc(r.id_laporan)}</option>`).join('');
   if(previous&&reports.some(r=>String(r.id_laporan)===String(previous)))sel.value=previous;
  }
  const tl=$('tl-tbody');if(tl)tl.innerHTML=(state.followups||[]).map(t=>`<tr><td class="p-3">${t.id}</td><td class="p-3">${esc(t.id_laporan)}</td><td class="p-3">${esc(t.deskripsi)}</td><td class="p-3">${esc(t.petugas)}</td><td class="p-3">${esc(t.created_at)}</td></tr>`).join('');
  const hist=$('riwayat-tbody');if(hist)hist.innerHTML=(state.history||[]).map(h=>`<tr><td class="p-3">${esc(h.id_laporan)}</td><td class="p-3">${esc(h.aktivitas)}</td><td class="p-3">${esc(h.catatan)}</td><td class="p-3">${esc(h.created_at)}</td></tr>`).join('');
 }
 if(role==='teknisi'){
  const tlBody=$('teknisi-tl-tbody');if(tlBody)tlBody.innerHTML=(state.followups||[]).map(t=>`<tr><td class="p-3">${t.id}</td><td class="p-3">${esc(t.id_laporan)}</td><td class="p-3">${esc(t.deskripsi)}</td><td class="p-3">${esc(t.created_at)}</td></tr>`).join('');
  const histBody=$('teknisi-riwayat-tbody');if(histBody)histBody.innerHTML=(state.history||[]).map(h=>`<tr><td class="p-3">${h.id}</td><td class="p-3">${esc(h.id_laporan)}</td><td class="p-3">${esc(h.aktivitas+' — '+(h.catatan||''))}</td><td class="p-3">${esc(h.created_at)}</td></tr>`).join('');
  ['quick-tl-id','full-tl-id'].forEach(id=>{
   const sel=$(id); if(!sel)return;
   const previous=sel.value;
   sel.innerHTML='<option value="">Pilih laporan</option>'+reports.map(r=>`<option value="${esc(r.id_laporan)}">${esc(r.id_laporan)} — ${esc(r.judul)}</option>`).join('');
   if(previous && reports.some(r=>String(r.id_laporan)===String(previous))) sel.value=previous;
   else if(reports.length===1) sel.value=reports[0].id_laporan;
  });
 }
 if(role==='pelanggan'){
  const h=$('cust-riwayat-tbody');if(h)h.innerHTML=reports.map(r=>`<tr><td class="p-3">${esc(r.id_laporan)}</td><td class="p-3">${esc(r.judul)}</td><td class="p-3">${esc(r.deskripsi)}</td><td class="p-3">${esc(r.status)}</td></tr>`).join('');
  const sp=state.service_profile;
  const put=(id,value)=>{const el=$(id);if(el)el.textContent=value??'-'};
  if(sp){
   put('service-code',sp.kode_pelanggan);put('service-name',sp.nama);
   put('service-package',sp.paket_internet||'Belum diatur');
   put('service-bandwidth',sp.bandwidth_mbps?sp.bandwidth_mbps+' Mbps':'-');
   put('service-installed',sp.tanggal_pasang||'-');put('service-address',sp.alamat||'-');
   put('service-contact',[sp.no_hp,sp.email].filter(Boolean).join(' • ')||'-');
   put('service-notes',sp.catatan||'-');
   const badgeEl=$('service-status-badge');
   if(badgeEl){badgeEl.textContent=sp.status||'Tidak diketahui';badgeEl.className='rounded-full px-3 py-1 text-xs '+(sp.status==='Aktif'?'bg-emerald-100 text-emerald-800':sp.status==='Isolir'?'bg-amber-100 text-amber-800':'bg-red-100 text-red-800');}
   if($('service-empty'))$('service-empty').hidden=true;
  }else{
   put('service-code','-');put('service-name','-');put('service-package','Belum diatur');put('service-bandwidth','-');put('service-installed','-');put('service-address','-');put('service-contact','-');put('service-notes','-');
   if($('service-status-badge'))$('service-status-badge').textContent='Profil belum tersedia';
   if($('service-empty'))$('service-empty').hidden=false;
  }
 }
 const list=role==='noc'?'notif-full-list':role==='teknisi'?'teknisi-notif-list':'cust-notif-list';
 if($(list))$(list).innerHTML=notifs.map(n=>`<li class="p-3 border-b ${Number(n.dibaca)?'':'bg-sky-50'}"><b>${esc(n.judul)}</b><p>${esc(n.pesan)}</p><small>${esc(n.created_at)}</small></li>`).join('')||'<li class="p-4 text-slate-500">Belum ada notifikasi.</li>';
 const unread=notifs.filter(n=>!Number(n.dibaca)).length,count=$('nav-notif-count');
 if(count){const sp=count.querySelector('span');if(sp)sp.textContent=unread;count.hidden=!unread}
}
async function refresh(){
 try{
  const next=await api('dashboard',{},'GET');
  const incoming=next.notifications||[];
  if(!firstLoad&&incoming.length){
   const newest=Math.max(...incoming.map(n=>Number(n.id)||0));
   if(newest>lastNotifId){const fresh=incoming.filter(n=>Number(n.id)>lastNotifId);if(fresh.length){toast(fresh[0].judul+': '+fresh[0].pesan);PermanaSound.play('notification');}}
  }
  if(incoming.length)lastNotifId=Math.max(lastNotifId,...incoming.map(n=>Number(n.id)||0));
  state=next;render();firstLoad=false;
 }catch(e){console.error(e)}
}

document.addEventListener('click',async e=>{
 const pass=e.target.closest('[data-user-password]');
 if(pass){const id=pass.dataset.userPassword;const u=(state.users||[]).find(x=>String(x.id)===String(id));if(!u)return;const pw=prompt('Masukkan kata sandi baru (minimal 8 karakter) untuk '+u.nama+':');if(pw===null)return;if(pw.length<8){alert('Kata sandi minimal 8 karakter.');return;}try{const r=await api('user_password',{id:Number(id),password:pw});toast(r.message);}catch(err){toast(err.message);}}
});
document.addEventListener('submit',async e=>{
 const f=e.target,id=f.id;
 if(!['customer-report-form','full-lapor-form','quick-input-form','noc-user-form','noc-tl-form','quick-tl-form','full-tl-form','noc-assign-form'].includes(id))return;
 e.preventDefault();e.stopImmediatePropagation();
 try{
  if(id==='noc-assign-form') {
   const id_laporan=$('assign-report-id').value;
   const teknisi_id=$('assign-tech-id').value;
   if(!id_laporan)throw Error('Pilih laporan yang akan ditugaskan.');
   if(!teknisi_id)throw Error('Pilih teknisi terlebih dahulu.');
   const r=await api('assign',{id_laporan,teknisi_id:Number(teknisi_id)});
   f.reset();PermanaSound.play('success');toast(r.message||'Teknisi berhasil ditugaskan.');
  }else if(id==='customer-report-form'||id==='full-lapor-form'||id==='quick-input-form'){
   const d=id==='customer-report-form'?{judul:$('cust-judul').value,lokasi:$('cust-lokasi').value,deskripsi:$('cust-deskripsi').value}:id==='full-lapor-form'?{judul:$('full-cust-judul').value,lokasi:$('full-cust-lokasi').value,deskripsi:$('full-cust-desc').value}:{judul:$('quick-judul').value,lokasi:$('quick-lokasi').value,deskripsi:$('quick-deskripsi').value};
   const r=await api('report_create',d);f.reset();PermanaSound.play('success');toast('Laporan '+r.id_laporan+' berhasil dikirim ke NOC');
  }else if(id==='noc-tl-form'){
   const r=await api('noc_followup',{id_laporan:$('noc-tl-id').value,deskripsi:$('noc-tl-desc').value});
   f.reset();PermanaSound.play('success');toast(r.message);
  }else if(id==='noc-user-form'){
   const r=await api('user_create',{nama:$('user-nama').value,username:$('user-username').value,password:$('user-password').value,role:$('user-role').value});
   f.reset();PermanaSound.play('success');toast(r.message);
  }else{
   const quick=id==='quick-tl-form';
   const ticket=$(quick?'quick-tl-id':'full-tl-id').value;
   const description=$(quick?'quick-tl-desc':'full-tl-desc').value.trim();
   if(!ticket)throw Error('Pilih ID laporan terlebih dahulu. Jika hanya ada satu tugas, ID akan dipilih otomatis setelah halaman dimuat ulang.');
   if(!description)throw Error('Isi deskripsi tindakan terlebih dahulu.');
   const r=await api('followup',{id_laporan:ticket,deskripsi:description,status:$(quick?'quick-tl-status':'full-tl-status').value});
   f.reset();PermanaSound.play('success');toast(r.message);
  }
  await refresh();
 }catch(err){PermanaSound.play('error');toast(err.message)}
},true);
document.addEventListener('click',async e=>{
 const interactive=e.target.closest('button,a,[role="button"],.glossy-nav-pill');
 if(interactive && !interactive.closest('#sound-toggle-btn')) PermanaSound.play('click');
 const fill=e.target.closest('[data-fill-task]');if(fill){
  const id=fill.dataset.fillTask;
  ['quick-tl-id','full-tl-id'].forEach(k=>{if($(k)){if(![...$(k).options].some(o=>o.value===id))$(k).innerHTML+='<option value="'+esc(id)+'">'+esc(id)+'</option>';$(k).value=id;}});
  $('quick-tl-desc')?.focus();
  return;
 }
});
['mark-all-notif-btn','teknisi-mark-all-notif-btn','cust-mark-all-notif-btn'].forEach(id=>$(id)?.addEventListener('click',async()=>{try{await api('read_notifications');await refresh()}catch(e){toast(e.message)}}));

// Ambil alih filter sebelum listener simulasi lama di halaman berjalan.
const filterSelector=role==='pelanggan'?'.cust-filter-chip':'.filter-chip';
const activeChipClass=role==='teknisi'?'glossy-btn-teal':'glossy-btn-primary';
const activeTextClass=role==='teknisi'?'text-light-on-secondary':'text-light-on-primary';
const inactiveChipClass=role==='teknisi'
 ? 'filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback active:scale-[0.95] cursor-pointer'
 : (role==='pelanggan'
 ? 'cust-filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback active:scale-[0.95] cursor-pointer'
 : 'filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback active:scale-[0.95] cursor-pointer');
function applyFilter(value){
 activeFilter=value||'Semua';
 document.querySelectorAll(filterSelector).forEach(chip=>{
  const selected=chip.getAttribute('data-status-filter')===activeFilter;
  chip.className=selected
   ? `${role==='pelanggan'?'cust-filter-chip':'filter-chip'} ${activeChipClass} px-gutter-md py-gutter-xs rounded-full ${activeTextClass} cursor-pointer`
   : inactiveChipClass;
 });
 render();
}
document.addEventListener('click',e=>{
 const chip=e.target.closest(filterSelector);
 const card=role!=='pelanggan'?e.target.closest('[data-filter-kpi]'):null;
 if(chip){e.preventDefault();e.stopImmediatePropagation();PermanaSound.play('click');applyFilter(chip.getAttribute('data-status-filter'));return;}
 if(card){e.preventDefault();e.stopImmediatePropagation();PermanaSound.play('click');applyFilter(card.getAttribute('data-filter-kpi'));}
},true);
if(role==='noc'){
 const search=$('table-search');
 if(search)search.addEventListener('input',e=>{e.stopImmediatePropagation();searchQuery=search.value||'';render();},true);
}
refresh();setInterval(refresh,3000);
})();