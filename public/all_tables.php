<?php
require_once "../src/database.php";
require_once "../src/auth.php";
if (is_admin()) { /* access check */
}
require_login();

function fetchAll($conn, $sql)
{
    $result = $conn->query($sql);
    if (!$result || $result->num_rows === 0)
        return [];
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

$users = fetchAll($conn, "SELECT * FROM USER");
$admins = fetchAll($conn, "SELECT * FROM ADMIN");
$stores = fetchAll($conn, "SELECT * FROM STORE");
$staff = fetchAll($conn, "SELECT * FROM STAFF");
$managers = fetchAll($conn, "SELECT * FROM MANAGER");
$vehicles = fetchAll($conn, "SELECT * FROM VEHICLE");
$evVehicles = fetchAll($conn, "SELECT * FROM ELECTRIC_VEHICLE");
$fuelVehicles = fetchAll($conn, "SELECT * FROM FUEL_VEHICLE");
$conditions = fetchAll($conn, "SELECT * FROM VEHICLE_CONDITION");
$features = fetchAll($conn, "SELECT * FROM VEHICLE_FEATURE");
$transactions = fetchAll($conn, "SELECT * FROM SALE_TRANSACTION");
$reviews = fetchAll($conn, "SELECT * FROM REVIEW");

$tables = [
    ["USER", $users],
    ["ADMIN", $admins],
    ["STORE", $stores],
    ["STAFF", $staff],
    ["MANAGER", $managers],
    ["VEHICLE", $vehicles],
    ["ELECTRIC_VEHICLE", $evVehicles],
    ["FUEL_VEHICLE", $fuelVehicles],
    ["VEHICLE_CONDITION", $conditions],
    ["VEHICLE_FEATURE", $features],
    ["SALE_TRANSACTION", $transactions],
    ["REVIEW", $reviews],
];
?>
<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <title>All Tables &mdash; Clutch &amp; Drive</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="assets/css/search.css" />

</head>

<body>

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
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="page-wrap">
        <h1 class="page-title">All Tables</h1>
        <p class="page-subtitle">Full database view — admin access only.</p>

        <?php foreach ($tables as [$label, $data]): ?>
            <div class="table-section" id="<?= strtolower($label) ?>">
                <div class="table-section-label"><?= htmlspecialchars($label) ?></div>
                <?php if (empty($data)): ?>
                    <p class="empty-note">No records.</p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <?php foreach (array_keys($data[0]) as $col): ?>
                                        <th><?= htmlspecialchars($col) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $val): ?>
                                            <td>
                                                <?php
                                                if ($val === null) {
                                                    echo '<span class="null-val">NULL</span>';
                                                } elseif ($val === '1' || $val === 1) {
                                                    echo '<span>' . htmlspecialchars($val) . '</span>';
                                                } else {
                                                    echo htmlspecialchars($val);
                                                }
                                                ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

</body>

</html>