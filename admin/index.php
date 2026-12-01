<?php
$adminPage  = 'dashboard';
$adminTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = get_db();
$counts = ['pending' => 0, 'contacted' => 0, 'completed' => 0, 'treatments' => 0, 'gallery' => 0];
$recentAppointments = [];

if ($pdo) {
    $counts['pending']    = (int) $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
    $counts['contacted']  = (int) $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'contacted'")->fetchColumn();
    $counts['completed']  = (int) $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'completed'")->fetchColumn();
    $counts['treatments'] = (int) $pdo->query("SELECT COUNT(*) FROM treatments")->fetchColumn();
    $counts['gallery']    = (int) $pdo->query("SELECT COUNT(*) FROM gallery_images")->fetchColumn();

    $recentAppointments = $pdo->query(
        'SELECT id, patient_name, phone, preferred_date, preferred_time, treatment, status, created_at
         FROM appointments ORDER BY created_at DESC LIMIT 8'
    )->fetchAll();
}
?>

<div class="adm-stats">
    <div class="adm-card">
        <div class="adm-stat-num"><?= $counts['pending'] ?></div>
        <div class="adm-stat-label">Pending Enquiries</div>
    </div>
    <div class="adm-card">
        <div class="adm-stat-num"><?= $counts['contacted'] ?></div>
        <div class="adm-stat-label">Contacted Patients</div>
    </div>
    <div class="adm-card">
        <div class="adm-stat-num"><?= $counts['completed'] ?></div>
        <div class="adm-stat-label">Completed Visits</div>
    </div>
    <div class="adm-card">
        <div class="adm-stat-num"><?= $counts['treatments'] ?></div>
        <div class="adm-stat-label">Treatments Listed</div>
    </div>
    <div class="adm-card">
        <div class="adm-stat-num"><?= $counts['gallery'] ?></div>
        <div class="adm-stat-label">Gallery Photos</div>
    </div>
</div>

<div class="adm-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0; font-size: 1.15rem;">Recent Appointment Enquiries</h2>
        <a href="appointments.php" class="adm-btn adm-btn-outline">Manage All</a>
    </div>

    <?php if (empty($recentAppointments)): ?>
        <p style="color: var(--adm-muted); margin: 0;">No appointment enquiries submitted yet.</p>
    <?php else: ?>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Phone</th>
                        <th>Preferred Slot</th>
                        <th>Treatment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentAppointments as $row): ?>
                        <tr>
                            <td><?= e($row['patient_name']) ?></td>
                            <td><?= e($row['phone']) ?></td>
                            <td><?= e($row['preferred_date']) ?> · <?= e($row['preferred_time']) ?></td>
                            <td><?= e($row['treatment']) ?></td>
                            <td><span class="adm-status adm-status-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
