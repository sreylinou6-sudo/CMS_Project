<?php
    $host = 'localhost';      
    $dbname = 'cms_db';    
    $username = 'root';       
    $password = '';           

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Alias $con to $pdo for backward compatibility with models using $con
        $con = $pdo; 
        
        // Default timezone for Khmer context
        date_default_timezone_set('Asia/Phnom_Penh');
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
?>