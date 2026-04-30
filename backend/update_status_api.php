<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
include 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['success'=>false,'message'=>'Invalid JSON']); exit; }

$application_id = isset($data['application_id']) ? intval($data['application_id']) : 0;
$status = $data['status'] ?? '';
$comment = $data['comment'] ?? '';
$department = $data['department'] ?? null;

if (!$application_id) { echo json_encode(['success'=>false,'message'=>'Invalid application_id']); exit; }

// If department is provided, update/insert only that department's clearance_status row
if ($department) {
	if (!in_array($status, ['cleared','not cleared','pending'])) { echo json_encode(['success'=>false,'message'=>'Invalid status']); exit; }

	// Detect schema variant for clearance_status
	$hasDeptId = false;
	$colCheck = $conn->query("SHOW COLUMNS FROM clearance_status LIKE 'department_id'");
	if ($colCheck && $colCheck->num_rows>0) $hasDeptId = true;

	if ($hasDeptId) {
		// Resolve department id from name
		$dept_id = null;
		$dstmt = $conn->prepare('SELECT department_id FROM departments WHERE name = ? LIMIT 1');
		if ($dstmt) {
			$dstmt->bind_param('s', $department);
			$dstmt->execute();
			$dres = $dstmt->get_result();
			if ($dres && $dres->num_rows>0) {
				$drow = $dres->fetch_assoc();
				$dept_id = intval($drow['department_id']);
			}
		}

		if (!$dept_id) { echo json_encode(['success'=>false,'message'=>'Department not found']); exit; }

		// Check if row exists by department_id
		$check = $conn->prepare("SELECT 1 FROM clearance_status WHERE application_id=? AND department_id=? LIMIT 1");
		if ($check) {
			$check->bind_param('ii', $application_id, $dept_id);
			$check->execute();
			$r = $check->get_result();
			if ($r && $r->num_rows > 0) {
				$upd = $conn->prepare("UPDATE clearance_status SET cleared=?, comment=? WHERE application_id=? AND department_id=?");
				if ($upd) {
					$upd->bind_param('ssii', $status, $comment, $application_id, $dept_id);
					$upd->execute();
				}
			} else {
				$ins = $conn->prepare("INSERT INTO clearance_status (application_id, department_id, cleared, comment) VALUES (?, ?, ?, ?)");
				if ($ins) {
					$ins->bind_param('iiss', $application_id, $dept_id, $status, $comment);
					$ins->execute();
				}
			}
		}
	} else {
		// Legacy schema: clearance_status.department stores department name
		// Check if row exists
		$check = $conn->prepare("SELECT 1 FROM clearance_status WHERE application_id=? AND department=? LIMIT 1");
		if ($check) {
			$check->bind_param('is', $application_id, $department);
			$check->execute();
			$r = $check->get_result();
			if ($r && $r->num_rows > 0) {
				$upd = $conn->prepare("UPDATE clearance_status SET cleared=?, comment=? WHERE application_id=? AND department=?");
				if ($upd) {
					$upd->bind_param('ssis', $status, $comment, $application_id, $department);
					$upd->execute();
				}
			} else {
				$ins = $conn->prepare("INSERT INTO clearance_status (application_id, department, cleared, comment) VALUES (?, ?, ?, ?)");
				if ($ins) {
					$ins->bind_param('isss', $application_id, $department, $status, $comment);
					$ins->execute();
				}
			}
		}
	}

	// Recompute overall application status based on all department rows
	$csq = $conn->prepare("SELECT cleared FROM clearance_status WHERE application_id=?");
	$overall = 'pending';
	if ($csq) {
		$csq->bind_param('i', $application_id);
		$csq->execute();
		$cres = $csq->get_result();
		$allCleared = true;
		$anyNotCleared = false;
		while ($crow = $cres->fetch_assoc()) {
			$val = $crow['cleared'];
			if ($val !== 'cleared') $allCleared = false;
			if ($val === 'not cleared') $anyNotCleared = true;
		}

		if ($allCleared && $cres->num_rows > 0) {
			$overall = 'cleared';
		} elseif ($anyNotCleared) {
			$overall = 'not cleared';
		} else {
			$overall = 'pending';
		}

		$upApp = $conn->prepare("UPDATE clearance_applications SET status=? WHERE application_id=?");
		if ($upApp) {
			$upApp->bind_param('si', $overall, $application_id);
			$upApp->execute();
		}
	}

	echo json_encode(['success'=>true,'overall'=>$overall]);
	exit;
}

// Otherwise, update overall application status and (for backward compatibility) update all clearance_status rows
if (!in_array($status, ['cleared','not cleared','pending'])) { echo json_encode(['success'=>false,'message'=>'Invalid status']); exit; }

// Update application status
$stmt = $conn->prepare("UPDATE clearance_applications SET status=? WHERE application_id=?");
$stmt->bind_param('si', $status, $application_id);
$stmt->execute();

// Update clearance status entries for the application (set same status/comment for simplicity)
$stmt2 = $conn->prepare("UPDATE clearance_status SET cleared=?, comment=? WHERE application_id=?");
$stmt2->bind_param('ssi', $status, $comment, $application_id);
$stmt2->execute();

echo json_encode(['success'=>true]);
?>
