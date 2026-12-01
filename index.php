<?php
$currentPage = 'home';
$pageTitle   = "Dr. Gupta's Dental Clinic | Kalindipuram, Prayagraj";
$pageDesc    = "A healthier smile starts here. Patient-centered dental care at Dr. Gupta's Dental Clinic in Kalindipuram, Prayagraj. Rated 4.9 stars across 1,046 Google reviews.";

require_once __DIR__ . '/includes/header.php';

$contents   = get_page_contents();
$treatments = get_treatments(true);
$hours      = get_opening_hours();
$waUrl      = 'https://wa.me/' . rawurlencode($clinic['whatsapp_number']) . '?text=' . rawurlencode("Hello, I would like to enquire about an appointment at " . $clinic['clinic_name'] . ".");
?>

<!-- 1. Luminous Layered Hero: Clean Dentist-Patient Photo Integrated Seamlessly into Ivory Canvas -->
<section class="hero-luminous">
    <div class="ambient-orb ambient-orb-blue" style="top: -120px; left: -100px;" data-parallax="0.06" aria-hidden="true"></div>
    <div class="ambient-orb ambient-orb-champagne" style="bottom: -140px; left: 26%;" data-parallax="-0.04" aria-hidden="true"></div>

    <div class="container hero-content-wrap">
        <div class="hero-seamless-media">
            <img src="assets/images/clinic-hero.jpg"
                 alt="Indian dentist gently consulting with a smiling female patient in a warm, sunlit dental suite">
        </div>
        <div class="hero-veil-left" aria-hidden="true"></div>
        <div class="hero-veil-bottom" aria-hidden="true"></div>

        <div class="hero-copy-block">
            <span class="eyebrow">Kalindipuram · Prayagraj</span>
            <h1 class="hero-title">
                A Healthier Smile <span class="display-italic">Starts Here.</span>
            </h1>
            <p class="hero-subtitle"><?= e($contents['hero_subheadline']) ?></p>

            <div class="hero-cta-row">
                <a href="contact.php#book" class="btn btn-primary btn-lg">Book An Appointment</a>
                <a href="treatments.php" class="btn btn-outline btn-lg">Explore Treatments</a>
            </div>

            <div class="hero-proof-line">
                <span class="tabular-nums"><strong><?= e($clinic['google_rating']) ?></strong></span>
                <span class="rating-stars" aria-label="4.9 out of 5 stars">★★★★★</span>
                <span class="hero-proof-sep" aria-hidden="true">|</span>
                <span class="tabular-nums"><?= e($clinic['google_reviews_count']) ?> Google Reviews</span>
                <span class="hero-proof-sep" aria-hidden="true">·</span>
                <a href="<?= e($clinic['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer" class="hero-proof-link">
                    Read Reviews On Google
                </a>
            </div>
        </div>

        <div class="hero-glass-note">
            <div class="hero-glass-label">Kalindipuram Clinic Hours</div>
            <div class="hero-glass-title tabular-nums">Mon–Sat: 10 AM – 9 PM</div>
            <div class="hero-glass-meta tabular-nums">Sunday: 10 AM – 2 PM · Haaji Aftab Market</div>
        </div>
    </div>
</section>

<!-- Smooth Curved Horizon Wave -->
<div class="section-wave" aria-hidden="true" style="background: var(--bg-primary);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C360,44 1080,0 1440,26 L1440,44 L0,44 Z" fill="var(--bg-pastel-wash)"/>
    </svg>
</div>

<!-- 2. Calm Clinic Environment & Care Storytelling -->
<section class="section section-pastel">
    <div class="ambient-orb ambient-orb-blue" style="top: -80px; right: -120px;" data-parallax="0.04" aria-hidden="true"></div>
    <div class="container studio-story-grid">
        <div data-reveal>
            <span class="eyebrow">Thoughtful Care Environment</span>
            <h2 class="section-title">Calm Dentistry Shaped Around Patient Clarity.</h2>
            <p class="section-lead">
                <?= e($contents['about_intro']) ?>
            </p>

            <div class="care-pillars-list">
                <div class="care-pillar-row">
                    <div class="care-pillar-num tabular-nums">01</div>
                    <div>
                        <h3 class="care-pillar-title">Unhurried Clinical Explanations</h3>
                        <p class="care-pillar-desc">Findings and suitable treatment pathways are explained plainly before any procedure begins.</p>
                    </div>
                </div>
                <div class="care-pillar-row">
                    <div class="care-pillar-num tabular-nums">02</div>
                    <div>
                        <h3 class="care-pillar-title">Gentle, Comfort-First Pace</h3>
                        <p class="care-pillar-desc">Every appointment is paced around your comfort in a serene, thoughtfully prepared dental space.</p>
                    </div>
                </div>
                <div class="care-pillar-row">
                    <div class="care-pillar-num tabular-nums">03</div>
                    <div>
                        <h3 class="care-pillar-title">Evening &amp; Sunday Availability</h3>
                        <p class="care-pillar-desc">Convenient Kalindipuram hours Monday–Saturday until 9:00 PM and Sunday mornings.</p>
                    </div>
                </div>
            </div>

            <div class="hero-cta-row" style="margin-bottom: 0;">
                <a href="about.php" class="btn btn-primary">About The Clinic</a>
                <a href="doctor.php" class="btn btn-outline">Doctor Profile</a>
            </div>
        </div>

        <div class="studio-layered-frame" data-reveal>
            <img src="assets/images/clinic-suite.jpg" alt="Sunlit dental care suite at Dr. Gupta's Dental Clinic" loading="lazy">
            <div class="studio-caption-overlay">
                <div>
                    <div class="studio-caption-title">Dr. Gupta’s Dental Clinic</div>
                    <div class="studio-caption-sub">Haaji Aftab Market · Near Reliance Smart Point, Kalindipuram</div>
                </div>
                <span class="studio-caption-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Smooth Curved Horizon Wave -->
