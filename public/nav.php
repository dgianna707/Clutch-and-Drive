<nav class="site-nav">
    <a href="index.php" class="brand">Clutch &amp; Drive</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="search.php">Search</a>
        <?php if (is_admin()): ?>
            <a href="all_tables.php">All Tables</a>
            <a href="admin_vehicles.php">Admin Panel</a>
        <?php endif; ?>
        <?php if (is_logged_in()): ?>
            <a href="logout.php" class="nav-logout">Logout</a>
        <?php else: ?>
            <a href="register.php" class="nav-register">Register</a>
        <?php endif; ?>
    </div>
</nav>