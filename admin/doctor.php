<?php
$adminPage  = 'doctor';
$adminTitle = 'Doctor Profile';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = get_db();
$flashSuccess = '';
$flashError   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $flashError = 'Invalid security token.';
    } else {
        $name   = trim((string) ($_POST['doctor_name'] ?? ''));
        $role   = trim((string) ($_POST['role_title'] ?? ''));
        $quals  = trim((string) ($_POST['qualifications'] ?? ''));
        $spec   = trim((string) ($_POST['specialization'] ?? ''));
        $bio    = trim((string) ($_POST['bio'] ?? ''));

        if ($name === '' || $bio === '') {
            $flashError = 'Doctor name and biography are required.';
        } else {
            $uploadedPath = null;
            if (!empty($_FILES['doctor_photo']['name'])) {
                $upload = handle_secure_image_upload($_FILES['doctor_photo'], 'doctor');
                if (!$upload['ok']) {
                    $flashError = $upload['error'];
                } else {
                    $uploadedPath = $upload['path'];
                }
            }

            if ($flashError === '') {
                if ($uploadedPath !== null) {
                    $oldPath = $pdo->query('SELECT photo_path FROM doctor_profile WHERE id = 1')->fetchColumn();
                    delete_uploaded_file($oldPath ? (string) $oldPath : null);
                }

                $sql = 'UPDATE doctor_profile
                        SET doctor_name = :n, role_title = :r, qualifications = :q, specialization = :s, bio = :b';
                $params = [
                    ':n' => $name,
                    ':r' => $role,
                    ':q' => $quals,
                    ':s' => $spec,
                    ':b' => $bio,
                ];
                if ($uploadedPath !== null) {
                    $sql .= ', photo_path = :p';
                    $params[':p'] = $uploadedPath;
                }
                $sql .= ' WHERE id = 1';
                $pdo->prepare($sql)->execute($params);
                $flashSuccess = 'Doctor profile updated.';
            }
        }
    }
}

$doctor = get_doctor_profile();
?>

<?php if ($flashSuccess !== ''): ?>
    <div class="adm-alert adm-alert-success"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
    <div class="adm-alert adm-alert-error"><?= e($flashError) ?></div>
<?php endif; ?>

<div class="adm-card">
    <form method="post" action="doctor.php" enctype="multipart/form-data" class="adm-form-grid">
        <?= csrf_field() ?>

        <div class="adm-field">
            <label for="doctor_name">Doctor Name *</label>
            <input class="adm-input" type="text" id="doctor_name" name="doctor_name" required value="<?= e($doctor['doctor_name']) ?>">
        </div>

        <div class="adm-field">
            <label for="role_title">Role / Subtitle</label>
            <input class="adm-input" type="text" id="role_title" name="role_title" value="<?= e($doctor['role_title']) ?>">
        </div>

        <div class="adm-field">
            <label for="qualifications">Qualifications (e.g. BDS, MDS)</label>
            <input class="adm-input" type="text" id="qualifications" name="qualifications" value="<?= e($doctor['qualifications']) ?>">
        </div>

        <div class="adm-field">
            <label for="specialization">Practice Focus / Specialization</label>
            <input class="adm-input" type="text" id="specialization" name="specialization" value="<?= e($doctor['specialization']) ?>">
        </div>

        <div class="adm-field adm-field-full">
            <label for="bio">Profile Biography *</label>
            <textarea class="adm-textarea" id="bio" name="bio" style="min-height: 140px;" required><?= e($doctor['bio']) ?></textarea>
        </div>

        <div class="adm-field adm-field-full">
            <label for="doctor_photo">Genuine Doctor Portrait (JPG/PNG/WebP, max 5MB)</label>
            <input class="adm-input" type="file" id="doctor_photo" name="doctor_photo" accept="image/jpeg,image/png,image/webp">
            <?php if (!empty($doctor['photo_path'])): ?>
                <div style="margin-top: 0.75rem;">
                    <img src="../<?= e($doctor['photo_path']) ?>" alt="Doctor portrait" style="width: 120px; border-radius: 8px;">
                </div>
            <?php endif; ?>
        </div>

        <div class="adm-field-full">
            <button type="submit" class="adm-btn adm-btn-primary">Save Doctor Profile</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
