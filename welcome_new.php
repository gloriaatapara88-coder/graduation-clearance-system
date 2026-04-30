<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graduation Clearance System - Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <style>
        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen transition-colors">
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <?php include 'banner_new.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 text-gray-900 dark:text-white">
                Welcome to <span class="gradient-text">Graduation Clearance</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto mb-8">
                Streamline your graduation clearance process. Apply online, track your status, and get cleared in minutes.
            </p>
        </div>

        <!-- Role Selection Cards -->
        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto mb-12">
            <!-- Student Card -->
            <div class="card-hover bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-8 text-white text-center">
                    <div class="text-6xl mb-4">👨‍🎓</div>
                    <h2 class="text-3xl font-bold">Student</h2>
                </div>
                <div class="p-8">
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        Apply for clearance, track your application status, and view clearance reports.
                    </p>
                    <form action="login.php" method="get" class="space-y-4">
                        <input type="hidden" name="role" value="student">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition-colors transform hover:scale-105 active:scale-95">
                            Student Login
                        </button>
                    </form>
                    <div class="mt-4 text-sm text-gray-500 dark:text-gray-400 text-center">
                        <p>Demo: student1 / pass123</p>
                    </div>
                </div>
            </div>

            <!-- Administrator Card -->
            <div class="card-hover bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-8 text-white text-center">
                    <div class="text-6xl mb-4">👨‍💼</div>
                    <h2 class="text-3xl font-bold">Administrator</h2>
                </div>
                <div class="p-8">
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        Review applications, update clearance status, and generate reports.
                    </p>
                    <form action="login.php" method="get" class="space-y-4">
                        <input type="hidden" name="role" value="administrator">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 dark:bg-purple-500 dark:hover:bg-purple-600 text-white font-bold py-3 px-6 rounded-lg transition-colors transform hover:scale-105 active:scale-95">
                            Admin Login
                        </button>
                    </form>
                    <div class="mt-4 text-sm text-gray-500 dark:text-gray-400 text-center">
                        <p>Demo: admin / admin123</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="max-w-5xl mx-auto mt-16">
            <h3 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-12">
                Why Choose Our System?
            </h3>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="text-4xl mb-4">⚡</div>
                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Fast & Easy</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Complete your clearance application in just a few clicks.
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="text-4xl mb-4">📊</div>
                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Track Progress</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Monitor your clearance status across all departments in real-time.
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="text-4xl mb-4">🔒</div>
                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Secure & Reliable</h4>
                    <p class="text-gray-600 dark:text-gray-400">
                        Your data is protected with industry-standard security measures.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-black text-white text-center py-8 mt-20">
        <p class="text-gray-400">© 2024 Graduation Clearance System. All rights reserved.</p>
    </footer>
</body>
</html>
