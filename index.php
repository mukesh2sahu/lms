<?php
session_start();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduScale | Beyond Learning</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <header class="hero">
        <h1 class="animate">Master Your Future with <span style="background: linear-gradient(45deg, #6366f1, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Expert Courses</span></h1>
        <p class="animate" style="animation-delay: 0.1s;">Elevate your career with industry-leading training, hands-on projects, and a community of passionate learners.</p>
        <div class="hero-btns animate" style="animation-delay: 0.2s; display: flex; gap: 1.5rem;">
            <a href="courses/catalog.php" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">Explore All Courses</a>
            <a href="#featured" class="btn btn-outline" style="padding: 1rem 2.5rem; font-size: 1.1rem;">See Trending</a>
        </div>
    </header>

    <main style="padding: 0 5%;">
        <section id="featured" class="animate" style="animation-delay: 0.3s; margin-bottom: 6rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
                <div>
                    <h2 style="font-size: 2.2rem;">Featured Courses</h2>
                    <p style="color: var(--text-dim);">Pick a path and start building something extraordinary.</p>
                </div>
                <a href="courses/catalog.php" style="color: var(--primary); font-weight: 600;">View All &rarr;</a>
            </div>

            <div class="grid grid-3">
                <!-- Example Course Cards (Will be dynamic later) -->
                <div class="glass course-card" style="padding: 1rem; overflow: hidden;">
                   <div style="height: 180px; background: linear-gradient(45deg, #1e293b, #334155); border-radius: 12px; margin-bottom: 1.5rem; position: relative;">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2070&auto=format&fit=crop" style="width:100%; height:100%; object-fit:cover; border-radius:12px; opacity: 0.6;" alt="UI/UX Design">
                   </div>
                   <div style="padding: 0.5rem;">
                        <span style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Design</span>
                        <h3 style="margin-top: 10px;">Master UI/UX Design with Figma</h3>
                        <p style="color: var(--text-dim); font-size: 0.95rem; margin-top: 10px;">Complete guide from fundamentals to advanced design systems.</p>
                        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; font-size: 1.25rem;">$49.00</span>
                            <a href="courses/details.php?id=1" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Learn More</a>
                        </div>
                   </div>
                </div>

                <div class="glass course-card" style="padding: 1rem; overflow: hidden;">
                   <div style="height: 180px; background: linear-gradient(45deg, #1e293b, #334155); border-radius: 12px; margin-bottom: 1.5rem;">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=2072&auto=format&fit=crop" style="width:100%; height:100%; object-fit:cover; border-radius:12px; opacity: 0.6;" alt="Coding">
                   </div>
                   <div style="padding: 0.5rem;">
                        <span style="background: rgba(16, 185, 129, 0.1); color: var(--accent); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Development</span>
                        <h3 style="margin-top: 10px;">Full-Stack Web Development Bootcamp</h3>
                        <p style="color: var(--text-dim); font-size: 0.95rem; margin-top: 10px;">Learn HTML, CSS, JS, PHP and MySQL by building real projects.</p>
                        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; font-size: 1.25rem;">$89.00</span>
                            <a href="courses/details.php?id=2" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Learn More</a>
                        </div>
                   </div>
                </div>

                <div class="glass course-card" style="padding: 1rem; overflow: hidden;">
                   <div style="height: 180px; background: linear-gradient(45deg, #1e293b, #334155); border-radius: 12px; margin-bottom: 1.5rem;">
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070&auto=format&fit=crop" style="width:100%; height:100%; object-fit:cover; border-radius:12px; opacity: 0.6;" alt="Cybersecurity">
                   </div>
                   <div style="padding: 0.5rem;">
                        <span style="background: rgba(236, 72, 153, 0.1); color: var(--secondary); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Security</span>
                        <h3 style="margin-top: 10px;">Ethical Hacking: The Complete Course</h3>
                        <p style="color: var(--text-dim); font-size: 0.95rem; margin-top: 10px;">Secure systems and understand vulnerabilities like a pro.</p>
                        <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; font-size: 1.25rem;">$65.00</span>
                            <a href="courses/details.php?id=3" class="btn btn-primary" style="padding: 0.6rem 1.2rem;">Learn More</a>
                        </div>
                   </div>
                </div>
            </div>
        </section>

        <section class="glass animate" style="padding: 4rem; text-align: center; margin-bottom: 6rem; background: linear-gradient(45deg, rgba(99, 102, 241, 0.1), rgba(236, 72, 153, 0.1));">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Why Learn on EduScale?</h2>
            <p style="color: var(--text-dim); margin-bottom: 3rem; max-width: 600px; margin-inline: auto;">Our platform is designed to make learning seamless, interactive and data-driven.</p>
            
            <div class="grid grid-3" style="text-align: left;">
                <div style="padding: 1rem;">
                    <div style="background: var(--primary); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; box-shadow: 0 8px 16px var(--primary-glow);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-zap"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    </div>
                    <h3>Personalized Paths</h3>
                    <p style="color: var(--text-dim);">AI-driven recommendations based on your learning speed and interests.</p>
                </div>
                <div style="padding: 1rem;">
                    <div style="background: var(--secondary); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; box-shadow: 0 8px 16px rgba(236, 72, 153, 0.3);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-activity"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    </div>
                    <h3>Advanced Analytics</h3>
                    <p style="color: var(--text-dim);">Track your progress with detailed heatmaps and completion stats.</p>
                </div>
                <div style="padding: 1rem;">
                    <div style="background: var(--accent); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-pen-tool"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.5 1.5"></path><path d="M7 11l5-5"></path></svg>
                    </div>
                    <h3>Content Tools</h3>
                    <p style="color: var(--text-dim);">Powerful tools for instructors to create engaging modules and quizzes.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--glass-border); padding-bottom: 2rem; margin-bottom: 2rem;">
            <div class="logo">EduScale</div>
            <div style="display: flex; gap: 2rem;">
                <a href="#" class="nav-item">About</a>
                <a href="#" class="nav-item">Privacy</a>
                <a href="#" class="nav-item">Terms</a>
                <a href="#" class="nav-item">Contact</a>
            </div>
            <div style="display: flex; gap: 1rem;">
                <!-- Social Icons would go here -->
            </div>
        </div>
        <p style="color: var(--text-dim); text-align: center; font-size: 0.9rem;">&copy; 2026 EduScale LMS. All rights reserved. Crafted with passion.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
