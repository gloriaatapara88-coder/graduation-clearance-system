<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrator') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = $_POST['application_id'];
    $cleared = $_POST['cleared'];
    $comment = $_POST['comment'] ?? '';

    // Update clearance application status
    $sql = "UPDATE clearance_applications SET status=? WHERE application_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $cleared, $application_id);
    $stmt->execute();

    // Update clearance status for all departments (simplified - in real app, each department would have separate status)
    $sql2 = "UPDATE clearance_status SET cleared=?, comment=? WHERE application_id=?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("ssi", $cleared, $comment, $application_id);
    $stmt2->execute();

    header("Location: ../admin_dashboard.php");
    exit;
}
?>