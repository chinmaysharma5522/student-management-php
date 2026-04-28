<?php
require_once 'classes/Database.php';
require_once 'classes/Student.php';

$db      = (new Database())->getConnection();
$student = new Student($db);

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $course = trim($_POST['course'] ?? '');
    $grade  = trim($_POST['grade']  ?? '');

    if ($name && $email && $course && $grade) {
        if ($student->create($name, $email, $course, $grade)) {
            header('Location: index.php?msg=created');
            exit;
        } else {
            $error = 'Could not save student. Email may already exist.';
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
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <div class="card-header">
      <h2>➕ Add New Student</h2>
      <a href="index.php" class="btn btn-secondary">← Back</a>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="create.php">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="e.g. Aarav Sharma" required>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="e.g. aarav@example.com" required>
      </div>
      <div class="form-group">
        <label>Course</label>
        <input type="text" name="course" placeholder="e.g. PHP & Laravel" required>
      </div>
      <div class="form-group">
        <label>Grade</label>
        <select name="grade" required>
          <option value="">-- Select Grade --</option>
          <?php foreach (['A','A-','B+','B','B-','C+','C'] as $g): ?>
            <option value="<?= $g ?>"><?= $g ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Save Student</button>
    </form>
  </div>
</div>
</body>
</html>
