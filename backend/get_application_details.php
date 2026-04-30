<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrator') {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$application_id = validateInput($_GET['application_id'] ?? '', 'int');

if (!$application_id) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid application ID']);
    exit;
}

// Get departments
$dept_sql = "SELECT department_id, name FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);
$departments = [];
while ($dept_row = $dept_result->fetch_assoc()) {
    $departments[] = $dept_row;
}

// Get clearance statuses for this application
$status_sql = "SELECT department_id, cleared, comment FROM clearance_status WHERE application_id = ?";
$status_stmt = $conn->prepare($status_sql);
$status_stmt->bind_param("i", $application_id);
$status_stmt->execute();
$status_result = $status_stmt->get_result();
$statuses = [];
while ($status_row = $status_result->fetch_assoc()) {
    $statuses[] = $status_row;
}

header('Content-Type: application/json');
echo json_encode([
    'departments' => $departments,
    'statuses' => $statuses
]);
?>
