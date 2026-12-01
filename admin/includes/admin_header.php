<?php
require_once __DIR__ . '/../auth.php';
require_admin();

$adminPage = $adminPage ?? 'dashboard';
$adminTitle = $adminTitle ?? 'Admin Panel';
$clinic = get_clinic_settings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($adminTitle) ?> — <?= e($clinic['clinic_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="adm-shell">
    <aside class="adm-sidebar">
        <div>
            <div class="adm-brand">
                <div class="adm-brand-title"><?= e($clinic['clinic_name']) ?></div>
                <div class="adm-brand-sub">Clinic Administration</div>
            </div>
            <nav class="adm-nav" aria-label="Admin Navigation">
                <a href="index.php" class="<?= $adminPage === 'dashboard' ? 'is-active' : '' ?>">Dashboard</a>
                <a href="appointments.php" class="<?= $adminPage === 'appointments' ? 'is-active' : '' ?>">Appointments</a>
                <a href="treatments.php" class="<?= $adminPage === 'treatments' ? 'is-active' : '' ?>">Treatments</a>
                <a href="gallery.php" class="<?= $adminPage === 'gallery' ? 'is-active' : '' ?>">Gallery</a>
                <a href="doctor.php" class="<?= $adminPage === 'doctor' ? 'is-active' : '' ?>">Doctor Profile</a>
                <a href="settings.php" class="<?= $adminPage === 'settings' ? 'is-active' : '' ?>">Clinic Info &amp; Hours</a>
            </nav>
        </div>

        <div class="adm-sidebar-foot">
            <div>Signed in as <strong><?= e($_SESSION['admin_username'] ?? 'Admin') ?></strong></div>
            <a href="../index.php" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn-outline">View Public Website</a>
            <form method="post" action="logout.php">
                <?= csrf_field() ?>
                <button type="submit" class="adm-btn adm-btn-danger" style="width: 100%;">Sign Out</button>
            </form>
        </div>
    </aside>

    <main class="adm-main">
        <div class="adm-topbar">
            <h1><?= e($adminTitle) ?></h1>
        </div>
