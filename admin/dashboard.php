<?php
require_once 'auth.php';
checkAuth();
require_once '../config.php';
require_once '../functions.php';

$projectsCount = count(getProjects($pdo));
$skills = getSkillsGrouped($pdo);
$skillsCount = 0;
foreach ($skills as $cat => $items) $skillsCount += count($items);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin WebDev Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 min-h-screen bg-gray-800 border-r border-gray-700 fixed lg:static transition-all overflow-hidden">
            <div class="p-6">
                <h1 class="text-xl font-bold text-blue-500">Admin Panel</h1>
            </div>
            <nav class="mt-6 space-y-1 px-4">
                <a href="dashboard.php" class="flex items-center space-x-3 p-3 bg-blue-600 rounded-lg text-white">
                    <ion-icon name="grid-outline"></ion-icon>
                    <span>Dashboard</span>
                </a>
                <a href="projects.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="code-working-outline"></ion-icon>
                    <span>Projects</span>
                </a>
                <a href="skills.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="rocket-outline"></ion-icon>
                    <span>Skills</span>
                </a>
                <a href="users/index.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="people-outline"></ion-icon>
                    <span>Users</span>
                </a>
                <a href="logout.php" class="flex items-center space-x-3 p-3 hover:bg-red-500/10 hover:text-red-500 rounded-lg transition-all text-gray-400 mt-10">
                    <ion-icon name="log-out-outline"></ion-icon>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold">Welcome back, Admin</h2>
                    <p class="text-gray-500 mt-1">Manage your portfolio content here.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="../index.php" target="_blank" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-sm font-semibold transition-all">View Site</a>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 uppercase text-xs font-bold tracking-widest mb-1">Total Projects</p>
                        <h3 class="text-4xl font-bold"><?php echo $projectsCount; ?></h3>
                        <a href="projects.php" class="text-blue-500 text-sm hover:underline mt-4 inline-block">Manage Projects &rarr;</a>
                    </div>
                    <div class="w-16 h-16 bg-blue-500/20 text-blue-500 rounded-2xl flex items-center justify-center text-3xl">
                        <ion-icon name="briefcase-outline"></ion-icon>
                    </div>
                </div>

                <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 uppercase text-xs font-bold tracking-widest mb-1">Total Skills</p>
                        <h3 class="text-4xl font-bold"><?php echo $skillsCount; ?></h3>
                        <a href="skills.php" class="text-green-500 text-sm hover:underline mt-4 inline-block">Manage Skills &rarr;</a>
                    </div>
                    <div class="w-16 h-16 bg-green-500/20 text-green-500 rounded-2xl flex items-center justify-center text-3xl">
                        <ion-icon name="rocket-outline"></ion-icon>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 bg-gray-800/50 border border-gray-700 rounded-2xl p-8">
                <h3 class="text-xl font-bold mb-4">Quick Tip</h3>
                <p class="text-gray-400">Gunakan Dashboard ini untuk mengupdate portofolio Anda secara real-time. Semua perubahan akan langsung terlihat oleh pengunjung website Anda.</p>
            </div>
        </main>
    </div>
</body>
</html>
