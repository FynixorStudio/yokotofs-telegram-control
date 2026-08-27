<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif. Pilih bot di halaman <strong>My Bots</strong>.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> Info Bot</h3>
    </div>
    <div id="bot-info-content"></div>
</div>
<script>
async function loadBotInfo() {
    const el = document.getElementById('bot-info-content');
    const res = await apiCall('bot-info', 'get');
    if (!res.ok || !res.me) {
        const detail = res.error || res.description || 'Token mungkin tidak valid';
        el.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Gagal memuat info bot. <code>' + detail + '</code></div>';
        return;
    }
    const m = res.me;
    const wh = res.webhook || {};
    el.innerHTML = `
        <div class="bot-card active" style="margin-bottom:14px;">
            <div class="bot-avatar"><i class="fas fa-robot"></i></div>
            <div class="bot-info">
                <h4>${m.first_name || 'Unknown'} ${m.last_name || ''}</h4>
                <p>@${m.username || 'unknown'} | ID: ${m.id}</p>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Bot ID</span><br><strong>${m.id}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Username</span><br><strong>@${m.username}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Nama</span><br><strong>${m.first_name} ${m.last_name || ''}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Join Grup</span><br><strong>${m.can_join_groups ? 'Ya' : 'Tidak'}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Baca Pesan Grup</span><br><strong>${m.can_read_all_group_messages ? 'Ya' : 'Tidak'}</strong>
            </div>
            <div style="padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <span style="color:var(--text-muted);font-size:0.7rem;">Inline Queries</span><br><strong>${m.supports_inline_queries ? 'Ya' : 'Tidak'}</strong>
            </div>
        </div>
        <hr>
        <h4 style="font-size:0.85rem;margin-bottom:8px;"><i class="fas fa-file-alt" style="color:var(--accent);"></i> Deskripsi</h4>
        <p style="font-size:0.8rem;color:var(--text-secondary);padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">${res.description || 'Tidak ada deskripsi'}</p>
        <h4 style="font-size:0.85rem;margin:12px 0 8px;"><i class="fas fa-align-left" style="color:var(--accent);"></i> Deskripsi Singkat</h4>
        <p style="font-size:0.8rem;color:var(--text-secondary);padding:8px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">${res.short_description || 'Tidak ada deskripsi singkat'}</p>
        <h4 style="font-size:0.85rem;margin:12px 0 8px;"><i class="fas fa-link" style="color:var(--accent);"></i> Webhook</h4>
        <div style="font-size:0.8rem;color:var(--text-secondary);">
            URL: <code style="background:var(--bg-input);padding:2px 6px;border-radius:4px;">${wh.url || 'Tidak diset'}</code><br>
            Pending Updates: ${wh.pending_update_count || 0}<br>
            Max Connections: ${wh.max_connections || 40}
            ${wh.last_error_message ? '<br><span style="color:var(--danger);">Error: ' + wh.last_error_message + '</span>' : ''}
        </div>`;
}
document.addEventListener('DOMContentLoaded', loadBotInfo);
</script>
