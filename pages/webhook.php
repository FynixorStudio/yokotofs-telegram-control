<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-link"></i> Webhook</h3></div>
    <div id="webhook-info"></div>
    <hr>
    <h4 style="font-size:0.85rem;margin-bottom:10px;"><i class="fas fa-cog" style="color:var(--accent);"></i> Pengaturan Webhook</h4>
    <div class="form-group"><label>URL Webhook</label><input type="text" id="webhook-url" placeholder="https://domainmu.com/webhook.php"></div>
    <button class="btn btn-success btn-sm" onclick="setWebhook()"><i class="fas fa-check"></i> Set Webhook</button>
    <button class="btn btn-danger btn-sm" onclick="deleteWebhook()" style="margin-left:6px;"><i class="fas fa-trash"></i> Hapus Webhook</button>
</div>
<script>
async function loadWebhook() {
    const r = await apiCall('webhook', 'get');
    const el = document.getElementById('webhook-info');
    if (!r.ok || !r.result) {
        const detail = r.error || r.description || 'Terjadi kesalahan koneksi';
        el.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Gagal memuat info webhook: <code>' + detail + '</code></div>';
        return;
    }
    const w = r.result;
    el.innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">URL</span><br>
                <strong style="font-size:0.8rem;word-break:break-all;">${w.url || 'Tidak diset'}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Pending Updates</span><br>
                <strong>${w.pending_update_count || 0}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Max Connections</span><br>
                <strong>${w.max_connections || 40}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Custom Certificate</span><br>
                <strong>${w.has_custom_certificate ? 'Ya' : 'Tidak'}</strong>
            </div>
        </div>
        ${w.last_error_message ? '<div class="alert alert-error" style="margin-top:10px;"><i class="fas fa-exclamation-circle"></i> ' + w.last_error_message + '</div>' : ''}`;
}
async function setWebhook() {
    const url = document.getElementById('webhook-url').value.trim();
    if (!url) { showToast('Masukkan URL webhook', 'error'); return; }
    const r = await apiCall('webhook', 'set', { url });
    r.ok ? showToast('Webhook berhasil diset!') : showToast(r.description || r.error || 'Gagal', 'error');
    loadWebhook();
}
async function deleteWebhook() {
    if (!confirm('Hapus webhook?')) return;
    const r = await apiCall('webhook', 'delete', {});
    r.ok ? showToast('Webhook dihapus!') : showToast('Gagal', 'error');
    loadWebhook();
}
document.addEventListener('DOMContentLoaded', loadWebhook);
</script>
