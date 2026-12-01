<?php
require_once __DIR__ . '/includes/functions.php';
init_secure_session();

$clinic     = get_clinic_settings();
$hours      = get_opening_hours();
$treatments = get_treatments(true);
$contents   = get_page_contents();

$errors      = [];
$successMsg  = '';
$selectedTreatment = trim((string) ($_GET['treatment'] ?? ''));

$formData = [
    'patient_name'   => '',
    'phone'          => '',
    'preferred_date' => date('Y-m-d'),
    'preferred_time' => '',
    'treatment'      => $selectedTreatment,
    'message'        => '',
];

if (!empty($_SESSION['appointment_flash_success'])) {
    $successMsg = $_SESSION['appointment_flash_success'];
    unset($_SESSION['appointment_flash_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    $honeypot = trim((string) ($_POST['website_url'] ?? ''));

    $formData['patient_name']   = trim((string) ($_POST['patient_name'] ?? ''));
    $formData['phone']          = trim((string) ($_POST['phone'] ?? ''));
    $formData['preferred_date'] = trim((string) ($_POST['preferred_date'] ?? ''));
    $formData['preferred_time'] = trim((string) ($_POST['preferred_time'] ?? ''));
    $formData['treatment']      = trim((string) ($_POST['treatment'] ?? ''));
    $formData['message']        = trim((string) ($_POST['message'] ?? ''));

    if (!verify_csrf($csrf)) {
        $errors[] = 'Your session expired. Please refresh the page and submit your enquiry again.';
    } elseif ($honeypot !== '') {
        $errors[] = 'Unable to verify form submission.';
    }

    if (mb_strlen($formData['patient_name']) < 2 || mb_strlen($formData['patient_name']) > 120) {
        $errors[] = 'Please enter the patient\'s full name (2 to 120 characters).';
    }

    if (!validate_phone($formData['phone'])) {
        $errors[] = 'Please enter a valid 10-digit mobile or landline phone number.';
    }

    if (!validate_future_or_today_date($formData['preferred_date'])) {
        $errors[] = 'Please choose today or an upcoming date for your preferred appointment.';
    }

    $allowedTimes = [
        '10:00 AM – 12:00 PM',
        '12:00 PM – 2:00 PM',
        '2:00 PM – 5:00 PM',
        '5:00 PM – 7:00 PM',
        '7:00 PM – 9:00 PM',
    ];
    if (!in_array($formData['preferred_time'], $allowedTimes, true)) {
        $errors[] = 'Please select a preferred time window.';
    }

    if (mb_strlen($formData['treatment']) < 2 || mb_strlen($formData['treatment']) > 120) {
        $errors[] = 'Please select a treatment or reason for your visit.';
    }

    if (mb_strlen($formData['message']) > 1500) {
        $errors[] = 'Optional notes must be 1,500 characters or fewer.';
    }

    if (empty($errors)) {
        $pdo = get_db();
        if (!$pdo) {
            $errors[] = 'Appointment database is temporarily unavailable. Please call ' . $clinic['phone'] . ' or message us on WhatsApp.';
        } else {
            $submissionHash = hash(
                'sha256',
                strtolower($formData['patient_name']) . '|' .
                preg_replace('/\D+/', '', $formData['phone']) . '|' .
                $formData['preferred_date'] . '|' .
                $formData['preferred_time'] . '|' .
                $formData['treatment']
            );

            try {
                // Prevent accidental duplicate submission within 15 minutes
                $dupStmt = $pdo->prepare(
                    'SELECT id FROM appointments WHERE submission_hash = :hash AND created_at >= (NOW() - INTERVAL 15 MINUTE) LIMIT 1'
                );
                $dupStmt->execute([':hash' => $submissionHash]);

                if ($dupStmt->fetch()) {
                    $errors[] = 'A matching enquiry was already received moments ago. Our clinic team will contact you shortly.';
                } else {
                    $insStmt = $pdo->prepare(
                        'INSERT INTO appointments (patient_name, phone, preferred_date, preferred_time, treatment, message, status, submission_hash)
                         VALUES (:patient_name, :phone, :preferred_date, :preferred_time, :treatment, :message, :status, :submission_hash)'
                    );
                    $insStmt->execute([
                        ':patient_name'    => $formData['patient_name'],
                        ':phone'           => $formData['phone'],
                        ':preferred_date'  => $formData['preferred_date'],
                        ':preferred_time'  => $formData['preferred_time'],
                        ':treatment'       => $formData['treatment'],
                        ':message'         => $formData['message'],
                        ':status'          => 'pending',
                        ':submission_hash' => $submissionHash,
                    ]);

                    $_SESSION['appointment_flash_success'] =
                        'Thank you, ' . $formData['patient_name'] . '. Your appointment enquiry for ' . $formData['preferred_date'] . ' (' . $formData['preferred_time'] . ') has been received. Please note this is an enquiry — our reception desk will call or WhatsApp you to confirm availability.';
                    header('Location: contact.php#book');
                    exit;
                }
            } catch (PDOException $ex) {
                error_log('Appointment insert error: ' . $ex->getMessage());
                $errors[] = 'We could not save your enquiry right now. Please call us directly on ' . $clinic['phone'] . '.';
            }
        }
    }
}

$currentPage = 'contact';
$pageTitle   = "Contact & Appointment | Dr. Gupta's Dental Clinic";
$pageDesc    = "Visit or send an appointment enquiry to Dr. Gupta's Dental Clinic, Shop No. 1 (Basement), Haaji Aftab Market, Kalindipuram, Prayagraj. Phone: 085659 09989.";

require_once __DIR__ . '/includes/header.php';

$waUrl = 'https://wa.me/' . rawurlencode($clinic['whatsapp_number']) . '?text=' . rawurlencode("Hello, I would like to enquire about a dental appointment at " . $clinic['clinic_name'] . ".");
$mapEmbedSrc = 'https://maps.google.com/maps?q=' . urlencode($clinic['google_maps_embed_query']) . '&t=&z=16&ie=UTF8&iwloc=&output=embed';
?>

<section class="page-banner">
    <div class="ambient-orb ambient-orb-blue" style="top: -90px; right: -80px;" data-parallax="0.04" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">Contact &amp; Appointment</span>
        <h1 class="page-banner-title">Visit Our Kalindipuram Clinic Or Send An Enquiry.</h1>
        <p class="section-lead"><?= e($contents['contact_intro']) ?></p>
    </div>
</section>

<div class="section-wave" aria-hidden="true" style="background: var(--bg-secondary);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C420,44 1020,0 1440,26 L1440,44 L0,44 Z" fill="var(--bg-primary)"/>
    </svg>
</div>

<section class="section" id="book">
    <div class="ambient-orb ambient-orb-champagne" style="bottom: -80px; right: -120px;" data-parallax="-0.04" aria-hidden="true"></div>
    <div class="container contact-layout">
        <!-- Clinic Details Column -->
        <div class="contact-panel" data-reveal>
            <div class="contact-clinic-preview">
                <img src="assets/images/clinic-reception.jpg" alt="Reception and waiting lounge at Dr. Gupta's Dental Clinic" loading="lazy">
            </div>
            <span class="eyebrow">Clinic Information</span>
            <h2 style="font-size: 1.9rem; margin-bottom: 1.5rem;"><?= e($clinic['clinic_name']) ?></h2>

            <div class="visit-detail-item">
                <div class="visit-detail-label">Address</div>
                <div><?= e($clinic['address']) ?></div>
            </div>

            <div class="visit-detail-item">
                <div class="visit-detail-label">Phone Number</div>
                <div class="tabular-nums">
                    <a href="tel:<?= e(tel_href($clinic['phone'])) ?>" style="font-size: 1.15rem; font-weight: 600;">
                        <?= e($clinic['phone']) ?>
                    </a>
                </div>
            </div>

            <div class="visit-detail-item">
                <div class="visit-detail-label">Opening Hours</div>
                <table class="hours-table">
                    <tbody>
                        <?php foreach ($hours as $row): ?>
                            <tr>
                                <td><?= e($row['day_name']) ?></td>
                                <td class="tabular-nums"><?= $row['is_closed'] ? 'Closed' : e($row['hours_text']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="hero-cta-row" style="margin-top: 1.75rem; margin-bottom: 0;">
                <a href="<?= e($clinic['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                    Get Directions
                </a>
                <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    WhatsApp Enquiry
                </a>
            </div>
        </div>

        <!-- Appointment Enquiry Form Column -->
        <div class="contact-panel" data-reveal>
            <span class="eyebrow">Appointment Enquiry</span>
            <h2 style="font-size: 1.9rem; margin-bottom: 0.75rem;">Request A Consultation Slot</h2>
            <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                Submitting this form registers an appointment request. Clinic staff will reach out to confirm your time.
            </p>

            <?php if ($successMsg !== ''): ?>
                <div class="alert alert-success" role="status">
                    <?= e($successMsg) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <ul style="margin: 0; padding-left: 1.2rem;">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="contact.php#book" class="form-grid" novalidate>
                <?= csrf_field() ?>
                <div style="position: absolute; left: -9999px;" aria-hidden="true">
                    <label for="website_url">Website</label>
                    <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-field">
                    <label class="form-label" for="patient_name">Patient Name *</label>
                    <input class="form-input" type="text" id="patient_name" name="patient_name" required maxlength="120"
                           placeholder="Full name" value="<?= e($formData['patient_name']) ?>">
                </div>

                <div class="form-field">
                    <label class="form-label" for="phone">Phone Number *</label>
                    <input class="form-input tabular-nums" type="tel" id="phone" name="phone" required maxlength="20"
                           placeholder="e.g. 085659 09989" value="<?= e($formData['phone']) ?>">
                </div>

                <div class="form-field">
                    <label class="form-label" for="preferred_date">Preferred Date *</label>
                    <input class="form-input tabular-nums" type="date" id="preferred_date" name="preferred_date" required
                           min="<?= date('Y-m-d') ?>" value="<?= e($formData['preferred_date']) ?>">
                </div>

                <div class="form-field">
                    <label class="form-label" for="preferred_time">Preferred Time *</label>
                    <select class="form-select" id="preferred_time" name="preferred_time" required>
                        <option value="">Select a time window</option>
                        <?php
                        $timeSlots = [
                            '10:00 AM – 12:00 PM',
                            '12:00 PM – 2:00 PM',
                            '2:00 PM – 5:00 PM',
                            '5:00 PM – 7:00 PM',
                            '7:00 PM – 9:00 PM',
                        ];
                        foreach ($timeSlots as $slot):
                        ?>
                            <option value="<?= e($slot) ?>" <?= $formData['preferred_time'] === $slot ? 'selected' : '' ?>>
                                <?= e($slot) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-field form-field-full">
                    <label class="form-label" for="treatment">Treatment / Reason For Visit *</label>
                    <select class="form-select" id="treatment" name="treatment" required>
                        <option value="">Select Treatment Or Reason</option>
                        <option value="General Dental Consultation" <?= $formData['treatment'] === 'General Dental Consultation' ? 'selected' : '' ?>>
                            General Dental Consultation
                        </option>
                        <?php foreach ($treatments as $item): ?>
                            <option value="<?= e($item['title']) ?>" <?= $formData['treatment'] === $item['title'] ? 'selected' : '' ?>>
                                <?= e($item['title']) ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="Other Dental Enquiry" <?= $formData['treatment'] === 'Other Dental Enquiry' ? 'selected' : '' ?>>
                            Other Dental Enquiry
                        </option>
                    </select>
                </div>

                <div class="form-field form-field-full">
                    <label class="form-label" for="message">Optional Message</label>
                    <textarea class="form-textarea" id="message" name="message" maxlength="1500"
                              placeholder="Share any symptoms, preferred callback time, or questions (optional)"><?= e($formData['message']) ?></textarea>
                </div>

                <div class="form-field form-field-full">
                    <button type="submit" class="btn btn-primary btn-full">Submit Appointment Enquiry</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="map-frame-wrap" data-reveal>
            <iframe
                title="Google Map Location for Dr. Gupta's Dental Clinic, Kalindipuram, Prayagraj"
                src="<?= e($mapEmbedSrc) ?>"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
