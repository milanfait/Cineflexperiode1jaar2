<?php
$servername = "localhost"; // or your DB host
$username = "root";        // your DB username
$password = "";            // your DB password
$dbname = "cineflexdb";  // your database name
    
try {
    // Create a new PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>