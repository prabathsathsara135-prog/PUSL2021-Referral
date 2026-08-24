<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? $_POST['course_id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM courses WHERE course_id = :id");
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    setFlash('danger', 'Course not found.');
    redirect('/courses/index.php');
}

$errors = [];
$data = $course;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['course_code','course_name','credits','department','description'] as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if ($data['course_code'] === '') $errors[] = 'Course code is required.';
    if ($data['course_name'] === '') $errors[] = 'Course name is required.';
    if (!is_numeric($data['credits']) || (int)$data['credits'] < 1) $errors[] = 'Credits must be a positive number.';

    if (empty($errors)) {
        $check = $db->prepare("SELECT COUNT(*) FROM courses WHERE course_code = :code AND course_id != :id");
        $check->execute(['code' => $data['course_code'], 'id' => $id]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'Another course already uses this code.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("UPDATE courses SET course_code = :course_code, course_name = :course_name,
                credits = :credits, department = :department, description = :description WHERE course_id = :id");
            $stmt->execute([
                'course_code' => $data['course_code'],
                'course_name' => $data['course_name'],
                'credits'     => (int)$data['credits'],
                'department'  => $data['department'] ?: null,
                'description' => $data['description'] ?: null,
                'id'          => $id,
            ]);
            setFlash('success', 'Course updated successfully.');
            redirect('/courses/view.php?id=' . $id);
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Edit Course';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Edit Course</h1></div>
<div class="card">
    <?php if ($errors): ?>
        <div class="alert alert-danger"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="course_id" value="<?= (int)$id ?>">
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
        <button type="submit" class="btn btn-primary">Update Course</button>
        <a href="<?= BASE_URL ?>/courses/view.php?id=<?= (int)$id ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
