<?php
$host = 'localhost';
$dbname = 'lms_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function redirect($path) {
    header("Location: $path");
    exit();
}

function check_auth() {
    if(!isset($_SESSION['user_id'])) {
        redirect('/lms/login.php');
    }
}

function check_role($role) {
    if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != $role) {
        redirect('/lms/login.php');
    }
}
?>
