<?php
/**
 * Konfigurasi Aplikasi & Database SR Laundry
 */

// Auto-detect Base URL agar berjalan di Laragon subfolder maupun virtual host
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$basePath = rtrim($scriptDir, '/');

define('BASE_URL', $protocol . $host . $basePath);
define('APP_NAME', 'SR Laundry');
define('APP_SUBTITLE', 'OPERATIONS PRO');
define('OUTLET_NAME', 'SR Laundry - Karang Joang');
define('OUTLET_ADDRESS', 'Jl. Sei Wain Km. 15 - Balikpapan Utara');

// Konfigurasi Database (sesuai sr_laundry.sql)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sr_laundry');
define('DB_CHARSET', 'utf8mb4');

// Zona waktu WITA (Balikpapan)
date_default_timezone_set('Asia/Makassar');
