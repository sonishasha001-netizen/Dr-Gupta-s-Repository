<?php
$adminPage  = 'treatments';
$adminTitle = 'Manage Treatments';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = get_db();
$flashSuccess = '';
$flashError   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $flashError = 'Invalid security token.';
    } else {
        $action = $_POST['action'] ?? '';
        $id     = (int) ($_POST['id'] ?? 0);

        if ($action === 'save') {
            $title    = trim((string) ($_POST['title'] ?? ''));
            $category = trim((string) ($_POST['category'] ?? 'Dental Care'));
            $short    = trim((string) ($_POST['short_description'] ?? ''));
            $detail   = trim((string) ($_POST['detailed_description'] ?? ''));
            $illus    = trim((string) ($_POST['illustration_key'] ?? 'general'));
            $order    = (int) ($_POST['display_order'] ?? 0);
            $active   = isset($_POST['is_active']) ? 1 : 0;

            if ($title === '' || $short === '' || $detail === '') {
                $flashError = 'Title, short summary, and detailed explanation are required.';
            } else {
                $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
                if ($slug === '') {
                    $slug = 'treatment-' . time();
                }

                $uploadedPath = null;
                if (!empty($_FILES['image_file']['name'])) {
                    $upload = handle_secure_image_upload($_FILES['image_file'], 'treatments');
                    if (!$upload['ok']) {
                        $flashError = $upload['error'];
                    } else {
                        $uploadedPath = $upload['path'];
                    }
                }

                if ($flashError === '') {
                    if ($id > 0) {
                        if ($uploadedPath !== null) {
                            $oldStmt = $pdo->prepare('SELECT image_path FROM treatments WHERE id = :id');
                            $oldStmt->execute([':id' => $id]);
                            $oldPath = $oldStmt->fetchColumn();
                            delete_uploaded_file($oldPath ? (string) $oldPath : null);
                        }

                        $sql = 'UPDATE treatments
                                SET title = :title, category = :category, short_description = :short,
                                    detailed_description = :detail, illustration_key = :illus,
                                    display_order = :ord, is_active = :active';
                        $params = [
                            ':title'    => $title,
                            ':category' => $category,
                            ':short'    => $short,
                            ':detail'   => $detail,
                            ':illus'    => $illus,
                            ':ord'      => $order,
                            ':active'   => $active,
                            ':id'       => $id,
                        ];
                        if ($uploadedPath !== null) {
                            $sql .= ', image_path = :img';
                            $params[':img'] = $uploadedPath;
                        }
                        $sql .= ' WHERE id = :id';
                        $pdo->prepare($sql)->execute($params);
                        $flashSuccess = 'Treatment updated.';
                    } else {
                        $stmt = $pdo->prepare(
                            'INSERT INTO treatments (slug, title, category, short_description, detailed_description, image_path, illustration_key, display_order, is_active)
                             VALUES (:slug, :title, :category, :short, :detail, :img, :illus, :ord, :active)'
                        );
                        $stmt->execute([
                            ':slug'     => $slug . '-' . substr(bin2hex(random_bytes(2)), 0, 4),
                            ':title'    => $title,
                            ':category' => $category,
                            ':short'    => $short,
                            ':detail'   => $detail,
                            ':img'      => $uploadedPath,
                            ':illus'    => $illus,
                            ':ord'      => $order,
                            ':active'   => $active,
                        ]);
                        $flashSuccess = 'New treatment added.';
                    }
                }
            }
        } elseif ($action === 'delete' && $id > 0) {
            $oldStmt = $pdo->prepare('SELECT image_path FROM treatments WHERE id = :id');
            $oldStmt->execute([':id' => $id]);
            $oldPath = $oldStmt->fetchColumn();
            delete_uploaded_file($oldPath ? (string) $oldPath : null);

            $pdo->prepare('DELETE FROM treatments WHERE id = :id')->execute([':id' => $id]);
            $flashSuccess = 'Treatment removed.';
        }
    }
}

