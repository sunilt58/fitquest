<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /fitquest/auth/login.php');
        exit;
    }
}

function currentUser() {
    return [
        'id'     => $_SESSION['user_id']     ?? null,
        'name'   => $_SESSION['user_name']   ?? 'ゲスト',
        'email'  => $_SESSION['user_email']  ?? '',
        'avatar' => $_SESSION['user_avatar'] ?? null,
    ];
}
