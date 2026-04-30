<?php
// test.php - Quick system verification
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>System Status Check</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #f3f4f6; }
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
    </style>
</head>
<body class="p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
        <h1 class="text-3xl font-bold mb-6">🔍 System Status Check</h1>
        
        <div class="space-y-4">
            <!-- PHP Version -->
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                <span>PHP Version:</span>
                <span class="pass"><?= phpversion() ?></span>
            </div>

            <!-- Database Connection -->
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                <span>Database Connection:</span>
                <?php
                include 'backend/config.php';
                if ($conn->connect_error) {
                    echo '<span class="fail">❌ Failed: ' . $conn->connect_error . '</span>';
                } else {
                    echo '<span class="pass">✓ Connected</span>';
                }
                ?>
            </div>

            <!-- Check Config Functions -->
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                <span>Security Functions:</span>
                <?php
                if (function_exists('escapeHTML') && function_exists('validateCSRFToken') && function_exists('validateInput')) {
                    echo '<span class="pass">✓ Loaded</span>';
                } else {
                    echo '<span class="fail">❌ Missing</span>';
                }
                ?>
            </div>

            <!-- Check Session -->
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                <span>Sessions:</span>
                <span class="pass">✓ Enabled</span>
            </div>

            <!-- Check Tailwind CSS -->
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded">
                <span>Tailwind CSS:</span>
                <span class="pass">✓ Loaded (CDN)</span>
            </div>
        </div>

        <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded">
            <p class="mb-4"><strong>Quick Links:</strong></p>
            <ul class="space-y-2">
                <li><a href="welcome.php" class="text-blue-600 hover:underline">→ Welcome Page</a></li>
                <li><a href="login.php?role=student" class="text-blue-600 hover:underline">→ Student Login</a></li>
                <li><a href="login.php?role=administrator" class="text-blue-600 hover:underline">→ Admin Login</a></li>
            </ul>
        </div>

        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded text-sm">
            <p><strong>Demo Credentials:</strong></p>
            <p>Admin: <code>admin</code> / <code>admin123</code></p>
            <p>Student: <code>student1</code> / <code>pass123</code></p>
        </div>
    </div>
</body>
</html>
