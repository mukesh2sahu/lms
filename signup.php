<?php
session_start();
require_once 'config/db.php';
require_once 'classes/User.php';

$user = new User($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'student';

    if (!empty($name) && !empty($email) && !empty($password)) {
        if ($user->signup($name, $email, $password, $role)) {
            $user->login($email, $password);
            redirect('/lms/dashboard/' . $_SESSION['user_role'] . '.php');
        } else {
            $error = 'Email already exists or internal error.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduScale | Create Account</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    <div class="glass animate" style="padding: 3rem; width: 450px; max-width: 90%;">
        <div class="logo" style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">EduScale</div>
        <h2 style="margin-bottom: 1.5rem; text-align: center;">Create an Account</h2>
        
        <?php if($error): ?>
            <p style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 1rem;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Full Name</label>
                <input type="text" name="name" required placeholder="John Doe">
            </div>
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com">
            </div>
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">I want to join as a</label>
                <select name="role">
                    <option value="student">Student</option>
                    <option value="instructor">Instructor</option>
                </select>
            </div>
            <button type="submit" name="signup" class="btn btn-primary" style="width: 100%; justify-content: center;">Sign Up &rarr;</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: var(--text-dim);">Already have an account? <a href="login.php" style="color: var(--primary);">Log In</a></p>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
