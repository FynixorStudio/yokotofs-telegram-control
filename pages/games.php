<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-gamepad"></i> Games</h3></div>
    <div class="form-group"><label>Chat ID</label><input type="text" id="game-chatid"></div>
    <div class="form-group"><label>Game Short Name</label><input type="text" id="game-name" placeholder="nama_game"></div>
    <button class="btn btn-primary btn-sm" onclick="sendGame()"><i class="fas fa-play"></i> Kirim Game</button>
    <hr>
    <h4 style="font-size:0.85rem;margin-bottom:8px;"><i class="fas fa-trophy" style="color:var(--accent);"></i> Set Skor</h4>
    <div class="form-row">
        <div class="form-group"><label>User ID</label><input type="number" id="score-user"></div>
        <div class="form-group"><label>Skor</label><input type="number" id="score-val"></div>
    </div>
    <button class="btn btn-success btn-sm" onclick="setScore()"><i class="fas fa-save"></i> Set Skor</button>
</div>
<script>
async function sendGame(){const r=await apiCall('games','send',{chat_id:document.getElementById('game-chatid').value,game_short_name:document.getElementById('game-name').value});r.ok?showToast('Game terkirim!'):showToast(r.description||r.error||'Gagal','error');}
async function setScore(){const r=await apiCall('games','set_score',{user_id:parseInt(document.getElementById('score-user').value),score:parseInt(document.getElementById('score-val').value)});r.ok?showToast('Skor di-set!'):showToast(r.description||r.error||'Gagal','error');}
</script>
