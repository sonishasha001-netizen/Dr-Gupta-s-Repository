<?php
$currentPage = 'treatments';
$pageTitle   = "Dental Treatments | Dr. Gupta's Dental Clinic";
$pageDesc    = "Explore dental care options at Dr. Gupta's Dental Clinic in Kalindipuram, Prayagraj including Root Canal Treatment, Dental Implants, Crowns, Braces, Whitening, and Veneers.";

require_once __DIR__ . '/includes/header.php';

$treatments = get_treatments(true);
$categories = [];
foreach ($treatments as $t) {
    if (!empty($t['category']) && !in_array($t['category'], $categories, true)) {
        $categories[] = $t['category'];
    }
}
?>

<section class="page-banner">
    <div class="ambient-orb ambient-orb-blue" style="top: -90px; right: -80px;" data-parallax="0.04" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">Dental Treatments</span>
        <h1 class="page-banner-title">Restorative, Orthodontic, And Aesthetic Dental Care.</h1>
        <p class="section-lead">
            Every treatment pathway begins with an in-clinic dental examination to determine suitability and review care steps tailored to your oral health.
        </p>
    </div>
</section>

<div class="section-wave" aria-hidden="true" style="background: var(--bg-secondary);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C420,44 1020,0 1440,26 L1440,44 L0,44 Z" fill="var(--bg-primary)"/>
    </svg>
</div>

<section class="section">
    <div class="ambient-orb ambient-orb-champagne" style="top: 15%; right: -140px;" data-parallax="0.05" aria-hidden="true"></div>
    <div class="container">
        <?php if (count($categories) > 1): ?>
            <div class="treatments-filter-bar" role="tablist" aria-label="Filter treatments by discipline">
                <button type="button" class="filter-tab is-active" data-treatment-filter="all">All Treatments</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="filter-tab" data-treatment-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="treatments-showcase">
            <?php foreach ($treatments as $item): ?>
                <?php
                $panelId = 'treatment-detail-' . (int) $item['id'];
                $imgSrc = !empty($item['image_path']) ? $item['image_path'] : 'assets/images/treatments/rct.jpg';
                $payload = json_encode([
                    'title'    => $item['title'],
                    'category' => $item['category'],
                    'short'    => $item['short_description'],
                    'detailed' => $item['detailed_description'],
                    'image'    => $imgSrc,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                ?>
                <article class="treatment-article"
                         id="<?= e($item['slug']) ?>"
                         data-treatment-card
                         data-category="<?= e($item['category']) ?>"
                         data-reveal>
                    <div class="treatment-visual-box">
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="<?= e($item['image_path']) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                            <span class="treatment-emblem-chip"><?= render_treatment_emblem_svg((string) $item['illustration_key']) ?></span>
                        <?php else: ?>
                            <?= render_treatment_visual((string) $item['illustration_key'], (string) $item['title']) ?>
                        <?php endif; ?>
                    </div>

                    <div class="treatment-article-content">
                        <div class="treatment-meta-line"><?= e($item['category']) ?></div>
                        <h2 class="treatment-article-title"><?= e($item['title']) ?></h2>
                        <p class="treatment-short"><?= e($item['short_description']) ?></p>

                        <div class="treatment-details-panel" id="<?= e($panelId) ?>" hidden>
                            <p><?= nl2br(e($item['detailed_description'])) ?></p>
                        </div>

                        <div class="treatment-actions">
                            <button type="button"
                                    class="btn btn-outline"
                                    data-toggle-treatment="<?= e($panelId) ?>"
                                    aria-expanded="false"
                                    aria-controls="<?= e($panelId) ?>">
                                Learn More
                            </button>
                            <button type="button"
                                    class="btn btn-outline"
                                    data-open-treatment-modal
                                    data-treatment-json="<?= e($payload) ?>">
                                Quick View
                            </button>
                            <a href="contact.php?treatment=<?= urlencode($item['title']) ?>#book" class="btn btn-primary">
                                Request Consultation
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
