<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-users"></i> Grup</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="grp-info" onclick="switchTab(this,'grp-info')">Info</button>
        <button class="tab" data-tab="grp-set" onclick="switchTab(this,'grp-set')">Pengaturan</button>
        <button class="tab" data-tab="grp-create" onclick="switchTab(this,'grp-create')">Buat Grup</button>
    </div>
    <div id="tab-grp-info" class="tab-content active">
        <div class="form-group"><label>Chat ID</label><input type="text" id="grp-id"></div>
        <button class="btn btn-primary btn-sm" onclick="getChatInfo()"><i class="fas fa-search"></i> Cari Info</button>
        <button class="btn btn-ghost btn-sm" onclick="getAdmins()"><i class="fas fa-user-shield"></i> Admin</button>
        <button class="btn btn-ghost btn-sm" onclick="getMemberCount()"><i class="fas fa-users"></i> Jumlah Member</button>
        <div id="grp-result" style="margin-top:12px;"></div>
    </div>
    <div id="tab-grp-set" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="grp-set-id"></div>
        <div class="form-group"><label>Judul Baru</label><input type="text" id="grp-title" placeholder="Judul grup baru"></div>
        <button class="btn btn-primary btn-sm" onclick="setTitle()"><i class="fas fa-save"></i> Set Judul</button>
        <hr>
        <div class="form-group"><label>Deskripsi</label><textarea id="grp-desc" placeholder="Deskripsi baru"></textarea></div>
        <button class="btn btn-primary btn-sm" onclick="setGrpDesc()"><i class="fas fa-save"></i> Set Deskripsi</button>
        <hr>
        <button class="btn btn-danger btn-sm" onclick="leaveGroup()"><i class="fas fa-sign-out-alt"></i> Keluar Grup</button>
    </div>
    <div id="tab-grp-create" class="tab-content">
        <div class="form-group"><label>Judul Grup</label><input type="text" id="new-grp-title"></div>
        <div class="form-group"><label>User ID (koma)</label><input type="text" id="new-grp-users" placeholder="123456,789012"></div>
        <button class="btn btn-success btn-sm" onclick="createGroup()"><i class="fas fa-plus"></i> Buat Grup</button>
    </div>
</div>
<script>
async function getChatInfo(){const r=await apiCall('groups','get_chat',{chat_id:document.getElementById('grp-id').value});document.getElementById('grp-result').innerHTML=r.ok?'<pre class="json-view">'+JSON.stringify(r.result,null,2)+'</pre>':'<div class="alert alert-error">'+(r.description||r.error||'Tidak ditemukan')+'</div>';}
async function getAdmins(){const r=await apiCall('groups','get_admins',{chat_id:document.getElementById('grp-id').value});if(r.ok&&r.result){let h='<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:6px;">';r.result.forEach(m=>{h+='<div class="stat-card"><div class="stat-icon purple"><i class="fas fa-user-shield"></i></div><div class="stat-info"><h3 style="font-size:0.85rem;">'+(m.user.first_name||'')+'</h3><p>'+m.status+'</p></div></div>';});h+='</div>';document.getElementById('grp-result').innerHTML=h;}else{document.getElementById('grp-result').innerHTML='<div class="alert alert-error">'+(r.description||r.error||'Tidak ditemukan')+'</div>';}}
async function getMemberCount(){const r=await apiCall('groups','get_member_count',{chat_id:document.getElementById('grp-id').value});document.getElementById('grp-result').innerHTML=r.ok?'<div class="stat-card"><div class="stat-icon green"><i class="fas fa-users"></i></div><div class="stat-info"><h3>'+r.result+'</h3><p>Member</p></div></div>':'<div class="alert alert-error">'+(r.description||r.error||'Tidak ditemukan')+'</div>';}
async function setTitle(){const r=await apiCall('groups','set_title',{chat_id:document.getElementById('grp-set-id').value,title:document.getElementById('grp-title').value});r.ok?showToast('Judul diupdate!'):showToast(r.description||r.error||'Gagal','error');}
async function setGrpDesc(){const r=await apiCall('groups','set_description',{chat_id:document.getElementById('grp-set-id').value,description:document.getElementById('grp-desc').value});r.ok?showToast('Deskripsi diupdate!'):showToast(r.description||r.error||'Gagal','error');}
async function leaveGroup(){if(!confirm('Keluar dari grup ini?'))return;const r=await apiCall('groups','leave',{chat_id:document.getElementById('grp-set-id').value});r.ok?showToast('Keluar dari grup!'):showToast(r.description||r.error||'Gagal','error');}
async function createGroup(){const users=document.getElementById('new-grp-users').value.split(',').map(Number).filter(n=>n);if(users.length===0){showToast('Masukkan minimal 1 user ID','error');return;}const r=await apiCall('groups','create_group',{title:document.getElementById('new-grp-title').value,user_ids:users});r.ok?showToast('Grup dibuat!'):showToast(r.description||r.error||'Gagal','error');}
</script>
