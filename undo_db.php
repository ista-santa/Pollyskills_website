<?php
require_once 'config/config.php';
try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $images = [
        'Web' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'Graphic' => 'https://images.unsplash.com/photo-1626785774573-4b799315345d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'Photography' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'Fashion' => 'https://images.unsplash.com/photo-1558769132-cb1fac0840c2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'
    ];

    foreach($images as $keyword => $url) {
        $stmt = $dbh->prepare("UPDATE courses SET thumbnail = ?, type = 'online' WHERE title LIKE ?");
        $stmt->execute([$url, "%$keyword%"]);
    }

    echo "DB Reverted.\n";
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
