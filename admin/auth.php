<?php
/**
 * Admin Authentication & Session Guard
 */

require_once __DIR__ . '/../includes/functions.php';

function admin_is_logged_in(): bool
{
    init_secure_session();
    if (empty($_SESSION['admin_user_id']) || empty($_SESSION['admin_logged_in'])) {
        return false;
    }

    // 45-minute idle timeout
    $timeout = 2700;
    if (!empty($_SESSION['admin_last_activity']) && (time() - (int) $_SESSION['admin_last_activity']) > $timeout) {
        admin_logout_session();
        return false;
    }

    $_SESSION['admin_last_activity'] = time();
    return true;
}

function admin_logout_session(): void
{
    init_secure_session();
    unset(
        $_SESSION['admin_user_id'],
        $_SESSION['admin_username'],
        $_SESSION['admin_full_name'],
        $_SESSION['admin_logged_in'],
        $_SESSION['admin_last_activity']
    );
    session_regenerate_id(true);
}

function require_admin(): void
{
    if (!admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function admin_count(): int
{
    $pdo = get_db();
    if (!$pdo) {
        return -1;
    }
    try {
        return (int) $pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    } catch (PDOException $e) {
        return -1;
    }
}
