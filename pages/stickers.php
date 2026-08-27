<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-fire"></i> Stiker</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="stk-get" onclick="switchTab(this,'stk-get')">Cari Set</button>
        <button class="tab" data-tab="stk-edit" onclick="switchTab(this,'stk-edit')">Edit</button>
        <button class="tab" data-tab="stk-del" onclick="switchTab(this,'stk-del')">Hapus</button>
    </div>
    <div id="tab-stk-get" class="tab-content active">
        <div class="form-group"><label>Nama Stiker Set</label><input type="text" id="stk-name" placeholder="Animals"></div>
        <button class="btn btn-primary btn-sm" onclick="getStickerSet()"><i class="fas fa-search"></i> Cari</button>
        <div id="stk-result" style="margin-top:12px;"></div>
    </div>
    <div id="tab-stk-edit" class="tab-content">
        <div class="form-group"><label>Sticker File ID</label><input type="text" id="stk-edit-id"></div>
        <div class="form-group"><label>Nama Set</label><input type="text" id="stk-edit-set"></div>
        <div class="form-group"><label>Judul Baru</label><input type="text" id="stk-edit-title"></div>
        <button class="btn btn-primary btn-sm" onclick="editStickerTitle()"><i class="fas fa-save"></i> Set Judul</button>
        <hr>
        <div class="form-group"><label>Emoji (koma)</label><input type="text" id="stk-edit-emoji" placeholder="😊,😎"></div>
        <button class="btn btn-primary btn-sm" onclick="setStickerEmoji()"><i class="fas fa-save"></i> Set Emoji</button>
        <hr>
        <div class="form-group"><label>Keywords (koma)</label><input type="text" id="stk-edit-keywords" placeholder="happy,smile"></div>
        <button class="btn btn-primary btn-sm" onclick="setStickerKeywords()"><i class="fas fa-save"></i> Set Keywords</button>
    </div>
    <div id="tab-stk-del" class="tab-content">
        <div class="form-group"><label>Sticker File ID</label><input type="text" id="stk-del-id"></div>
        <button class="btn btn-danger btn-sm" onclick="deleteSticker()"><i class="fas fa-trash"></i> Hapus Stiker</button>
        <hr>
        <div class="form-group"><label>Nama Set (hapus semua)</label><input type="text" id="stk-del-set"></div>
        <button class="btn btn-danger btn-sm" onclick="deleteStickerSet()"><i class="fas fa-trash"></i> Hapus Set</button>
    </div>
</div>
<script>
async function getStickerSet(){const r=await apiCall('stickers','get_set',{name:document.getElementById('stk-name').value});document.getElementById('stk-result').innerHTML=r.ok?'<pre class="json-view">'+JSON.stringify(r.result,null,2)+'</pre>':'<div class="alert alert-error">'+(r.description||r.error||'Tidak ditemukan')+'</div>';}
async function editStickerTitle(){const r=await apiCall('stickers','set_title',{name:document.getElementById('stk-edit-set').value,title:document.getElementById('stk-edit-title').value});r.ok?showToast('Judul diupdate!'):showToast(r.description||r.error||'Gagal','error');}
async function setStickerEmoji(){const r=await apiCall('stickers','set_emoji_list',{sticker:document.getElementById('stk-edit-id').value,emoji_list:document.getElementById('stk-edit-emoji').value.split(',').map(e=>e.trim())});r.ok?showToast('Emoji diupdate!'):showToast(r.description||r.error||'Gagal','error');}
async function setStickerKeywords(){const r=await apiCall('stickers','set_keywords',{sticker:document.getElementById('stk-edit-id').value,keywords:document.getElementById('stk-edit-keywords').value.split(',').map(e=>e.trim())});r.ok?showToast('Keywords diupdate!'):showToast(r.description||r.error||'Gagal','error');}
async function deleteSticker(){if(!confirm('Hapus stiker?'))return;const r=await apiCall('stickers','delete_sticker',{sticker:document.getElementById('stk-del-id').value});r.ok?showToast('Stiker dihapus!'):showToast(r.description||r.error||'Gagal','error');}
async function deleteStickerSet(){if(!confirm('Hapus seluruh set?'))return;const r=await apiCall('stickers','delete_set',{name:document.getElementById('stk-del-set').value});r.ok?showToast('Set dihapus!'):showToast(r.description||r.error||'Gagal','error');}
</script>
