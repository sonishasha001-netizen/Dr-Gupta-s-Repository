<?php
require_once __DIR__ . '/auth.php';
init_secure_session();

if (admin_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$pdo = get_db();
$totalAdmins = admin_count();
$isSetupMode = ($totalAdmins === 0);
$errors = [];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Session expired. Please refresh and try again.';
    } elseif (!$pdo) {
        $errors[] = 'Unable to connect to MySQL database. Verify config/database.php credentials.';
    } elseif ($isSetupMode) {
        // One-time Initial Administrator Setup (auto-locks once 1 admin exists)
        $username = trim((string) ($_POST['username'] ?? ''));
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['confirm_password'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9_]{3,40}$/', $username)) {
            $errors[] = 'Username must be 3–40 letters, numbers, or underscores.';
        }
        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Please enter the administrator\'s full name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 10) {
            $errors[] = 'Password must be at least 10 characters long.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            try {
                $pdo->beginTransaction();
                $recheck = (int) $pdo->query('SELECT COUNT(*) FROM admin_users FOR UPDATE')->fetchColumn();
                if ($recheck > 0) {
                    $pdo->rollBack();
                    $errors[] = 'An administrator account already exists. Please log in.';
                    $isSetupMode = false;
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare(
                        'INSERT INTO admin_users (username, full_name, email, password_hash) VALUES (:u, :f, :e, :p)'
                    );
                    $stmt->execute([
                        ':u' => $username,
                        ':f' => $fullName,
                        ':e' => $email,
                        ':p' => $hash,
                    ]);
                    $newId = (int) $pdo->lastInsertId();
                    $pdo->commit();

                    session_regenerate_id(true);
                    $_SESSION['admin_user_id'] = $newId;
                    $_SESSION['admin_username'] = $username;
                    $_SESSION['admin_full_name'] = $fullName;
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_last_activity'] = time();

                    header('Location: index.php');
                    exit;
                }
            } catch (PDOException $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors[] = 'Failed to create administrator account.';
            }
        }
    } else {
        // Standard Login with brute-force throttling
        $attempts = (int) ($_SESSION['admin_login_attempts'] ?? 0);
        $lockUntil = (int) ($_SESSION['admin_lock_until'] ?? 0);

        if ($lockUntil > time()) {
            $wait = $lockUntil - time();
            $errors[] = "Too many failed attempts. Please wait {$wait} seconds before trying again.";
        } else {
            $username = trim((string) ($_POST['username'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            $stmt = $pdo->prepare('SELECT id, username, full_name, password_hash FROM admin_users WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                unset($_SESSION['admin_login_attempts'], $_SESSION['admin_lock_until']);
                session_regenerate_id(true);
                $_SESSION['admin_user_id'] = (int) $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_full_name'] = $admin['full_name'];
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_last_activity'] = time();

                $pdo->prepare('UPDATE admin_users SET last_login_at = NOW() WHERE id = :id')
                    ->execute([':id' => $admin['id']]);

                header('Location: index.php');
                exit;
            } else {
                $attempts++;
                $_SESSION['admin_login_attempts'] = $attempts;
                if ($attempts >= 5) {
                    $_SESSION['admin_lock_until'] = time() + 60;
                    $_SESSION['admin_login_attempts'] = 0;
                }
                $errors[] = 'Invalid username or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $isSetupMode ? 'Initial Admin Setup' : 'Admin Sign In' ?> — Dr. Gupta's Dental Clinic</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="adm-login-wrap">
    <div class="adm-login-card">
        <div style="margin-bottom: 1.5rem;">
            <div style="font-size: 0.8rem; color: var(--adm-gold); text-transform: uppercase; letter-spacing: 0.1em; font-weight: 600;">
                Dr. Gupta's Dental Clinic
            </div>
            <h1 style="margin: 0.35rem 0 0.4rem; font-size: 1.55rem;">
                <?= $isSetupMode ? 'Initial Admin Account Setup' : 'Administrator Sign In' ?>
            </h1>
            <p style="margin: 0; font-size: 0.88rem; color: var(--adm-muted);">
                <?= $isSetupMode
                    ? 'Create the initial clinic administrator account. This setup locks permanently once completed.'
                    : 'Sign in with your clinic administrator credentials.' ?>
            </p>
        </div>

        <?php if ($totalAdmins === -1): ?>
            <div class="adm-alert adm-alert-error">
                Database connection unavailable. Please import <code>database.sql</code> and verify <code>config/database.php</code>.
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="adm-alert adm-alert-error">
                <ul style="margin: 0; padding-left: 1.1rem;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" style="display: flex; flex-direction: column; gap: 1rem;">
            <?= csrf_field() ?>

            <div class="adm-field">
                <label for="username">Username</label>
                <input class="adm-input" type="text" id="username" name="username" required autocomplete="username"
                       value="<?= e($_POST['username'] ?? '') ?>">
            </div>

            <?php if ($isSetupMode): ?>
                <div class="adm-field">
                    <label for="full_name">Full Name</label>
                    <input class="adm-input" type="text" id="full_name" name="full_name" required
                           value="<?= e($_POST['full_name'] ?? '') ?>">
                </div>
                <div class="adm-field">
                    <label for="email">Email Address</label>
                    <input class="adm-input" type="email" id="email" name="email" required
                           value="<?= e($_POST['email'] ?? '') ?>">
                </div>
            <?php endif; ?>

            <div class="adm-field">
                <label for="password">Password <?= $isSetupMode ? '(min 10 characters)' : '' ?></label>
                <input class="adm-input" type="password" id="password" name="password" required
                       autocomplete="<?= $isSetupMode ? 'new-password' : 'current-password' ?>">
            </div>

            <?php if ($isSetupMode): ?>
                <div class="adm-field">
                    <label for="confirm_password">Confirm Password</label>
                    <input class="adm-input" type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">
                </div>
            <?php endif; ?>

            <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%; margin-top: 0.4rem;">
                <?= $isSetupMode ? 'Create Administrator Account' : 'Sign In' ?>
            </button>
        </form>

        <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--adm-muted);">
            <a href="../index.php">&larr; Return to Public Website</a>
        </div>
    </div>
</div>
</body>
</html>
