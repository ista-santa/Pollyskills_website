<?php
require_once 'config/config.php';
try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $images = [
        'Web' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80',
        'Graphic' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=600&q=80',
        'Photography' => 'https://images.unsplash.com/photo-1605371924599-2d0365da26f5?auto=format&fit=crop&w=600&q=80',
        'Fashion' => 'https://images.unsplash.com/photo-1558769132-cb1fac0840c2?auto=format&fit=crop&w=600&q=80'
    ];

    foreach($images as $keyword => $url) {
        $stmt = $dbh->prepare("UPDATE courses SET thumbnail = ? WHERE title LIKE ?");
        $stmt->execute([$url, "%$keyword%"]);
    }

    echo "Images updated successfully.\n";
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
