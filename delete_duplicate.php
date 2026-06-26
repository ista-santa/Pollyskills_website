<?php
require_once 'config/config.php';
try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Find duplicates for Graphic Design
    $stmt = $dbh->prepare("SELECT id FROM courses WHERE title LIKE '%Graphic Design%' ORDER BY id ASC");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) > 1) {
        // Keep the first one, delete the rest
        $first_id = $rows[0]['id'];
        $delete_stmt = $dbh->prepare("DELETE FROM courses WHERE title LIKE '%Graphic Design%' AND id != ?");
        $delete_stmt->execute([$first_id]);
        echo "Deleted duplicate Graphic Design courses.\n";
    } else {
        echo "No duplicates found for Graphic Design.\n";
    }
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
