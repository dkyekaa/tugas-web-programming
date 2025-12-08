<?php
// src/lib.php
session_start();

// Seed users store in session if not exists
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        'admin@example.com' => [
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
        ],
        'admin@aldenaire.sch.id' => [
            'name' => 'Super Admin',
            'email' => 'admin@aldenaire.sch.id',
            'password' => password_hash('admin', PASSWORD_DEFAULT),
        ]
    ];
}

function is_logged_in() {
    return !empty($_SESSION['auth']);
}

function current_user() {
    return $_SESSION['auth'] ?? null;
}

function register_user($name, $email, $password) {
    if (isset($_SESSION['users'][$email])) return false;
    $_SESSION['users'][$email] = [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];
    return true;
}

function attempt_login($email, $password) {
    if (!isset($_SESSION['users'][$email])) return false;
    $u = $_SESSION['users'][$email];
    if (password_verify($password, $u['password'])) {
        $_SESSION['auth'] = [
            'name' => $u['name'],
            'email' => $u['email']
        ];
        return true;
    }
    return false;
}

function logout() {
    unset($_SESSION['auth']);
}

function require_login() {
    if (!is_logged_in()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: /login.php');
        exit;
    }
}
