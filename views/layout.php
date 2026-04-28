<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Management System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

  <div class="page-header">
    <h1>Student Management System</h1>
    <a href="create.php" class="btn btn-primary">+ Add Student</a>
  </div>

  <?php if (!empty($message)): ?>
    <div class="alert alert-success"><?= clean($message) ?></div>
  <?php endif; ?>
  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
      <?php
        $msgs = ['created' => 'Student added successfully.', 'updated' => 'Student updated successfully.'];
        echo $msgs[$_GET['msg']] ?? '';
      ?>
    </div>
  <?php endif; ?>

  <?php if (empty($students)): ?>
    <div class="empty-state">No students found. <a href="create.php">Add one</a></div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Course</th>
          <th>Grade</th>
          <th>Added On</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td><?= clean($s['name']) ?></td>
          <td><?= clean($s['email']) ?></td>
          <td><?= clean($s['course']) ?></td>
          <td><?= clean($s['grade']) ?></td>
          <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
          <td class="actions">
            <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
            <a href="index.php?delete=<?= $s['id'] ?>" class="btn btn-sm btn-delete"
               onclick="return confirm('Delete <?= clean($s['name']) ?>?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <div class="footer">Student Management System &mdash; PHP + MySQL</div>
</div>
</body>
</html>
