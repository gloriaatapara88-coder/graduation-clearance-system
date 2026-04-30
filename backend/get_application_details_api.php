<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
include 'config.php';

$email = $_GET['email'] ?? '';
if (!$email) { echo json_encode(['success'=>false,'message'=>'Missing email']); exit; }

// find student
$stmt = $conn->prepare('SELECT s.* FROM students s JOIN users u ON s.user_id=u.user_id WHERE u.username=? LIMIT 1');
$stmt->bind_param('s',$email);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows===0) { echo json_encode(['success'=>false,'message'=>'Student not found']); exit; }
$student = $res->fetch_assoc();

// find application
$stmt = $conn->prepare('SELECT * FROM clearance_applications WHERE student_id=? LIMIT 1');
$stmt->bind_param('i',$student['student_id']);
$stmt->execute();
$appres = $stmt->get_result();
if (!$appres || $appres->num_rows===0){ echo json_encode(['success'=>true,'student'=>$student,'departments'=>[]]); exit; }
$app = $appres->fetch_assoc();

// Some installations store department references as department_id, others as department name.
// Detect which column exists and build the appropriate query.
$departments = [];
$hasDeptId = false;
$colCheck = $conn->query("SHOW COLUMNS FROM clearance_status LIKE 'department_id'");
if ($colCheck && $colCheck->num_rows>0) $hasDeptId = true;

if ($hasDeptId) {
	$stmt = $conn->prepare('SELECT d.name, cs.cleared as status, cs.comment FROM clearance_status cs JOIN departments d ON cs.department_id=d.department_id WHERE cs.application_id=?');
	$stmt->bind_param('i',$app['application_id']);
	$stmt->execute();
	$dres = $stmt->get_result();
	while($r = $dres->fetch_assoc()) $departments[] = $r;
} else {
	// fallback: clearance_status.department stores department name
	$stmt = $conn->prepare('SELECT d.name, cs.cleared as status, cs.comment FROM clearance_status cs JOIN departments d ON cs.department = d.name WHERE cs.application_id=?');
	$stmt->bind_param('i',$app['application_id']);
	$stmt->execute();
	$dres = $stmt->get_result();
	while($r = $dres->fetch_assoc()) $departments[] = $r;
}

echo json_encode(['success'=>true,'student'=>$student,'application'=>$app,'departments'=>$departments]);
?>
