<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-stream"></i> Forum Topics</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="forum-create" onclick="switchTab(this,'forum-create')">Buat</button>
        <button class="tab" data-tab="forum-edit" onclick="switchTab(this,'forum-edit')">Edit</button>
        <button class="tab" data-tab="forum-close" onclick="switchTab(this,'forum-close')">Buka/Tutup</button>
        <button class="tab" data-tab="forum-del" onclick="switchTab(this,'forum-del')">Hapus</button>
    </div>
    <div id="tab-forum-create" class="tab-content active">
        <div class="form-group"><label>Chat ID</label><input type="text" id="forum-create-chat"></div>
        <div class="form-group"><label>Nama Topic</label><input type="text" id="forum-create-name"></div>
        <button class="btn btn-success btn-sm" onclick="createTopic()"><i class="fas fa-plus"></i> Buat Topic</button>
    </div>
    <div id="tab-forum-edit" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="forum-edit-chat"></div>
        <div class="form-group"><label>Thread ID</label><input type="number" id="forum-edit-thread"></div>
        <div class="form-group"><label>Nama Baru</label><input type="text" id="forum-edit-name"></div>
        <button class="btn btn-primary btn-sm" onclick="editTopic()"><i class="fas fa-save"></i> Edit</button>
    </div>
    <div id="tab-forum-close" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="forum-close-chat"></div>
        <div class="form-group"><label>Thread ID</label><input type="number" id="forum-close-thread"></div>
        <button class="btn btn-warning btn-sm" onclick="closeTopic()"><i class="fas fa-lock"></i> Tutup</button>
        <button class="btn btn-success btn-sm" onclick="reopenTopic()" style="margin-left:6px;"><i class="fas fa-unlock"></i> Buka</button>
        <hr>
        <button class="btn btn-warning btn-sm" onclick="closeAllTopics()"><i class="fas fa-lock"></i> Tutup Semua</button>
        <button class="btn btn-success btn-sm" onclick="reopenAllTopics()" style="margin-left:6px;"><i class="fas fa-unlock"></i> Buka Semua</button>
    </div>
    <div id="tab-forum-del" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="forum-del-chat"></div>
        <div class="form-group"><label>Thread ID</label><input type="number" id="forum-del-thread"></div>
        <button class="btn btn-danger btn-sm" onclick="deleteTopic()"><i class="fas fa-trash"></i> Hapus Topic</button>
    </div>
</div>
<script>
async function createTopic(){const r=await apiCall('forum','create',{chat_id:document.getElementById('forum-create-chat').value,name:document.getElementById('forum-create-name').value});r.ok?showToast('Topic dibuat!'):showToast(r.description||r.error||'Gagal','error');}
async function editTopic(){const r=await apiCall('forum','edit',{chat_id:document.getElementById('forum-edit-chat').value,thread_id:parseInt(document.getElementById('forum-edit-thread').value),name:document.getElementById('forum-edit-name').value});r.ok?showToast('Topic diedit!'):showToast(r.description||r.error||'Gagal','error');}
async function closeTopic(){const r=await apiCall('forum','close',{chat_id:document.getElementById('forum-close-chat').value,thread_id:parseInt(document.getElementById('forum-close-thread').value)});r.ok?showToast('Topic ditutup!'):showToast(r.description||r.error||'Gagal','error');}
async function reopenTopic(){const r=await apiCall('forum','reopen',{chat_id:document.getElementById('forum-close-chat').value,thread_id:parseInt(document.getElementById('forum-close-thread').value)});r.ok?showToast('Topic dibuka!'):showToast(r.description||r.error||'Gagal','error');}
async function closeAllTopics(){const r=await apiCall('forum','close_all',{chat_id:document.getElementById('forum-close-chat').value});r.ok?showToast('Semua topic ditutup!'):showToast(r.description||r.error||'Gagal','error');}
async function reopenAllTopics(){const r=await apiCall('forum','reopen_all',{chat_id:document.getElementById('forum-close-chat').value});r.ok?showToast('Semua topic dibuka!'):showToast(r.description||r.error||'Gagal','error');}
async function deleteTopic(){if(!confirm('Hapus topic?'))return;const r=await apiCall('forum','delete',{chat_id:document.getElementById('forum-del-chat').value,thread_id:parseInt(document.getElementById('forum-del-thread').value)});r.ok?showToast('Topic dihapus!'):showToast(r.description||r.error||'Gagal','error');}
</script>
