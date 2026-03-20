<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        redirect('/lms/login.php');
    }

    $user_id = $_SESSION['user_id'];
    $course_id = $_POST['course_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $course_id]);
        
        // Return to course details
        redirect("/lms/courses/details.php?id=$course_id");
    } catch (PDOException $e) {
        // If already enrolled or error
        redirect("/lms/courses/details.php?id=$course_id");
    }
}
?>
