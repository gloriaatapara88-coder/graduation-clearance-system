<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
include 'config.php';

$res = $conn->query('SELECT ca.application_id, ca.application_date, ca.status, s.name, s.regno, s.course, s.faculty, s.student_id FROM clearance_applications ca JOIN students s ON ca.student_id=s.student_id WHERE ca.status <> "cleared" ORDER BY ca.application_date DESC');
$apps = [];
while($r = $res->fetch_assoc()) $apps[] = $r;

echo json_encode(['success'=>true,'applications'=>$apps]);
?>
