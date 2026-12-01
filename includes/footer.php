<?php
$clinic = $clinic ?? get_clinic_settings();
$hours  = $hours ?? get_opening_hours();
$waUrl  = 'https://wa.me/' . rawurlencode($clinic['whatsapp_number']) . '?text=' . rawurlencode("Hello, I would like to enquire about an appointment at " . $clinic['clinic_name'] . ".");
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand-col">
                <a href="index.php" class="brand-lockup footer-brand-link">
                    <span class="brand-crest" aria-hidden="true">
                        <svg viewBox="0 0 46 46" width="38" height="38" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="23" cy="23" r="20.5" stroke="url(#dgFooterBlueTealGrad)" stroke-width="1.35"/>
                            <path d="M15.5 17.5C15.5 14.8 17.5 13.5 19.6 13.5C21.1 13.5 22 14.3 23 14.3C24 14.3 24.9 13.5 26.4 13.5C28.5 13.5 30.5 14.8 30.5 17.5C30.5 22.1 27.9 28.4 26.2 31.2C25.6 32.1 24.4 31.9 24.1 30.8L23.3 26.3C23.1 25.5 22.9 25.5 22.7 26.3L21.9 30.8C21.6 31.9 20.4 32.1 19.8 31.2C18.1 28.4 15.5 22.1 15.5 17.5Z" fill="url(#dgFooterBlueTealGrad)" fill-opacity="0.18" stroke="url(#dgFooterBlueTealGrad)" stroke-width="1.5" stroke-linejoin="round"/>
                            <defs>
                                <linearGradient id="dgFooterBlueTealGrad" x1="6" y1="6" x2="40" y2="40" gradientUnits="userSpaceOnUse">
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
                <p class="footer-address"><?= e($clinic['address']) ?></p>
                <div class="footer-rating-note">
                    <span class="rating-stars" aria-label="4.9 out of 5 stars">★★★★★</span>
                    <span class="tabular-nums"><?= e($clinic['google_rating']) ?> · <?= e($clinic['google_reviews_count']) ?> Google Reviews</span>
                </div>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading">Navigation</h2>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Clinic</a></li>
                    <li><a href="treatments.php">Treatments</a></li>
                    <li><a href="doctor.php">Doctor Profile</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact &amp; Appointment</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading">Opening Hours</h2>
                <ul class="footer-hours-list">
                    <?php foreach ($hours as $row): ?>
                        <li>
                            <span><?= e($row['day_name']) ?></span>
                            <span class="tabular-nums"><?= $row['is_closed'] ? 'Closed' : e($row['hours_text']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading">Visit &amp; Connect</h2>
                <ul class="footer-links">
                    <li>
                        <a href="tel:<?= e(tel_href($clinic['phone'])) ?>" class="tabular-nums">
                            Phone: <?= e($clinic['phone']) ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer">
                            WhatsApp Enquiry
                        </a>
                    </li>
                    <li>
                        <a href="<?= e($clinic['google_profile_url']) ?>" target="_blank" rel="noopener noreferrer">
                            Google Business &amp; Directions
                        </a>
                    </li>
                    <li>
                        <a href="contact.php#book">Request Appointment</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e($clinic['clinic_name']) ?>, Kalindipuram, Prayagraj. All Rights Reserved.</p>
            <p class="footer-note">Appointment Enquiries Submitted Online Are Confirmed By Clinic Staff.</p>
        </div>
    </div>
</footer>

<a href="<?= e($waUrl) ?>"
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Enquire via WhatsApp on +91 8565909989"
   title="Chat on WhatsApp">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM17.87 16.12C17.63 16.8 16.45 17.42 15.89 17.5C15.39 17.58 14.75 17.61 14.05 17.39C13.62 17.25 13.07 17.07 12.37 16.77C9.42 15.5 7.49 12.53 7.34 12.33C7.2 12.13 6.14 10.73 6.14 9.28C6.14 7.83 6.9 7.12 7.17 6.82C7.44 6.53 7.76 6.45 7.96 6.45C8.16 6.45 8.36 6.46 8.53 6.47C8.71 6.48 8.96 6.4 9.21 6.99C9.46 7.59 10.06 9.04 10.13 9.19C10.21 9.34 10.26 9.52 10.16 9.72C10.06 9.92 10.01 10.04 9.86 10.22C9.71 10.39 9.55 10.61 9.41 10.74C9.26 10.89 9.11 11.05 9.28 11.35C9.46 11.65 10.06 12.64 10.96 13.44C12.11 14.47 13.08 14.79 13.38 14.94C13.68 15.09 13.85 15.06 14.03 14.86C14.21 14.66 14.78 13.99 14.98 13.69C15.18 13.39 15.38 13.44 15.66 13.54C15.94 13.64 17.41 14.37 17.71 14.52C18.01 14.67 18.21 14.74 18.28 14.87C18.36 15 18.36 15.62 17.87 16.12Z"/>
    </svg>
    <span class="whatsapp-label">WhatsApp</span>
</a>

<div class="treatment-modal-backdrop" id="treatmentQuickModal" hidden role="dialog" aria-modal="true" aria-labelledby="tmTitle">
    <div class="treatment-modal-card">
        <div class="treatment-modal-media">
            <img id="tmImage" src="assets/images/clinic-suite.jpg" alt="Dental treatment visual">
            <button type="button" class="treatment-modal-close" data-close-treatment-modal aria-label="Close treatment details">&times;</button>
            <div class="treatment-modal-header-overlay">
                <div>
                    <div class="treatment-modal-category" id="tmCategory">Clinical Care</div>
                    <h3 id="tmTitle">Treatment Title</h3>
                </div>
            </div>
        </div>
        <div class="treatment-modal-body">
            <p id="tmDescription"></p>
            <div class="treatment-modal-steps">
                <div class="treatment-modal-steps-label">What To Expect At Your Visit</div>
                <ul>
                    <li>In-clinic examination to evaluate teeth, gums, and clinical suitability.</li>
                    <li>Clear step-by-step discussion of care options and expected visit plan.</li>
                    <li>Gentle, unhurried care paced around patient comfort.</li>
                </ul>
            </div>
            <p class="treatment-modal-note">
                Specific clinical suitability and treatment plans are determined following an in-clinic oral examination at <?= e($clinic['clinic_name']) ?>.
            </p>
            <div class="treatment-modal-footer">
                <button type="button" class="btn btn-outline" data-close-treatment-modal>Close</button>
                <a id="tmConsultLink" href="contact.php#book" class="btn btn-primary">Request Consultation</a>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/three@0.160.0/build/three.min.js" defer></script>
<script src="assets/js/main.js" defer></script>
</body>
</html>
