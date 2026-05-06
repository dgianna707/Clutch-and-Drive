<nav class="top-nav">
    <a href="index.php">All Tables</a>
    <a href="search.php">Search by ZIP</a>
    <?php 
    require_once "../src/auth.php";
    if (is_admin()): 
    ?>
        <a href="admin_vehicles.php">Admin Panel</a>
    <?php endif; ?>

    <a href="logout.php" class="nav-right">Logout</a>
</nav>