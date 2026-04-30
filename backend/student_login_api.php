<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
include 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['success'=>false,'message'=>'Invalid JSON']); exit; }

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
if (!$email || !$password) { echo json_encode(['success'=>false,'message'=>'Missing credentials']); exit; }

$stmt = $conn->prepare('SELECT user_id,password FROM users WHERE username=? AND role="student" LIMIT 1');
$stmt->bind_param('s',$email);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows===0) { echo json_encode(['success'=>false,'message'=>'Invalid credentials']); exit; }
$u = $res->fetch_assoc();
if (!password_verify($password, $u['password'])) { echo json_encode(['success'=>false,'message'=>'Invalid credentials']); exit; }

$user_id = $u['user_id'];
$stmt = $conn->prepare('SELECT * FROM students WHERE user_id=? LIMIT 1');
$stmt->bind_param('i',$user_id);
$stmt->execute();
$sres = $stmt->get_result();
if (!$sres || $sres->num_rows===0) { echo json_encode(['success'=>false,'message'=>'Student record not found']); exit; }
$student = $sres->fetch_assoc();

echo json_encode(['success'=>true,'student'=>$student]);
?>
