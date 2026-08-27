<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-paper-plane"></i> Kirim Pesan</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="text-msg" onclick="switchTab(this,'text-msg')">Teks</button>
        <button class="tab" data-tab="edit-msg" onclick="switchTab(this,'edit-msg')">Edit</button>
        <button class="tab" data-tab="delete-msg" onclick="switchTab(this,'delete-msg')">Hapus</button>
        <button class="tab" data-tab="pin-msg" onclick="switchTab(this,'pin-msg')">Pin</button>
        <button class="tab" data-tab="forward-msg" onclick="switchTab(this,'forward-msg')">Forward/Copy</button>
        <button class="tab" data-tab="misc-msg" onclick="switchTab(this,'misc-msg')">Lainnya</button>
    </div>
    <div id="tab-text-msg" class="tab-content active">
        <div class="form-group"><label>Chat ID</label><input type="text" id="send-chatid" placeholder="-1001234567890 atau user_id"></div>
        <div class="form-group"><label>Teks Pesan</label><textarea id="send-text" placeholder="Halo Dunia!" style="min-height:70px;"></textarea></div>
        <div class="form-row">
            <div class="form-group"><label>Parse Mode</label><select id="send-parse"><option value="">Tidak ada</option><option>HTML</option><option>MarkdownV2</option></select></div>
            <div class="form-group"><label>Reply Ke (opsional)</label><input type="number" id="send-replyto" placeholder="Message ID"></div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="sendMessage()"><i class="fas fa-paper-plane"></i> Kirim</button>
    </div>
    <div id="tab-edit-msg" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="edit-chatid"></div>
        <div class="form-group"><label>Message ID</label><input type="number" id="edit-msgid"></div>
        <div class="form-group"><label>Teks Baru</label><textarea id="edit-text" style="min-height:70px;"></textarea></div>
        <div class="form-group"><label>Parse Mode</label><select id="edit-parse"><option value="">Tidak ada</option><option>HTML</option><option>MarkdownV2</option></select></div>
        <button class="btn btn-primary btn-sm" onclick="editMessage()"><i class="fas fa-edit"></i> Edit</button>
    </div>
    <div id="tab-delete-msg" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="del-chatid"></div>
        <div class="form-group"><label>Message ID</label><input type="number" id="del-msgid"></div>
        <button class="btn btn-danger btn-sm" onclick="deleteMessage()"><i class="fas fa-trash"></i> Hapus Pesan</button>
    </div>
    <div id="tab-pin-msg" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="pin-chatid"></div>
        <div class="form-group"><label>Message ID</label><input type="number" id="pin-msgid"></div>
        <div class="form-group"><label><input type="checkbox" id="pin-silent"> Notifikasi Diam</label></div>
        <button class="btn btn-primary btn-sm" onclick="pinMessage()"><i class="fas fa-thumbtack"></i> Pin</button>
        <button class="btn btn-warning btn-sm" onclick="unpinMessage()" style="margin-left:6px;"><i class="fas fa-times"></i> Unpin</button>
        <button class="btn btn-danger btn-sm" onclick="unpinAll()" style="margin-left:6px;"><i class="fas fa-trash"></i> Unpin Semua</button>
    </div>
    <div id="tab-forward-msg" class="tab-content">
        <div class="form-group"><label>Ke Chat ID</label><input type="text" id="fwd-to"></div>
        <div class="form-group"><label>Dari Chat ID</label><input type="text" id="fwd-from"></div>
        <div class="form-group"><label>Message ID</label><input type="number" id="fwd-msgid"></div>
        <button class="btn btn-primary btn-sm" onclick="forwardMessage()"><i class="fas fa-share"></i> Forward</button>
        <button class="btn btn-secondary btn-sm" onclick="copyMessage()" style="margin-left:6px;"><i class="fas fa-copy"></i> Copy</button>
    </div>
    <div id="tab-misc-msg" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="misc-chatid"></div>
        <div class="form-group"><label>Aksi Chat</label><select id="misc-action">
            <option value="typing">Mengetik</option><option value="upload_photo">Upload Foto</option>
            <option value="upload_video">Upload Video</option><option value="upload_audio">Upload Audio</option>
            <option value="upload_document">Upload Dokumen</option><option value="find_location">Cari Lokasi</option>
        </select></div>
        <button class="btn btn-primary btn-sm" onclick="sendAction()"><i class="fas fa-running"></i> Kirim Aksi</button>
        <hr>
        <h4 style="font-size:0.85rem;margin-bottom:8px;"><i class="fas fa-location-arrow" style="color:var(--accent);"></i> Lokasi</h4>
        <div class="form-row">
            <div class="form-group"><label>Latitude</label><input type="number" step="any" id="loc-lat"></div>
            <div class="form-group"><label>Longitude</label><input type="number" step="any" id="loc-lng"></div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="sendLocation()"><i class="fas fa-map-marker-alt"></i> Kirim Lokasi</button>
        <hr>
        <h4 style="font-size:0.85rem;margin-bottom:8px;"><i class="fas fa-address-card" style="color:var(--accent);"></i> Kontak</h4>
        <div class="form-row">
            <div class="form-group"><label>Telepon</label><input type="text" id="contact-phone" placeholder="+628123456789"></div>
            <div class="form-group"><label>Nama Depan</label><input type="text" id="contact-first"></div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="sendContact()"><i class="fas fa-address-card"></i> Kirim Kontak</button>
        <hr>
        <h4 style="font-size:0.85rem;margin-bottom:8px;"><i class="fas fa-dice" style="color:var(--accent);"></i> Dadu</h4>
        <div class="form-group"><label>Emoji</label><select id="dice-emoji">
            <option value="🎲">🎲 Dadu</option><option value="🎯">🎯 Target</option>
            <option value="🏀">🏀 Basket</option><option value="⚽">⚽ Bola</option>
        </select></div>
        <button class="btn btn-primary btn-sm" onclick="sendDice()"><i class="fas fa-dice"></i> Kirim Dadu</button>
    </div>
