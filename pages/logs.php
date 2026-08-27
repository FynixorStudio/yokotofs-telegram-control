<?php
$logsFile = getUserLogsFile();
$logs = loadJson($logsFile);
$logs = array_reverse($logs);
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-history"></i> Aktivitas</h3>
        <button class="btn btn-danger btn-sm" onclick="clearLogs()"><i class="fas fa-trash"></i> Hapus Semua</button>
    </div>
    <?php if (empty($logs)): ?>
        <div class="empty-state"><i class="fas fa-history"></i><p>Belum ada aktivitas</p></div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Detail</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><span style="color:var(--text-muted);font-size:0.7rem;"><?= sanitize($log['time']) ?></span></td>
                            <td><span class="badge badge-purple"><?= sanitize($log['user']) ?></span></td>
                            <td><strong><?= sanitize($log['action']) ?></strong></td>
                            <td style="color:var(--text-secondary);font-size:0.75rem;"><?= sanitize($log['details'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<script>
async function clearLogs(){
    if(!confirm('Hapus semua log?'))return;
    await apiCall('logs','clear',{});
    location.reload();
}
</script>
