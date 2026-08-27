<?php
$stats = ['bots' => count(getAllBots())];
$logs = loadJson(getUserLogsFile());
$recentLogs = array_slice(array_reverse($logs), 0, 10);
$activeBotData = [];
if ($activeBot) {
    $allBots = getAllBots();
    $activeBotData = $allBots[$activeBot] ?? [];
    $activeBotId = $activeBotData['id'] ?? '';
    if (!empty($activeBotId) && empty($activeBotData['avatar']) && !empty($activeBotData['avatar_file_id'])) {
        $activeBotData['avatar'] = 'api.php?page=bots&action=avatar&id=' . urlencode($activeBotId);
    }
}
?>
<div class="video-hero">
    <video autoplay muted loop playsinline preload="auto">
        <source src="https://res.cloudinary.com/dieo3pbyc/video/upload/v1787836186/uploader/poqna0i7wbqt0lnyakyh.mp4" type="video/mp4">
    </video>
</div>

<div class="grid grid-4" style="margin-bottom: 18px;">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-robot"></i></div>
        <div class="stat-info"><h3><?= $stats['bots'] ?></h3><p>Total Bot</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info"><h3><?= $activeBot ? '1' : '0' ?></h3><p>Bot Aktif</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-history"></i></div>
        <div class="stat-info"><h3><?= count($logs) ?></h3><p>Total Aksi</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
        <div class="stat-info"><h3><?= date('H:i') ?></h3><p>Waktu Sekarang</p></div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-robot"></i> Bot Aktif</h3>
        </div>
        <?php if ($activeBot && !empty($activeBotData)): ?>
            <div class="bot-card active">
                <div class="bot-avatar">
                    <?php if (!empty($activeBotData['avatar'])): ?>
                        <img src="<?= sanitize($activeBotData['avatar']) ?>" alt="bot" onerror="this.parentElement.innerHTML='<i class=\'fas fa-robot\'></i>'">
                    <?php else: ?>
                        <i class="fas fa-robot"></i>
                    <?php endif; ?>
                </div>
                <div class="bot-info">
                    <h4><?= sanitize($activeBotData['display_name'] ?? $activeBotData['first_name'] ?? $botInfo['first_name'] ?? 'Unknown') ?></h4>
                    <p>@<?= sanitize($activeBotData['username'] ?? $botInfo['username'] ?? 'unknown') ?></p>
                </div>
            </div>
            <div style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:6px;font-size:0.8rem;">
                <div style="padding:6px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                    <span style="color:var(--text-muted);font-size:0.7rem;">ID</span><br>
                    <strong><?= sanitize($activeBotData['id'] ?? ($botInfo['id'] ?? '-')) ?></strong>
                </div>
                <div style="padding:6px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                    <span style="color:var(--text-muted);font-size:0.7rem;">Username</span><br>
                    <strong>@<?= sanitize($activeBotData['username'] ?? $botInfo['username'] ?? '-') ?></strong>
                </div>
                <div style="padding:6px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                    <span style="color:var(--text-muted);font-size:0.7rem;">Join Grup</span><br>
                    <strong><?= !empty($activeBotData['can_join_groups']) || !empty($botInfo['can_join_groups']) ? 'Ya' : 'Tidak' ?></strong>
                </div>
                <div style="padding:6px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                    <span style="color:var(--text-muted);font-size:0.7rem;">Ditambahkan</span><br>
                    <strong style="font-size:0.7rem;"><?= sanitize($activeBotData['added'] ?? '-') ?></strong>
                </div>
            </div>
        <?php elseif ($activeBot && empty($activeBotData)): ?>
            <div style="padding:10px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-robot" style="color:var(--accent);font-size:1.2rem;"></i>
                    <div>
                        <strong>Bot aktif</strong>
                        <p style="font-size:0.7rem;color:var(--text-muted);">ID: <?= sanitize($botInfo['id'] ?? '-') ?></p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-robot"></i>
                <p>Belum ada bot aktif</p>
                <a href="dashboard.php?page=bots" class="btn btn-primary btn-sm" style="margin-top:8px;">
                    <i class="fas fa-plus"></i> Tambah Bot
                </a>
            </div>
        <?php endif; ?>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history"></i> Aktivitas Terakhir</h3>
        </div>
        <?php if (empty($recentLogs)): ?>
            <div class="empty-state"><i class="fas fa-history"></i><p>Belum ada aktivitas</p></div>
        <?php else: ?>
            <?php foreach ($recentLogs as $log): ?>
                <div class="log-entry">
                    <span class="log-time"><?= date('H:i', strtotime($log['time'])) ?></span>
                    <span class="log-action"><?= sanitize($log['action']) ?></span>
                    <span class="log-details"><?= sanitize($log['details'] ?? '') ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
