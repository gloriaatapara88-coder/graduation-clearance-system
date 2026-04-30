<?php
session_start();
include 'backend/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'administrator') {
    header("Location: login.php");
    exit;
}

$sql = "SELECT ca.application_id, s.student_id, s.name, s.regno, s.course, s.faculty, ca.status, ca.application_date
        FROM clearance_applications ca
        JOIN students s ON ca.student_id = s.student_id
        ORDER BY ca.application_date DESC";

$result = $conn->query($sql);

$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);

$csrf_token = generateCSRFToken();

// Get departments for dropdown
$dept_sql = "SELECT department_id, name FROM departments ORDER BY name";
$dept_result = $conn->query($dept_sql);
$departments = [];
while ($dept_row = $dept_result->fetch_assoc()) {
    $departments[] = $dept_row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Graduation Clearance System</title>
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

        function openModal(applicationId, applicationStatus) {
            document.getElementById('modalOverlay').classList.remove('hidden');
            document.getElementById('applicationIdInput').value = applicationId;
            
            // Fetch department statuses
            fetch(`backend/get_application_details.php?application_id=${applicationId}`)
                .then(r => r.json())
                .then(data => {
                    const container = document.getElementById('departmentStatusesContainer');
                    container.innerHTML = '';
                    data.departments.forEach(dept => {
                        const deptStatus = data.statuses.find(s => s.department_id == dept.department_id) || {};
                        container.innerHTML += `
                            <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    ${escapeHtml(dept.name)}
                                </label>
                                <div class="flex gap-4 flex-wrap">
                                    <select name="department_${dept.department_id}" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                        <option value="pending" ${deptStatus.cleared === 'pending' ? 'selected' : ''}>Pending</option>
                                        <option value="cleared" ${deptStatus.cleared === 'cleared' ? 'selected' : ''}>Cleared</option>
                                        <option value="not cleared" ${deptStatus.cleared === 'not cleared' ? 'selected' : ''}>Not Cleared</option>
                                    </select>
                                    <input type="text" name="comment_${dept.department_id}" placeholder="Comment (optional)" value="${escapeHtml(deptStatus.comment || '')}" class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                                </div>
                            </div>
                        `;
                    });
                    document.getElementById('departmentCount').value = data.departments.length;
                });
        }

        function closeModal() {
            document.getElementById('modalOverlay').classList.add('hidden');
        }

        function submitDepartmentUpdates() {
            const applicationId = document.getElementById('applicationIdInput').value;
            const departmentCount = parseInt(document.getElementById('departmentCount').value);
            const form = document.getElementById('updateForm');
            
            // Create and submit form for each department
            for (let i = 0; i < departmentCount; i++) {
                const deptSelect = document.querySelector(`select[name^="department_"]`);
                if (deptSelect) {
                    const deptId = deptSelect.name.split('_')[1];
                    const newForm = document.createElement('form');
                    newForm.method = 'POST';
                    newForm.action = 'backend/update_status_new.php';
                    newForm.style.display = 'none';
                    
                    newForm.innerHTML = `
                        <input type="hidden" name="csrf_token" value="${document.querySelector('input[name="csrf_token"]').value}">
                        <input type="hidden" name="application_id" value="${applicationId}">
                        <input type="hidden" name="department_id" value="${deptId}">
                        <input type="hidden" name="cleared" value="${document.querySelector(`select[name="department_${deptId}"]`).value}">
                        <input type="hidden" name="comment" value="${document.querySelector(`input[name="comment_${deptId}"]`).value}">
                    `;
                    document.body.appendChild(newForm);
                    newForm.submit();
                    newForm.remove();
                }
            }
            closeModal();
        }

        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    </script>
</head>
<body>
    <?php include 'banner_new.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                Admin Dashboard
            </h1>
            <p class="text-gray-600 dark:text-gray-400">Review and manage graduate clearance applications</p>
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

        <!-- Statistics Cards -->
        <div class="grid md:grid-cols-4 gap-4 mb-8">
            <?php
            $total_sql = "SELECT COUNT(*) as count FROM clearance_applications";
            $pending_sql = "SELECT COUNT(*) as count FROM clearance_applications WHERE status='pending'";
            $cleared_sql = "SELECT COUNT(*) as count FROM clearance_applications WHERE status='cleared'";
            $blocked_sql = "SELECT COUNT(*) as count FROM clearance_applications WHERE status='not cleared'";

            $total = $conn->query($total_sql)->fetch_assoc()['count'];
            $pending = $conn->query($pending_sql)->fetch_assoc()['count'];
            $cleared = $conn->query($cleared_sql)->fetch_assoc()['count'];
            $blocked = $conn->query($blocked_sql)->fetch_assoc()['count'];
            ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="text-3xl font-bold text-blue-600 dark:text-blue-400"><?= $total ?></div>
                <p class="text-gray-600 dark:text-gray-400">Total Applications</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-yellow-500">
                <div class="text-3xl font-bold text-yellow-600 dark:text-yellow-400"><?= $pending ?></div>
                <p class="text-gray-600 dark:text-gray-400">Pending</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="text-3xl font-bold text-green-600 dark:text-green-400"><?= $cleared ?></div>
                <p class="text-gray-600 dark:text-gray-400">Cleared</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="text-3xl font-bold text-red-600 dark:text-red-400"><?= $blocked ?></div>
                <p class="text-gray-600 dark:text-gray-400">Not Cleared</p>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Reg No</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Course</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Faculty</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Date</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white font-semibold"><?= escapeHTML($row['name']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"><?= escapeHTML($row['regno']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"><?= escapeHTML($row['course']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"><?= escapeHTML($row['faculty']) ?></td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    <?php
                                    if ($row['status'] === 'cleared') {
                                        echo 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300';
                                    } elseif ($row['status'] === 'not cleared') {
                                        echo 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300';
                                    } else {
                                        echo 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300';
                                    }
                                    ?>">
                                    <?= ucfirst(escapeHTML($row['status'])) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"><?= date('M d, Y', strtotime($row['application_date'])) ?></td>
                            <td class="px-6 py-4 text-sm">
                                <button onclick="openModal(<?= $row['application_id'] ?>, '<?= escapeHTML($row['status']) ?>')" 
                                    class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors">
                                    Update
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="modalOverlay" class="fixed inset-0 bg-black/50 dark:bg-black/70 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Update Clearance Status</h2>
            </div>

            <div class="p-8">
                <input type="hidden" id="applicationIdInput" value="">
                <input type="hidden" id="departmentCount" value="">
                <form id="updateForm">
                    <input type="hidden" name="csrf_token" value="<?= escapeHTML($csrf_token) ?>">
                    <div id="departmentStatusesContainer" class="mb-6">
                        <!-- Populated by JavaScript -->
                    </div>
                </form>
            </div>

            <div class="p-8 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex gap-4">
                <button onclick="submitDepartmentUpdates()" class="flex-1 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Save Changes
                </button>
                <button onclick="closeModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-900 dark:text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-16 bg-gray-100 dark:bg-gray-800 py-8 text-center text-gray-600 dark:text-gray-400">
        <div class="space-x-4">
            <a href="report.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">View Reports</a>
            <span>•</span>
            <a href="logout.php" class="text-indigo-600 dark:text-indigo-400 hover:underline">Logout</a>
        </div>
    </div>
</body>
</html>
