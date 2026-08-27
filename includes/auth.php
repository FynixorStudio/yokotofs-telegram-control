<?php
require_once __DIR__ . '/../config.php';

function login($username, $password) {
    $users = loadJson(USERS_FILE);
    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            logActivity('login', 'User logged in');
            return true;
        }
    }
    return false;
}

function logout() {
    logActivity('logout', 'User logged out');
    session_destroy();
    header('Location: index.php');
    exit;
}
