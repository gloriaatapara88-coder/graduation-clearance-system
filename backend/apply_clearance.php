<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];

    // Insert clearance application
    $sql = "INSERT INTO clearance_applications (student_id, status) VALUES (?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $application_id = $conn->insert_id;

    // Insert clearance status for different departments
    $departments = ['Library', 'Finance', 'Dean', 'Sports', 'Hostel'];
    foreach ($departments as $dept) {
        $sql2 = "INSERT INTO clearance_status (application_id, department, cleared, comment) VALUES (?, ?, 'pending', '')";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("is", $application_id, $dept);
        $stmt2->execute();
    }

    header("Location: ../confirmation.php");
    exit;
}
?>