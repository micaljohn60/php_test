<?php
$servername = "127.0.0.1";
$username   = "root";
$password   = "";
$dbname     = "test_cake";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

    // Set error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected successfully!";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
