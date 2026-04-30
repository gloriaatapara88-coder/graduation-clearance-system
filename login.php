<?php
include 'backend/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $username = validateInput($_POST['username'] ?? '', 'string');
        $password = validateInput($_POST['password'] ?? '', 'string');
        $role = validateInput($_POST['role'] ?? '', 'string');
        
        if (!$username || !$password || !$role) {
            $error = 'Please fill in all fields.';
        } elseif (!in_array($role, ['student', 'administrator'])) {
            $error = 'Invalid role selected.';
        } else {
            $sql = "SELECT * FROM users WHERE username=? AND role=?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $error = 'Database error. Please try again later.';
            } else {
                $stmt->bind_param("ss", $username, $role);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    // Verify password using password_verify
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user'] = $user;
                        unset($_SESSION['csrf_token']); // Clear CSRF token after successful login
                        if ($role == 'student') {
                            header("Location: student_dashboard.php");
                        } else {
                            header("Location: admin_dashboard.php");
                        }
                        exit;
                    } else {
                        $error = 'Invalid username or password.';
                    }
                } else {
                    $error = 'Invalid username or password.';
                }
            }
        }
    }
}

$csrf_token = generateCSRFToken();
$role = $_GET['role'] ?? 'student';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Graduation Clearance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 min-h-screen flex items-center justify-center transition-colors">
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    

    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl p-8 transition-colors">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6 text-center">
                <?= ucfirst(escapeHTML($role)) ?> Login
            </h2>

            <?php if ($error): ?>
                <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 rounded-lg text-sm">
                    <p class="font-semibold">Error:</p>
                    <p><?= escapeHTML($error) ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= escapeHTML($csrf_token) ?>">
                <input type="hidden" name="role" value="<?= escapeHTML($role) ?>">

                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white transition-colors"
                        placeholder="Enter your username"
                    >
                </div>

                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white transition-colors"
                        placeholder="Enter your password"
                    >
                </div>

                <button 
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg transition-colors transform hover:scale-105 active:scale-95"
                >
                    Login
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="welcome.php" class="text-indigo-600 dark:text-indigo-400 hover:underline text-center block">
                    ← Back to Home
                </a>
            </div>
        </div>

        <p class="text-center text-gray-600 dark:text-gray-400 mt-4 text-sm">
            Demo Credentials - Admin: admin / admin123 | Student: student1 / pass123
        </p>
    </div>
</body>
</html>
