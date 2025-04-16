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
define('STRIPE_SECRET_KEY', 'sk_test_51Qk0xIK6OliV3Y3axWQqASIev2DNBhPy6el5yuyweD1MqbFkB0EOewZlAaJTOsTgJ9uXCimqsR36HUGJwaS7w1q3005oOQ6qJg');
