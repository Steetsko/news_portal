<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function current_user_id(): ?int {
    return isset($_SESSION['id']) ? (int)$_SESSION['id'] : null;
}

function current_user_role(): string {
    return $_SESSION['role'] ?? 'guest';
}

function is_logged_in(): bool {
    return current_user_id() !== null;
}

function is_admin(): bool {
    return current_user_role() === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header("Location: /news_portal/public/login.php");
        exit;
    }
}

function require_admin(): void {
    if (!is_admin()) {
        http_response_code(403);
        echo "Доступ запрещён";
        exit;
    }
}
