<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-user"></i> User Lookup</h3></div>
    <div class="form-group"><label>User ID</label><input type="number" id="lookup-userid" placeholder="Masukkan user ID"></div>
    <button class="btn btn-primary btn-sm" onclick="lookupUser()"><i class="fas fa-search"></i> Cari Foto Profil</button>
    <div id="lookup-result" style="margin-top:12px;"></div>
</div>
<script>
async function lookupUser(){const uid=document.getElementById('lookup-userid').value;if(!uid){showToast('Masukkan user ID','error');return;}const r=await apiCall('user-info','profile_photos',{user_id:parseInt(uid)});const el=document.getElementById('lookup-result');if(r.ok&&r.result&&r.result.photos&&r.result.photos.length>0){let html='<p style="font-size:0.8rem;color:var(--text-secondary);margin-bottom:8px;">Total foto: '+r.result.total_count+'</p><div style="display:flex;gap:8px;flex-wrap:wrap;">';r.result.photos.forEach(sizes=>{const fileId=sizes[sizes.length-1].file_id;html+='<div style="width:80px;height:80px;border-radius:50%;background:var(--accent-bg);display:flex;align-items:center;justify-content:center;"><i class="fas fa-user" style="color:var(--accent);font-size:1.5rem;"></i></div>';});html+='</div>';el.innerHTML=html;}else{el.innerHTML='<div class="empty-state"><i class="fas fa-user"></i><p>Tidak ada foto profil ditemukan</p></div>';}
</script>
