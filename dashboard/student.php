<?php
session_start();
require_once '../config/db.php';
check_auth();
check_role('student');

$user_id = $_SESSION['user_id'];

// Mock stats for demo
$completed_courses = 2;
$in_progress = 4;
$average_score = 88;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="display: flex;">
    <?php include '../components/sidebar.php'; ?>

    <main style="margin-left: 280px; flex-grow: 1; padding: 2rem 5%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <div>
                <h1 style="font-size: 2.5rem;">Hello, <?php echo $_SESSION['user_name']; ?>!</h1>
                <p style="color: var(--text-dim);">Ready to pick up where you left off?</p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <button class="btn glass" style="border-radius: 50%; width: 44px; height: 44px; display: flex; justify-content: center; align-items: center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                </button>
                <div style="background: var(--primary); width: 44px; height: 44px; border-radius: 50%; overflow: hidden;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?php echo $_SESSION['user_name']; ?>" alt="Profile">
                </div>
            </div>
        </div>

        <!-- Analytics Overview -->
        <section class="grid grid-3" style="margin-bottom: 4rem;">
            <div class="glass" style="padding: 1.5rem; text-align: center;">
                <h3 style="color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Courses Finished</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--accent);"><?php echo $completed_courses; ?></div>
            </div>
            <div class="glass" style="padding: 1.5rem; text-align: center;">
                <h3 style="color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">In Progress</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--primary);"><?php echo $in_progress; ?></div>
            </div>
            <div class="glass" style="padding: 1.5rem; text-align: center;">
                <h3 style="color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Average Score</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--secondary);"><?php echo $average_score; ?>%</div>
            </div>
        </section>

        <!-- Current Courses -->
        <section style="margin-bottom: 4rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Current Learning</h2>
                <a href="../courses/catalog.php" style="color: var(--primary); font-weight: 600;">Explore more &rarr;</a>
            </div>

            <div class="grid grid-3">
                <!-- Example Current Course -->
                <div class="glass" style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 0.5rem;">Advanced PHP Patterns</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1.5rem;">Module 3 of 8: Design Patterns</p>
                    <div style="background: rgba(255, 255, 255, 0.05); height: 8px; border-radius: 4px; margin-bottom: 1rem; overflow: hidden;">
                        <div style="background: var(--primary); width: 45%; height: 100%; box-shadow: 0 0 10px var(--primary-glow);"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.85rem; font-weight: 600;">45% Complete</span>
                        <a href="../courses/lesson.php?id=12" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Continue</a>
                    </div>
                </div>

                <div class="glass" style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 0.5rem;">React Hooks Deep Dive</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1.5rem;">Module 5 of 6: useEffect Mastery</p>
                    <div style="background: rgba(255, 255, 255, 0.05); height: 8px; border-radius: 4px; margin-bottom: 1rem; overflow: hidden;">
                        <div style="background: var(--accent); width: 88%; height: 100%; box-shadow: 0 0 10px rgba(16, 185, 129, 0.3);"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.85rem; font-weight: 600;">88% Complete</span>
                        <a href="../courses/lesson.php?id=15" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Continue</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recommended section -->
        <section>
            <h2 style="margin-bottom: 2rem;">Recommended for you</h2>
            <div class="glass" style="padding: 2rem; display: flex; align-items: center; gap: 2rem; background: linear-gradient(90deg, rgba(99, 102, 241, 0.1), transparent);">
                <div style="background: var(--primary); width: 80px; height: 80px; border-radius: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                </div>
                <div>
                   <h3 style="margin-bottom: 0.3rem;">Intro to Data Science with Python</h3>
                   <p style="color: var(--text-dim); margin-bottom: 1rem;">Based on your interest in backend engineering, this course might be a great next step.</p>
                   <a href="../courses/details.php?id=8" class="btn btn-outline" style="padding: 0.5rem 1rem;">View Details</a>
                </div>
            </div>
        </section>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>
