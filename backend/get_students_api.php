<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
include 'config.php';

$q = trim($_GET['q'] ?? '');
$limit = intval($_GET['limit'] ?? 50);

if ($q === '') {
    $stmt = $conn->prepare('SELECT s.student_id,s.name,s.regno,s.course,s.faculty,s.study_mode,s.year_graduation AS year,s.campus,u.username AS email FROM students s JOIN users u ON s.user_id = u.user_id ORDER BY s.name LIMIT ?');
    $stmt->bind_param('i',$limit);
} else {
    $like = "%" . $q . "%";
    $stmt = $conn->prepare('SELECT s.student_id,s.name,s.regno,s.course,s.faculty,s.study_mode,s.year_graduation AS year,s.campus,u.username AS email FROM students s JOIN users u ON s.user_id = u.user_id WHERE s.name LIKE ? OR s.regno LIKE ? OR u.username LIKE ? ORDER BY s.name LIMIT ?');
    $stmt->bind_param('sssi',$like,$like,$like,$limit);
}

$stmt->execute();
$res = $stmt->get_result();
$arr = [];
while($r = $res->fetch_assoc()) $arr[] = $r;

echo json_encode(['success'=>true,'students'=>$arr]);
?>
