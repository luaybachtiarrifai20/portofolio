<?php
require_once 'auth.php';
checkAuth();
require_once '../config.php';

$success = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM skills WHERE id = ?');
    if ($stmt->execute([$id])) {
        $success = 'Skill deleted successfully.';
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $skill_name = $_POST['skill_name'];
    $id = $_POST['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare('UPDATE skills SET category = ?, skill_name = ? WHERE id = ?');
        if ($stmt->execute([$category, $skill_name, $id])) {
            $success = 'Skill updated successfully.';
        }
    } else {
        $stmt = $pdo->prepare('INSERT INTO skills (category, skill_name) VALUES (?, ?)');
        if ($stmt->execute([$category, $skill_name])) {
            $success = 'Skill added successfully.';
        }
    }
}

// Fetch all skills
$stmt = $pdo->query('SELECT * FROM skills ORDER BY category, skill_name');
$skills = $stmt->fetchAll();

// Fetch for edit
$editSkill = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM skills WHERE id = ?');
    $stmt->execute([$id]);
    $editSkill = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills | Admin</title>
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
                <a href="projects.php" class="flex items-center space-x-3 p-3 hover:bg-gray-700 rounded-lg transition-all text-gray-400">
                    <ion-icon name="code-working-outline"></ion-icon><span>Projects</span>
                </a>
                <a href="skills.php" class="flex items-center space-x-3 p-3 bg-blue-600 rounded-lg text-white">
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
            <div class="max-w-4xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-bold">Manage Skills</h2>
                </div>

                <?php if ($success): ?>
                    <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-8"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Form -->
                <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 mb-12">
                    <form method="POST" class="flex flex-col md:flex-row gap-4 items-end">
                        <?php if ($editSkill): ?>
                            <input type="hidden" name="id" value="<?php echo $editSkill['id']; ?>">
                        <?php endif; ?>
                        <div class="flex-1 space-y-2 w-full">
                            <label class="text-sm font-bold text-gray-400">Category</label>
                            <select name="category" required class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500">
                                <option value="Frontend" <?php echo ($editSkill && $editSkill['category'] == 'Frontend') ? 'selected' : ''; ?>>Frontend</option>
                                <option value="Backend" <?php echo ($editSkill && $editSkill['category'] == 'Backend') ? 'selected' : ''; ?>>Backend</option>
                                <option value="Database" <?php echo ($editSkill && $editSkill['category'] == 'Database') ? 'selected' : ''; ?>>Database</option>
                                <option value="Tools & DevOps" <?php echo ($editSkill && $editSkill['category'] == 'Tools & DevOps') ? 'selected' : ''; ?>>Tools & DevOps</option>
                            </select>
                        </div>
                        <div class="flex-[2] space-y-2 w-full">
                            <label class="text-sm font-bold text-gray-400">Skill Name</label>
                            <input type="text" name="skill_name" required value="<?php echo $editSkill['skill_name'] ?? ''; ?>" placeholder="e.g. Tailwind CSS" class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-xl font-bold transition-all h-[42px]">
                            <?php echo $editSkill ? 'Update' : 'Add Skill'; ?>
                        </button>
                    </form>
                </div>

                <!-- List -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php 
                    $currentCat = '';
                    foreach ($skills as $skill): 
                        if ($skill['category'] !== $currentCat):
                            $currentCat = $skill['category'];
                    ?>
                        <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700">
                            <h3 class="text-primary font-bold mb-4 text-blue-500"><?php echo $currentCat; ?></h3>
                            <div class="space-y-3">
                    <?php endif; ?>
                                <div class="flex justify-between items-center bg-white/5 p-3 rounded-lg">
                                    <span><?php echo $skill['skill_name']; ?></span>
                                    <div class="flex gap-4">
                                        <a href="?edit=<?php echo $skill['id']; ?>" class="text-yellow-500/50 hover:text-yellow-500 transition-colors"><ion-icon name="create-outline"></ion-icon></a>
                                        <a href="?delete=<?php echo $skill['id']; ?>" onclick="return confirm('Delete this skill?')" class="text-red-500/50 hover:text-red-500 transition-colors"><ion-icon name="trash-outline"></ion-icon></a>
                                    </div>
                                </div>
                    <?php 
                        // End div if next category is different or it's the last item
                        $next = next($skills);
                        if (!$next || $next['category'] !== $currentCat):
                            echo '</div></div>';
                        endif;
                        prev($skills); // Reset pointer for next loop iteration
                        next($skills); // Advance pointer again
                    endforeach; 
                    ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
