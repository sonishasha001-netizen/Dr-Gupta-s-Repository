<?php
$currentPage = 'gallery';
$pageTitle   = "Clinic Gallery | Dr. Gupta's Dental Clinic";
$pageDesc    = "View photographs and care visuals from Dr. Gupta's Dental Clinic in Kalindipuram, Prayagraj.";

require_once __DIR__ . '/includes/header.php';

$images = get_gallery_images();
$categories = [];
foreach ($images as $img) {
    if (!empty($img['category']) && !in_array($img['category'], $categories, true)) {
        $categories[] = $img['category'];
    }
}
?>

<section class="page-banner">
    <div class="ambient-orb ambient-orb-blue" style="top: -90px; right: -80px;" data-parallax="0.04" aria-hidden="true"></div>
    <div class="container">
        <span class="eyebrow">Clinic Gallery</span>
        <h1 class="page-banner-title">Clinical Care &amp; Restorative Craftsmanship.</h1>
        <p class="section-lead">
            Explore consultation photography and illustrative restorative studies. Additional clinic photographs can be uploaded directly through the clinic administration panel.
        </p>
    </div>
</section>

<div class="section-wave" aria-hidden="true" style="background: var(--bg-secondary);">
    <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path d="M0,18 C420,44 1020,0 1440,26 L1440,44 L0,44 Z" fill="var(--bg-primary)"/>
    </svg>
</div>

<section class="section">
    <div class="ambient-orb ambient-orb-champagne" style="bottom: -100px; left: -120px;" data-parallax="-0.04" aria-hidden="true"></div>
    <div class="container">
        <?php if (count($categories) > 1): ?>
            <div class="gallery-filter-bar" role="tablist" aria-label="Filter gallery by category">
                <button type="button" class="filter-tab is-active" data-gallery-filter="all">All</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="filter-tab" data-gallery-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($images)): ?>
            <p class="section-lead">Gallery photographs will appear here once uploaded through the clinic administration panel.</p>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($images as $img): ?>
                    <article class="gallery-card"
                             data-gallery-card
                             data-category="<?= e($img['category']) ?>"
                             data-src="<?= e($img['image_path']) ?>"
                             data-title="<?= e($img['title']) ?>"
                             data-caption="<?= e($img['caption']) ?>"
                             tabindex="0"
                             role="button"
                             aria-label="Open <?= e($img['title']) ?> in lightbox">
                        <div class="gallery-thumb">
                            <img src="<?= e($img['image_path']) ?>" alt="<?= e($img['title']) ?>" loading="lazy">
                        </div>
                        <div class="gallery-card-body">
                            <div class="gallery-card-meta"><?= e($img['category']) ?></div>
                            <h2 class="gallery-card-title"><?= e($img['title']) ?></h2>
                            <?php if (!empty($img['caption'])): ?>
                                <p class="gallery-card-caption"><?= e($img['caption']) ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Accessible Prev/Next Lightbox Modal -->
<div class="lightbox-modal" id="galleryLightbox" hidden role="dialog" aria-modal="true" aria-label="Image Preview">
    <div class="lightbox-content">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close preview">&times;</button>
        <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous image">&lsaquo;</button>
        <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next image">&rsaquo;</button>
        <img id="lightboxImage" src="" alt="">
        <p class="lightbox-caption" id="lightboxCaption"></p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
