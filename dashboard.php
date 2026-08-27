<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/telegram.php';
requireLogin();

$currentPage = $_GET['page'] ?? 'home';
$activeBot = getActiveBot();
$bot = new TelegramBot($activeBot);
$botInfo = null;
if ($activeBot) {
    $result = $bot->getMe();
    if (isset($result['ok']) && $result['ok']) {
        $botInfo = $result['result'];
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YokotoFS - Bot Control Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="assets/js/app.js"></script>
</head>
<body>
    <div class="app-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo"><i class="fab fa-telegram-plane"></i></div>
                <div class="sidebar-brand">
                    <h2>YokotoFS</h2>
                    <span>Bot Control Panel</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a class="nav-item" data-page="home"><i class="fas fa-home"></i> Dashboard</a>
                    <a class="nav-item" data-page="bots"><i class="fas fa-robot"></i> My Bots</a>
                    <a class="nav-item" data-page="chat"><i class="fas fa-comments"></i> Chat</a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Bot Control</div>
                    <a class="nav-item" data-page="bot-info"><i class="fas fa-info-circle"></i> Bot Info</a>
                    <a class="nav-item" data-page="bot-settings"><i class="fas fa-cog"></i> Bot Settings</a>
                    <a class="nav-item" data-page="commands"><i class="fas fa-terminal"></i> Commands</a>
                    <a class="nav-item" data-page="webhook"><i class="fas fa-link"></i> Webhook</a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Messages</div>
                    <a class="nav-item" data-page="send"><i class="fas fa-paper-plane"></i> Send Message</a>
                    <a class="nav-item" data-page="media"><i class="fas fa-photo-video"></i> Send Media</a>
                    <a class="nav-item" data-page="polls"><i class="fas fa-poll"></i> Polls & Dice</a>
                    <a class="nav-item" data-page="reactions"><i class="fas fa-smile"></i> Reactions</a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Groups & Channels</div>
                    <a class="nav-item" data-page="groups"><i class="fas fa-users"></i> Groups</a>
                    <a class="nav-item" data-page="channels"><i class="fas fa-broadcast-tower"></i> Channels</a>
                    <a class="nav-item" data-page="members"><i class="fas fa-user-cog"></i> Members</a>
                    <a class="nav-item" data-page="invites"><i class="fas fa-link"></i> Invite Links</a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <a class="nav-item" data-page="stickers"><i class="fas fa-fire"></i> Stickers</a>
                    <a class="nav-item" data-page="forum"><i class="fas fa-stream"></i> Forum Topics</a>
                    <a class="nav-item" data-page="payments"><i class="fas fa-credit-card"></i> Payments</a>
                    <a class="nav-item" data-page="games"><i class="fas fa-gamepad"></i> Games</a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <?php if (isAdmin()): ?>
                    <a class="nav-item" data-page="users"><i class="fas fa-users-cog"></i> Kelola User</a>
                    <?php endif; ?>
                    <a class="nav-item" data-page="user-info"><i class="fas fa-user"></i> User Lookup</a>
                    <a class="nav-item" data-page="logs"><i class="fas fa-history"></i> Activity Log</a>
                </div>
            </nav>
            <div class="sidebar-footer">
                <a class="btn btn-secondary btn-sm" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <!-- MAIN -->
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                    <span class="topbar-title" id="page-title">Dashboard</span>
                </div>
                <div class="topbar-right">
                    <div class="bot-status">
                        <span class="status-dot <?= $activeBot ? 'online' : 'offline' ?>"></span>
                        <span class="status-text"><?= $activeBot ? 'Connected' : 'No Bot' ?></span>
                    </div>
                    <button class="theme-toggle" onclick="toggleTheme()">
                        <i class="fas fa-moon" id="theme-icon"></i>
                    </button>
                </div>
            </header>

            <div class="content-area fade-in">
                <?php include 'pages/' . ($currentPage === 'home' ? 'home' : $currentPage) . '.php'; ?>
            </div>
        </main>
    </div>

    <script>
        const titles = {
            home: 'Dashboard', bots: 'My Bots', chat: 'Chat',
            'bot-info': 'Bot Info', 'bot-settings': 'Bot Settings', commands: 'Commands',
            webhook: 'Webhook', send: 'Send Message', media: 'Send Media',
            polls: 'Polls & Dice', reactions: 'Reactions', groups: 'Groups',
            channels: 'Channels', members: 'Members', invites: 'Invite Links',
            stickers: 'Stickers', forum: 'Forum Topics', payments: 'Payments',
            games: 'Games', 'user-info': 'User Lookup', logs: 'Activity Log',
            users: 'Kelola User'
        };
        document.getElementById('page-title').textContent = titles['<?= $currentPage ?>'] || 'Dashboard';
    </script>
</body>
</html>
