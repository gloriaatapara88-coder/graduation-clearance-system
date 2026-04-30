<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
include 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
    exit;
}

$required = ['name','regno','course','faculty','study_mode','year','email','password'];
foreach($required as $f) if (empty($data[$f])) { echo json_encode(['success'=>false,'message'=>"Missing $f"]); exit; }

$name = $data['name'];
$regno = $data['regno'];
$course = $data['course'];
$faculty = $data['faculty'];
$study_mode = $data['study_mode'];
$year = intval($data['year']);
$campus = $data['campus'] ?? 'Main Campus';
$email = $data['email'];
$password = $data['password'];

// check existing user/email
$stmt = $conn->prepare('SELECT user_id FROM users WHERE username=? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows>0) { echo json_encode(['success'=>false,'message'=>'Email already registered']); exit; }

// create user
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO users (username,password,role) VALUES (?,?,"student")');
$stmt->bind_param('ss',$email,$hash);
$ok = $stmt->execute();
if (!$ok) { echo json_encode(['success'=>false,'message'=>'Failed to create user']); exit; }
$user_id = $conn->insert_id;

// create student
$stmt = $conn->prepare('INSERT INTO students (user_id,name,regno,course,faculty,study_mode,year_graduation,campus) VALUES (?,?,?,?,?,?,?,?)');
$stmt->bind_param('isssssis',$user_id,$name,$regno,$course,$faculty,$study_mode,$year,$campus);
$ok = $stmt->execute();
if (!$ok) { echo json_encode(['success'=>false,'message'=>'Failed to create student']); exit; }
$student_id = $conn->insert_id;

// create application
$stmt = $conn->prepare("INSERT INTO clearance_applications (student_id, status) VALUES (?, 'pending')");
$stmt->bind_param('i',$student_id);
$stmt->execute();
$application_id = $conn->insert_id;

// create clearance status entries for existing departments
$dept_res = $conn->query('SELECT department_id,name FROM departments');
while($d = $dept_res->fetch_assoc()){
    $stmt = $conn->prepare('INSERT INTO clearance_status (application_id, department_id, cleared, comment) VALUES (?,?,"pending","")');
    $stmt->bind_param('ii',$application_id,$d['department_id']);
    $stmt->execute();
}

echo json_encode(['success'=>true,'application_id'=>$application_id]);
?>
