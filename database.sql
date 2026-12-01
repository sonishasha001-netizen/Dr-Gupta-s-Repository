-- Dr. Gupta's Dental Clinic — MySQL Database Schema & Verified Seed Data
-- Compatible with MySQL 5.7+ / MySQL 8.0+ / MariaDB 10.3+ on Hostinger Shared Hosting

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";

/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- 1. Admin Users Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_username` (`username`),
  UNIQUE KEY `uniq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Appointments / Enquiries Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `preferred_date` DATE NOT NULL,
  `preferred_time` VARCHAR(40) NOT NULL,
  `treatment` VARCHAR(120) NOT NULL,
  `message` TEXT NULL,
  `status` ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
  `admin_notes` TEXT NULL,
  `submission_hash` CHAR(64) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_appointments_status` (`status`),
  KEY `idx_appointments_date` (`preferred_date`),
  KEY `idx_appointments_hash` (`submission_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Treatments Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `treatments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL,
  `title` VARCHAR(140) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Dental Care',
  `short_description` TEXT NOT NULL,
  `detailed_description` TEXT NOT NULL,
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  `illustration_key` VARCHAR(50) NOT NULL DEFAULT 'general',
  `display_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_treatment_slug` (`slug`),
  KEY `idx_treatments_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Gallery Images Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(140) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Clinic',
  `caption` VARCHAR(255) NULL DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_order` (`display_order`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Doctor Profile Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `doctor_profile` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `doctor_name` VARCHAR(140) NOT NULL,
  `role_title` VARCHAR(140) NOT NULL,
  `qualifications` VARCHAR(255) NOT NULL DEFAULT '',
  `specialization` VARCHAR(255) NOT NULL DEFAULT '',
  `bio` TEXT NOT NULL,
  `photo_path` VARCHAR(255) NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Clinic Settings Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clinic_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `clinic_name` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `whatsapp_number` VARCHAR(30) NOT NULL,
  `address` TEXT NOT NULL,
  `google_profile_url` VARCHAR(255) NOT NULL,
  `google_maps_embed_query` VARCHAR(255) NOT NULL,
  `google_rating` VARCHAR(10) NOT NULL DEFAULT '4.9',
  `google_reviews_count` VARCHAR(20) NOT NULL DEFAULT '1,046',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Opening Hours Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `opening_hours` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `day_name` VARCHAR(20) NOT NULL,
  `hours_text` VARCHAR(80) NOT NULL,
  `is_closed` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_day_name` (`day_name`),
  KEY `idx_hours_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Website Content Blocks Table
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `page_contents` (
  `content_key` VARCHAR(80) NOT NULL,
  `content_label` VARCHAR(120) NOT NULL,
  `content_value` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`content_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- VERIFIED INITIAL SEED DATA (No Fabricated Information)
-- ========================================================

INSERT INTO `clinic_settings`
(`id`, `clinic_name`, `phone`, `whatsapp_number`, `address`, `google_profile_url`, `google_maps_embed_query`, `google_rating`, `google_reviews_count`)
VALUES
(
  1,
  'Dr. Gupta''s Dental Clinic',
  '085659 09989',
  '918565909989',
  'Shop No. 1 (Basement), Haaji Aftab Market, Near Reliance Smart Point, Kalindipuram, Prayagraj, Uttar Pradesh 211015, India.',
  'https://share.google/o5O2XS1yXHr92odNp',
  'Dr. Gupta''s Dental Clinic, Shop No. 1, Haaji Aftab Market, Kalindipuram, Prayagraj, Uttar Pradesh 211015',
  '4.9',
  '1,046'
)
ON DUPLICATE KEY UPDATE `clinic_name` = VALUES(`clinic_name`);

INSERT INTO `opening_hours` (`day_name`, `hours_text`, `is_closed`, `sort_order`) VALUES
('Monday', '10:00 AM – 9:00 PM', 0, 1),
('Tuesday', '10:00 AM – 9:00 PM', 0, 2),
('Wednesday', '10:00 AM – 9:00 PM', 0, 3),
('Thursday', '10:00 AM – 9:00 PM', 0, 4),
('Friday', '10:00 AM – 9:00 PM', 0, 5),
('Saturday', '10:00 AM – 9:00 PM', 0, 6),
('Sunday', '10:00 AM – 2:00 PM', 0, 7)
ON DUPLICATE KEY UPDATE `hours_text` = VALUES(`hours_text`);

INSERT INTO `doctor_profile` (`id`, `doctor_name`, `role_title`, `qualifications`, `specialization`, `bio`, `photo_path`) VALUES
(
  1,
  'Dr. Gupta',
  'Dr. Gupta''s Dental Clinic — Kalindipuram, Prayagraj',
  '',
  'Comprehensive Patient-Centered Dental Care',
  'Dr. Gupta''s Dental Clinic serves patients in Kalindipuram, Prayagraj with a calm, attentive, and transparent approach to oral health. Every consultation begins with listening carefully to your concerns and walking you through suitable care options at a comfortable pace. Detailed academic credentials and portrait photography can be updated directly through the clinic administration panel.',
  NULL
)
ON DUPLICATE KEY UPDATE `doctor_name` = VALUES(`doctor_name`);

