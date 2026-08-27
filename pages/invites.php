<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-link"></i> Invite Links</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="inv-export" onclick="switchTab(this,'inv-export')">Export</button>
        <button class="tab" data-tab="inv-create" onclick="switchTab(this,'inv-create')">Buat Link</button>
        <button class="tab" data-tab="inv-revoke" onclick="switchTab(this,'inv-revoke')">Revoke</button>
    </div>
    <div id="tab-inv-export" class="tab-content active">
        <div class="form-group"><label>Chat ID</label><input type="text" id="inv-export-id"></div>
        <button class="btn btn-primary btn-sm" onclick="exportLink()"><i class="fas fa-export"></i> Export</button>
        <div id="inv-export-result" style="margin-top:10px;"></div>
    </div>
    <div id="tab-inv-create" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="inv-create-id"></div>
        <div class="form-group"><label>Nama (opsional)</label><input type="text" id="inv-create-name"></div>
        <div class="form-group"><label>Expire (timestamp, opsional)</label><input type="number" id="inv-create-expire"></div>
        <div class="form-group"><label>Batas Member (opsional)</label><input type="number" id="inv-create-limit"></div>
        <button class="btn btn-success btn-sm" onclick="createLink()"><i class="fas fa-plus"></i> Buat Link</button>
        <div id="inv-create-result" style="margin-top:10px;"></div>
    </div>
    <div id="tab-inv-revoke" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="inv-revoke-id"></div>
        <div class="form-group"><label>Invite Link</label><input type="text" id="inv-revoke-link"></div>
        <button class="btn btn-danger btn-sm" onclick="revokeLink()"><i class="fas fa-ban"></i> Revoke</button>
        <div id="inv-revoke-result" style="margin-top:10px;"></div>
    </div>
</div>
<script>
function showInvResult(el,r){document.getElementById(el).innerHTML=r.ok?'<div class="alert alert-success"><i class="fas fa-check"></i> '+JSON.stringify(r.result)+'</div>':'<div class="alert alert-error">'+(r.description||r.error||'Gagal')+'</div>';}
async function exportLink(){showInvResult('inv-export-result',await apiCall('invites','export',{chat_id:document.getElementById('inv-export-id').value}));}
async function createLink(){showInvResult('inv-create-result',await apiCall('invites','create',{chat_id:document.getElementById('inv-create-id').value,name:document.getElementById('inv-create-name').value,expire_date:document.getElementById('inv-create-expire').value||null,member_limit:document.getElementById('inv-create-limit').value||null}));}
async function revokeLink(){showInvResult('inv-revoke-result',await apiCall('invites','revoke',{chat_id:document.getElementById('inv-revoke-id').value,invite_link:document.getElementById('inv-revoke-link').value}));}
</script>
