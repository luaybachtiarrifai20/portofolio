<?php
require_once '../auth.php';
checkAuth();
require_once '../../config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Both username and password are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Username already exists.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            try {
                $stmt->execute([$username, $hashed_password]);
                header('Location: index.php?message=User added successfully.');
                exit;
            } catch (PDOException $e) {
                $error = 'Failed to add user: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User | Admin WebDev Pro</title>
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
                    <h2 class="text-3xl font-bold">Add New Admin</h2>
                    <p class="text-gray-500 mt-1">Create a new account with administrative privileges.</p>
                </div>
                <a href="index.php" class="text-gray-400 hover:text-white flex items-center space-x-2 transition-all">
                    <ion-icon name="arrow-back-outline"></ion-icon>
                    <span>Back to List</span>
                </a>
            </header>

            <div class="max-w-2xl bg-gray-800 rounded-2xl border border-gray-700 p-8">
                <?php if ($error): ?>
                    <div class="bg-red-500/10 border border-red-500 text-red-500 p-4 rounded-xl mb-6">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Username</label>
                        <input type="text" name="username" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-all">
                        <p class="text-xs text-gray-500 mt-1">Passwords are automatically hashed before being saved.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Confirm Password</label>
                        <input type="password" name="confirm_password" required 
                               class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-all">
                    </div>
                    
                    <div class="pt-4">
                        <button type="submit" class="w-full lg:w-auto bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-bold transition-all shadow-lg shadow-blue-500/20">
                            Create Admin Account
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
