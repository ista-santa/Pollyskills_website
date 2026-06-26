<?php
require_once 'config/config.php';

try {
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = file_get_contents('migrations.sql');
    $queries = explode(';', $sql);
    
    $dbh->exec("SET FOREIGN_KEY_CHECKS=0");

    foreach($queries as $query) {
        $query = trim($query);
        if(!empty($query)) {
            $dbh->exec($query);
        }
    }
    
    $dbh->exec("SET FOREIGN_KEY_CHECKS=1");

    echo "Migrations executed successfully.\n";
} catch (Exception $e) {
    die("Migration Error: " . $e->getMessage());
}
