<?php
require_once __DIR__ . '/auth.php';
init_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    admin_logout_session();
}

header('Location: login.php');
exit;
