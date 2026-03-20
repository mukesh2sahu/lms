<?php
session_start();
require_once '../config/db.php';
check_auth();
check_role('instructor');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_course'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'] ?? 0.00;
    $instructor_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO courses (instructor_id, title, description, price) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$instructor_id, $title, $description, $price])) {
        $course_id = $pdo->lastInsertId();
        redirect("/lms/courses/edit.php?id=$course_id");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course | EduScale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    <div class="glass animate" style="padding: 3rem; width: 600px; max-width: 90%;">
        <h2 style="margin-bottom: 2rem;">Launch a New Course</h2>
        
        <form method="POST">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Course Title</label>
                <input type="text" name="title" required placeholder="e.g. Mastering Modern PHP Architecture">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Course Description</label>
                <textarea name="description" rows="5" required placeholder="Describe what students will learn..."></textarea>
            </div>
            <div style="margin-bottom: 2.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Price ($)</label>
                <input type="number" name="price" step="0.01" min="0" placeholder="0.00 (Free)">
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <a href="../dashboard/instructor.php" class="btn btn-outline" style="flex-grow: 1; justify-content: center;">Cancel</a>
                <button type="submit" name="create_course" class="btn btn-primary" style="flex-grow: 1; justify-content: center;">Create & Continue &rarr;</button>
            </div>
        </form>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
