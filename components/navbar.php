<nav class="navbar">
    <div class="logo">EduScale</div>
    
    <!-- Mobile Hamburger -->
    <button id="mobile-toggle" style="display: none; background: transparent; border: none; color: white; cursor: pointer;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    </button>

    <div class="nav-links" id="sidebar-nav">
        <a href="/lms/index.php" class="nav-item">Explore</a>
        <a href="/lms/courses/catalog.php" class="nav-item">Courses</a>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="/lms/login.php" class="btn btn-outline" style="margin-left: 20px;">Sign In</a>
            <a href="/lms/signup.php" class="btn btn-primary">Join for Free</a>
        <?php else: ?>
            <a href="/lms/dashboard/<?php echo $_SESSION['user_role']; ?>.php" class="btn btn-primary">Dashboard</a>
            <a href="/lms/logout.php" class="btn btn-outline">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<style>
.navbar {
    padding: 1rem 5%;
}
.nav-links {
    display: flex;
    align-items: center;
    gap: 2rem;
}
.nav-item {
    color: var(--text-dim);
    font-weight: 500;
}
.nav-item:hover {
    color: var(--primary);
}
@media (max-width: 768px) {
    #mobile-toggle {
        display: block !important;
    }
}
</style>
