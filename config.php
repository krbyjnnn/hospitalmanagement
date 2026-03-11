<?php
$hostname = "localhost";
$dbname = "hospitalmanagement";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$hostname;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed". $e->getMessage());
}
?>