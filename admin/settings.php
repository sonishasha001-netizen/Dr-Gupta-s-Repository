<?php
$adminPage  = 'settings';
$adminTitle = 'Clinic Info, Hours & Content';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = get_db();
$flashSuccess = '';
$flashError   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $flashError = 'Invalid security token.';
    } else {
        $section = $_POST['section'] ?? '';

        if ($section === 'clinic') {
            $stmt = $pdo->prepare(
                'UPDATE clinic_settings
                 SET clinic_name = :name, phone = :phone, whatsapp_number = :wa,
                     address = :addr, google_profile_url = :gp, google_maps_embed_query = :mq,
                     google_rating = :rating, google_reviews_count = :reviews
                 WHERE id = 1'
            );
            $stmt->execute([
                ':name'    => trim((string) ($_POST['clinic_name'] ?? '')),
                ':phone'   => trim((string) ($_POST['phone'] ?? '')),
                ':wa'      => preg_replace('/\D+/', '', (string) ($_POST['whatsapp_number'] ?? '')),
                ':addr'    => trim((string) ($_POST['address'] ?? '')),
                ':gp'      => trim((string) ($_POST['google_profile_url'] ?? '')),
                ':mq'      => trim((string) ($_POST['google_maps_embed_query'] ?? '')),
                ':rating'  => trim((string) ($_POST['google_rating'] ?? '4.9')),
                ':reviews' => trim((string) ($_POST['google_reviews_count'] ?? '1,046')),
            ]);
            $flashSuccess = 'Clinic contact information updated.';
        } elseif ($section === 'hours') {
            $hoursInput = $_POST['hours'] ?? [];
            $closedInput = $_POST['is_closed'] ?? [];
            $stmt = $pdo->prepare('UPDATE opening_hours SET hours_text = :h, is_closed = :c WHERE id = :id');
            foreach ($hoursInput as $id => $text) {
                $stmt->execute([
                    ':h'  => trim((string) $text),
                    ':c'  => isset($closedInput[$id]) ? 1 : 0,
                    ':id' => (int) $id,
                ]);
            }
            $flashSuccess = 'Opening hours updated.';
        } elseif ($section === 'contents') {
            $contentInput = $_POST['content'] ?? [];
            $stmt = $pdo->prepare('UPDATE page_contents SET content_value = :val WHERE content_key = :k');
            foreach ($contentInput as $key => $val) {
                $stmt->execute([':val' => trim((string) $val), ':k' => (string) $key]);
            }
            $flashSuccess = 'Website copy updated.';
        }
    }
}

$clinic   = get_clinic_settings();
$hours    = get_opening_hours();
$contents = [];
if ($pdo) {
    $contents = $pdo->query('SELECT * FROM page_contents ORDER BY content_key ASC')->fetchAll();
}
?>

<?php if ($flashSuccess !== ''): ?>
    <div class="adm-alert adm-alert-success"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
    <div class="adm-alert adm-alert-error"><?= e($flashError) ?></div>
<?php endif; ?>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;">Clinic Information &amp; Google Profile</h2>
    <form method="post" action="settings.php" class="adm-form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="clinic">

        <div class="adm-field">
            <label for="clinic_name">Clinic Name</label>
            <input class="adm-input" type="text" id="clinic_name" name="clinic_name" required value="<?= e($clinic['clinic_name']) ?>">
        </div>

        <div class="adm-field">
            <label for="phone">Display Phone Number</label>
            <input class="adm-input" type="text" id="phone" name="phone" required value="<?= e($clinic['phone']) ?>">
        </div>

        <div class="adm-field">
            <label for="whatsapp_number">WhatsApp Number (Country code + digits, e.g. 918565909989)</label>
            <input class="adm-input" type="text" id="whatsapp_number" name="whatsapp_number" required value="<?= e($clinic['whatsapp_number']) ?>">
        </div>

        <div class="adm-field">
            <label for="google_profile_url">Google Business Profile URL</label>
            <input class="adm-input" type="url" id="google_profile_url" name="google_profile_url" required value="<?= e($clinic['google_profile_url']) ?>">
        </div>

        <div class="adm-field">
            <label for="google_rating">Google Rating</label>
            <input class="adm-input" type="text" id="google_rating" name="google_rating" value="<?= e($clinic['google_rating']) ?>">
        </div>

        <div class="adm-field">
            <label for="google_reviews_count">Google Reviews Count</label>
            <input class="adm-input" type="text" id="google_reviews_count" name="google_reviews_count" value="<?= e($clinic['google_reviews_count']) ?>">
        </div>

        <div class="adm-field adm-field-full">
            <label for="address">Full Clinic Address</label>
            <textarea class="adm-textarea" id="address" name="address" required><?= e($clinic['address']) ?></textarea>
        </div>

        <div class="adm-field adm-field-full">
            <label for="google_maps_embed_query">Google Maps Search Query</label>
            <input class="adm-input" type="text" id="google_maps_embed_query" name="google_maps_embed_query" value="<?= e($clinic['google_maps_embed_query']) ?>">
        </div>

        <div class="adm-field-full">
            <button type="submit" class="adm-btn adm-btn-primary">Save Clinic Info</button>
        </div>
    </form>
</div>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;">Opening Hours</h2>
    <form method="post" action="settings.php">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="hours">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Hours</th>
                        <th>Closed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hours as $h): ?>
                        <tr>
                            <td><strong><?= e($h['day_name']) ?></strong></td>
                            <td>
                                <input class="adm-input" type="text" name="hours[<?= (int) $h['id'] ?>]" value="<?= e($h['hours_text']) ?>">
                            </td>
                            <td>
                                <input type="checkbox" name="is_closed[<?= (int) $h['id'] ?>]" value="1" <?= !empty($h['is_closed']) ? 'checked' : '' ?>>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 1rem;">
            <button type="submit" class="adm-btn adm-btn-primary">Save Opening Hours</button>
        </div>
    </form>
</div>

<div class="adm-card">
    <h2 style="margin-top: 0; font-size: 1.15rem;">Editable Website Copy</h2>
    <form method="post" action="settings.php" style="display: flex; flex-direction: column; gap: 1rem;">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="contents">
        <?php foreach ($contents as $item): ?>
            <div class="adm-field">
                <label for="content_<?= e($item['content_key']) ?>"><?= e($item['content_label']) ?></label>
                <textarea class="adm-textarea" id="content_<?= e($item['content_key']) ?>"
                          name="content[<?= e($item['content_key']) ?>]"><?= e($item['content_value']) ?></textarea>
            </div>
        <?php endforeach; ?>
        <div>
            <button type="submit" class="adm-btn adm-btn-primary">Save Website Copy</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
