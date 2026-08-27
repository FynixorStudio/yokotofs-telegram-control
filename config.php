<?php
session_start();

define('DB_TYPE', 'json');
define('JSON_DB_PATH', __DIR__ . '/data/');
define('USERS_FILE', JSON_DB_PATH . 'users.json');
define('USERDATA_PATH', JSON_DB_PATH . 'userdata/');
define('AVATAR_PATH', USERDATA_PATH . 'avatars/');

if (!defined('TELEGRAM_API_BASE')) define('TELEGRAM_API_BASE', 'https://api.telegram.org');

if (!file_exists(JSON_DB_PATH)) mkdir(JSON_DB_PATH, 0755, true);
if (!file_exists(USERDATA_PATH)) mkdir(USERDATA_PATH, 0755, true);
if (!file_exists(AVATAR_PATH)) mkdir(AVATAR_PATH, 0755, true);

$users = loadJson(USERS_FILE);
if (empty($users)) {
    $defaultUsers = [
        [
            'username' => 'YokotoFS',
            'password' => password_hash('Yokoto87654321', PASSWORD_BCRYPT, ['cost' => 12]),
            'role' => 'admin',
            'created' => date('Y-m-d H:i:s')
        ]
    ];
    saveJson(USERS_FILE, $defaultUsers);
}

function userDir($username = null) {
    $user = $username ?? ($_SESSION['username'] ?? '');
    if (empty($user)) return null;
    $dir = USERDATA_PATH . strtolower($user);
    if (!file_exists($dir)) mkdir($dir, 0755, true);
    return $dir;
}

function userFile($filename, $username = null) {
    $dir = userDir($username);
    if (!$dir) return null;
    return $dir . '/' . $filename;
}

function getUserBotsFile($u = null) { return userFile('bots.json', $u); }
function getUserSettingsFile($u = null) { return userFile('settings.json', $u); }
function getUserLogsFile($u = null) { return userFile('logs.json', $u); }

function loadJson($file) {
    if (!$file || !file_exists($file)) return [];
    $data = json_decode(file_get_contents($file), true);
    return $data ?: [];
}

function saveJson($file, $data) {
    if (!$file) return;
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($file, $json, LOCK_EX);
    if ($file === USERS_FILE) {
        @chmod($file, 0600);
    }
}

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        jsonResponse(['ok' => false, 'error' => 'Akses ditolak. Hanya admin.'], 403);
        exit;
    }
}

function logActivity($action, $details = '') {
    $file = getUserLogsFile();
    $logs = loadJson($file);
    $logs[] = [
        'user' => $_SESSION['username'] ?? 'unknown',
        'action' => $action,
        'details' => $details,
        'time' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'local'
    ];
    if (count($logs) > 1000) $logs = array_slice($logs, -500);
    saveJson($file, $logs);
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}
