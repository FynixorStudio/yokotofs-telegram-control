<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card" style="margin-bottom:16px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-terminal"></i> Perintah Bot</h3></div>
    <div id="commands-list"></div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-plus"></i> Set Perintah</h3></div>
    <div class="form-group"><label>Perintah (format JSON)</label><textarea id="commands-json" placeholder='[{"command":"start","description":"Mulai bot"},{"command":"help","description":"Bantuan"}]' style="min-height:100px;font-family:monospace;font-size:0.75rem;"></textarea></div>
    <button class="btn btn-primary btn-sm" onclick="setCommands()"><i class="fas fa-save"></i> Simpan Perintah</button>
    <button class="btn btn-danger btn-sm" onclick="deleteCommands()" style="margin-left:6px;"><i class="fas fa-trash"></i> Hapus Semua</button>
</div>
<script>
async function loadCommands() {
    const r = await apiCall('commands', 'get');
    const el = document.getElementById('commands-list');
    if (!r.ok || !r.result || r.result.length === 0) {
        el.innerHTML = '<div class="empty-state"><i class="fas fa-terminal"></i><p>Belum ada perintah. Tambah perintah di bawah.</p></div>';
        return;
    }
    let html = '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:6px;">';
    r.result.forEach(c => {
        html += '<div class="command-card"><h4>/' + c.command + '</h4><p>' + c.description + '</p></div>';
    });
    html += '</div>';
    el.innerHTML = html;
}
async function setCommands() {
    try {
        const commands = JSON.parse(document.getElementById('commands-json').value);
        const r = await apiCall('commands', 'set', { commands });
        r.ok ? showToast('Perintah berhasil disimpan!') : showToast(r.description || r.error || 'Gagal', 'error');
        loadCommands();
    } catch (e) { showToast('JSON tidak valid: ' + e.message, 'error'); }
}
async function deleteCommands() {
    if (!confirm('Hapus semua perintah?')) return;
    const r = await apiCall('commands', 'delete', {});
    r.ok ? showToast('Perintah dihapus!') : showToast('Gagal', 'error');
    loadCommands();
}
document.addEventListener('DOMContentLoaded', loadCommands);
</script>
