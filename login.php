<?php
session_start();
require_once 'config/db.php';
require_once 'classes/User.php';

$user = new User($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        if ($user->login($email, $password)) {
            redirect('/lms/dashboard/' . $_SESSION['user_role'] . '.php');
        } else {
            $error = 'Invalid email or password.';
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
    <title>EduScale | Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    <div class="glass animate" style="padding: 3rem; width: 450px; max-width: 90%;">
        <div class="logo" style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">EduScale</div>
        <h2 style="margin-bottom: 1.5rem; text-align: center;">Welcome Back</h2>
        
        <?php if($error): ?>
            <p style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 1rem;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com">
            </div>
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width: 100%; justify-content: center;">Sign In &rarr;</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: var(--text-dim);">Don't have an account? <a href="signup.php" style="color: var(--primary);">Create One</a></p>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
