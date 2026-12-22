<?php
//Database Configuration
define('DB_HOST', 'localhost'); // The hostname where your database is hosted
define('DB_USER', 'root'); //The MySQL username (root is default in XAMPP).
define('DB_PASSWORD', ''); //I didn't give any password
define('DB_NAME', 'GPA_db');
// APPROOT
define('APPROOT', dirname(dirname(__FILE__))); //APPROOT = C:/xampp/htdocs/GPA-FrontEnd/app

//URLROOT
define('URLROOT', 'http://localhost/GPA-FrontEnd');

//WEBSITE_NAME
define('SITENAME', 'GrandParkArena');
define('STRIPE_PUBLISHABLE_KEY', 'pk_test_51Qk0xIK6OliV3Y3adYgSucbO8sc7at5ROFs8ByAqH4vOYVRZQrkvHlF5QFYpir1AXxxqx3Kf89EYxCRUjp9bYTck00vc4EMoNC');

// Secrets (Stripe secret key, SMTP password, Notify.lk API key) are not stored in the
// repository. They are defined in app/config/config.local.php, which is git-ignored.
// To set it up, copy app/config/config.local.example.php to config.local.php and fill it in.
$gpaLocalConfig = __DIR__ . '/config.local.php';
if (!is_file($gpaLocalConfig)) {
    error_log('GrandParkArena: app/config/config.local.php is missing.');
    http_response_code(500);
    exit('Configuration error: app/config/config.local.php is missing. '
        . 'Copy app/config/config.local.example.php to app/config/config.local.php and fill in your own values.');
}
require_once $gpaLocalConfig;

$gpaMissingSecrets = array_filter(
    ['STRIPE_SECRET_KEY', 'SMTP_PASSWORD', 'NOTIFYLK_API_KEY'],
    function ($name) { return !defined($name); }
);
if ($gpaMissingSecrets) {
    error_log('GrandParkArena: config.local.php does not define: ' . implode(', ', $gpaMissingSecrets));
    http_response_code(500);
    exit('Configuration error: app/config/config.local.php does not define: ' . implode(', ', $gpaMissingSecrets) . '.');
}
unset($gpaLocalConfig, $gpaMissingSecrets);
