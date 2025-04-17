<?php
// File: app/config/emailConfig.php
// This file contains configuration for PHPMailer

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com'); // Use Gmail SMTP or your preferred SMTP server
define('SMTP_PORT', 587); // TLS port (587) or SSL port (465)
define('SMTP_USERNAME', 'ravindifernando3@gmail.com'); // Your email address
define('SMTP_PASSWORD', 'bnda olyt qtjd btcd'); // Your email password or app-specific password
define('SMTP_FROM_EMAIL', 'ravindifernando3@gmail.com'); // Sender email address
define('SMTP_FROM_NAME', 'Grand Park Arena'); // Sender name

// Note for Gmail users:
// For security reasons, Google might block access to your account from "less secure apps".
// You have two options:
// 1. Enable "Less secure app access" in your Google account settings (not recommended for security)
// 2. Create an "App Password" in your Google account security settings (recommended)
//    - Go to your Google Account > Security > 2-Step Verification > App passwords
//    - Generate a new app password for "Mail" and use it as SMTP_PASSWORD
