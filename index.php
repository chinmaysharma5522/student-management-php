<?php
require_once 'classes/Database.php';
require_once 'classes/Student.php';

$db      = (new Database())->getConnection();
$student = new Student($db);

$message = '';
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];      
    if ($student->delete($id)) {
        $message = 'Student deleted successfully.';
    }
}

$students = $student->getAll();

require_once 'views/layout.php';
?>
