<nav class="top-nav">
    <a href="index.php">Home</a>

    <a href="search.php">Search by ZIP</a>
    <?php
    require_once "../src/auth.php";
    if (is_admin()):
    ?>
        <a href="all_tables.php">All Tables</a>
        <a href="admin_vehicles.php">Admin Panel</a>
    <?php endif;
    if (is_logged_in()):
    ?>
    <a href="logout.php" class="nav-right">Logout</a>
    <?php else: ?>
    <a href="register.php" class="nav-right">Register</a>
    <?php endif; ?>
</nav>
