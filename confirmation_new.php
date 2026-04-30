<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted - Graduation Clearance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-900 dark:to-gray-800 min-h-screen flex items-center justify-center transition-colors">
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <div class="container mx-auto px-4">
        <div class="max-w-md w-full">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-12 text-center border border-gray-200 dark:border-gray-700">
                <!-- Success Icon with Animation -->
                <div class="mb-8">
                    <div class="inline-block">
                        <div class="text-7xl animate-bounce">✅</div>
                    </div>
                </div>

                <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    Success!
                </h1>

                <p class="text-xl text-gray-600 dark:text-gray-300 mb-4">
                    Your clearance application has been submitted successfully!
                </p>

                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-8 text-left">
                    <p class="text-blue-900 dark:text-blue-300 text-sm">
                        <span class="font-semibold">What's next?</span>
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            <li>Your application has been sent to all departments</li>
                            <li>Each department will review your application</li>
                            <li>You'll be able to track the status from your dashboard</li>
                            <li>Check back regularly for updates</li>
                        </ul>
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a href="report.php" class="block w-full bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition-colors transform hover:scale-105 active:scale-95">
                        View Report
                    </a>
                    <a href="student_dashboard.php" class="block w-full bg-gray-600 hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition-colors transform hover:scale-105 active:scale-95">
                        Go to Dashboard
                    </a>
                </div>

                <!-- Reference Number (simulated) -->
                <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Application submitted on <strong><?= date('F d, Y \a\t H:i A') ?></strong>
                    </p>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="text-center mt-8">
                <p class="text-gray-600 dark:text-gray-400">
                    Need help? <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Contact Support</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
