<?php
/**
 * Shared Helper, Security, Validation & Data Access Functions
 */

require_once __DIR__ . '/db.php';

/**
 * Start a hardened PHP session.
 */
function init_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) ||
        (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Escape text safely for HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or return the current session CSRF token.
 */
function csrf_token(): string
{
    init_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Output a hidden CSRF form field.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verify submitted CSRF token in constant time.
 */
function verify_csrf(?string $token): bool
{
    init_secure_session();
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Normalize and validate phone numbers (10-15 digits, optional leading +).
 */
function validate_phone(string $phone): bool
{
    $cleaned = preg_replace('/[\s\-\(\)]+/', '', trim($phone));
    return (bool) preg_match('/^\+?[0-9]{10,15}$/', $cleaned);
}

/**
 * Validate YYYY-MM-DD date and verify it is today or in the future.
 */
function validate_future_or_today_date(string $dateStr): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $dateStr);
    if (!$dt || $dt->format('Y-m-d') !== $dateStr) {
        return false;
    }
    $today = new DateTime('today');
    return $dt >= $today;
}

/**
 * Verified clinic fallback data (used only if DB is not yet configured).
 */
function default_clinic_settings(): array
{
    return [
        'clinic_name'             => "Dr. Gupta's Dental Clinic",
        'phone'                   => '085659 09989',
        'whatsapp_number'         => '918565909989',
        'address'                 => 'Shop No. 1 (Basement), Haaji Aftab Market, Near Reliance Smart Point, Kalindipuram, Prayagraj, Uttar Pradesh 211015, India.',
        'google_profile_url'      => 'https://share.google/o5O2XS1yXHr92odNp',
        'google_maps_embed_query' => "Dr. Gupta's Dental Clinic, Shop No. 1, Haaji Aftab Market, Kalindipuram, Prayagraj, Uttar Pradesh 211015",
        'google_rating'           => '4.9',
        'google_reviews_count'    => '1,046',
    ];
}

function get_clinic_settings(): array
{
    $defaults = default_clinic_settings();
    $pdo = get_db();
    if (!$pdo) {
        return $defaults;
    }

    try {
        $stmt = $pdo->query('SELECT * FROM clinic_settings WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        return $row ? array_merge($defaults, $row) : $defaults;
    } catch (PDOException $e) {
        return $defaults;
    }
}

function get_opening_hours(): array
{
    $defaults = [
        ['day_name' => 'Monday',    'hours_text' => '10:00 AM – 9:00 PM', 'is_closed' => 0],
        ['day_name' => 'Tuesday',   'hours_text' => '10:00 AM – 9:00 PM', 'is_closed' => 0],
        ['day_name' => 'Wednesday', 'hours_text' => '10:00 AM – 9:00 PM', 'is_closed' => 0],
        ['day_name' => 'Thursday',  'hours_text' => '10:00 AM – 9:00 PM', 'is_closed' => 0],
        ['day_name' => 'Friday',    'hours_text' => '10:00 AM – 9:00 PM', 'is_closed' => 0],
        ['day_name' => 'Saturday',  'hours_text' => '10:00 AM – 9:00 PM', 'is_closed' => 0],
        ['day_name' => 'Sunday',    'hours_text' => '10:00 AM – 2:00 PM', 'is_closed' => 0],
    ];

    $pdo = get_db();
    if (!$pdo) {
        return $defaults;
    }

    try {
        $stmt = $pdo->query('SELECT * FROM opening_hours ORDER BY sort_order ASC, id ASC');
        $rows = $stmt->fetchAll();
        return $rows ?: $defaults;
    } catch (PDOException $e) {
        return $defaults;
    }
}

function get_treatments(bool $activeOnly = true): array
{
    $defaults = [
        [
            'id' => 1,
            'slug' => 'root-canal-treatment',
            'title' => 'Root Canal Treatment (RCT)',
            'category' => 'Restorative Care',
            'short_description' => 'Focused endodontic care designed to clean infected tooth pulp, relieve discomfort, and preserve your natural tooth structure.',
            'detailed_description' => 'Root canal therapy addresses inflammation or infection inside the tooth. During a consultation, the dentist evaluates the tooth and discusses each step clearly, including post-treatment restoration options to help protect the treated tooth.',
            'image_path' => 'assets/images/treatments/rct.jpg',
            'illustration_key' => 'rct',
            'is_active' => 1,
        ],
        [
            'id' => 2,
            'slug' => 'dental-implants',
            'title' => 'Dental Implants',
            'category' => 'Tooth Replacement',
            'short_description' => 'Fixed tooth replacement solutions designed to support missing teeth and restore natural biting balance.',
            'detailed_description' => 'Dental implants provide a stable foundation for replacement teeth when one or more natural teeth are missing. Your dentist will evaluate bone support, oral health, and suitability during an in-clinic examination.',
            'image_path' => 'assets/images/treatments/implant.jpg',
            'illustration_key' => 'implant',
            'is_active' => 1,
        ],
        [
            'id' => 3,
            'slug' => 'dental-crowns',
            'title' => 'Dental Crowns',
            'category' => 'Prosthetic Dentistry',
            'short_description' => 'Custom-fitted tooth restorations that cover and protect weakened, cracked, or heavily restored teeth.',
            'detailed_description' => 'A dental crown encases the visible portion of a tooth to help reinforce its structure and restore shape and alignment. Material choices and preparation steps are explained in detail during your visit.',
            'image_path' => 'assets/images/treatments/crown.jpg',
            'illustration_key' => 'crown',
            'is_active' => 1,
        ],
        [
            'id' => 4,
            'slug' => 'orthodontic-braces',
            'title' => 'Braces & Alignment',
            'category' => 'Orthodontic Care',
            'short_description' => 'Guided orthodontic planning to gradually align crowded, spaced, or misaligned teeth for balanced bite function.',
            'detailed_description' => 'Orthodontic care addresses both tooth alignment and jaw bite harmony. Following an assessment of your teeth and bite, the clinic outlines appropriate alignment options and expected follow-up schedules.',
            'image_path' => 'assets/images/treatments/braces.jpg',
            'illustration_key' => 'braces',
            'is_active' => 1,
        ],
        [
            'id' => 5,
            'slug' => 'teeth-whitening',
            'title' => 'Teeth Whitening',
            'category' => 'Aesthetic Care',
            'short_description' => 'Supervised shade-brightening procedures aimed at gently lifting surface stains while prioritizing enamel comfort.',
            'detailed_description' => 'Professional teeth whitening begins with an oral checkup to confirm teeth and gums are healthy before treatment. The clinic advises on realistic shade expectations and everyday maintenance.',
            'image_path' => 'assets/images/treatments/whitening.jpg',
            'illustration_key' => 'whitening',
            'is_active' => 1,
        ],
        [
            'id' => 6,
            'slug' => 'dental-veneers',
            'title' => 'Dental Veneers',
            'category' => 'Aesthetic Care',
            'short_description' => 'Thin, custom-crafted front-surface restorations designed to refine the contour, spacing, and appearance of visible teeth.',
            'detailed_description' => 'Veneers are tailored restorations placed over the front surface of selected teeth to address chips, minor gaps, or uneven contours. Every case is planned conservatively after examining enamel condition.',
            'image_path' => 'assets/images/treatments/veneers.jpg',
            'illustration_key' => 'veneers',
            'is_active' => 1,
        ],
    ];

    $pdo = get_db();
    if (!$pdo) {
        return $defaults;
    }

    try {
        $sql = $activeOnly
            ? 'SELECT * FROM treatments WHERE is_active = 1 ORDER BY display_order ASC, id ASC'
            : 'SELECT * FROM treatments ORDER BY display_order ASC, id ASC';
        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll();
        return $rows ?: ($activeOnly ? $defaults : []);
    } catch (PDOException $e) {
        return $defaults;
    }
}

function get_doctor_profile(): array
{
    $default = [
        'doctor_name'    => 'Dr. Gupta',
        'role_title'     => "Dr. Gupta's Dental Clinic — Kalindipuram, Prayagraj",
        'qualifications' => '',
        'specialization' => 'Comprehensive Patient-Centered Dental Care',
        'bio'            => "Dr. Gupta's Dental Clinic serves patients in Kalindipuram, Prayagraj with a calm, attentive, and transparent approach to oral health. Every consultation begins with listening carefully to your concerns and walking you through suitable care options at a comfortable pace.",
        'photo_path'     => null,
    ];

    $pdo = get_db();
    if (!$pdo) {
        return $default;
    }

    try {
        $stmt = $pdo->query('SELECT * FROM doctor_profile WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        return $row ? array_merge($default, $row) : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

function get_gallery_images(): array
{
    $default = [
        [
            'id'         => 1,
            'title'      => 'Patient Consultation & Dental Care',
            'category'   => 'Clinic Care',
            'caption'    => "Warm, attentive consultation environment at Dr. Gupta's Dental Clinic.",
            'image_path' => 'assets/images/clinic-hero.jpg',
        ],
        [
            'id'         => 2,
            'title'      => 'Serene Treatment Atmosphere',
            'category'   => 'Clinic Care',
            'caption'    => 'Bright, calm dental care atmosphere designed for patient comfort.',
            'image_path' => 'assets/images/clinic-suite.jpg',
        ],
        [
            'id'         => 3,
            'title'      => 'Welcoming Clinic Reception',
            'category'   => 'Clinic Care',
            'caption'    => 'Clean, organized reception area welcoming patients in Kalindipuram.',
            'image_path' => 'assets/images/clinic-reception.jpg',
        ],
        [
            'id'         => 4,
            'title'      => 'Patient-First Consultation Guidance',
            'category'   => 'Clinic Care',
            'caption'    => 'Clear, unhurried clinical discussions tailored around patient comfort.',
            'image_path' => 'assets/images/consultation-care.jpg',
        ],
        [
            'id'         => 5,
            'title'      => 'Endodontic Root Canal Study',
            'category'   => 'Restorative Visuals',
            'caption'    => 'Illustrative model showing precision root canal preservation.',
            'image_path' => 'assets/images/treatments/rct.jpg',
        ],
        [
            'id'         => 6,
            'title'      => 'Titanium Implant & Ceramic Crown',
            'category'   => 'Restorative Visuals',
            'caption'    => 'Illustrative titanium dental implant and porcelain crown pairing.',
            'image_path' => 'assets/images/treatments/implant.jpg',
        ],
        [
            'id'         => 7,
            'title'      => 'Handcrafted Porcelain Crowns',
            'category'   => 'Prosthetic Visuals',
            'caption'    => 'Illustrative custom-shaded ceramic dental crown restorations.',
            'image_path' => 'assets/images/treatments/crown.jpg',
        ],
        [
            'id'         => 8,
            'title'      => 'Porcelain Veneers & Shade Guide',
            'category'   => 'Aesthetic Visuals',
            'caption'    => 'Illustrative ultra-thin veneers matched to natural tooth shades.',
            'image_path' => 'assets/images/treatments/veneers.jpg',
        ],
    ];

    $pdo = get_db();
    if (!$pdo) {
        return $default;
    }

    try {
        $stmt = $pdo->query('SELECT * FROM gallery_images ORDER BY display_order ASC, id DESC');
        $rows = $stmt->fetchAll();
        return $rows ?: $default;
    } catch (PDOException $e) {
        return $default;
    }
}

function get_page_contents(): array
{
    $defaults = [
        'hero_headline'    => 'A healthier smile starts here.',
        'hero_subheadline' => 'Thoughtful, patient-centered dentistry in Kalindipuram, Prayagraj. From everyday checkups to restorative and aesthetic care, every visit is guided by clarity, comfort, and attentive clinical judgement.',
        'about_intro'      => "Located in Kalindipuram, Prayagraj, Dr. Gupta's Dental Clinic provides an approachable, calm clinical setting where patients receive clear guidance and unhurried dental consultations.",
        'about_philosophy' => "Good dentistry is built on trust, clear communication, and respect for every patient's comfort. Before any procedure begins, we take time to explain findings in plain language and review suitable options together.",
        'contact_intro'    => 'Submit your preferred date and time below to send an appointment enquiry to our reception desk. Our team will reach out by phone or WhatsApp to confirm your visit slot.',
    ];

    $pdo = get_db();
    if (!$pdo) {
        return $defaults;
    }

    try {
        $stmt = $pdo->query('SELECT content_key, content_value FROM page_contents');
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            $defaults[$row['content_key']] = $row['content_value'];
        }
        return $defaults;
    } catch (PDOException $e) {
        return $defaults;
    }
}

/**
 * Clean telephone href string.
 */
function tel_href(string $phone): string
{
    $digits = preg_replace('/[^0-9+]/', '', $phone);
    if (strpos($digits, '0') === 0 && strlen($digits) === 11) {
        return '+91' . substr($digits, 1);
    }
    return $digits;
}

/**
 * Generate clean architectural SVG illustration for treatments when no custom photo is uploaded.
 */
function render_treatment_visual(string $key, string $title): string
{
    $safeTitle = e($title);
    switch ($key) {
        case 'rct':
            $svgBody = '<path d="M90 42 C72 42 58 56 60 78 C62 104 72 134 78 160 C80 168 88 168 90 154 L96 118 L104 118 L110 154 C112 168 120 168 122 160 C128 134 138 104 140 78 C142 56 128 42 110 42 C104 42 102 48 100 48 C98 48 96 42 90 42 Z" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M91 72 C90 100 84 128 82 152 M109 72 C110 100 116 128 118 152" stroke="var(--accent-cyan)" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4"/><circle cx="100" cy="70" r="10" fill="none" stroke="var(--accent-gold)" stroke-width="1.8"/>';
            break;
        case 'implant':
            $svgBody = '<path d="M74 44 C74 34 126 34 126 44 C128 62 120 74 100 74 C80 74 72 62 74 44 Z" fill="none" stroke="currentColor" stroke-width="2.2"/><rect x="88" y="76" width="24" height="12" rx="3" fill="none" stroke="var(--accent-gold)" stroke-width="2"/><path d="M84 94 L116 94 L112 156 C111 164 89 164 88 156 Z" fill="none" stroke="var(--accent-cyan)" stroke-width="2"/><path d="M84 106 L116 102 M85 118 L115 114 M86 130 L114 126 M87 142 L113 138" stroke="var(--accent-cyan)" stroke-width="1.8" stroke-linecap="round"/>';
            break;
        case 'crown':
            $svgBody = '<path d="M64 62 L76 42 L100 54 L124 42 L136 62 L128 92 L72 92 Z" fill="none" stroke="var(--accent-gold)" stroke-width="2.2" stroke-linejoin="round"/><path d="M70 104 C70 124 76 146 82 162 C85 168 92 166 95 154 L100 132 L105 154 C108 166 115 168 118 162 C124 146 130 124 130 104 Z" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="5 4"/><path d="M68 98 L132 98" stroke="var(--accent-cyan)" stroke-width="2" stroke-linecap="round"/>';
            break;
        case 'braces':
            $svgBody = '<path d="M40 100 Q100 112 160 100" fill="none" stroke="var(--accent-cyan)" stroke-width="2.2"/><rect x="52" y="84" width="24" height="32" rx="8" fill="none" stroke="currentColor" stroke-width="2"/><rect x="88" y="86" width="24" height="32" rx="8" fill="none" stroke="currentColor" stroke-width="2"/><rect x="124" y="84" width="24" height="32" rx="8" fill="none" stroke="currentColor" stroke-width="2"/><rect x="59" y="95" width="10" height="10" rx="2" fill="var(--accent-gold)"/><rect x="95" y="97" width="10" height="10" rx="2" fill="var(--accent-gold)"/><rect x="131" y="95" width="10" height="10" rx="2" fill="var(--accent-gold)"/>';
            break;
        case 'whitening':
            $svgBody = '<path d="M68 58 C56 58 50 72 54 92 C58 114 68 136 74 156 C77 164 85 162 88 150 L96 122 L104 122 L112 150 C115 162 123 164 126 156 C132 136 142 114 146 92 C150 72 144 58 132 58 C122 58 114 66 100 66 C86 66 78 58 68 58 Z" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M138 38 L142 48 L152 52 L142 56 L138 66 L134 56 L124 52 L134 48 Z" fill="none" stroke="var(--accent-gold)" stroke-width="1.8"/><circle cx="72" cy="44" r="4" fill="var(--accent-cyan)"/><path d="M74 86 C86 94 114 94 126 86" fill="none" stroke="var(--accent-cyan)" stroke-width="2" stroke-linecap="round"/>';
            break;
        case 'veneers':
        default:
            $svgBody = '<path d="M70 52 C70 42 130 42 130 52 L134 116 C134 134 120 144 100 144 C80 144 66 134 66 116 Z" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M78 58 C78 50 122 50 122 58 L125 112 C125 124 114 132 100 132 C86 132 75 124 75 112 Z" fill="none" stroke="var(--accent-gold)" stroke-width="1.8" transform="translate(8, -10)"/><path d="M56 154 Q100 166 144 154" fill="none" stroke="var(--accent-cyan)" stroke-width="2" stroke-linecap="round"/>';
            break;
    }

    return '<div class="treatment-illustration" role="img" aria-label="' . $safeTitle . ' architectural dental diagram">'
        . '<svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="treatment-svg">'
        . '<circle cx="100" cy="100" r="76" fill="none" stroke="currentColor" stroke-opacity="0.12" stroke-width="1"/>'
        . '<circle cx="100" cy="100" r="56" fill="none" stroke="var(--accent-gold)" stroke-opacity="0.22" stroke-width="1" stroke-dasharray="3 5"/>'
        . $svgBody
        . '</svg></div>';
}

/**
 * Generate a compact architectural dental emblem SVG for overlaid frosted image chips and modals.
 */
function render_treatment_emblem_svg(string $key): string
{
    switch ($key) {
        case 'rct':
            $inner = '<path d="M10 6.5C8 6.5 6.5 8 6.8 10.6C7.1 13.6 8.3 17 9 19.6C9.3 20.4 10.2 20.4 10.5 19L11.4 15.2H12.6L13.5 19C13.8 20.4 14.7 20.4 15 19.6C15.7 17 16.9 13.6 17.2 10.6C17.5 8 16 6.5 14 6.5C13.1 6.5 12.6 7.2 12 7.2C11.4 7.2 10.9 6.5 10 6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M10 10.5V16M14 10.5V16" stroke="var(--accent-gold)" stroke-width="1.5" stroke-linecap="round"/>';
            break;
        case 'implant':
            $inner = '<path d="M8.5 5.5C8.5 4.2 15.5 4.2 15.5 5.5C15.8 7.8 14.6 9.5 12 9.5C9.4 9.5 8.2 7.8 8.5 5.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M10 11.5H14L13.4 19.5C13.3 20.2 10.7 20.2 10.6 19.5L10 11.5Z" stroke="var(--accent-gold)" stroke-width="1.5"/><path d="M9.6 14L14.4 13.4M9.8 16.5L14.2 15.9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>';
            break;
        case 'crown':
            $inner = '<path d="M5.5 9L8 6L12 8.2L16 6L18.5 9L17 14.5H7L5.5 9Z" stroke="var(--accent-gold)" stroke-width="1.6" stroke-linejoin="round"/><path d="M7.5 17H16.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M8.5 17C8.5 19.2 9.8 20.5 12 20.5C14.2 20.5 15.5 19.2 15.5 17" stroke="currentColor" stroke-width="1.4" stroke-dasharray="2 2"/>';
            break;
        case 'braces':
            $inner = '<path d="M3.5 12Q12 14 20.5 12" stroke="var(--accent-gold)" stroke-width="1.5" stroke-linecap="round"/><rect x="5" y="9" width="4" height="6" rx="1.2" stroke="currentColor" stroke-width="1.5"/><rect x="10" y="9.2" width="4" height="6" rx="1.2" stroke="currentColor" stroke-width="1.5"/><rect x="15" y="9" width="4" height="6" rx="1.2" stroke="currentColor" stroke-width="1.5"/>';
            break;
        case 'whitening':
            $inner = '<path d="M8 7.5C6.5 7.5 5.8 9.2 6.2 11.6C6.7 14.4 8 17.5 8.8 19.4C9.2 20.2 10 20 10.4 18.8L11.4 15.5H12.6L13.6 18.8C14 20 14.8 20.2 15.2 19.4C16 17.5 17.3 14.4 17.8 11.6C18.2 9.2 17.5 7.5 16 7.5C14.8 7.5 13.8 8.4 12 8.4C10.2 8.4 9.2 7.5 8 7.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M18 4.5L18.6 6L20 6.5L18.6 7L18 8.5L17.4 7L16 6.5L17.4 6Z" stroke="var(--accent-gold)" stroke-width="1.3" stroke-linejoin="round"/>';
            break;
        case 'veneers':
        default:
            $inner = '<path d="M7.5 6.5C7.5 5.2 16.5 5.2 16.5 6.5L17 15.5C17 17.8 14.8 19.2 12 19.2C9.2 19.2 7 17.8 7 15.5L7.5 6.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M9.5 7.5C9.5 6.5 14.5 6.5 14.5 7.5L14.8 14.5" stroke="var(--accent-gold)" stroke-width="1.5" stroke-linecap="round"/>';
            break;
    }

    return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' . $inner . '</svg>';
}

/**
 * Secure image upload handler for Admin Panel.
 * Enforces extension allowlist, real MIME inspection, getimagesize(), 5MB max, and random filenames.
 */
function handle_secure_image_upload(array $file, string $subDir = 'gallery', int $maxBytes = 5242880): array
{
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['ok' => false, 'error' => 'Invalid upload payload.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed with code ' . (int) $file['error'] . '.'];
    }

    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        return ['ok' => false, 'error' => 'Image file must be under 5 MB.'];
    }

    $allowedSubDirs = ['gallery', 'treatments', 'doctor'];
    if (!in_array($subDir, $allowedSubDirs, true)) {
        return ['ok' => false, 'error' => 'Invalid upload target directory.'];
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $detectedMime = $finfo->file($file['tmp_name']);
    if (!isset($allowedMimes[$detectedMime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WebP images are permitted.'];
    }

    $origExt = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $validExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($origExt, $validExtensions, true)) {
        return ['ok' => false, 'error' => 'Unsupported file extension.'];
    }

    if (@getimagesize($file['tmp_name']) === false) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid raster image.'];
    }

    $ext = $allowedMimes[$detectedMime];
    $baseUploadDir = realpath(__DIR__ . '/../uploads');
    if ($baseUploadDir === false) {
        return ['ok' => false, 'error' => 'Uploads directory missing on server.'];
    }

    $targetDir = $baseUploadDir . DIRECTORY_SEPARATOR . $subDir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Unable to prepare upload folder.'];
    }

    $safeFilename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = $targetDir . DIRECTORY_SEPARATOR . $safeFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'error' => 'Failed to save uploaded file.'];
    }

    return [
        'ok'   => true,
        'path' => 'uploads/' . $subDir . '/' . $safeFilename,
    ];
}

/**
 * Safely delete an uploaded file confined strictly inside /uploads/.
 */
function delete_uploaded_file(?string $relativePath): void
{
    if (empty($relativePath) || strpos($relativePath, 'uploads/') !== 0) {
        return;
    }

    $uploadsBase = realpath(__DIR__ . '/../uploads');
    $candidate = realpath(__DIR__ . '/../' . $relativePath);
    if ($uploadsBase && $candidate && strpos($candidate, $uploadsBase . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) {
        @unlink($candidate);
    }
}
