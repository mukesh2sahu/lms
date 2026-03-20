<?php
session_start();
require_once '../config/db.php';
$stmt = $pdo->query("SELECT * FROM courses WHERE is_published = TRUE ORDER BY created_at DESC");
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Catalog | EduScale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <main style="padding: 120px 5% 4rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
            <div>
                <h1 style="font-size: 3rem; margin-bottom: 0.5rem;">Explore All Courses</h1>
                <p style="color: var(--text-dim);">The best place to learn something new today.</p>
            </div>
            <div style="display: flex; gap: 1rem;">
                <input type="text" placeholder="Search courses..." style="width: 300px; padding: 0.75rem 1.25rem;">
                <select style="width: 150px;">
                    <option>All Topics</option>
                    <option>Design</option>
                    <option>Development</option>
                    <option>Business</option>
                </select>
            </div>
        </div>

        <div class="grid grid-3">
            <?php if(empty($courses)): ?>
                <!-- Show some demo courses if database is empty -->
                <?php for($i=1; $i<=6; $i++): ?>
                <div class="glass course-card animate" style="padding: 1rem; overflow: hidden; animation-delay: <?php echo $i * 0.1; ?>s;">
                   <div style="height: 180px; background: linear-gradient(45deg, #1e293b, #334155); border-radius: 12px; margin-bottom: 1.5rem; position: relative;">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2070&auto=format&fit=crop" style="width:100%; height:100%; object-fit:cover; border-radius:12px; opacity: 0.6;" alt="Course Thumbnail">
                   </div>
                   <div style="padding: 0.5rem;">
                        <span style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Technology</span>
                        <h3 style="margin-top: 10px;">Mastering Modern Web Architecture - Part <?php echo $i; ?></h3>
                        <p style="color: var(--text-dim); font-size: 0.95rem; margin-top: 10px;">Advanced techniques for building performant applications.</p>
                        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; font-size: 1.25rem;">$<?php echo 29 + ($i * 10); ?>.00</span>
                            <a href="details.php?id=<?php echo $i; ?>" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Learn More</a>
                        </div>
                   </div>
                </div>
                <?php endfor; ?>
            <?php else: ?>
                <?php foreach($courses as $course): ?>
                <div class="glass course-card animate" style="padding: 1rem; overflow: hidden;">
                   <div style="height: 180px; background: linear-gradient(45deg, #1e293b, #334155); border-radius: 12px; margin-bottom: 1.5rem; position: relative;">
                    <img src="../assets/images/<?php echo $course['thumbnail']; ?>" style="width:100%; height:100%; object-fit:cover; border-radius:12px; opacity: 0.6;" alt="Course Thumbnail">
                   </div>
                   <div style="padding: 0.5rem;">
                        <span style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Technology</span>
                        <h3 style="margin-top: 10px;"><?php echo $course['title']; ?></h3>
                        <p style="color: var(--text-dim); font-size: 0.95rem; margin-top: 10px;"><?php echo substr($course['description'], 0, 80); ?>...</p>
                        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; font-size: 1.25rem;">$<?php echo $course['price']; ?></span>
                            <a href="details.php?id=<?php echo $course['id']; ?>" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Learn More</a>
                        </div>
                   </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>
