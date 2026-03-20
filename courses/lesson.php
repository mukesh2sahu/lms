<?php
session_start();
require_once '../config/db.php';
check_auth();

$lesson_id = $_GET['id'] ?? 1;

// Progress toggle logic
if (isset($_POST['mark_complete'])) {
    $stmt = $pdo->prepare("INSERT INTO progress (user_id, lesson_id, is_completed) VALUES (?, ?, TRUE) ON DUPLICATE KEY UPDATE is_completed = TRUE");
    $stmt->execute([$_SESSION['user_id'], $lesson_id]);
    // Redirect to next lesson or stay
}

$is_completed = false;
$stmt = $pdo->prepare("SELECT is_completed FROM progress WHERE user_id = ? AND lesson_id = ?");
$stmt->execute([$_SESSION['user_id'], $lesson_id]);
$res = $stmt->fetch();
$is_completed = $res['is_completed'] ?? false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning | EduScale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden;">
    
    <!-- Lesson Sidebar -->
    <aside class="glass" style="width: 350px; flex-shrink: 0; display: flex; flex-direction: column; border-radius: 0; border-left: none; border-top: none; border-bottom: none;">
        <div style="padding: 2rem; border-bottom: 1px solid var(--glass-border);">
            <a href="details.php?id=1" style="color: var(--text-dim); display: block; margin-bottom: 1rem;">&larr; Back to Course</a>
            <h3>Advanced PHP Patterns</h3>
            <div style="background: rgba(255, 255, 255, 0.05); height: 6px; border-radius: 3px; margin-top: 1rem; overflow: hidden;">
                <div style="background: var(--primary); width: 45%; height: 100%; box-shadow: 0 0 10px var(--primary-glow);"></div>
            </div>
            <div style="margin-top: 10px; font-size: 0.8rem; color: var(--text-dim); display: flex; justify-content: space-between;">
                <span>45% Complete</span>
                <span>3/8 Lessons</span>
            </div>
        </div>

        <div style="flex-grow: 1; overflow-y: auto; padding: 1.5rem;">
            <div style="margin-bottom: 2rem;">
                <h4 style="color: var(--text-dim); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.05em; margin-bottom: 1rem;">Module 1: Introduction</h4>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="?id=1" class="lesson-item <?php echo $lesson_id == 1 ? 'active' : ''; ?> completed">
                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--accent); background: var(--accent); display: flex; justify-content: center; align-items: center;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <span style="flex-grow: 1;">Course Introduction</span>
                        <span style="font-size: 0.75rem; opacity: 0.6;">5m</span>
                    </a>
                    <a href="?id=2" class="lesson-item <?php echo $lesson_id == 2 ? 'active' : ''; ?> completed">
                         <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--accent); background: var(--accent); display: flex; justify-content: center; align-items: center;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <span style="flex-grow: 1;">Development Setup</span>
                        <span style="font-size: 0.75rem; opacity: 0.6;">12m</span>
                    </a>
                </div>
            </div>

            <div style="margin-bottom: 2rem;">
                <h4 style="color: var(--text-dim); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.05em; margin-bottom: 1rem;">Module 2: Creational Patterns</h4>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="?id=3" class="lesson-item <?php echo $lesson_id == 3 ? 'active' : ''; ?>">
                         <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--glass-border);"></div>
                        <span style="flex-grow: 1;">The Singleton Design Pattern</span>
                        <span style="font-size: 0.75rem; opacity: 0.6;">15m</span>
                    </a>
                    <a href="?id=4" class="lesson-item">
                        <div style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--glass-border);"></div>
                        <span style="flex-grow: 1;">Factory Pattern Overview</span>
                        <span style="font-size: 0.75rem; opacity: 0.6;">18m</span>
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <!-- Content Area -->
    <main style="flex-grow: 1; overflow-y: auto; display: flex; flex-direction: column;">
        <nav style="position: sticky; top: 0; width: 100%; z-index: 100; border-radius: 0; border-top: none; border-left: none; border-right: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <h2 style="font-size: 1.25rem;">Lesson <?php echo $lesson_id; ?>: The Singleton Design Pattern</h2>
                <div style="display: flex; gap: 1rem;">
                    <button class="btn glass" style="padding: 0.5rem 1rem;">Prev</button>
                    <button class="btn glass" style="padding: 0.5rem 1rem;">Next</button>
                </div>
            </div>
        </nav>

        <div style="padding: 3rem 10%; max-width: 1000px; margin: 0 auto; width: 100%;">
            <!-- Video Player Mockup -->
            <div class="glass" style="aspect-ratio: 16/9; background: #000; border-radius: 20px; margin-bottom: 3rem; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.5);">
                 <img src="https://images.unsplash.com/photo-1587620962725-abab7fe55159?q=80&w=2062&auto=format&fit=crop" style="width:100%; height:100%; object-fit:cover; opacity: 0.5;" alt="Video">
                 <div style="background: var(--primary); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 0 30px var(--primary-glow); z-index: 10; transition: var(--transition);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="white"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                 </div>
                 <div style="position: absolute; bottom: 0; width: 100%; padding: 20px; background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                    <div style="background: rgba(255,255,255,0.2); height: 4px; border-radius: 2px;">
                        <div style="width: 35%; background: var(--primary); height: 100%;"></div>
                    </div>
                 </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>The Singleton Design Pattern</h1>
                <form method="POST">
                    <button type="submit" name="mark_complete" class="btn <?php echo $is_completed ? 'btn-outline' : 'btn-primary'; ?>" style="gap: 10px;">
                        <?php if($is_completed): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Lesson Completed
                        <?php else: ?>
                            Mark as Complete
                        <?php endif; ?>
                    </button>
                </form>
            </div>

            <article style="line-height: 1.8; color: var(--text-dim); font-size: 1.1rem;">
                <p style="margin-bottom: 1.5rem;">The Singleton pattern is one of the simplest design patterns in software engineering. This type of design pattern comes under creational patterns as this pattern provides one of the best ways to create an object.</p>
                <p style="margin-bottom: 1.5rem;">This pattern involves a single class which is responsible to create an object while making sure that only single object gets created. This class provides a way to access its only object which can be accessed directly without need to instantiate the object of the class.</p>
                
                <div style="background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); padding: 2rem; border-radius: 12px; font-family: 'Courier New', Courier, monospace; color: #60a5fa; margin: 2rem 0;">
                    <pre>
