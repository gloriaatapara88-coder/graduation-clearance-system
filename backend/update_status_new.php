<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrator') {
    header("Location: ../login.php");
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    $_SESSION['error'] = 'Invalid security token. Please try again.';
    header("Location: ../admin_dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = validateInput($_POST['application_id'] ?? '', 'int');
    $department_id = validateInput($_POST['department_id'] ?? '', 'int');
    $cleared = validateInput($_POST['cleared'] ?? '', 'string');
    $comment = sanitizeInput($_POST['comment'] ?? '');

    if (!$application_id || !$department_id || !$cleared) {
        $_SESSION['error'] = 'Invalid input parameters.';
        header("Location: ../admin_dashboard.php");
        exit;
    }

    if (!in_array($cleared, ['cleared', 'not cleared', 'pending'])) {
        $_SESSION['error'] = 'Invalid status value.';
        header("Location: ../admin_dashboard.php");
        exit;
    }

    // Update clearance status for specific department only
    $sql = "UPDATE clearance_status SET cleared=?, comment=? WHERE application_id=? AND department_id=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $_SESSION['error'] = 'Database error. Please try again.';
        header("Location: ../admin_dashboard.php");
        exit;
    }

    $stmt->bind_param("ssii", $cleared, $comment, $application_id, $department_id);
    if (!$stmt->execute()) {
        $_SESSION['error'] = 'Error updating status. Please try again.';
        header("Location: ../admin_dashboard.php");
        exit;
    }

    // Check if all departments are cleared
    $check_sql = "SELECT COUNT(*) as pending_count FROM clearance_status WHERE application_id=? AND cleared='pending'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $application_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $check_data = $check_result->fetch_assoc();

    // Determine overall application status
    if ($check_data['pending_count'] == 0) {
        // Check if all departments are cleared
        $all_cleared_sql = "SELECT COUNT(*) as cleared_count FROM clearance_status WHERE application_id=? AND cleared='cleared'";
        $all_cleared_stmt = $conn->prepare($all_cleared_sql);
        $all_cleared_stmt->bind_param("i", $application_id);
        $all_cleared_stmt->execute();
        $all_cleared_result = $all_cleared_stmt->get_result();
        $all_cleared_data = $all_cleared_result->fetch_assoc();

        $total_sql = "SELECT COUNT(*) as total_count FROM clearance_status WHERE application_id=?";
        $total_stmt = $conn->prepare($total_sql);
        $total_stmt->bind_param("i", $application_id);
        $total_stmt->execute();
        $total_result = $total_stmt->get_result();
        $total_data = $total_result->fetch_assoc();

        if ($all_cleared_data['cleared_count'] == $total_data['total_count']) {
            $app_status = 'cleared';
        } else {
            $app_status = 'not cleared';
        }

        // Update application status
        $update_app_sql = "UPDATE clearance_applications SET status=? WHERE application_id=?";
        $update_app_stmt = $conn->prepare($update_app_sql);
        $update_app_stmt->bind_param("si", $app_status, $application_id);
        $update_app_stmt->execute();
    }

    $_SESSION['success'] = 'Status updated successfully!';
    header("Location: ../admin_dashboard.php");
    exit;
}
?>
