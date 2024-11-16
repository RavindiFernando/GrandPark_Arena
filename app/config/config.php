<?php
    //Database Configuration
    define('DB_HOST','localhost');
    define('DB_USER','root');
    define('DB_PASSWORD',''); //I didn't give any password
    define('DB_NAME','GPA_db');
    // APPROOT
    define('APPROOT', dirname(dirname(__FILE__)));

    //URLROOT
    define('URLROOT', 'http://localhost/GPA-FrontEnd');

    //WEBSITE_NAME
    define('SITENAME', 'GrandParkArena');

    /* $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        echo "Connection successful!";
    } */
    