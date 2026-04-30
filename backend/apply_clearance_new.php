<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    $_SESSION['error'] = 'Invalid security token. Please try again.';
    header("Location: ../student_dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = validateInput($_POST['student_id'] ?? '', 'int');

    if (!$student_id) {
        $_SESSION['error'] = 'Invalid student ID.';
        header("Location: ../student_dashboard.php");
        exit;
    }

    // Check if student has already applied for clearance
    $check_sql = "SELECT COUNT(*) as count FROM clearance_applications WHERE student_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        $_SESSION['error'] = 'Database error. Please try again.';
        header("Location: ../student_dashboard.php");
        exit;
    }
    
    $check_stmt->bind_param("i", $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $check_data = $check_result->fetch_assoc();

    if ($check_data['count'] > 0) {
        $_SESSION['error'] = 'You have already applied for clearance. Please check your status in the report.';
        header("Location: ../student_dashboard.php");
        exit;
    }

    // Insert clearance application
    $sql = "INSERT INTO clearance_applications (student_id, status) VALUES (?, 'pending')";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $_SESSION['error'] = 'Error creating application. Please try again.';
        header("Location: ../student_dashboard.php");
        exit;
    }

    $stmt->bind_param("i", $student_id);
    if (!$stmt->execute()) {
        $_SESSION['error'] = 'Error creating application. Please try again.';
        header("Location: ../student_dashboard.php");
        exit;
    }

    $application_id = $conn->insert_id;

    // Insert clearance status for different departments
    $departments_sql = "SELECT department_id FROM departments";
    $departments_result = $conn->query($departments_sql);
    
    if ($departments_result) {
        while ($dept_row = $departments_result->fetch_assoc()) {
            $department_id = $dept_row['department_id'];
            $sql2 = "INSERT INTO clearance_status (application_id, department_id, cleared, comment) VALUES (?, ?, 'pending', '')";
            $stmt2 = $conn->prepare($sql2);
            if ($stmt2) {
                $stmt2->bind_param("ii", $application_id, $department_id);
                $stmt2->execute();
            }
        }
    }

    $_SESSION['success'] = 'Application submitted successfully!';
    header("Location: ../confirmation.php");
    exit;
}
?>
