<?php
require_once '../auth.php';
checkAuth();
require_once '../../config.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Prevent deleting the main admin with ID 1
    if ($id == 1) {
        header('Location: index.php?message=Cannot delete system admin.');
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    try {
        $stmt->execute([$id]);
        header('Location: index.php?message=User deleted successfully.');
        exit;
    } catch (PDOException $e) {
        header('Location: index.php?message=Failed to delete user.');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