</div>
<script>
async function sendMessage(){const r=await apiCall('send','message',{chat_id:document.getElementById('send-chatid').value,text:document.getElementById('send-text').value,parse_mode:document.getElementById('send-parse').value,reply_to:document.getElementById('send-replyto').value||null});r.ok?showToast('Pesan terkirim!'):showToast(r.description||r.error||'Gagal','error');}
async function editMessage(){const r=await apiCall('send','edit',{chat_id:document.getElementById('edit-chatid').value,message_id:parseInt(document.getElementById('edit-msgid').value),text:document.getElementById('edit-text').value,parse_mode:document.getElementById('edit-parse').value});r.ok?showToast('Pesan diedit!'):showToast(r.description||r.error||'Gagal','error');}
async function deleteMessage(){const r=await apiCall('send','delete',{chat_id:document.getElementById('del-chatid').value,message_id:parseInt(document.getElementById('del-msgid').value)});r.ok?showToast('Pesan dihapus!'):showToast(r.description||r.error||'Gagal','error');}
async function pinMessage(){const r=await apiCall('send','pin',{chat_id:document.getElementById('pin-chatid').value,message_id:parseInt(document.getElementById('pin-msgid').value),silent:document.getElementById('pin-silent').checked});r.ok?showToast('Pesan dipin!'):showToast(r.description||r.error||'Gagal','error');}
async function unpinMessage(){const r=await apiCall('send','unpin',{chat_id:document.getElementById('pin-chatid').value,message_id:parseInt(document.getElementById('pin-msgid').value)||null});r.ok?showToast('Pesan di-unpin!'):showToast(r.description||r.error||'Gagal','error');}
async function unpinAll(){const r=await apiCall('send','unpin_all',{chat_id:document.getElementById('pin-chatid').value});r.ok?showToast('Semua pesan di-unpin!'):showToast(r.description||r.error||'Gagal','error');}
async function forwardMessage(){const r=await apiCall('send','forward',{chat_id:document.getElementById('fwd-to').value,from_chat_id:document.getElementById('fwd-from').value,message_id:parseInt(document.getElementById('fwd-msgid').value)});r.ok?showToast('Pesan diforward!'):showToast(r.description||r.error||'Gagal','error');}
async function copyMessage(){const r=await apiCall('send','copy',{chat_id:document.getElementById('fwd-to').value,from_chat_id:document.getElementById('fwd-from').value,message_id:parseInt(document.getElementById('fwd-msgid').value)});r.ok?showToast('Pesan dicopy!'):showToast(r.description||r.error||'Gagal','error');}
async function sendAction(){const r=await apiCall('send','action',{chat_id:document.getElementById('misc-chatid').value,action:document.getElementById('misc-action').value});r.ok?showToast('Aksi dikirim!'):showToast(r.description||r.error||'Gagal','error');}
async function sendLocation(){const r=await apiCall('send','location',{chat_id:document.getElementById('misc-chatid').value,latitude:parseFloat(document.getElementById('loc-lat').value),longitude:parseFloat(document.getElementById('loc-lng').value)});r.ok?showToast('Lokasi dikirim!'):showToast(r.description||r.error||'Gagal','error');}
async function sendContact(){const r=await apiCall('send','contact',{chat_id:document.getElementById('misc-chatid').value,phone:document.getElementById('contact-phone').value,first_name:document.getElementById('contact-first').value});r.ok?showToast('Kontak dikirim!'):showToast(r.description||r.error||'Gagal','error');}
async function sendDice(){const r=await apiCall('send','dice',{chat_id:document.getElementById('misc-chatid').value,emoji:document.getElementById('dice-emoji').value});r.ok?showToast('Dadu dikirim!'):showToast(r.description||r.error||'Gagal','error');}
</script>
