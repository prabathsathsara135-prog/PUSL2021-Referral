<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? $_POST['student_id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM students WHERE student_id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Student not found.');
    redirect('/students/index.php');
}

$errors = [];
$data = $student;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['index_number','first_name','last_name','email','phone','date_of_birth','gender','address','enrollment_date','status'] as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if ($data['index_number'] === '') $errors[] = 'Index number is required.';
    if ($data['first_name'] === '') $errors[] = 'First name is required.';
    if ($data['last_name'] === '') $errors[] = 'Last name is required.';
    if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if (empty($errors)) {
        $check = $db->prepare("SELECT COUNT(*) FROM students WHERE (index_number = :idx OR email = :email) AND student_id != :id");
        $check->execute(['idx' => $data['index_number'], 'email' => $data['email'], 'id' => $id]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'Another student already uses this index number or email.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("UPDATE students SET
                index_number = :index_number, first_name = :first_name, last_name = :last_name,
                email = :email, phone = :phone, date_of_birth = :date_of_birth, gender = :gender,
                address = :address, enrollment_date = :enrollment_date, status = :status
                WHERE student_id = :id");
            $stmt->execute([
                'index_number' => $data['index_number'],
                'first_name'   => $data['first_name'],
                'last_name'    => $data['last_name'],
                'email'        => $data['email'],
                'phone'        => $data['phone'] ?: null,
                'date_of_birth'=> $data['date_of_birth'] ?: null,
                'gender'       => $data['gender'],
                'address'      => $data['address'] ?: null,
                'enrollment_date' => $data['enrollment_date'],
                'status'       => $data['status'],
                'id'           => $id,
            ]);
            setFlash('success', 'Student updated successfully.');
            redirect('/students/view.php?id=' . $id);
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Edit Student';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Edit Student</h1></div>

<div class="card">
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="student_id" value="<?= (int)$id ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="index_number">Index Number *</label>
                <input type="text" id="index_number" name="index_number" value="<?= e($data['index_number']) ?>" required>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (['Active','Inactive','Graduated'] as $st): ?>
                        <option value="<?= $st ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" value="<?= e($data['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" value="<?= e($data['last_name']) ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?= e($data['phone']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="<?= e($data['date_of_birth']) ?>">
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <?php foreach (['Male','Female','Other'] as $g): ?>
                        <option value="<?= $g ?>" <?= $data['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="enrollment_date">Enrollment Date *</label>
                <input type="date" id="enrollment_date" name="enrollment_date" value="<?= e($data['enrollment_date']) ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?= e($data['address']) ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="<?= BASE_URL ?>/students/view.php?id=<?= (int)$id ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
