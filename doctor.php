<?php
$currentPage = 'doctor';
$pageTitle   = "Doctor Profile | Dr. Gupta's Dental Clinic";
$pageDesc    = "Meet the dental practice profile for Dr. Gupta's Dental Clinic in Kalindipuram, Prayagraj.";

require_once __DIR__ . '/includes/header.php';

$doctor = get_doctor_profile();
?>

<section class="page-banner">
    <div class="ambient-orb ambient-orb-blue" style="top: -90px; right: -80px;" data-parallax="0.04" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">Dentist Profile</span>
        <h1 class="page-banner-title"><?= e($doctor['doctor_name']) ?></h1>
        <p class="section-lead"><?= e($doctor['role_title']) ?></p>
    </div>
</section>

<div class="section-wave" aria-hidden="true" style="background: var(--bg-secondary);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C420,44 1020,0 1440,26 L1440,44 L0,44 Z" fill="var(--bg-primary)"/>
    </svg>
</div>

<section class="section">
    <div class="ambient-orb ambient-orb-champagne" style="bottom: -100px; left: -120px;" data-parallax="-0.04" aria-hidden="true"></div>
    <div class="container doctor-profile-grid">
        <?php
        $portraitSrc = !empty($doctor['photo_path']) ? $doctor['photo_path'] : 'assets/images/doctor-portrait.jpg';
        ?>
        <div class="doctor-portrait-frame has-photo" data-reveal>
            <img src="<?= e($portraitSrc) ?>" alt="<?= e($doctor['doctor_name']) ?> — <?= e($clinic['clinic_name']) ?>">
        </div>

        <div data-reveal>
            <span class="eyebrow">Clinical Practice</span>
            <h2 class="section-title">Dedicated To Attentive, Patient-First Care.</h2>
            <p class="section-lead" style="margin-bottom: 1.5rem;">
                <?= nl2br(e($doctor['bio'])) ?>
            </p>

            <div class="doctor-info-list">
                <div class="doctor-info-row">
                    <div class="doctor-info-label">Practice Name</div>
                    <div><?= e($clinic['clinic_name']) ?></div>
                </div>
                <?php if (!empty($doctor['qualifications'])): ?>
                    <div class="doctor-info-row">
                        <div class="doctor-info-label">Qualifications</div>
                        <div><?= e($doctor['qualifications']) ?></div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($doctor['specialization'])): ?>
                    <div class="doctor-info-row">
                        <div class="doctor-info-label">Focus</div>
                        <div><?= e($doctor['specialization']) ?></div>
                    </div>
                <?php endif; ?>
                <div class="doctor-info-row">
                    <div class="doctor-info-label">Location</div>
                    <div><?= e($clinic['address']) ?></div>
                </div>
                <div class="doctor-info-row">
                    <div class="doctor-info-label">Consultation Desk</div>
                    <div class="tabular-nums"><a href="tel:<?= e(tel_href($clinic['phone'])) ?>"><?= e($clinic['phone']) ?></a></div>
                </div>
            </div>

            <div class="hero-cta-row" style="margin-top: 2rem; margin-bottom: 0;">
                <a href="contact.php#book" class="btn btn-primary">Book A Consultation</a>
                <a href="treatments.php" class="btn btn-outline">Explore Treatments</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