<div class="section-wave" aria-hidden="true" style="background: var(--bg-pastel-wash);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,26 C420,0 1020,44 1440,16 L1440,44 L0,44 Z" fill="var(--bg-primary)"/>
    </svg>
</div>

<!-- 3. Layered Editorial Treatments Showcase -->
<section class="section section-soft">
    <div class="ambient-orb ambient-orb-champagne" style="top: 8%; right: -120px;" data-parallax="0.05" aria-hidden="true"></div>
    <div class="container">
        <div class="section-header-row" data-reveal>
            <div>
                <span class="eyebrow">Clinical Care &amp; Treatments</span>
                <h2 class="section-title">Restorative, Orthodontic, And Aesthetic Solutions.</h2>
                <p class="section-lead">
                    Every care pathway starts with an attentive consultation so you understand each option clearly before treatment begins.
                </p>
            </div>
            <a href="treatments.php" class="btn btn-outline">View All Treatments</a>
        </div>

        <div class="treatments-editorial-stream">
            <!-- Lead Featured Pair -->
            <div class="treatment-spotlight-pair">
                <?php foreach (array_slice($treatments, 0, 2) as $item): ?>
                    <?php
                    $imgSrc = !empty($item['image_path']) ? $item['image_path'] : 'assets/images/treatments/rct.jpg';
                    $payload = json_encode([
                        'title'    => $item['title'],
                        'category' => $item['category'],
                        'short'    => $item['short_description'],
                        'detailed' => $item['detailed_description'],
                        'image'    => $imgSrc,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    ?>
                    <article class="treatment-spotlight-item" data-reveal>
                        <a href="treatments.php#<?= e($item['slug']) ?>" class="treatment-soft-media">
                            <img src="<?= e($imgSrc) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                            <span class="treatment-emblem-chip"><?= render_treatment_emblem_svg((string) $item['illustration_key']) ?></span>
                        </a>
                        <div>
                            <div class="treatment-card-meta"><?= e($item['category']) ?></div>
                            <h3 class="treatment-card-title">
                                <a href="treatments.php#<?= e($item['slug']) ?>"><?= e($item['title']) ?></a>
                            </h3>
                            <p class="treatment-card-desc"><?= e($item['short_description']) ?></p>
                            <div class="treatment-card-actions">
                                <button type="button"
                                        class="btn-ghost treatment-index-link"
                                        data-open-treatment-modal
                                        data-treatment-json="<?= e($payload) ?>">
                                    Treatment Details &rarr;
                                </button>
                                <a href="contact.php?treatment=<?= urlencode($item['title']) ?>#book" class="treatment-enquire-link">Enquire</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Secondary 4-Column Flowing Row -->
            <div class="treatment-secondary-row">
                <?php foreach (array_slice($treatments, 2, 4) as $item): ?>
                    <?php
                    $imgSrc = !empty($item['image_path']) ? $item['image_path'] : 'assets/images/treatments/crown.jpg';
                    $payload = json_encode([
                        'title'    => $item['title'],
                        'category' => $item['category'],
                        'short'    => $item['short_description'],
                        'detailed' => $item['detailed_description'],
                        'image'    => $imgSrc,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    ?>
                    <article class="treatment-secondary-item" data-reveal>
                        <a href="treatments.php#<?= e($item['slug']) ?>" class="treatment-soft-media">
                            <img src="<?= e($imgSrc) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                            <span class="treatment-emblem-chip"><?= render_treatment_emblem_svg((string) $item['illustration_key']) ?></span>
                        </a>
                        <div>
                            <div class="treatment-card-meta"><?= e($item['category']) ?></div>
                            <h3 class="treatment-card-title">
                                <a href="treatments.php#<?= e($item['slug']) ?>"><?= e($item['title']) ?></a>
                            </h3>
                            <p class="treatment-card-desc"><?= e($item['short_description']) ?></p>
                            <div class="treatment-card-actions">
                                <button type="button"
                                        class="btn-ghost treatment-index-link"
                                        data-open-treatment-modal
                                        data-treatment-json="<?= e($payload) ?>">
                                    Treatment Details &rarr;
                                </button>
                                <a href="contact.php?treatment=<?= urlencode($item['title']) ?>#book" class="treatment-enquire-link">Enquire</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 4. Dedicated 3D Anatomical Molar & Practice Philosophy -->
<section class="section">
    <div class="ambient-orb ambient-orb-blue" style="bottom: -80px; left: -100px;" data-parallax="-0.05" aria-hidden="true"></div>
    <div class="container editorial-split">
        <div class="hero-visual-stage" data-reveal>
            <div class="tooth-3d-frame">
                <canvas id="toothCanvas" aria-label="Interactive 3D multi-root anatomical molar model"></canvas>
                <svg id="toothFallbackSvg" class="tooth-fallback-svg" viewBox="0 0 120 140" fill="none" aria-hidden="true">
                    <path d="M38 18C22 18 14 32 16 52C18 76 28 102 36 122C39 130 47 128 50 118L58 88C59 84 61 84 62 88L70 118C73 128 81 130 84 122C92 102 102 76 104 52C106 32 98 18 82 18C72 18 67 24 60 24C53 24 48 18 38 18Z" stroke="currentColor" stroke-width="2.5"/>
                    <path d="M35 44C44 52 54 53 60 50" stroke="var(--accent-pastel-ink)" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="tooth-stage-caption">Interactive 3D Molar Anatomy · Drag to rotate or move cursor to inspect</p>
        </div>

        <div class="editorial-copy" data-reveal>
            <span class="eyebrow">Patient-Centered Philosophy</span>
            <h2 class="section-title">Precision Care Guided By Trust And Transparency.</h2>
            <p><?= e($contents['about_philosophy']) ?></p>

            <div class="editorial-metrics-row">
                <div>
                    <div class="metric-value tabular-nums"><?= e($clinic['google_rating']) ?> / 5.0</div>
                    <div class="metric-label">Verified Google Rating</div>
                </div>
                <div>
                    <div class="metric-value tabular-nums"><?= e($clinic['google_reviews_count']) ?> Reviews</div>
                    <div class="metric-label">Feedback On Google Maps</div>
                </div>
            </div>

            <div>
                <a href="contact.php#book" class="btn btn-outline">Schedule Consultation</a>
            </div>
        </div>
    </div>
</section>

<!-- 5. Verified Google Reviews Band -->
<section class="section section-soft">
    <div class="container">
        <div class="reviews-band" data-reveal>
            <div>
                <span class="eyebrow">Patient Feedback On Google</span>
                <div class="reviews-score-row">
                    <span class="reviews-score-big tabular-nums"><?= e($clinic['google_rating']) ?></span>
                    <span class="reviews-stars-lg" aria-label="4.9 out of 5 stars">★★★★★</span>
                </div>
                <p class="section-lead" style="margin-bottom: 1.75rem;">
                    Rated <strong class="tabular-nums"><?= e($clinic['google_rating']) ?> Stars</strong> across
                    <strong class="tabular-nums"><?= e($clinic['google_reviews_count']) ?> Google Reviews</strong> from patients visiting <?= e($clinic['clinic_name']) ?> in Kalindipuram, Prayagraj.
                </p>
                <a href="<?= e($clinic['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-lg">
                    Read Reviews On Google
                </a>
            </div>
            <div class="reviews-photo-wrap">
                <img src="assets/images/consultation-care.jpg" alt="Dentist calmly explaining dental care options during a consultation" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- 6. Visit & Appointment Invitation -->
<section class="section">
    <div class="container visit-band">
        <div data-reveal>
            <span class="eyebrow">Plan Your Visit</span>
            <h2 class="section-title">Schedule An Appointment Enquiry In Kalindipuram.</h2>
            <p class="section-lead"><?= e($contents['contact_intro']) ?></p>
            <div class="hero-cta-row" style="margin-top: 2rem; margin-bottom: 0;">
                <a href="contact.php#book" class="btn btn-primary btn-lg">Request Appointment</a>
                <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg">Enquire Via WhatsApp</a>
            </div>
        </div>

        <div class="visit-details-card" data-reveal>
            <div class="visit-card-media">
                <img src="assets/images/clinic-reception.jpg" alt="Welcoming reception desk at Dr. Gupta's Dental Clinic" loading="lazy">
            </div>
            <div class="visit-card-body">
                <div class="visit-detail-item">
                    <div class="visit-detail-label">Clinic Address</div>
                    <div><?= e($clinic['address']) ?></div>
                </div>
                <div class="visit-detail-item">
                    <div class="visit-detail-label">Phone Number</div>
                    <div class="tabular-nums"><a href="tel:<?= e(tel_href($clinic['phone'])) ?>"><?= e($clinic['phone']) ?></a></div>
                </div>
                <div class="visit-detail-item">
                    <div class="visit-detail-label">Opening Hours</div>
                    <div class="tabular-nums">Mon – Sat: 10:00 AM – 9:00 PM<br>Sunday: 10:00 AM – 2:00 PM</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
