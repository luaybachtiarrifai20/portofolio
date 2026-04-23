<?php
require_once '../auth.php';
checkAuth();
require_once '../../config.php';

$stmt = $pdo->query("SELECT id, username, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

$message = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin WebDev Pro</title>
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
                <a href="../dashboard.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="grid-outline"></ion-icon>
                    <span>Dashboard</span>
                </a>
                <a href="../projects.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="code-working-outline"></ion-icon>
                    <span>Projects</span>
                </a>
                <a href="../skills.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="rocket-outline"></ion-icon>
                    <span>Skills</span>
                </a>
                <a href="index.php" class="flex items-center space-x-3 p-3 bg-blue-600 rounded-lg text-white">
                    <ion-icon name="people-outline"></ion-icon>
                    <span>Users</span>
                </a>
                <a href="../logout.php" class="flex items-center space-x-3 p-3 hover:bg-red-500/10 hover:text-red-500 rounded-lg transition-all text-gray-400 mt-10">
                    <ion-icon name="log-out-outline"></ion-icon>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold">Manage Admin Users</h2>
                    <p class="text-gray-500 mt-1">Add or remove administrators who can access this panel.</p>
                </div>
                <a href="add.php" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20 flex items-center space-x-2">
                    <ion-icon name="add-outline"></ion-icon>
                    <span>Add New User</span>
                </a>
            </header>

            <?php if ($message): ?>
                <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-xl mb-8">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-800/50 border-b border-gray-700">
                            <th class="p-6 text-gray-400 font-semibold uppercase text-xs tracking-widest">ID</th>
                            <th class="p-6 text-gray-400 font-semibold uppercase text-xs tracking-widest">Username</th>
                            <th class="p-6 text-gray-400 font-semibold uppercase text-xs tracking-widest">Created At</th>
                            <th class="p-6 text-gray-400 font-semibold uppercase text-xs tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php foreach ($users as $user): ?>
                            <tr class="hover:bg-gray-700/30 transition-all">
                                <td class="p-6 text-gray-500"><?php echo $user['id']; ?></td>
                                <td class="p-6 font-semibold"><?php echo htmlspecialchars($user['username']); ?></td>
                                <td class="p-6 text-gray-400"><?php echo $user['created_at']; ?></td>
                                <td class="p-6">
                                    <?php if ($user['username'] !== 'admin'): ?>
                                        <a href="delete.php?id=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this user?')"
                                           class="text-red-400 hover:text-red-500 transition-all flex items-center space-x-1">
                                            <ion-icon name="trash-outline"></ion-icon>
                                            <span>Delete</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-600 italic text-sm">System Admin</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
