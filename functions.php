<?php
require_once 'config.php';

/**
 * Fetch all projects from the database
 */
function getProjects($pdo) {
    if (!$pdo) return [];
    $stmt = $pdo->query('SELECT * FROM projects');
    return $stmt->fetchAll();
}

/**
 * Fetch all skills from the database, grouped by category
 */
function getSkillsGrouped($pdo) {
    if (!$pdo) return [];
    $stmt = $pdo->query('SELECT * FROM skills');
    $skills = $stmt->fetchAll();
    
    $grouped = [];
    foreach ($skills as $skill) {
        $grouped[$skill['category']][] = $skill['skill_name'];
    }
    return $grouped;
}
?>