INSERT INTO `treatments` (`slug`, `title`, `category`, `short_description`, `detailed_description`, `image_path`, `illustration_key`, `display_order`, `is_active`) VALUES
(
  'root-canal-treatment',
  'Root Canal Treatment (RCT)',
  'Restorative Care',
  'Focused endodontic care designed to clean infected tooth pulp, relieve discomfort, and preserve your natural tooth structure.',
  'Root canal therapy addresses inflammation or infection inside the tooth. During a consultation, the dentist evaluates the tooth and discusses each step clearly, including post-treatment restoration options to help protect the treated tooth for everyday chewing.',
  'assets/images/treatments/rct.jpg',
  'rct',
  1,
  1
),
(
  'dental-implants',
  'Dental Implants',
  'Tooth Replacement',
  'Fixed tooth replacement solutions designed to support missing teeth and restore natural biting balance.',
  'Dental implants provide a stable foundation for replacement teeth when one or more natural teeth are missing. Your dentist will evaluate bone support, oral health, and suitability during an in-clinic examination before recommending a personalized treatment plan.',
  'assets/images/treatments/implant.jpg',
  'implant',
  2,
  1
),
(
  'dental-crowns',
  'Dental Crowns',
  'Prosthetic Dentistry',
  'Custom-fitted tooth restorations that cover and protect weakened, cracked, or heavily restored teeth.',
  'A dental crown encases the visible portion of a tooth to help reinforce its structure and restore shape and alignment. Material choices and preparation steps are explained in detail during your visit so you know what to expect.',
  'assets/images/treatments/crown.jpg',
  'crown',
  3,
  1
),
(
  'orthodontic-braces',
  'Braces & Alignment',
  'Orthodontic Care',
  'Guided orthodontic planning to gradually align crowded, spaced, or misaligned teeth for balanced bite function.',
  'Orthodontic care addresses both tooth alignment and jaw bite harmony. Following an assessment of your teeth and bite, the clinic outlines appropriate alignment options and expected follow-up schedules.',
  'assets/images/treatments/braces.jpg',
  'braces',
  4,
  1
),
(
  'teeth-whitening',
  'Teeth Whitening',
  'Aesthetic Care',
  'Supervised shade-brightening procedures aimed at gently lifting surface stains while prioritizing enamel comfort.',
  'Professional teeth whitening begins with an oral checkup to confirm teeth and gums are healthy before treatment. The clinic advises on realistic shade expectations and everyday care to maintain a clean, natural appearance.',
  'assets/images/treatments/whitening.jpg',
  'whitening',
  5,
  1
),
(
  'dental-veneers',
  'Dental Veneers',
  'Aesthetic Care',
  'Thin, custom-crafted front-surface restorations designed to refine the contour, spacing, and appearance of visible teeth.',
  'Veneers are tailored restorations placed over the front surface of selected teeth to address chips, minor gaps, or uneven contours. Every case is planned conservatively after examining enamel condition.',
  'assets/images/treatments/veneers.jpg',
  'veneers',
  6,
  1
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `image_path` = VALUES(`image_path`);

INSERT INTO `gallery_images` (`title`, `category`, `caption`, `image_path`, `display_order`) VALUES
(
  'Patient Consultation & Dental Care',
  'Clinic Care',
  'Warm, attentive consultation environment at Dr. Gupta''s Dental Clinic.',
  'assets/images/clinic-hero.jpg',
  1
),
(
  'Serene Treatment Atmosphere',
  'Clinic Care',
  'Bright, calm dental care atmosphere designed for patient comfort.',
  'assets/images/clinic-suite.jpg',
  2
),
(
  'Endodontic Root Canal Study',
  'Restorative Visuals',
  'Illustrative model showing precision root canal preservation.',
  'assets/images/treatments/rct.jpg',
  2
),
(
  'Titanium Implant & Ceramic Crown',
  'Restorative Visuals',
  'Illustrative titanium dental implant and porcelain crown pairing.',
  'assets/images/treatments/implant.jpg',
  3
),
(
  'Handcrafted Porcelain Crowns',
  'Prosthetic Visuals',
  'Illustrative custom-shaded ceramic dental crown restorations.',
  'assets/images/treatments/crown.jpg',
  4
),
(
  'Porcelain Veneers & Shade Guide',
  'Aesthetic Visuals',
  'Illustrative ultra-thin veneers matched to natural tooth shades.',
  'assets/images/treatments/veneers.jpg',
  5
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

INSERT INTO `page_contents` (`content_key`, `content_label`, `content_value`) VALUES
('hero_headline', 'Hero Headline', 'A healthier smile starts here.'),
('hero_subheadline', 'Hero Supporting Copy', 'Thoughtful, patient-centered dentistry in Kalindipuram, Prayagraj. From everyday checkups to restorative and aesthetic care, every visit is guided by clarity, comfort, and attentive clinical judgement.'),
('about_intro', 'About Page Introduction', 'Located in Kalindipuram, Prayagraj, Dr. Gupta''s Dental Clinic provides an approachable, calm clinical setting where patients receive clear guidance and unhurried dental consultations.'),
('about_philosophy', 'Care Philosophy', 'Good dentistry is built on trust, clear communication, and respect for every patient''s comfort. Before any procedure begins, we take time to explain findings in plain language and review suitable options together.'),
('contact_intro', 'Contact & Enquiry Notice', 'Submit your preferred date and time below to send an appointment enquiry to our reception desk. Our team will reach out by phone or WhatsApp to confirm your visit slot.')
ON DUPLICATE KEY UPDATE `content_label` = VALUES(`content_label`);

COMMIT;
