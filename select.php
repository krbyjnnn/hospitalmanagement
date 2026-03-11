<?php
require 'config.php';

$sql = "SELECT patients.patient_id, patients.full_name, patients.age, patients.gender, patients.contact_number
        FROM patients
        INNER JOIN consultations ON patients.patient_id = consultations.patient_id";

$stmt1 = $pdo->query($sql);
$users = $stmt1->fetchAll(PDO::FETCH_ASSOC);
?>