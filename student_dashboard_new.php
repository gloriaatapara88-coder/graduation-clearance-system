<?php
session_start();
include 'backend/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Get student info - fixed to use user_id relationship
$sql = "SELECT s.* FROM students s JOIN users u ON s.user_id = u.user_id WHERE u.user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Database error: " . $conn->error);
}
$stmt->bind_param("i", $user['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Student record not found.");
}

// Check if student has applied for clearance
$app_sql = "SELECT application_id, status FROM clearance_applications WHERE student_id = ?";
$app_stmt = $conn->prepare($app_sql);
$app_stmt->bind_param("i", $student['student_id']);
$app_stmt->execute();
$app_result = $app_stmt->get_result();
$application = $app_result->fetch_assoc();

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
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors">
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <?php include 'banner_new.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                Welcome, <?= escapeHTML($student['name']) ?>! 
            </h1>
            <p class="text-gray-600 dark:text-gray-400">Student Portal</p>
        </div>

        <!-- Messages -->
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

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Student Information Card -->
            <div class="md:col-span-2">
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
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Year of Graduation</label>
                            <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['year_graduation']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Campus</label>
                            <p class="text-lg text-gray-900 dark:text-white mt-1"><?= escapeHTML($student['campus']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                        <span class="text-3xl mr-3">📊</span>
                        Application Status
                    </h2>

                    <?php if ($application): ?>
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">Status</span>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    <?php
                                    if ($application['status'] === 'cleared') {
                                        echo 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300';
                                    } elseif ($application['status'] === 'not cleared') {
                                        echo 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300';
                                    } else {
                                        echo 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300';
                                    }
                                    ?>">
                                    <?= ucfirst(escapeHTML($application['status'])) ?>
                                </span>
                            </div>
                            <a href="report.php" class="inline-block mt-4 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                                View Details
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                            <p class="text-blue-900 dark:text-blue-300 font-semibold">
                                ℹ️ No application yet
                            </p>
                            <p class="text-blue-800 dark:text-blue-200 text-sm mt-1">
                                Submit your application below to begin the clearance process.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Action Section -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">📝 Apply for Clearance</h2>
            
            <?php if ($application): ?>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                    <p class="text-yellow-900 dark:text-yellow-300 font-semibold">
                        ⚠️ You have already submitted an application
                    </p>
                    <p class="text-yellow-800 dark:text-yellow-200 text-sm mt-1">
                        You can only have one active clearance application at a time. Check your status in the report above.
                    </p>
                </div>
            <?php else: ?>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Click the button below to submit your graduation clearance application. Your application will be routed to all relevant departments for review.
                </p>

                <form method="POST" action="backend/apply_clearance.php" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= escapeHTML($csrf_token) ?>">
                    <input type="hidden" name="student_id" value="<?= escapeHTML($student['student_id']) ?>">
                    
                    <button 
                        type="submit"
                        class="w-full md:w-auto bg-green-600 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg transition-colors transform hover:scale-105 active:scale-95 flex items-center justify-center"
                        onclick="return confirm('Are you sure you want to submit your clearance application?');"
                    >
                        <span class="text-xl mr-3">✓</span>
                        Submit Application
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-16 bg-gray-100 dark:bg-gray-800 py-8 text-center text-gray-600 dark:text-gray-400">
        <p>Need help? <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:underline">Contact Support</a></p>
        <div class="mt-4 space-x-4">
            <a href="report.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">View Report</a>
            <span>•</span>
            <a href="logout.php" class="text-indigo-600 dark:text-indigo-400  hover:underline">Logout</a>
        </div>
    </div>
</body>
</html>
