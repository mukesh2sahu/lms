<?php
session_start();
require_once '../config/db.php';
check_auth();
check_role('instructor');

$instructor_id = $_SESSION['user_id'];

// Mock stats for demo
$total_students = 1250;
$total_courses = 8;
$revenue = 12450.50;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Instructor</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="display: flex;">
    <?php include '../components/sidebar.php'; ?>

    <main style="margin-left: 280px; flex-grow: 1; padding: 2rem 5%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <div>
                <h1 style="font-size: 2.5rem;">Instructor Hub</h1>
                <p style="color: var(--text-dim);">Manage your courses and see how your students are doing.</p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <a href="../courses/create.php" class="btn btn-primary">+ Create New Course</a>
            </div>
        </div>

        <!-- Instructor Stats Overview -->
        <section class="grid grid-3" style="margin-bottom: 4rem;">
            <div class="glass" style="padding: 1.5rem; text-align: center;">
                <h3 style="color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Total Students</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--accent);"><?php echo number_format($total_students); ?></div>
            </div>
            <div class="glass" style="padding: 1.5rem; text-align: center;">
                <h3 style="color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Active Courses</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--primary);"><?php echo $total_courses; ?></div>
            </div>
            <div class="glass" style="padding: 1.5rem; text-align: center;">
                <h3 style="color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase; margin-bottom: 0.5rem;">Total Revenue</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--secondary);">$<?php echo number_format($revenue, 2); ?></div>
            </div>
        </section>

        <!-- Current Courses Management -->
        <section style="margin-bottom: 4rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Manage Courses</h2>
            </div>

            <div class="grid grid-3">
                <!-- Example Instructor Courses -->
                <div class="glass" style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 0.5rem;">Mastering Advanced PHP</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1rem;">Published on Feb 2, 2026</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <span style="font-size: 0.85rem; font-weight: 600;">854 Students</span>
                        <span style="font-size: 0.85rem; font-weight: 600; color: var(--accent);">Live</span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="../courses/edit.php?id=1" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem; flex-grow: 1; justify-content: center;">Edit Content</a>
                        <a href="../courses/analytics.php?id=1" class="btn glass" style="padding: 0.5rem 1rem; font-size: 0.85rem; flex-grow: 1; justify-content: center;">Analytics</a>
                    </div>
                </div>

                <div class="glass" style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 0.5rem;">React Hooks In-Depth</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1rem;">Last updated 3 days ago</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <span style="font-size: 0.85rem; font-weight: 600;">396 Students</span>
                        <span style="font-size: 0.85rem; font-weight: 600; color: var(--accent);">Live</span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="../courses/edit.php?id=2" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem; flex-grow: 1; justify-content: center;">Edit Content</a>
                        <a href="../courses/analytics.php?id=2" class="btn glass" style="padding: 0.5rem 1rem; font-size: 0.85rem; flex-grow: 1; justify-content: center;">Analytics</a>
                    </div>
                </div>

                <div class="glass" style="padding: 1.5rem; border: 1px dashed var(--glass-border); background: transparent; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 1rem;">
                    <div style="background: rgba(255, 255, 255, 0.05); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--text-dim)" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    </div>
                    <h3 style="color: var(--text-dim);">New Course</h3>
                    <a href="../courses/create.php" class="btn btn-outline" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">Get Started</a>
                </div>
            </div>
        </section>

        <!-- Student Performance -->
        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Latest Student Activity</h2>
            </div>
            <div class="glass" style="padding: 0; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid var(--glass-border);">
                            <th style="padding: 1rem 2rem; color: var(--text-dim);">Student</th>
                            <th style="padding: 1rem 2rem; color: var(--text-dim);">Course</th>
                            <th style="padding: 1rem 2rem; color: var(--text-dim);">Action</th>
                            <th style="padding: 1rem 2rem; color: var(--text-dim);">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 1rem 2rem;">Sarah Miller</td>
                            <td style="padding: 1rem 2rem;">Advanced PHP</td>
                            <td style="padding: 1rem 2rem;">Completed Module 4</td>
                            <td style="padding: 1rem 2rem; color: var(--text-dim);">2 hours ago</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 1rem 2rem;">James Wilson</td>
                            <td style="padding: 1rem 2rem;">React Hooks</td>
                            <td style="padding: 1rem 2rem;">Enrolled</td>
                            <td style="padding: 1rem 2rem; color: var(--text-dim);">5 hours ago</td>
                        </tr>
                        <tr>
                            <td style="padding: 1rem 2rem;">Emily Chen</td>
                            <td style="padding: 1rem 2rem;">Advanced PHP</td>
                            <td style="padding: 1rem 2rem;">Passed Quiz 2</td>
                            <td style="padding: 1rem 2rem; color: var(--text-dim);">1 day ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>
