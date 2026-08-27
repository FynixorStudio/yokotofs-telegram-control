<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-robot"></i> My Bots</h3>
        <button class="btn btn-primary btn-sm" onclick="openAddBot()"><i class="fas fa-plus"></i> Add Bot</button>
    </div>
    <div id="bots-list"></div>
</div>

<div class="modal-overlay" id="addBotModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-plus"></i> Tambah Bot</h3>
            <button class="modal-close" onclick="closeAddBot()">&times;</button>
        </div>
        <div id="add-bot-msg"></div>
        <div id="add-bot-form-area">
            <div class="form-group">
                <label><i class="fas fa-key"></i> Token Bot</label>
                <input type="text" id="newBotToken" placeholder="123456:ABC-DEF...">
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" id="addBotBtn" onclick="addBot()"><i class="fas fa-plus"></i> Tambah</button>
                <button class="btn btn-secondary" onclick="closeAddBot()">Batal</button>
            </div>
        </div>
        <div id="add-bot-result" style="display:none;"></div>
    </div>
</div>

<script>
let isAddingBot = false;

function openAddBot() {
    resetAddBotForm();
    showModal('addBotModal');
    document.getElementById('newBotToken').focus();
}

function closeAddBot() {
    isAddingBot = false;
    const btn = document.getElementById('addBotBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-plus"></i> Tambah';
    hideModal('addBotModal');
    resetAddBotForm();
}

function resetAddBotForm() {
    document.getElementById('add-bot-form-area').style.display = 'block';
    document.getElementById('add-bot-result').style.display = 'none';
    document.getElementById('add-bot-msg').innerHTML = '';
    document.getElementById('newBotToken').value = '';
    const btn = document.getElementById('addBotBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-plus"></i> Tambah';
    isAddingBot = false;
}

async function addBot() {
    if (isAddingBot) return;

    const token = document.getElementById('newBotToken').value.trim();
    if (!token) {
        document.getElementById('add-bot-msg').innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Masukkan token bot</div>';
        return;
    }

    isAddingBot = true;
    const btn = document.getElementById('addBotBtn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner" style="width:12px;height:12px;border-width:2px;margin:0;"></div> Hubungi Telegram...';

    const res = await apiCall('bots', 'add', { token: token });

    // ALWAYS re-enable button
    isAddingBot = false;
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-plus"></i> Tambah';

    if (res.ok) {
        const info = res.bot_info || {};
        const avatarUrl = info.avatar || '';
        document.getElementById('add-bot-form-area').style.display = 'none';
        document.getElementById('add-bot-msg').innerHTML = '';
        document.getElementById('add-bot-result').style.display = 'block';

        document.getElementById('add-bot-result').innerHTML = `
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Bot berhasil ditambahkan!</div>
            <div class="bot-card active" style="margin-bottom:12px;">
                <div class="bot-avatar">
                    ${avatarUrl ? '<img src="' + avatarUrl + '">' : '<i class="fas fa-robot"></i>'}
                </div>
                <div class="bot-info">
                    <h4>${info.first_name || 'Unknown'}</h4>
                    <p>@${info.username || 'unknown'} | ID: ${info.id || 'N/A'}</p>
                </div>
            </div>
            <button class="btn btn-primary btn-full" onclick="finishAddBot()"><i class="fas fa-check"></i> Selesai</button>`;
    } else {
        const errMsg = res.error || res.description || 'Token tidak valid. Pastikan benar dari @BotFather.';
        document.getElementById('add-bot-msg').innerHTML =
            '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' + errMsg + '</div>';
    }
}

function finishAddBot() {
    closeAddBot();
    loadBots();
}

async function loadBots() {
    const el = document.getElementById('bots-list');
    const res = await apiCall('bots', 'list');

    if (!res.ok) {
        el.innerHTML = '<div class="alert alert-error">' + (res.error || 'Gagal memuat') + '</div>';
        return;
    }

    const bots = res.bots || {};
    const active = res.active || '';
    const entries = Object.entries(bots);

    if (entries.length === 0) {
        el.innerHTML = '<div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot. Klik <strong>Add Bot</strong>.</p></div>';
        return;
    }

    let html = '';
    entries.forEach(([botId, bot]) => {
        const isActive = String(botId) === String(active);
        const displayName = bot.display_name || bot.first_name || bot.name || 'Unknown Bot';
        const username = bot.username || '-';
        const avatar = bot.avatar || '';

        html += `
            <div class="bot-card ${isActive ? 'active' : ''}" style="margin-bottom:8px;">
                <div class="bot-avatar" style="cursor:pointer;" onclick="selectBot('${botId}')">
                    ${avatar ? '<img src="' + avatar + '">' : '<i class="fas fa-robot"></i>'}
                </div>
                <div class="bot-info" style="flex:1;cursor:pointer;" onclick="selectBot('${botId}')">
                    <h4>${displayName}</h4>
                    <p>@${username} | ID: ${botId}</p>
                </div>
                <div style="display:flex;gap:4px;align-items:center;">
                    ${isActive ? '<span class="badge badge-success">Aktif</span>' : '<button class="btn btn-ghost btn-sm" onclick="selectBot(\'' + botId + '\')">Pilih</button>'}
                    <button class="btn btn-icon btn-ghost" onclick="deleteBot('${botId}')" title="Hapus">
                        <i class="fas fa-trash" style="font-size:0.7rem;color:var(--danger);"></i>
                    </button>
                </div>
            </div>`;
    });
    el.innerHTML = html;
}

async function selectBot(id) {
    const res = await apiCall('bots', 'select', { id });
    if (res.ok) {
        showToast('Bot dipilih!');
        setTimeout(() => location.reload(), 600);
    } else {
        showToast('Gagal: ' + (res.error || 'Unknown'), 'error');
    }
}

async function deleteBot(id) {
    if (!confirm('Hapus bot ini?')) return;
    const res = await apiCall('bots', 'delete', { id });
    if (res.ok) {
        showToast('Bot dihapus');
document.addEventListener('DOMContentLoaded', loadBots);
    } else {
        showToast('Gagal: ' + (res.error || 'Unknown'), 'error');
    }
}

loadBots();
</script>
