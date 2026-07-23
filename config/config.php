<?php
/**
 * Global application configuration.
 * Edit the DB_* constants to match your local / server environment.
 */

// ---- Database ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'hms_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- Application ----
define('APP_NAME', 'MediCare HMS');
define('APP_URL', 'http://localhost/hms/public'); // change to your base URL (no trailing slash)
define('APP_TIMEZONE', 'Asia/Karachi');

// ---- Paths ----
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads');
define('UPLOAD_URL', APP_URL . '/uploads');

date_default_timezone_set(APP_TIMEZONE);

// ---- Sessions ----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Error display (turn OFF in production) ----
error_reporting(E_ALL);
ini_set('display_errors', 1);
