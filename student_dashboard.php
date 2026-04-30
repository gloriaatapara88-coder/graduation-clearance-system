<?php
include 'backend/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Resolve student record using users→students relationship
$student = null;
if (!empty($user['user_id'])) {
    $sql = "SELECT s.* FROM students s JOIN users u ON s.user_id = u.user_id WHERE u.user_id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('i', $user['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
    }
}

// Fallback: search by username/email
if (!$student && !empty($user['username'])) {
    $u = $user['username'];
    $sql = "SELECT s.* FROM students s JOIN users u ON s.user_id = u.user_id WHERE u.username = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('s', $u);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
    }
}

if (!$student) {
    die("Student record not found. Please contact administration.");
}

$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Graduation Clearance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors">
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <?php include 'banner.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                Welcome, <?= escapeHTML($student['name']) ?>! 
            </h1>
            <p class="text-gray-600 dark:text-gray-400">Student Portal</p>
        </div>
        
        <!-- Link to the full clearance report (per-department details available on report.php) -->
        <div class="mt-8 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 text-blue-900 dark:text-blue-300 rounded-lg p-6">
            <p class="font-semibold">View Your Clearance Report</p>
            <p class="mt-2">Department-level statuses and comments are available on the <a href="report.php" class="underline font-semibold">Clearance Report</a> page.</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 rounded-lg">
                <p class="font-semibold">⚠️ Error:</p>
                <p><?= escapeHTML($error) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 rounded-lg">
                <p class="font-semibold">✓ Success:</p>
                <p><?= escapeHTML($success) ?></p>
            </div>
        <?php endif; ?>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                    <span class="text-3xl mr-3">📋</span>
                    Student Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Full Name</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['name']) ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Registration Number</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['regno']) ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Course</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['course']) ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Faculty</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['faculty']) ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Study Mode</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['study_mode']) ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Campus</label>
                        <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['campus']) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                    <span class="text-3xl mr-3">📊</span>
                    Apply for Clearance
                </h2>

                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Click the button below to submit your graduation clearance application.
                </p>

                <form method="POST" action="backend/apply_clearance.php" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= escapeHTML($csrf_token) ?>">
                    <input type="hidden" name="student_id" value="<?= escapeHTML($student['student_id']) ?>">
                    
                    <button 
                        type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg transition-colors transform hover:scale-105 active:scale-95"
                        onclick="return confirm('Are you sure you want to submit your clearance application?');"
                    >
                        <span class="text-xl mr-3">✓</span>
                        Submit Application
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-16 bg-gray-100 dark:bg-gray-800 py-8 text-center text-gray-600 dark:text-gray-400">
        <div class="space-x-4">
            <a href="report.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">View Report</a>
            <span>•</span>
            <a href="logout.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">Logout</a>
        </div>
    </div>
</body>
</html>
