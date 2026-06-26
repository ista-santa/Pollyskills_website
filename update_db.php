<?php
require_once 'config/config.php';
try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fashion Design to physical
    $dbh->exec("UPDATE courses SET type = 'physical' WHERE title LIKE '%Fashion%'");
    
    // Others to hybrid
    $dbh->exec("UPDATE courses SET type = 'hybrid' WHERE title NOT LIKE '%Fashion%'");

    echo "Course types updated successfully.\n";
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
