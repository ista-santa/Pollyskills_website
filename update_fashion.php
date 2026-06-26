<?php
require_once 'config/config.php';
try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $url = URLROOT . '/public/img/fashion_tailoring.png';
    $stmt = $dbh->prepare("UPDATE courses SET thumbnail = ? WHERE title LIKE '%Fashion%'");
    $stmt->execute([$url]);

    echo "Updated Fashion course thumbnail.\n";
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
