<?php
/**
 * Configuration File
 */

// Site Configuration
define('SITE_NAME', 'Sovereign Car Rental');
define('SITE_URL', 'http://localhost/rental');
define('ADMIN_EMAIL', 'admin@sovereign.com');

// Path Configuration
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('ADMIN_PATH', ROOT_PATH . '/admin');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('ASSET_PATH', ROOT_PATH . '/assets');

// URL Configuration
define('BASE_URL', SITE_URL . '/public');
define('ADMIN_URL', SITE_URL . '/admin');
define('ASSET_URL', SITE_URL . '/assets');
define('UPLOAD_URL', SITE_URL . '/uploads');

// Security
define('SESSION_NAME', 'sovereign_rental_session');
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('ITEMS_PER_PAGE', 10);

// Upload Settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf']);

// Date/Time
date_default_timezone_set('Asia/Jakarta');
define('DATE_FORMAT', 'd/m/Y');
define('DATETIME_FORMAT', 'd/m/Y H:i');