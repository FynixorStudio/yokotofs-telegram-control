<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-photo-video"></i> Kirim Media</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="media-photo" onclick="switchTab(this,'media-photo')">Foto</button>
        <button class="tab" data-tab="media-doc" onclick="switchTab(this,'media-doc')">Dokumen</button>
        <button class="tab" data-tab="media-audio" onclick="switchTab(this,'media-audio')">Audio</button>
        <button class="tab" data-tab="media-video" onclick="switchTab(this,'media-video')">Video</button>
        <button class="tab" data-tab="media-anim" onclick="switchTab(this,'media-anim')">Animation</button>
        <button class="tab" data-tab="media-sticker" onclick="switchTab(this,'media-sticker')">Stiker</button>
    </div>
    <div id="tab-media-photo" class="tab-content active">
        <div class="form-group"><label>Chat ID</label><input type="text" id="photo-chatid"></div>
        <div class="form-group"><label>URL Foto atau File ID</label><input type="text" id="photo-url" placeholder="https://contoh.com/foto.jpg atau file_id"></div>
        <div class="form-group"><label>Caption</label><input type="text" id="photo-caption" placeholder="Opsional"></div>
        <button class="btn btn-primary btn-sm" onclick="sendMedia('photo','photo-url','photo-caption')"><i class="fas fa-image"></i> Kirim Foto</button>
    </div>
    <div id="tab-media-doc" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="doc-chatid"></div>
        <div class="form-group"><label>URL Dokumen atau File ID</label><input type="text" id="doc-url" placeholder="https://contoh.com/file.pdf"></div>
        <div class="form-group"><label>Caption</label><input type="text" id="doc-caption"></div>
        <button class="btn btn-primary btn-sm" onclick="sendMedia('document','doc-url','doc-caption')"><i class="fas fa-file"></i> Kirim Dokumen</button>
    </div>
    <div id="tab-media-audio" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="audio-chatid"></div>
        <div class="form-group"><label>URL Audio atau File ID</label><input type="text" id="audio-url"></div>
        <div class="form-group"><label>Caption</label><input type="text" id="audio-caption"></div>
        <button class="btn btn-primary btn-sm" onclick="sendMedia('audio','audio-url','audio-caption')"><i class="fas fa-music"></i> Kirim Audio</button>
    </div>
    <div id="tab-media-video" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="video-chatid"></div>
        <div class="form-group"><label>URL Video atau File ID</label><input type="text" id="video-url"></div>
        <div class="form-group"><label>Caption</label><input type="text" id="video-caption"></div>
        <button class="btn btn-primary btn-sm" onclick="sendMedia('video','video-url','video-caption')"><i class="fas fa-video"></i> Kirim Video</button>
    </div>
    <div id="tab-media-anim" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="anim-chatid"></div>
        <div class="form-group"><label>URL Animation atau File ID</label><input type="text" id="anim-url" placeholder="https://contoh.com/file.gif"></div>
        <div class="form-group"><label>Caption</label><input type="text" id="anim-caption"></div>
        <button class="btn btn-primary btn-sm" onclick="sendMedia('animation','anim-url','anim-caption')"><i class="fas fa-film"></i> Kirim Animation</button>
    </div>
    <div id="tab-media-sticker" class="tab-content">
        <div class="form-group"><label>Chat ID</label><input type="text" id="sticker-chatid"></div>
        <div class="form-group"><label>Sticker File ID</label><input type="text" id="sticker-id" placeholder="CAACAgIAAxkBAAM..."></div>
        <button class="btn btn-primary btn-sm" onclick="sendStickerMedia()"><i class="fas fa-fire"></i> Kirim Stiker</button>
    </div>
</div>
<script>
async function sendMedia(type,urlId,captionId){
    const chatInput=document.getElementById(type==='photo'?'photo-chatid':type==='document'?'doc-chatid':type==='audio'?'audio-chatid':type==='video'?'video-chatid':'anim-chatid');
    const r=await apiCall('media',type,{chat_id:chatInput.value,[type]:document.getElementById(urlId).value,caption:document.getElementById(captionId).value||''});
    r.ok?showToast('Media terkirim!'):showToast(r.description||r.error||'Gagal','error');
}
async function sendStickerMedia(){const r=await apiCall('media','sticker',{chat_id:document.getElementById('sticker-chatid').value,sticker:document.getElementById('sticker-id').value});r.ok?showToast('Stiker terkirim!'):showToast(r.description||r.error||'Gagal','error');}
</script>
