<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-smile"></i> Reaksi Pesan</h3></div>
    <div class="form-group"><label>Chat ID</label><input type="text" id="react-chatid"></div>
    <div class="form-group"><label>Message ID</label><input type="number" id="react-msgid"></div>
    <div class="form-group"><label>Emoji Reaksi (koma, kosongkan untuk hapus)</label><input type="text" id="react-emoji" placeholder="👍,❤️"></div>
    <button class="btn btn-primary btn-sm" onclick="setReaction()"><i class="fas fa-smile"></i> Set Reaksi</button>
</div>
<script>
async function setReaction(){const emojis=document.getElementById('react-emoji').value.trim();let reaction=null;if(emojis){reaction=emojis.split(',').map(e=>({type:'emoji',emoji:e.trim()}));}const r=await apiCall('reactions','set',{chat_id:document.getElementById('react-chatid').value,message_id:parseInt(document.getElementById('react-msgid').value),reaction});r.ok?showToast('Reaksi di-set!'):showToast(r.description||r.error||'Gagal','error');}
</script>
