<?php
// Expects $pageTitle to be set by the including page.
$pageTitle = $pageTitle ?? 'Student Management System';
$flash = getFlash();
$current = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> | Student Management System</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="navbar">
    <a class="brand" href="<?= BASE_URL ?>/dashboard.php">🎓 Student Management System</a>
    <?php if (isLoggedIn()): ?>
    <nav>
        <a href="<?= BASE_URL ?>/dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= BASE_URL ?>/students/index.php" class="<?= $currentDir === 'students' ? 'active' : '' ?>">Students</a>
        <a href="<?= BASE_URL ?>/courses/index.php" class="<?= $currentDir === 'courses' ? 'active' : '' ?>">Courses</a>
        <a href="<?= BASE_URL ?>/enrollments/index.php" class="<?= $currentDir === 'enrollments' ? 'active' : '' ?>">Enrollments</a>
        <a href="<?= BASE_URL ?>/logout.php">Logout</a>
    </nav>
    <?php endif; ?>
</div>
<div class="container">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
