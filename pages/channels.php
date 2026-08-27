<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-broadcast-tower"></i> Channel</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="ch-create" onclick="switchTab(this,'ch-create')">Buat Channel</button>
        <button class="tab" data-tab="ch-info" onclick="switchTab(this,'ch-info')">Info</button>
    </div>
    <div id="tab-ch-create" class="tab-content active">
        <div class="form-group"><label>Judul Channel</label><input type="text" id="ch-title"></div>
        <div class="form-group"><label>Deskripsi</label><textarea id="ch-desc"></textarea></div>
        <button class="btn btn-success btn-sm" onclick="createChannel()"><i class="fas fa-plus"></i> Buat Channel</button>
    </div>
    <div id="tab-ch-info" class="tab-content">
        <div class="form-group"><label>Channel/Chat ID</label><input type="text" id="ch-info-id"></div>
        <button class="btn btn-primary btn-sm" onclick="getChannelInfo()"><i class="fas fa-search"></i> Cari Info</button>
        <div id="ch-info-result" style="margin-top:12px;"></div>
    </div>
</div>
<script>
async function createChannel(){const r=await apiCall('channels','create',{title:document.getElementById('ch-title').value,description:document.getElementById('ch-desc').value});r.ok?showToast('Channel dibuat!'):showToast(r.description||r.error||'Gagal','error');}
async function getChannelInfo(){const r=await apiCall('groups','get_chat',{chat_id:document.getElementById('ch-info-id').value});document.getElementById('ch-info-result').innerHTML=r.ok?'<pre class="json-view">'+JSON.stringify(r.result,null,2)+'</pre>':'<div class="alert alert-error">'+(r.description||r.error||'Tidak ditemukan')+'</div>';}
</script>
