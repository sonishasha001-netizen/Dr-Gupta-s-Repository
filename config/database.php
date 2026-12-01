<?php
/**
 * Database Configuration
 * Update these values with your Hostinger MySQL database details
 * (or set DB_HOST, DB_NAME, DB_USER, DB_PASS environment variables).
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'dr_gupta_dental');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');
