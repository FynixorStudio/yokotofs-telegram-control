<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-poll"></i> Kirim Poll</h3></div>
    <div class="form-group"><label>Chat ID</label><input type="text" id="poll-chatid"></div>
    <div class="form-group"><label>Pertanyaan</label><input type="text" id="poll-question" placeholder="Apa warna favoritmu?"></div>
    <div class="form-group"><label>Opsi (satu per baris)</label><textarea id="poll-options" placeholder="Merah&#10;Biru&#10;Hijau"></textarea></div>
    <div class="form-group"><label><input type="checkbox" id="poll-anon" checked> Anonim</label></div>
    <button class="btn btn-primary btn-sm" onclick="sendPoll()"><i class="fas fa-poll"></i> Kirim Poll</button>
</div>
<script>
async function sendPoll(){const options=document.getElementById('poll-options').value.split('\n').filter(o=>o.trim());if(options.length<2){showToast('Minimal 2 opsi','error');return;}const r=await apiCall('polls','send_poll',{chat_id:document.getElementById('poll-chatid').value,question:document.getElementById('poll-question').value,options,anonymous:document.getElementById('poll-anon').checked});r.ok?showToast('Poll terkirim!'):showToast(r.description||r.error||'Gagal','error');}
</script>
