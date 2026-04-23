<?php
require_once 'auth.php';
checkAuth();
require_once '../config.php';

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
    if ($stmt->execute([$id])) {
        $success = 'Project deleted successfully.';
    }
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $url = $_POST['url'];
    $tags = $_POST['tags'];
    $thumbnail = $_POST['thumbnail'] ?? '';
    $id = $_POST['id'] ?? null;

    if ($id) {
        // Edit
        $stmt = $pdo->prepare('UPDATE projects SET title = ?, description = ?, url = ?, tags = ?, thumbnail = ? WHERE id = ?');
        if ($stmt->execute([$title, $description, $url, $tags, $thumbnail, $id])) {
            $success = 'Project updated successfully.';
        }
    } else {
        // Add
        $stmt = $pdo->prepare('INSERT INTO projects (title, description, url, tags, thumbnail) VALUES (?, ?, ?, ?, ?)');
        if ($stmt->execute([$title, $description, $url, $tags, $thumbnail])) {
            $success = 'Project added successfully.';
        }
    }
}

// Fetch all projects
$stmt = $pdo->query('SELECT * FROM projects ORDER BY id DESC');
$projects = $stmt->fetchAll();

// Fetch single project for edit
$editProject = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    $editProject = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 min-h-screen bg-gray-800 border-r border-gray-700 hidden lg:block">
            <div class="p-6"><h1 class="text-xl font-bold text-blue-500">Admin Panel</h1></div>
            <nav class="mt-6 space-y-1 px-4">
                <a href="dashboard.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400">
                    <ion-icon name="grid-outline"></ion-icon><span>Dashboard</span>
                </a>
                <a href="projects.php" class="flex items-center space-x-3 p-3 bg-blue-600 rounded-lg text-white">
                    <ion-icon name="code-working-outline"></ion-icon><span>Projects</span>
                </a>
                <a href="skills.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="rocket-outline"></ion-icon><span>Skills</span>
                </a>
                <a href="users/index.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400 hover:text-white">
                    <ion-icon name="people-outline"></ion-icon><span>Users</span>
                </a>
                <a href="logout.php" class="flex items-center space-x-3 p-3 hover:bg-red-500/10 hover:text-red-500 rounded-lg transition-all text-gray-400 mt-10">
                    <ion-icon name="log-out-outline"></ion-icon><span>Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="max-w-5xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-bold">Manage Projects</h2>
                    <a href="projects.php" class="bg-gray-700 px-4 py-2 rounded-lg text-sm">Add New Project</a>
                </div>

                <?php if ($success): ?>
                    <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-8"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Form Card -->
                <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 mb-12">
                    <h3 class="text-xl font-bold mb-6"><?php echo $editProject ? 'Edit Project' : 'Add New Project'; ?></h3>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if ($editProject): ?>
                            <input type="hidden" name="id" value="<?php echo $editProject['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-400">Project Title</label>
                            <input type="text" name="title" required value="<?php echo $editProject['title'] ?? ''; ?>" placeholder="e.g. Portfolio Website" class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-400">Project URL</label>
                            <input type="text" name="url" required value="<?php echo $editProject['url'] ?? ''; ?>" placeholder="https://example.com" class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-bold text-gray-400">Thumbnail URL (Optional - leave empty for auto-screenshot)</label>
                            <input type="text" name="thumbnail" value="<?php echo $editProject['thumbnail'] ?? ''; ?>" placeholder="https://image-url.com/thumb.jpg" class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-bold text-gray-400">Tags (Comma separated)</label>
                            <input type="text" name="tags" required value="<?php echo $editProject['tags'] ?? ''; ?>" placeholder="HTML, CSS, JS" class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-bold text-gray-400">Description</label>
                            <textarea name="description" required rows="4" class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500"><?php echo $editProject['description'] ?? ''; ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                                <?php echo $editProject ? 'Update Project' : 'Save Project'; ?>
                            </button>
                            <?php if ($editProject): ?>
                                <a href="projects.php" class="ml-4 text-gray-500 hover:text-white">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-700/50">
                            <tr>
                                <th class="p-4 font-bold text-sm">Title</th>
                                <th class="p-4 font-bold text-sm">Tags</th>
                                <th class="p-4 font-bold text-sm">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <?php foreach ($projects as $proj): ?>
                            <tr class="hover:bg-gray-700/30 transition-all">
                                <td class="p-4 font-semibold"><?php echo $proj['title']; ?></td>
                                <td class="p-4 text-xs font-mono text-blue-400"><?php echo $proj['tags']; ?></td>
                                <td class="p-4 space-x-3">
                                    <a href="?edit=<?php echo $proj['id']; ?>" class="text-yellow-500 hover:text-yellow-400"><ion-icon name="create-outline" class="text-xl"></ion-icon></a>
                                    <a href="?delete=<?php echo $proj['id']; ?>" onclick="return confirm('Are you sure?')" class="text-red-500 hover:text-red-400"><ion-icon name="trash-outline" class="text-xl"></ion-icon></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
