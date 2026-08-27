<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-cog"></i> Pengaturan Bot</h3></div>
    <div class="tabs">
        <button class="tab active" data-tab="name" onclick="switchTab(this,'name')">Nama</button>
        <button class="tab" data-tab="desc" onclick="switchTab(this,'desc')">Deskripsi</button>
        <button class="tab" data-tab="shortdesc" onclick="switchTab(this,'shortdesc')">Deskripsi Singkat</button>
    </div>
    <div id="tab-name" class="tab-content active">
        <div class="form-group"><label>Nama Saat Ini</label><div id="current-name" style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);font-size:0.85rem;color:var(--text-secondary);">-</div></div>
        <div class="form-group"><label>Nama Baru</label><input type="text" id="new-name" placeholder="Masukkan nama baru"></div>
        <button class="btn btn-primary btn-sm" onclick="setName()"><i class="fas fa-save"></i> Simpan Nama</button>
    </div>
    <div id="tab-desc" class="tab-content">
        <div class="form-group"><label>Deskripsi Saat Ini</label><textarea id="current-desc" readonly style="opacity:0.7;min-height:60px;"></textarea></div>
        <div class="form-group"><label>Deskripsi Baru</label><textarea id="new-desc" placeholder="Masukkan deskripsi baru" style="min-height:70px;"></textarea></div>
        <button class="btn btn-primary btn-sm" onclick="setDescription()"><i class="fas fa-save"></i> Simpan Deskripsi</button>
    </div>
    <div id="tab-shortdesc" class="tab-content">
        <div class="form-group"><label>Deskripsi Singkat Saat Ini</label><div id="current-shortdesc" style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);font-size:0.85rem;color:var(--text-secondary);">-</div></div>
        <div class="form-group"><label>Deskripsi Singkat Baru</label><input type="text" id="new-shortdesc" placeholder="Masukkan deskripsi singkat"></div>
        <button class="btn btn-primary btn-sm" onclick="setShortDescription()"><i class="fas fa-save"></i> Simpan</button>
    </div>
</div>
<script>
async function loadSettings() {
    const n = await apiCall('bot-settings', 'get_name');
    document.getElementById('current-name').textContent = (n.ok && n.result && n.result.name) ? n.result.name : 'Tidak ada nama';
    const d = await apiCall('bot-settings', 'get_description');
    document.getElementById('current-desc').value = (d.ok && d.result) ? (d.result.description || '') : '';
    const s = await apiCall('bot-settings', 'get_short_description');
    document.getElementById('current-shortdesc').textContent = (s.ok && s.result) ? (s.result.short_description || 'Tidak ada') : 'Tidak ada';
}
async function setName() {
    const name = document.getElementById('new-name').value.trim();
    if (!name) { showToast('Masukkan nama baru', 'error'); return; }
    const r = await apiCall('bot-settings', 'set_name', { name });
    r.ok ? showToast('Nama berhasil diupdate!') : showToast(r.description || r.error || 'Gagal', 'error');
    loadSettings();
}
async function setDescription() {
    const description = document.getElementById('new-desc').value.trim();
    const r = await apiCall('bot-settings', 'set_description', { description });
    r.ok ? showToast('Deskripsi berhasil diupdate!') : showToast(r.description || r.error || 'Gagal', 'error');
    loadSettings();
}
async function setShortDescription() {
    const short_description = document.getElementById('new-shortdesc').value.trim();
    if (!short_description) { showToast('Masukkan deskripsi singkat', 'error'); return; }
    const r = await apiCall('bot-settings', 'set_short_description', { short_description });
    r.ok ? showToast('Deskripsi singkat diupdate!') : showToast(r.description || r.error || 'Gagal', 'error');
    loadSettings();
}
document.addEventListener('DOMContentLoaded', loadSettings);
</script>
