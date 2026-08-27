<?php
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function getRequestData() {
    $json = file_get_contents('php://input');
    return json_decode($json, true) ?: [];
}

function formatNumber($num) {
    if ($num >= 1000000) return round($num / 1000000, 1) . 'M';
    if ($num >= 1000) return round($num / 1000, 1) . 'K';
    return $num;
}

function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' min' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'just now';
}

function getActiveBot() {
    $file = getUserSettingsFile();
    $settings = loadJson($file);
    return $settings['active_bot'] ?? '';
}

function setActiveBot($token) {
    $file = getUserSettingsFile();
    $settings = loadJson($file);
    $settings['active_bot'] = $token;
    saveJson($file, $settings);
}

function getAllBots() {
    $file = getUserBotsFile();
    return loadJson($file);
}

function saveBot($token, $name = '') {
    $bots = getAllBots();
    $bots[$token] = ['token' => $token, 'name' => $name, 'added' => date('Y-m-d H:i:s')];
    saveJson(getUserBotsFile(), $bots);
}

function deleteBot($token) {
    $bots = getAllBots();
    if (isset($bots[$token])) {
        unset($bots[$token]);
        saveJson(getUserBotsFile(), $bots);
    }
    $file = getUserSettingsFile();
    $settings = loadJson($file);
    if (($settings['active_bot'] ?? '') === $token) {
        $settings['active_bot'] = '';
        saveJson($file, $settings);
    }
}

function fetchUrl($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_USERAGENT => 'YokotoFS-BotPanel/1.0'
        ]);
        $data = curl_exec($ch);
        curl_close($ch);
        if ($data !== false) return $data;
    }
    $context = stream_context_create([
        'http' => ['header' => "User-Agent: YokotoFS-BotPanel/1.0\r\n", 'timeout' => 10, 'ignore_errors' => true],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
    ]);
    $data = @file_get_contents($url, false, $context);
    return $data === false ? null : $data;
}

function botById($id) {
    if ($id === '' || $id === null) return null;
    foreach (getAllBots() as $token => $entry) {
        if ((string)($entry['id'] ?? '') === (string)$id) {
            $entry['token'] = $token;
            return $entry;
        }
    }
    return null;
}

function activeBotEntry() {
    $token = getActiveBot();
    if (!$token) return null;
    $bots = getAllBots();
    return $bots[$token] ?? ['token' => $token];
}

function publicBotEntry($entry) {
    unset($entry['token']);
    $id = $entry['id'] ?? '';
    if (!empty($entry['avatar']) || !empty($entry['avatar_file_id'])) {
        $entry['avatar'] = $id ? ('api.php?page=bots&action=avatar&id=' . urlencode($id)) : '';
    }
    unset($entry['avatar_file_id']);
    return $entry;
}

function getBotAvatar($id) {
    $entry = botById($id);
    if (!$entry) return null;
    $cache = AVATAR_PATH . $id . '.jpg';
    if (file_exists($cache)) {
        return ['data' => file_get_contents($cache), 'mime' => 'image/jpeg', 'cached' => true];
    }
    if (empty($entry['avatar_file_id'])) return null;
    $bot = new TelegramBot($entry['token']);
    $file = $bot->getFile($entry['avatar_file_id']);
    if (!isset($file['ok']) || !$file['ok'] || empty($file['result']['file_path'])) return null;
    $data = fetchUrl($bot->getFileUrl($file['result']['file_path']));
    if ($data === null) return null;
    @file_put_contents($cache, $data, LOCK_EX);
    $mime = $file['result']['mime_type'] ?? 'image/jpeg';
    if (empty($mime)) $mime = 'image/jpeg';
    return ['data' => $data, 'mime' => $mime, 'cached' => false];
}

function getUpdateOffset() {
    return (int)(loadJson(getUserSettingsFile())['update_offset'] ?? 0);
}

function setUpdateOffset($offset) {
    $file = getUserSettingsFile();
    $settings = loadJson($file);
    $settings['update_offset'] = (int)$offset;
    saveJson($file, $settings);
}

function loadUpdatesStore() {
    return loadJson(userFile('updates.json'));
}

function saveNextUpdates($newUpdates) {
    if (empty($newUpdates)) return;
    $file = userFile('updates.json');
    if (!$file) return;
    $stored = loadJson($file);
    $seen = [];
    foreach ($stored as $u) $seen[$u['update_id'] ?? 0] = true;
    foreach ($newUpdates as $u) {
        $id = $u['update_id'] ?? 0;
        if (!$id || isset($seen[$id])) continue;
        $stored[] = $u;
        $seen[$id] = true;
    }
    if (count($stored) > 2000) $stored = array_slice($stored, -2000);
    saveJson($file, $stored);
}
