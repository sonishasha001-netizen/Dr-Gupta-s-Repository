<?php
$currentPage = 'about';
$pageTitle   = "About Us | Dr. Gupta's Dental Clinic";
$pageDesc    = "Learn about the care philosophy and patient-centered dental environment at Dr. Gupta's Dental Clinic in Kalindipuram, Prayagraj.";

require_once __DIR__ . '/includes/header.php';

$contents = get_page_contents();
$hours    = get_opening_hours();
?>

<section class="page-banner">
    <div class="ambient-orb ambient-orb-blue" style="top: -90px; right: -80px;" data-parallax="0.04" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">About The Clinic</span>
        <h1 class="page-banner-title">Thoughtful Oral Care In A Calm, Welcoming Setting.</h1>
        <p class="section-lead"><?= e($contents['about_intro']) ?></p>
    </div>
</section>

<div class="section-wave" aria-hidden="true" style="background: var(--bg-secondary);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C420,44 1020,0 1440,26 L1440,44 L0,44 Z" fill="var(--bg-primary)"/>
    </svg>
</div>

<section class="section">
    <div class="ambient-orb ambient-orb-champagne" style="top: 10%; left: -110px;" data-parallax="-0.04" aria-hidden="true"></div>
    <div class="container editorial-split">
        <div class="studio-layered-frame" data-reveal>
            <img src="assets/images/clinic-suite.jpg" alt="Calm sunlit dental care atmosphere" loading="lazy">
            <div class="studio-caption-overlay">
                <div>
                    <div class="studio-caption-title">Patient-First Environment</div>
                    <div class="studio-caption-sub">Kalindipuram · Prayagraj, Uttar Pradesh</div>
                </div>
                <span class="studio-caption-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="editorial-copy" data-reveal>
            <span class="eyebrow">Our Philosophy</span>
            <h2 class="section-title">Clear Explanations Before Every Step.</h2>
            <p><?= e($contents['about_philosophy']) ?></p>
            <p>
                Whether you are visiting for a routine checkup, tooth discomfort, restorative care, or aesthetic alignment, our focus remains consistent: unhurried listening, respectful care, and practical guidance tailored to your comfort.
            </p>
            <div class="hero-cta-row" style="margin-top: 1.5rem; margin-bottom: 0;">
                <a href="doctor.php" class="btn btn-primary">View Doctor Profile</a>
                <a href="treatments.php" class="btn btn-outline">Explore Treatments</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-header-row" data-reveal>
            <div>
                <span class="eyebrow">Patient Experience</span>
                <h2 class="section-title">What Guides Every Appointment.</h2>
            </div>
        </div>

        <div class="treatment-index-list">
            <div class="treatment-index-row" data-reveal>
                <div class="treatment-index-num tabular-nums">01.</div>
                <div><h3 class="treatment-index-title">Patient-Focused Consultations</h3></div>
                <p class="treatment-index-desc">Every visit begins with understanding your symptoms, questions, and comfort preferences before recommending next steps.</p>
                <span class="treatment-index-link">Care Standard</span>
            </div>
            <div class="treatment-index-row" data-reveal>
                <div class="treatment-index-num tabular-nums">02.</div>
                <div><h3 class="treatment-index-title">Transparent Guidance</h3></div>
                <p class="treatment-index-desc">Clinical findings and suitable treatment pathways are discussed clearly in plain language without pressure.</p>
                <span class="treatment-index-link">Clarity First</span>
            </div>
            <div class="treatment-index-row" data-reveal>
                <div class="treatment-index-num tabular-nums">03.</div>
                <div><h3 class="treatment-index-title">Accessible Neighbourhood Hours</h3></div>
                <p class="treatment-index-desc">Open Monday through Saturday until 9:00 PM and Sunday mornings in Kalindipuram, Prayagraj to accommodate working schedules.</p>
                <a href="contact.php#book" class="treatment-index-link">Book Visit &rarr;</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
