<?php
session_start();
require_once '../config/db.php';

$course_id = $_GET['id'] ?? null;
// Find course in db or use demo data
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if(!$course) {
    // Demo data for non-existent course for demo purposes
    $course = [
        'id' => $course_id,
        'title' => 'Mastering Advanced PHP Patterns',
        'description' => 'A comprehensive guide to software design patterns using modern PHP. You will learn implementation of Creational, Structural and Behavioral patterns by building real-world microservices.',
        'price' => '49.00',
        'instructor_id' => 1
    ];
}

$is_enrolled = false;
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$_SESSION['user_id'], $course_id]);
    $is_enrolled = $stmt->rowCount() > 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $course['title']; ?> | EduScale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <main style="padding: 120px 5% 4rem;">
        <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 4rem;">
            <div>
                <nav style="position: static; padding: 0; background: transparent; border: none; backdrop-filter: none; margin-bottom: 2rem; border-bottom: none;">
                    <a href="catalog.php" style="color: var(--text-dim);">&larr; Back to Catalog</a>
                </nav>
                <h1 style="font-size: 3.5rem; line-height: 1.1; margin-bottom: 1.5rem;"><?php echo $course['title']; ?></h1>
                <p style="font-size: 1.25rem; color: var(--text-dim); line-height: 1.6; margin-bottom: 3rem;">
                    <?php echo $course['description']; ?>
                </p>

                <section style="margin-bottom: 4rem;">
                    <h2 style="margin-bottom: 2rem;">Course Curriculum</h2>
                    
                    <div class="curriculum-list">
                        <!-- Example Modules -->
                        <div class="glass" style="margin-bottom: 1rem; overflow: hidden;">
                            <div style="padding: 1.25rem 2rem; background: rgba(255, 255, 255, 0.02); display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--glass-border);">
                                <h3 style="font-size: 1.1rem; color: var(--primary);">Module 1: Creational Design Patterns</h3>
                                <span style="font-size: 0.85rem; color: var(--text-dim);">4 Lessons &bull; 45m</span>
                            </div>
                            <div style="padding: 1rem 2rem;">
                                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 0.8rem; color: var(--text-dim);">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                                    <span>The Singleton Pattern Explained</span>
                                </div>
                                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 0.8rem; color: var(--text-dim);">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                                    <span>Factory vs Abstract Factory</span>
                                </div>
                                <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 0.8rem; color: var(--text-dim);">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                    <span>Builder Pattern Documentation</span>
                                </div>
                            </div>
                        </div>

                        <div class="glass" style="margin-bottom: 1rem; opacity: 0.5;">
                            <div style="padding: 1.25rem 2rem; background: rgba(255, 255, 255, 0.02); display: flex; justify-content: space-between; align-items: center;">
                                <h3 style="font-size: 1.1rem;">Module 2: Structural Patterns</h3>
                                <span style="font-size: 0.85rem;">5 Lessons &bull; 1h 20m</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside>
                <div class="glass" style="padding: 2.5rem; position: sticky; top: 120px;">
                    <div style="height: 200px; background: linear-gradient(45deg, #1e293b, #334155); border-radius: 12px; margin-bottom: 2rem; position: relative; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2070&auto=format&fit=crop" style="width:100%; height:100%; object-fit:cover; opacity: 0.6;" alt="Course Thumbnail">
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,0.4); cursor: pointer;">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="white"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                        </div>
                    </div>

                    <div style="font-size: 2.2rem; font-weight: 800; margin-bottom: 1.5rem;">$<?php echo $course['price']; ?></div>
                    
                    <?php if($is_enrolled): ?>
                        <a href="lesson.php?id=1" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">Go to Course &rarr;</a>
                    <?php else: ?>
                        <form action="../api/enroll.php" method="POST">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">Enroll Now &rarr;</button>
                        </form>
                    <?php endif; ?>

                    <ul style="list-style: none; margin-top: 2rem; color: var(--text-dim); display: flex; flex-direction: column; gap: 0.8rem; font-size: 0.95rem;">
                        <li style="display: flex; align-items: center; gap: 10px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Full Lifetime Access
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Access on mobile and TV
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Certificate of completion
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>
