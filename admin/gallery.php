<?php
$adminPage  = 'gallery';
$adminTitle = 'Manage Gallery';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = get_db();
$flashSuccess = '';
$flashError   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $flashError = 'Invalid security token.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'upload') {
            $title    = trim((string) ($_POST['title'] ?? ''));
            $category = trim((string) ($_POST['category'] ?? 'Clinic'));
            $caption  = trim((string) ($_POST['caption'] ?? ''));
            $order    = (int) ($_POST['display_order'] ?? 0);

            if ($title === '') {
                $flashError = 'Please enter an image title.';
            } elseif (empty($_FILES['gallery_image']['name'])) {
                $flashError = 'Please choose an image file to upload.';
            } else {
                $upload = handle_secure_image_upload($_FILES['gallery_image'], 'gallery');
                if (!$upload['ok']) {
                    $flashError = $upload['error'];
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO gallery_images (title, category, caption, image_path, display_order)
                         VALUES (:title, :category, :caption, :path, :ord)'
                    );
                    $stmt->execute([
                        ':title'    => $title,
                        ':category' => $category ?: 'Clinic',
                        ':caption'  => $caption,
                        ':path'     => $upload['path'],
                        ':ord'      => $order,
                    ]);
                    $flashSuccess = 'Image uploaded and added to gallery.';
                }
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('SELECT image_path FROM gallery_images WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $path = $stmt->fetchColumn();
                delete_uploaded_file($path ? (string) $path : null);

                $pdo->prepare('DELETE FROM gallery_images WHERE id = :id')->execute([':id' => $id]);
                $flashSuccess = 'Gallery image removed.';
            }
        }
    }
}

$images = get_gallery_images();
?>

<?php if ($flashSuccess !== ''): ?>
    <div class="adm-alert adm-alert-success"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
    <div class="adm-alert adm-alert-error"><?= e($flashError) ?></div>
<?php endif; ?>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;">Upload New Gallery Image</h2>
    <form method="post" action="gallery.php" enctype="multipart/form-data" class="adm-form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="upload">

        <div class="adm-field">
            <label for="title">Image Title *</label>
            <input class="adm-input" type="text" id="title" name="title" required placeholder="e.g. Treatment Suite">
        </div>

        <div class="adm-field">
            <label for="category">Category</label>
            <input class="adm-input" type="text" id="category" name="category" value="Clinic Care" placeholder="Clinic Care">
        </div>

        <div class="adm-field">
            <label for="gallery_image">Image File (JPG/PNG/WebP, max 5MB) *</label>
            <input class="adm-input" type="file" id="gallery_image" name="gallery_image" required accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="adm-field">
            <label for="display_order">Display Order</label>
            <input class="adm-input" type="number" id="display_order" name="display_order" value="0">
        </div>

        <div class="adm-field adm-field-full">
            <label for="caption">Caption (Optional)</label>
            <input class="adm-input" type="text" id="caption" name="caption" placeholder="Short description displayed beneath the photo">
        </div>

        <div class="adm-field-full">
            <button type="submit" class="adm-btn adm-btn-primary">Upload to Gallery</button>
        </div>
    </form>
</div>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;">Current Gallery Images</h2>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Title &amp; Caption</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($images as $img): ?>
                    <tr>
                        <td>
                            <img src="../<?= e($img['image_path']) ?>" alt="<?= e($img['title']) ?>"
                                 style="width: 92px; height: 64px; object-fit: cover; border-radius: 6px;">
                        </td>
                        <td>
                            <strong><?= e($img['title']) ?></strong><br>
                            <small style="color: var(--adm-muted);"><?= e($img['caption'] ?? '') ?></small>
                        </td>
                        <td><?= e($img['category']) ?></td>
                        <td>
                            <form method="post" action="gallery.php" onsubmit="return confirm('Remove this image from gallery?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $img['id'] ?>">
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
