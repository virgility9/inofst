<?php
// Shared login + role guard. Protected pages include this file instead of
// db.php + session_start(); public pages (login, register, forgot password)
// keep including db.php directly.
include 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ROLE_ADMIN', 'admin');
define('ROLE_STOCK_MANAGER', 'stock_manager');
define('ROLE_USER', 'user');

// Quantity at or below this shows a "Low stock" badge on inventory tables.
define('LOW_STOCK_THRESHOLD', 5);

function current_username() {
    return $_SESSION['username'] ?? null;
}

function current_role() {
    return $_SESSION['role'] ?? null;
}

function dashboard_url($role = null) {
    switch ($role ?? current_role()) {
        case ROLE_ADMIN:
            return 'admin.php';
        case ROLE_STOCK_MANAGER:
            return 'stock_manager.php';
        default:
            return 'user.php';
    }
}

function role_label($role) {
    switch ($role) {
        case ROLE_ADMIN:
            return 'Admin';
        case ROLE_STOCK_MANAGER:
            return 'Stock Manager';
        default:
            return 'User';
    }
}

function require_login() {
    if (!isset($_SESSION['username'])) {
        header('Location: index.php');
        exit;
    }
}

// Send anyone without one of the given roles back to their own dashboard.
function require_role(...$roles) {
    require_login();
    if (!in_array(current_role(), $roles, true)) {
        header('Location: ' . dashboard_url());
        exit;
    }
}
