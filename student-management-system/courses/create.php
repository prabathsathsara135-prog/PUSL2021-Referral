<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$errors = [];
$data = ['course_code' => '', 'course_name' => '', 'credits' => 3, 'department' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $default) {
        $data[$key] = trim($_POST[$key] ?? $default);
    }

    if ($data['course_code'] === '') $errors[] = 'Course code is required.';
    if ($data['course_name'] === '') $errors[] = 'Course name is required.';
    if (!is_numeric($data['credits']) || (int)$data['credits'] < 1) $errors[] = 'Credits must be a positive number.';

    if (empty($errors)) {
        $check = $db->prepare("SELECT COUNT(*) FROM courses WHERE course_code = :code");
        $check->execute(['code' => $data['course_code']]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'A course with this code already exists.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("INSERT INTO courses (course_code, course_name, credits, department, description)
                VALUES (:course_code, :course_name, :credits, :department, :description)");
            $stmt->execute([
                'course_code' => $data['course_code'],
                'course_name' => $data['course_name'],
                'credits'     => (int)$data['credits'],
                'department'  => $data['department'] ?: null,
                'description' => $data['description'] ?: null,
            ]);
            setFlash('success', 'Course added successfully.');
            redirect('/courses/index.php');
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Add Course';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Add Course</h1></div>
<div class="card">
    <?php if ($errors): ?>
        <div class="alert alert-danger"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="course_code">Course Code *</label>
                <input type="text" id="course_code" name="course_code" value="<?= e($data['course_code']) ?>" required>
            </div>
            <div class="form-group">
                <label for="credits">Credits *</label>
                <input type="number" id="credits" name="credits" min="1" max="10" value="<?= e((string)$data['credits']) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label for="course_name">Course Name *</label>
            <input type="text" id="course_name" name="course_name" value="<?= e($data['course_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="department">Department</label>
            <input type="text" id="department" name="department" value="<?= e($data['department']) ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?= e($data['description']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save Course</button>
        <a href="<?= BASE_URL ?>/courses/index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
