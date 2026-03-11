<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $patient_id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
    $stmt->execute([$patient_id]);
    
    header("Location: landing.php");
    exit;
}
?>