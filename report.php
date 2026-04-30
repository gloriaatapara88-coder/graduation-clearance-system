<?php
include 'backend/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Resolve student record by user relationship. Prefer user_id if available.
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

// Fallback: try to find by username/email stored in session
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
    die("Student record not found.");
}

// Get application
$application = null;
$result2 = null;
$app_sql = "SELECT * FROM clearance_applications WHERE student_id = ?";
$app_stmt = $conn->prepare($app_sql);
if ($app_stmt) {
    $app_stmt->bind_param("i", $student['student_id']);
    $app_stmt->execute();
    $app_result = $app_stmt->get_result();
    $application = $app_result->fetch_assoc();
} else {
    $application = null;
}

// Build per-department status for this student's application.
    if ($application && isset($application['application_id'])) {
    $app_id = (int)$application['application_id'];
    // Detect whether clearance_status references departments by id or by name
    $hasDeptId = false;
    $colCheck = $conn->query("SHOW COLUMNS FROM clearance_status LIKE 'department_id'");
    if ($colCheck && $colCheck->num_rows>0) $hasDeptId = true;

    if ($hasDeptId) {
        $deptSql = "SELECT d.name AS department, 
                           COALESCE(cs.cleared, 'pending') AS cleared,
                           COALESCE(NULLIF(cs.comment,''), '') AS comment
                    FROM departments d
                    LEFT JOIN clearance_status cs ON cs.department_id = d.department_id AND cs.application_id = ?
                    ORDER BY d.name";
        $deptStmt = $conn->prepare($deptSql);
        if ($deptStmt) {
            $deptStmt->bind_param('i', $app_id);
            $deptStmt->execute();
            $result2 = $deptStmt->get_result();
        }
    } else {
        $deptSql = "SELECT d.name AS department, 
                           COALESCE(cs.cleared, 'pending') AS cleared,
                           COALESCE(NULLIF(cs.comment,''), '') AS comment
                    FROM departments d
                    LEFT JOIN clearance_status cs ON cs.department = d.name AND cs.application_id = ?
                    ORDER BY d.name";
        $deptStmt = $conn->prepare($deptSql);
        if ($deptStmt) {
            $deptStmt->bind_param('i', $app_id);
            $deptStmt->execute();
            $result2 = $deptStmt->get_result();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clearance Report - Graduation Clearance System</title>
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
        
        function printReport() {
            window.print();
        }
    </script>

    <?php include 'banner.php'; ?>

    <div class="container mx-auto px-4 py-12">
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
            <!-- Student Information -->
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

            <!-- Overall Status -->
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
                            <?php if ($result2) {
                                while($row = $result2->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white"><?= escapeHTML($row['department']) ?></td>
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
                                    <?php
                                    // For cleared departments default to 'No comment' when empty.
                                    if ($row['cleared'] === 'cleared') {
                                        $c = trim($row['comment']);
                                        echo $c !== '' ? escapeHTML($c) : '<span class="text-gray-500">No comment</span>';
                                    } elseif ($row['cleared'] === 'not cleared') {
                                        // For not cleared, show the provided comment or a helpful default
                                        $c = trim($row['comment']);
                                        echo $c !== '' ? '<strong>' . escapeHTML($c) . '</strong>' : '<span class="text-red-500">Not cleared — reason not provided</span>';
                                    } else {
                                        echo '<span class="text-gray-400 dark:text-gray-500">—</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php endwhile;
                            } ?>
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
            body { background: white; }
            .dark { background: white; color: black; }
            .dark .banner, .dark .bg-white {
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
  <p>Faculty: <?= $student['faculty'] ?></p>
  <p>Year of Graduation: <?= $student['year_graduation'] ?></p>
  <p>Campus: <?= $student['campus'] ?></p>

  <table border="1">
    <tr><th>Department</th><th>Status</th><th>Comment</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['department'] ?></td>
      <td><?= $row['cleared'] ?></td>
      <td><?= $row['comment'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <button onclick="window.print()">Print Report</button>
</body>
</html>
