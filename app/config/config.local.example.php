<?php
// Template for app/config/config.local.php
//
// 1. Copy this file to app/config/config.local.php
// 2. Replace the placeholder values below with your own credentials.
//
// config.local.php is listed in .gitignore. Never commit it.

// Stripe secret key (Stripe Dashboard > Developers > API keys)
define('STRIPE_SECRET_KEY', 'sk_test_REPLACE_ME');

// Gmail app password for the SMTP account set in emailConfig.php
// (Google Account > Security > 2-Step Verification > App passwords)
define('SMTP_PASSWORD', 'REPLACE_ME');

// Notify.lk API key (Notify.lk dashboard > Settings > API Keys)
define('NOTIFYLK_API_KEY', 'REPLACE_ME');
