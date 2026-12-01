# Dr. Gupta's Dental Clinic — PHP & MySQL Website

A complete, production-ready dental clinic website built with **HTML5, CSS3, Vanilla JavaScript, PHP, and MySQL** — engineered specifically for **Hostinger Premium Shared Hosting** (no Node.js, npm, React, or Vite required to run in production).

---

## Project Structure (Hostinger `public_html/`)

Upload these PHP, asset, config, and SQL files directly to your Hostinger `public_html/` folder:

- `index.php` — Homepage with interactive Three.js 3D tooth, clinic overview, curated treatments, verified Google rating (`4.9 ★ · 1,046 reviews`), and visit band
- `about.php` — Clinic introduction and patient-centered care philosophy
- `treatments.php` — Dynamic treatments directory powered by MySQL
- `doctor.php` — Dynamic dentist profile powered by MySQL
- `gallery.php` — Responsive gallery with category filters and accessible lightbox
- `contact.php` — Clinic details, accurate hours, Google Map, WhatsApp integration, and functional PHP/MySQL appointment enquiry form
- `includes/` — Shared header, footer, PDO MySQL connection, validation, CSRF, and secure file upload helpers
- `admin/` — Protected PHP administration panel (dashboard, appointments, treatments, gallery uploads, doctor profile, clinic settings & hours)
- `config/database.php` & `config/database.example.php` — MySQL credentials configuration
- `assets/` — CSS, Vanilla JavaScript, and verified local clinic imagery
- `uploads/` — Protected upload directory for gallery, treatments, and doctor portraits
- `database.sql` — Complete MySQL schema and verified initial seed data

---

## Step-by-Step Hostinger Installation Guide

### 1. Create a MySQL Database on Hostinger
1. Log in to your **Hostinger hPanel**.
2. Go to **Databases → Management**.
3. Create a new **MySQL Database** and **MySQL User** with a strong password.
4. Note down your **Database Name**, **Username**, **Password**, and **Database Host** (usually `localhost`).

### 2. Import `database.sql` Using phpMyAdmin
1. In Hostinger hPanel, open **Databases → phpMyAdmin** and click **Enter phpMyAdmin** next to your new database.
2. Select your database from the left sidebar.
3. Click the **Import** tab at the top.
4. Click **Choose File**, select `database.sql`, and click **Import** (or **Go**).
5. Confirm all 8 tables (`admin_users`, `appointments`, `treatments`, `gallery_images`, `doctor_profile`, `clinic_settings`, `opening_hours`, `page_contents`) were created.

### 3. Update Database Credentials
1. Open `config/database.php` (you can refer to `config/database.example.php`).
2. Replace `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` with the exact credentials created in Step 1:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'your_hostinger_db_name');
   define('DB_USER', 'your_hostinger_db_user');
   define('DB_PASS', 'your_strong_db_password');
   ```

### 4. Upload Website Files to Hostinger
1. In Hostinger hPanel, open **Files → File Manager** (or connect via FTP/SFTP).
2. Navigate into `public_html/`.
3. Upload the PHP project files and folders:
   - `index.php`, `about.php`, `treatments.php`, `doctor.php`, `gallery.php`, `contact.php`, `.htaccess`
   - `includes/`, `config/`, `assets/`, `admin/`, `uploads/`
   - *(Note: Do not upload `node_modules/`, `src/`, `package.json`, `vite.config.ts`, or `tsconfig.json` — those belong solely to the AI Studio sandbox preview and are not needed on Hostinger.)*
4. Ensure the `uploads/` folder (and its `gallery/`, `treatments/`, `doctor/` subfolders) have writable permissions (`755`).

### 5. Create the Initial Administrator Account Securely
1. Immediately after uploading and importing `database.sql`, visit:
   `https://yourdomain.com/admin/login.php`
2. Because `admin_users` starts empty (no default weak passwords are shipped), the page automatically displays a **one-time Initial Admin Account Setup** form.
3. Choose a username, enter your name and email, and set a strong password (minimum 10 characters).
4. Once submitted, your password is hashed with PHP `password_hash()` and the setup screen **locks permanently** — no public registration exists afterward.

### 6. Open the Public Website
Visit `https://yourdomain.com/` to view the live clinic website across desktop and mobile.

### 7. Open the Admin Panel
Visit `https://yourdomain.com/admin/login.php` anytime (this link is intentionally omitted from public navigation).

### 8. Manage Appointment Enquiries
1. Log into `/admin/`.
2. Open **Appointments** to filter by **Pending / Contacted / Completed**, search by patient name or phone, add internal staff notes, update status, or delete entries.
3. Use **Treatments**, **Gallery**, **Doctor Profile**, and **Clinic Info & Hours** to keep website content, photos, and timings up to date.
