<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-user-cog"></i> Member</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="mem-get" onclick="switchTab(this,'mem-get')">Cari</button>
        <button class="tab" data-tab="mem-ban" onclick="switchTab(this,'mem-ban')">Ban</button>
        <button class="tab" data-tab="mem-unban" onclick="switchTab(this,'mem-unban')">Unban</button>
        <button class="tab" data-tab="mem-restrict" onclick="switchTab(this,'mem-restrict')">Restrict</button>
        <button class="tab" data-tab="mem-promote" onclick="switchTab(this,'mem-promote')">Promote</button>
    </div>
    <div id="tab-mem-get" class="tab-content active">
        <div class="form-row">
            <div class="form-group"><label>Chat ID</label><input type="text" id="mem-get-chat"></div>
            <div class="form-group"><label>User ID</label><input type="number" id="mem-get-user"></div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="getMember()"><i class="fas fa-search"></i> Cari</button>
        <div id="mem-result" style="margin-top:12px;"></div>
    </div>
    <div id="tab-mem-ban" class="tab-content">
        <div class="form-row">
            <div class="form-group"><label>Chat ID</label><input type="text" id="ban-chat"></div>
            <div class="form-group"><label>User ID</label><input type="number" id="ban-user"></div>
        </div>
        <button class="btn btn-danger btn-sm" onclick="banMember()"><i class="fas fa-ban"></i> Ban</button>
    </div>
    <div id="tab-mem-unban" class="tab-content">
        <div class="form-row">
            <div class="form-group"><label>Chat ID</label><input type="text" id="unban-chat"></div>
            <div class="form-group"><label>User ID</label><input type="number" id="unban-user"></div>
        </div>
        <button class="btn btn-success btn-sm" onclick="unbanMember()"><i class="fas fa-check"></i> Unban</button>
    </div>
    <div id="tab-mem-restrict" class="tab-content">
        <div class="form-row">
            <div class="form-group"><label>Chat ID</label><input type="text" id="restrict-chat"></div>
            <div class="form-group"><label>User ID</label><input type="number" id="restrict-user"></div>
        </div>
        <button class="btn btn-warning btn-sm" onclick="restrictMember()"><i class="fas fa-lock"></i> Restrict</button>
    </div>
    <div id="tab-mem-promote" class="tab-content">
        <div class="form-row">
            <div class="form-group"><label>Chat ID</label><input type="text" id="promote-chat"></div>
            <div class="form-group"><label>User ID</label><input type="number" id="promote-user"></div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="promoteMember()"><i class="fas fa-arrow-up"></i> Promote</button>
    </div>
</div>
<script>
async function getMember(){const r=await apiCall('members','get_member',{chat_id:document.getElementById('mem-get-chat').value,user_id:parseInt(document.getElementById('mem-get-user').value)});document.getElementById('mem-result').innerHTML=r.ok?'<pre class="json-view">'+JSON.stringify(r.result,null,2)+'</pre>':'<div class="alert alert-error">'+(r.description||r.error||'Tidak ditemukan')+'</div>';}
async function banMember(){const r=await apiCall('members','ban',{chat_id:document.getElementById('ban-chat').value,user_id:parseInt(document.getElementById('ban-user').value)});r.ok?showToast('User dibanned!'):showToast(r.description||r.error||'Gagal','error');}
async function unbanMember(){const r=await apiCall('members','unban',{chat_id:document.getElementById('unban-chat').value,user_id:parseInt(document.getElementById('unban-user').value)});r.ok?showToast('User di-unban!'):showToast(r.description||r.error||'Gagal','error');}
async function restrictMember(){const r=await apiCall('members','restrict',{chat_id:document.getElementById('restrict-chat').value,user_id:parseInt(document.getElementById('restrict-user').value),permissions:{can_send_messages:false,can_send_media_messages:false,can_send_other_messages:false,can_add_web_page_previews:false}});r.ok?showToast('User direstrict!'):showToast(r.description||r.error||'Gagal','error');}
async function promoteMember(){const r=await apiCall('members','promote',{chat_id:document.getElementById('promote-chat').value,user_id:parseInt(document.getElementById('promote-user').value),rights:{}});r.ok?showToast('User dipromote!'):showToast(r.description||r.error||'Gagal','error');}
</script>
