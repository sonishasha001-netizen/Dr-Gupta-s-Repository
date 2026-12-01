<?php
require_once __DIR__ . '/functions.php';
init_secure_session();

$clinic        = get_clinic_settings();
$navTreatments = get_treatments(true);
$currentPage   = $currentPage ?? 'home';
$pageTitle     = $pageTitle ?? ($clinic['clinic_name'] . ' | Kalindipuram, Prayagraj');
$pageDesc      = $pageDesc ?? ($clinic['clinic_name'] . ' in Kalindipuram, Prayagraj — patient-centered dental care. Call ' . $clinic['phone'] . ' for appointment enquiries.');
?>
<!DOCTYPE html>
<html lang="en" data-theme="navy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0B1D36">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('dgdc_theme_v3');
                if (saved === 'light' || saved === 'navy') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Dentist",
        "name": <?= json_encode($clinic['clinic_name'], JSON_UNESCAPED_UNICODE) ?>,
        "telephone": <?= json_encode($clinic['phone'], JSON_UNESCAPED_UNICODE) ?>,
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Shop No. 1 (Basement), Haaji Aftab Market, Near Reliance Smart Point, Kalindipuram",
            "addressLocality": "Prayagraj",
            "addressRegion": "Uttar Pradesh",
            "postalCode": "211015",
            "addressCountry": "IN"
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": <?= json_encode($clinic['google_rating']) ?>,
            "reviewCount": "1046"
        },
        "url": <?= json_encode($clinic['google_profile_url'], JSON_UNESCAPED_SLASHES) ?>
    }
    </script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip To Main Content</a>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <!-- Zone 1: Custom Dental Emblem & Brand Typography -->
        <a href="index.php" class="brand-lockup" aria-label="<?= e($clinic['clinic_name']) ?> Home">
            <span class="brand-crest" aria-hidden="true">
                <svg viewBox="0 0 46 46" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="23" cy="23" r="20.5" stroke="url(#dgBlueTealGrad)" stroke-width="1.35"/>
                    <circle cx="23" cy="23" r="16.5" stroke="var(--accent-cyan-soft)" stroke-opacity="0.28" stroke-width="0.9"/>
                    <path d="M15.5 17.5C15.5 14.8 17.5 13.5 19.6 13.5C21.1 13.5 22 14.3 23 14.3C24 14.3 24.9 13.5 26.4 13.5C28.5 13.5 30.5 14.8 30.5 17.5C30.5 22.1 27.9 28.4 26.2 31.2C25.6 32.1 24.4 31.9 24.1 30.8L23.3 26.3C23.1 25.5 22.9 25.5 22.7 26.3L21.9 30.8C21.6 31.9 20.4 32.1 19.8 31.2C18.1 28.4 15.5 22.1 15.5 17.5Z" fill="url(#dgBlueTealGrad)" fill-opacity="0.18" stroke="url(#dgBlueTealGrad)" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M17.5 20.2C19.6 21.8 22.4 22.2 26.2 20.8" stroke="var(--accent-cyan-soft)" stroke-width="1.35" stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="dgBlueTealGrad" x1="6" y1="6" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#38BDF8"/>
                            <stop offset="1" stop-color="#14B8A6"/>
                        </linearGradient>
                    </defs>
                </svg>
            </span>
            <span class="brand-wordmark">
                <span class="brand-title">Dr. Gupta’s</span>
                <span class="brand-sub">Dental Clinic</span>
            </span>
        </a>

        <!-- Zone 2: Primary Navigation -->
        <nav class="primary-nav" aria-label="Main Navigation">
            <a href="index.php" class="nav-link <?= $currentPage === 'home' ? 'is-active' : '' ?>">Home</a>
            <a href="about.php" class="nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">About</a>

            <div class="nav-dropdown" data-dropdown>
                <a href="treatments.php" class="nav-link nav-dropdown-trigger <?= $currentPage === 'treatments' ? 'is-active' : '' ?>" aria-expanded="false">
                    <span>Treatments</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <div class="dropdown-menu" role="menu">
                    <a href="treatments.php" class="dropdown-item dropdown-item-all" role="menuitem">All Treatments</a>
                    <div class="dropdown-divider"></div>
                    <?php foreach (array_slice($navTreatments, 0, 6) as $item): ?>
                        <a href="treatments.php#<?= e($item['slug']) ?>" class="dropdown-item" role="menuitem">
                            <?= e($item['title']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="doctor.php" class="nav-link <?= $currentPage === 'doctor' ? 'is-active' : '' ?>">Doctor</a>
            <a href="gallery.php" class="nav-link <?= $currentPage === 'gallery' ? 'is-active' : '' ?>">Gallery</a>
            <a href="contact.php" class="nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact</a>
        </nav>

        <!-- Zone 3: Direct Utility & Primary CTA -->
        <div class="header-actions">
            <a href="tel:<?= e(tel_href($clinic['phone'])) ?>" class="header-call-link" title="Call <?= e($clinic['clinic_name']) ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
                <span class="tabular-nums"><?= e($clinic['phone']) ?></span>
            </a>

            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Switch Color Theme" title="Toggle Deep Navy / Daylight Mist Theme">
                <svg class="icon-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                </svg>
                <svg class="icon-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </button>

            <a href="contact.php#book" class="btn btn-primary header-cta">Book Appointment</a>

            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mobileDrawer">
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer-backdrop" data-close-drawer></div>
    <div class="mobile-drawer-panel" role="dialog" aria-label="Mobile Navigation">
        <div class="mobile-drawer-top">
            <span class="brand-title"><?= e($clinic['clinic_name']) ?></span>
            <button type="button" class="drawer-close-btn" data-close-drawer aria-label="Close Navigation Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <nav class="mobile-nav-list" aria-label="Mobile Navigation Links">
            <a href="index.php" class="mobile-nav-link <?= $currentPage === 'home' ? 'is-active' : '' ?>">Home</a>
            <a href="about.php" class="mobile-nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">About</a>
            <a href="treatments.php" class="mobile-nav-link <?= $currentPage === 'treatments' ? 'is-active' : '' ?>">Treatments</a>
            <a href="doctor.php" class="mobile-nav-link <?= $currentPage === 'doctor' ? 'is-active' : '' ?>">Doctor</a>
            <a href="gallery.php" class="mobile-nav-link <?= $currentPage === 'gallery' ? 'is-active' : '' ?>">Gallery</a>
            <a href="contact.php" class="mobile-nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact &amp; Appointment</a>
        </nav>

        <div class="mobile-drawer-footer">
            <a href="contact.php#book" class="btn btn-primary btn-full">Book Appointment</a>
            <div class="mobile-utility-row">
                <a href="tel:<?= e(tel_href($clinic['phone'])) ?>" class="btn btn-outline btn-full">Call <?= e($clinic['phone']) ?></a>
                <a href="https://wa.me/<?= e($clinic['whatsapp_number']) ?>?text=<?= urlencode('Hello, I would like to enquire about a dental appointment at ' . $clinic['clinic_name'] . '.') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-full">WhatsApp</a>
            </div>
        </div>
    </div>
</div>

<main id="main-content">
