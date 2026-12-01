<?php
$adminPage  = 'appointments';
$adminTitle = 'Appointment Enquiries';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = get_db();
$flashSuccess = '';
$flashError   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $flashError = 'Invalid security token. Please refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';
        $id     = (int) ($_POST['id'] ?? 0);

        if ($action === 'update_status' && $id > 0) {
            $status = $_POST['status'] ?? 'pending';
            $notes  = trim((string) ($_POST['admin_notes'] ?? ''));
            if (in_array($status, ['pending', 'contacted', 'completed'], true)) {
                $stmt = $pdo->prepare('UPDATE appointments SET status = :s, admin_notes = :n WHERE id = :id');
                $stmt->execute([':s' => $status, ':n' => $notes, ':id' => $id]);
                $flashSuccess = 'Appointment enquiry #' . $id . ' updated.';
            }
        } elseif ($action === 'delete' && $id > 0) {
            $stmt = $pdo->prepare('DELETE FROM appointments WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $flashSuccess = 'Appointment enquiry #' . $id . ' deleted.';
        }
    }
}

$filterStatus = $_GET['status'] ?? 'all';
$searchQuery  = trim((string) ($_GET['q'] ?? ''));

$appointments = [];
if ($pdo) {
    $sql = 'SELECT * FROM appointments WHERE 1=1';
    $params = [];

    if (in_array($filterStatus, ['pending', 'contacted', 'completed'], true)) {
        $sql .= ' AND status = :status';
        $params[':status'] = $filterStatus;
    }

    if ($searchQuery !== '') {
        $sql .= ' AND (patient_name LIKE :q1 OR phone LIKE :q2 OR treatment LIKE :q3)';
        $like = '%' . $searchQuery . '%';
        $params[':q1'] = $like;
        $params[':q2'] = $like;
        $params[':q3'] = $like;
    }

    $sql .= ' ORDER BY created_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll();
}
?>

<?php if ($flashSuccess !== ''): ?>
    <div class="adm-alert adm-alert-success"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
    <div class="adm-alert adm-alert-error"><?= e($flashError) ?></div>
<?php endif; ?>

<div class="adm-card">
    <form method="get" action="appointments.php" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
        <select name="status" class="adm-select" style="width: auto; min-width: 160px;">
            <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
            <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="contacted" <?= $filterStatus === 'contacted' ? 'selected' : '' ?>>Contacted</option>
            <option value="completed" <?= $filterStatus === 'completed' ? 'selected' : '' ?>>Completed</option>
        </select>
        <input type="search" name="q" class="adm-input" style="width: auto; min-width: 240px;"
               placeholder="Search name, phone, treatment" value="<?= e($searchQuery) ?>">
        <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
        <a href="appointments.php" class="adm-btn adm-btn-outline">Reset</a>
    </form>
</div>

<div class="adm-card">
    <?php if (empty($appointments)): ?>
        <p style="color: var(--adm-muted); margin: 0;">No appointment enquiries match this filter.</p>
    <?php else: ?>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient &amp; Contact</th>
                        <th>Preferred Date &amp; Time</th>
                        <th>Treatment &amp; Message</th>
                        <th>Status &amp; Notes</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $row): ?>
                        <tr>
                            <td>#<?= (int) $row['id'] ?></td>
                            <td>
                                <strong><?= e($row['patient_name']) ?></strong><br>
                                <a href="tel:<?= e(tel_href($row['phone'])) ?>" style="color: var(--adm-cyan);"><?= e($row['phone']) ?></a><br>
                                <small style="color: var(--adm-muted);"><?= e($row['created_at']) ?></small>
                            </td>
                            <td>
                                <strong><?= e($row['preferred_date']) ?></strong><br>
                                <span><?= e($row['preferred_time']) ?></span>
                            </td>
                            <td>
                                <strong><?= e($row['treatment']) ?></strong><br>
                                <?php if (!empty($row['message'])): ?>
                                    <div style="color: var(--adm-muted); margin-top: 0.3rem; max-width: 280px;">
                                        <?= nl2br(e($row['message'])) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="post" action="appointments.php" style="display: flex; flex-direction: column; gap: 0.45rem; min-width: 210px;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <select name="status" class="adm-select">
                                        <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="contacted" <?= $row['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                                        <option value="completed" <?= $row['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                    </select>
                                    <input type="text" name="admin_notes" class="adm-input" placeholder="Staff note"
                                           value="<?= e($row['admin_notes'] ?? '') ?>">
                                    <button type="submit" class="adm-btn adm-btn-primary">Save</button>
                                </form>
                            </td>
                            <td>
                                <form method="post" action="appointments.php" onsubmit="return confirm('Delete this appointment enquiry permanently?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="adm-btn adm-btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