class Database {
    private static $instance = null;

    private function __construct() {}

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
}</pre>
                </div>

                <h3 style="color: var(--text-main); margin-top: 3rem; margin-bottom: 1rem;">Why use Singleton?</h3>
                <ul style="margin-bottom: 3rem; padding-left: 1.5rem;">
                    <li>Ensure only one instance of a class exists throughout the application.</li>
                    <li>Provide a global point of access to that instance.</li>
                    <li>Useful for database connections, configuration settings, or logging.</li>
                </ul>
            </article>

            <div style="border-top: 1px solid var(--glass-border); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; margin-top: 4rem;">
                <div>
                   <h4 style="margin-bottom: 5px;">Resources</h4>
                   <div style="display: flex; gap: 1rem;">
                       <a href="#" style="color: var(--primary); font-size: 0.9rem;">Source Code.zip</a>
                       <a href="#" style="color: var(--primary); font-size: 0.9rem;">Cheat Sheet.pdf</a>
                   </div>
                </div>
                <div style="text-align: right;">
                    <span style="color: var(--text-dim); display: block; margin-bottom: 5px;">Next Lesson</span>
                    <a href="?id=4" style="font-weight: 600;">Factory Pattern Overview &rarr;</a>
                </div>
            </div>
        </div>
    </main>

    <style>
    .lesson-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.8rem 1rem;
        border-radius: 10px;
        color: var(--text-dim);
        font-size: 0.9rem;
        transition: var(--transition);
        border: 1px solid transparent;
    }
    .lesson-item:hover {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-main);
    }
    .lesson-item.active {
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary);
        border-color: rgba(99, 102, 241, 0.2);
    }
    .lesson-item.completed {
        color: var(--text-main);
    }
    </style>

    <script src="../assets/js/main.js"></script>
</body>
</html>
