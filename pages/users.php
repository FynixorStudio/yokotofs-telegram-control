<?php if (!isAdmin()): ?>
<div class="empty-state" style="margin-top:40px;">
    <i class="fas fa-lock"></i>
    <p>Akses ditolak</p>
    <p style="font-size:0.7rem;">Hanya admin yang bisa mengelola user</p>
</div>
<?php return; endif; ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users-cog"></i> Kelola User</h3>
        <button class="btn btn-primary btn-sm" onclick="openAddUser()"><i class="fas fa-plus"></i> Tambah User</button>
    </div>
    <div id="users-list">
        <div style="text-align:center;padding:20px;"><div class="spinner"></div></div>
    </div>
</div>

<div class="modal-overlay" id="addUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Tambah User</h3>
            <button class="modal-close" onclick="closeAddUser()">&times;</button>
        </div>
        <div id="add-user-msg"></div>
        <div class="form-group">
            <label><i class="fas fa-user"></i> Username</label>
            <input type="text" id="newUsername" placeholder="Masukkan username" autocomplete="off">
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" id="newPassword" placeholder="Masukkan password" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label><i class="fas fa-shield-alt"></i> Role</label>
            <select id="newRole">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" id="addUserBtn" onclick="addUser()"><i class="fas fa-plus"></i> Tambah</button>
            <button class="btn btn-secondary" onclick="closeAddUser()">Batal</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="editUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-edit"></i> Edit User</h3>
            <button class="modal-close" onclick="closeEditUser()">&times;</button>
        </div>
        <div id="edit-user-msg"></div>
        <input type="hidden" id="editUsername">
        <div class="form-group">
            <label><i class="fas fa-shield-alt"></i> Role</label>
            <select id="editRole">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password Baru <span style="color:var(--text-muted);font-size:0.7rem;">(kosongkan jika tidak diubah)</span></label>
            <input type="password" id="editPassword" placeholder="Masukkan password baru" autocomplete="new-password">
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" onclick="saveEditUser()"><i class="fas fa-save"></i> Simpan</button>
            <button class="btn btn-secondary" onclick="closeEditUser()">Batal</button>
        </div>
    </div>
</div>

<script>
async function loadUsers() {
    const el = document.getElementById('users-list');
    const res = await apiCall('users', 'list');
    if (!res.ok) {
        el.innerHTML = '<div class="alert alert-error">' + (res.error || 'Gagal memuat') + '</div>';
        return;
    }
    const users = res.users || [];
    if (users.length === 0) {
        el.innerHTML = '<div class="empty-state"><i class="fas fa-users"></i><p>Belum ada user</p></div>';
        return;
    }
    let html = '<table style="width:100%;border-collapse:collapse;font-size:0.85rem;">';
    html += '<thead><tr style="border-bottom:1px solid var(--border);text-align:left;">';
    html += '<th style="padding:8px 10px;color:var(--text-muted);">#</th>';
    html += '<th style="padding:8px 10px;color:var(--text-muted);">Username</th>';
    html += '<th style="padding:8px 10px;color:var(--text-muted);">Role</th>';
    html += '<th style="padding:8px 10px;color:var(--text-muted);">Dibuat</th>';
    html += '<th style="padding:8px 10px;color:var(--text-muted);text-align:right;">Aksi</th>';
    html += '</tr></thead><tbody>';
    users.forEach((u, i) => {
        const isMe = u.username === '<?= $_SESSION["username"] ?>';
        const roleBadge = u.role === 'admin'
            ? '<span class="badge badge-success" style="font-size:0.7rem;">Admin</span>'
            : '<span class="badge badge-warning" style="font-size:0.7rem;">User</span>';
        html += '<tr style="border-bottom:1px solid var(--border);">';
        html += '<td style="padding:8px 10px;color:var(--text-muted);">' + (i + 1) + '</td>';
        html += '<td style="padding:8px 10px;font-weight:600;">' + escapeHtml(u.username) + (isMe ? ' <span style="font-size:0.65rem;color:var(--accent);">(Kamu)</span>' : '') + '</td>';
        html += '<td style="padding:8px 10px;">' + roleBadge + '</td>';
        html += '<td style="padding:8px 10px;color:var(--text-muted);font-size:0.75rem;">' + (u.created || '-') + '</td>';
        html += '<td style="padding:8px 10px;text-align:right;">';
        html += '<button class="btn btn-ghost btn-sm" onclick="openEditUser(\'' + escapeHtml(u.username) + '\', \'' + u.role + '\')" title="Edit"><i class="fas fa-edit" style="font-size:0.75rem;"></i></button> ';
        if (!isMe) {
            html += '<button class="btn btn-ghost btn-sm" onclick="deleteUser(\'' + escapeHtml(u.username) + '\')" title="Hapus"><i class="fas fa-trash" style="font-size:0.75rem;color:var(--danger);"></i></button>';
        }
        html += '</td></tr>';
    });
    html += '</tbody></table>';
    el.innerHTML = html;
}

function escapeHtml(s) { if (!s) return ''; return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }

function openAddUser() {
    document.getElementById('add-user-msg').innerHTML = '';
    document.getElementById('newUsername').value = '';
    document.getElementById('newPassword').value = '';
    document.getElementById('newRole').value = 'user';
    showModal('addUserModal');
    document.getElementById('newUsername').focus();
}
function closeAddUser() { hideModal('addUserModal'); }

async function addUser() {
    const username = document.getElementById('newUsername').value.trim();
    const password = document.getElementById('newPassword').value;
    const role = document.getElementById('newRole').value;
    if (!username || !password) {
        document.getElementById('add-user-msg').innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Username dan password harus diisi</div>';
        return;
    }
    if (username.length < 3) {
        document.getElementById('add-user-msg').innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Username minimal 3 karakter</div>';
        return;
    }
    if (password.length < 6) {
        document.getElementById('add-user-msg').innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Password minimal 6 karakter</div>';
        return;
    }
    const btn = document.getElementById('addUserBtn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner" style="width:12px;height:12px;border-width:2px;margin:0;"></div> Menambahkan...';
    const res = await apiCall('users', 'add', { username, password, role });
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-plus"></i> Tambah';
    if (res.ok) {
        showToast('User berhasil ditambahkan!');
        closeAddUser();
        loadUsers();
    } else {
        document.getElementById('add-user-msg').innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' + (res.error || 'Gagal') + '</div>';
    }
}

function openEditUser(username, role) {
    document.getElementById('editUsername').value = username;
    document.getElementById('editRole').value = role;
    document.getElementById('editPassword').value = '';
    document.getElementById('edit-user-msg').innerHTML = '';
    showModal('editUserModal');
}
function closeEditUser() { hideModal('editUserModal'); }

async function saveEditUser() {
    const username = document.getElementById('editUsername').value;
    const role = document.getElementById('editRole').value;
    const password = document.getElementById('editPassword').value;
    const res = await apiCall('users', 'update', { username, role, password });
    if (res.ok) {
        showToast('User berhasil diupdate!');
        closeEditUser();
        loadUsers();
    } else {
        document.getElementById('edit-user-msg').innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' + (res.error || 'Gagal') + '</div>';
    }
}

async function deleteUser(username) {
    if (!confirm('Hapus user "' + username + '"?')) return;
    const res = await apiCall('users', 'delete', { username });
    if (res.ok) {
        showToast('User dihapus!');
        loadUsers();
    } else {
        showToast(res.error || 'Gagal menghapus', 'error');
    }
}

document.addEventListener('DOMContentLoaded', loadUsers);
</script>
