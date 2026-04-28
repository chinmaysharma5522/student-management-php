<?php
require_once 'classes/Database.php';
require_once 'classes/Student.php';

$db      = (new Database())->getConnection();
$student = new Student($db);

$id   = (int) ($_GET['id'] ?? 0);
$data = $student->getById($id);

if (!$data) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $course = trim($_POST['course'] ?? '');
    $grade  = trim($_POST['grade']  ?? '');

    if ($name && $email && $course && $grade) {
        if ($student->update($id, $name, $email, $course, $grade)) {
            header('Location: index.php?msg=updated');
            exit;
        } else {
            $error = 'Update failed. Email may be taken.';
        }
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <div class="card-header">
      <h2>✏️ Edit Student</h2>
      <a href="index.php" class="btn btn-secondary">← Back</a>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="<?= clean($data['name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" value="<?= clean($data['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>Course</label>
        <input type="text" name="course" value="<?= clean($data['course']) ?>" required>
      </div>
      <div class="form-group">
        <label>Grade</label>
        <select name="grade" required>
          <?php foreach (['A','A-','B+','B','B-','C+','C'] as $g): ?>
            <option value="<?= $g ?>" <?= $data['grade'] === $g ? 'selected' : '' ?>><?= $g ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Update Student</button>
    </form>
  </div>
</div>
</body>
</html>
