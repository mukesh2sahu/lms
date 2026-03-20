<aside class="sidebar glass">
    <div class="logo-area" style="padding-bottom: 3rem;">
        <div class="logo">EduScale</div>
    </div>
    <nav style="display: flex; flex-direction: column; gap: 1rem; position: relative; background: transparent; border: none; backdrop-filter: none; padding: 0;">
        <a href="student.php" class="sidebar-item <?php echo (basename($_SERVER['PHP_SELF']) == 'student.php') ? 'active' : ''; ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Dashboard
        </a>
        <a href="../courses/catalog.php" class="sidebar-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            My Courses
        </a>
        <a href="profile.php" class="sidebar-item <?php echo (basename($_SERVER['PHP_SELF']) == 'profile.php') ? 'active' : ''; ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            Profile
        </a>
        <div style="margin-top: auto; border-top: 1px solid var(--glass-border); padding-top: 1rem;">
            <a href="../logout.php" class="sidebar-item" style="color: #ef4444;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Logout
            </a>
        </div>
    </nav>
</aside>

<style>
.sidebar {
    width: 280px;
    height: 100vh;
    padding: 2.5rem 1.5rem;
    position: fixed;
    top: 0;
    left: 0;
    border-radius: 0;
    border-left: none;
    border-top: none;
    border-bottom: none;
    display: flex;
    flex-direction: column;
}

.sidebar-item {
    padding: 0.75rem 1rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 1rem;
    color: var(--text-dim);
    font-weight: 500;
    transition: var(--transition);
}

.sidebar-item:hover, .sidebar-item.active {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
}

.sidebar-item svg {
    transition: var(--transition);
}

.sidebar-item:hover svg, .sidebar-item.active svg {
    stroke: var(--primary);
}
</style>
