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
$stmt->bind_param("i", $user['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Student record not found.");
}

$sql2 = "SELECT cs.*, d.name as department_name FROM clearance_status cs
         JOIN clearance_applications ca ON cs.application_id = ca.application_id
         JOIN departments d ON cs.department_id = d.department_id
         WHERE ca.student_id=?
         ORDER BY d.name";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $student['student_id']);
$stmt2->execute();
$result2 = $stmt2->get_result();

// Get application info
$app_sql = "SELECT * FROM clearance_applications WHERE student_id = ?";
$app_stmt = $conn->prepare($app_sql);
$app_stmt->bind_param("i", $student['student_id']);
$app_stmt->execute();
$app_result = $app_stmt->get_result();
$application = $app_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clearance Report - Graduation Clearance System</title>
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

        function printReport() {
            window.print();
        }
    </script>

    <?php include 'banner_new.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                Clearance Report
            </h1>
            <p class="text-gray-600 dark:text-gray-400">Your graduation clearance status</p>
        </div>

        <?php if (!$application): ?>
            <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 text-blue-900 dark:text-blue-300 rounded-lg p-6">
                <p class="font-semibold text-lg">ℹ️ No Application Yet</p>
                <p class="mt-2">You haven't submitted a clearance application yet. <a href="student_dashboard.php" class="underline font-semibold">Go back to submit one.</a></p>
            </div>
        <?php else: ?>
            <!-- Student Information Card -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-8 border border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">📋 Student Information</h2>
                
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
                </div>
            </div>

            <!-- Overall Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-8 border border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">📊 Overall Status</h2>
                
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">Application Status</p>
                        <p class="text-3xl font-bold
                            <?php
                            if ($application['status'] === 'cleared') {
                                echo 'text-green-600 dark:text-green-400';
                            } elseif ($application['status'] === 'not cleared') {
                                echo 'text-red-600 dark:text-red-400';
                            } else {
                                echo 'text-yellow-600 dark:text-yellow-400';
                            }
                            ?>">
                            <?= ucfirst(escapeHTML($application['status'])) ?>
                        </p>
                    </div>
                    <div class="text-6xl">
                        <?php
                        if ($application['status'] === 'cleared') {
                            echo '✅';
                        } elseif ($application['status'] === 'not cleared') {
                            echo '❌';
                        } else {
                            echo '⏳';
                        }
                        ?>
                    </div>
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400 mt-4">
                    Submitted on <?= date('F d, Y \a\t H:i A', strtotime($application['application_date'])) ?>
                </p>
            </div>

            <!-- Department Status Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700 mb-8">
                <div class="p-8 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">🏛️ Department Status</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Department</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Comment</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php while($row = $result2->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white"><?= escapeHTML($row['department_name']) ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        <?php
                                        if ($row['cleared'] === 'cleared') {
                                            echo 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300';
                                        } elseif ($row['cleared'] === 'not cleared') {
                                            echo 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300';
                                        } else {
                                            echo 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300';
                                        }
                                        ?>">
                                        <?= ucfirst(escapeHTML($row['cleared'])) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                    <?= $row['comment'] ? escapeHTML($row['comment']) : '<span class="text-gray-400 dark:text-gray-500">—</span>' ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 mb-8 print:hidden">
                <button onclick="printReport()" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition-colors flex items-center gap-2">
                    <span>🖨️</span> Print Report
                </button>
                <a href="student_dashboard.php" class="bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 dark:hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition-colors flex items-center gap-2">
                    <span>←</span> Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="mt-16 bg-gray-100 dark:bg-gray-800 py-8 text-center text-gray-600 dark:text-gray-400 print:hidden">
        <div class="space-x-4">
            <a href="student_dashboard.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">Dashboard</a>
            <span>•</span>
            <a href="logout.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">Logout</a>
        </div>
    </div>

    <style>
        @media print {
            body {
                background: white;
            }
            .dark {
                background: white;
                color: black;
            }
            .dark .banner,
            .dark .bg-white {
                background: white !important;
                color: black !important;
            }
            .dark * {
                background-color: white !important;
                color: black !important;
                border-color: #ccc !important;
            }
        }
    </style>
</body>
</html>
