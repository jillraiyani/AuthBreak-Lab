<?php
$conn = mysqli_connect(
    DB_HOST = localhost, // MySQL Host
    DB_USER = root,      // MySQL Username
    DB_PASS = your_password, // MySQL Password
    DB_NAME = login_demo   // Database Name
);
$conn = mysqli_connect(
    "localhost",     // MySQL Host
    "root",          // MySQL Username
    "your_password",  // MySQL Password
    "login_demo"     // Database Name
);

if (!$conn) {
    die("Database connection failed");
}