$treatments = get_treatments(false);
$editId = (int) ($_GET['edit'] ?? 0);
$editing = null;
foreach ($treatments as $t) {
    if ((int) $t['id'] === $editId) {
        $editing = $t;
        break;
    }
}
?>

<?php if ($flashSuccess !== ''): ?>
    <div class="adm-alert adm-alert-success"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
    <div class="adm-alert adm-alert-error"><?= e($flashError) ?></div>
<?php endif; ?>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;"><?= $editing ? 'Edit Treatment' : 'Add Treatment' ?></h2>
    <form method="post" action="treatments.php" enctype="multipart/form-data" class="adm-form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : 0 ?>">

        <div class="adm-field">
            <label for="title">Treatment Title *</label>
            <input class="adm-input" type="text" id="title" name="title" required value="<?= e($editing['title'] ?? '') ?>">
        </div>

        <div class="adm-field">
            <label for="category">Category</label>
            <input class="adm-input" type="text" id="category" name="category" value="<?= e($editing['category'] ?? 'Dental Care') ?>">
        </div>

        <div class="adm-field">
            <label for="illustration_key">Diagram Style (when no image uploaded)</label>
            <select class="adm-select" id="illustration_key" name="illustration_key">
                <?php
                $keys = ['rct' => 'Root Canal', 'implant' => 'Dental Implant', 'crown' => 'Dental Crown', 'braces' => 'Braces', 'whitening' => 'Whitening', 'veneers' => 'Veneers', 'general' => 'General Dental'];
                $selKey = $editing['illustration_key'] ?? 'general';
                foreach ($keys as $k => $lbl):
                ?>
                    <option value="<?= e($k) ?>" <?= $selKey === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="adm-field">
            <label for="display_order">Display Order</label>
            <input class="adm-input" type="number" id="display_order" name="display_order" value="<?= (int) ($editing['display_order'] ?? 0) ?>">
        </div>

        <div class="adm-field adm-field-full">
            <label for="short_description">Short Summary *</label>
            <textarea class="adm-textarea" id="short_description" name="short_description" required><?= e($editing['short_description'] ?? '') ?></textarea>
        </div>

        <div class="adm-field adm-field-full">
            <label for="detailed_description">Detailed Patient Explanation *</label>
            <textarea class="adm-textarea" id="detailed_description" name="detailed_description" required><?= e($editing['detailed_description'] ?? '') ?></textarea>
        </div>

        <div class="adm-field">
            <label for="image_file">Optional Image (JPG/PNG/WebP, max 5MB)</label>
            <input class="adm-input" type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="adm-field" style="justify-content: center;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" <?= (!$editing || !empty($editing['is_active'])) ? 'checked' : '' ?>>
                Visible on public Treatments page
            </label>
        </div>

        <div class="adm-field-full" style="display: flex; gap: 0.75rem;">
            <button type="submit" class="adm-btn adm-btn-primary"><?= $editing ? 'Update Treatment' : 'Add Treatment' ?></button>
            <?php if ($editing): ?>
                <a href="treatments.php" class="adm-btn adm-btn-outline">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;">Existing Treatments</h2>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($treatments as $t): ?>
                    <tr>
                        <td><?= (int) $t['display_order'] ?></td>
                        <td><strong><?= e($t['title']) ?></strong></td>
                        <td><?= e($t['category']) ?></td>
                        <td><?= !empty($t['is_active']) ? 'Active' : 'Hidden' ?></td>
                        <td style="display: flex; gap: 0.5rem;">
                            <a href="treatments.php?edit=<?= (int) $t['id'] ?>" class="adm-btn adm-btn-outline">Edit</a>
                            <form method="post" action="treatments.php" onsubmit="return confirm('Delete this treatment?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                <button type="submit" class="adm-btn adm-btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
