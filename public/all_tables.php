<?php
require_once "../src/database.php";
require_once "../src/auth.php";
if (is_admin()) { /* access check */ }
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

$users        = fetchAll($conn, "SELECT * FROM USER");
$admins       = fetchAll($conn, "SELECT * FROM ADMIN");
$stores       = fetchAll($conn, "SELECT * FROM STORE");
$staff        = fetchAll($conn, "SELECT * FROM STAFF");
$managers     = fetchAll($conn, "SELECT * FROM MANAGER");
$vehicles     = fetchAll($conn, "SELECT * FROM VEHICLE");
$evVehicles   = fetchAll($conn, "SELECT * FROM ELECTRIC_VEHICLE");
$fuelVehicles = fetchAll($conn, "SELECT * FROM FUEL_VEHICLE");
$conditions   = fetchAll($conn, "SELECT * FROM VEHICLE_CONDITION");
$features     = fetchAll($conn, "SELECT * FROM VEHICLE_FEATURE");
$transactions = fetchAll($conn, "SELECT * FROM SALE_TRANSACTION");
$reviews      = fetchAll($conn, "SELECT * FROM REVIEW");

$tables = [
	["USER",             $users],
	["ADMIN",            $admins],
	["STORE",            $stores],
	["STAFF",            $staff],
	["MANAGER",          $managers],
	["VEHICLE",          $vehicles],
	["ELECTRIC_VEHICLE", $evVehicles],
	["FUEL_VEHICLE",     $fuelVehicles],
	["VEHICLE_CONDITION",$conditions],
	["VEHICLE_FEATURE",  $features],
	["SALE_TRANSACTION", $transactions],
	["REVIEW",           $reviews],
];
?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <title>All Tables &mdash; Clutch &amp; Drive</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <style>
        :root { --c1:#D0DDD7; --c2:#A5AE9E; --c3:#7E846B; --c4:#594E36; --c5:#2F2504; }

        body { background: var(--c1); color: var(--c5); }

        .site-nav {
            position: sticky; top: 0; z-index: 10000;
            background: var(--c4);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.85rem 2.5rem; border-bottom: 2px solid var(--c3);
        }
        .site-nav .brand { font-size: 1.55rem; font-weight: 900; color: var(--c1); text-decoration: none; letter-spacing: 0.04em; text-transform: uppercase; white-space: nowrap; }
        .site-nav .brand:hover { color: var(--c2); }
        .site-nav .nav-links { display: flex; align-items: center; gap: 1.75rem; }
        .site-nav .nav-links a { color: var(--c2); text-decoration: none; font-size: 0.82rem; letter-spacing: 0.08em; text-transform: uppercase; transition: color 0.2s; }
        .site-nav .nav-links a:hover { color: var(--c1); }

        .page-wrap { max-width: 1400px; margin: 0 auto; padding: 2.5rem 2rem; }
        .page-title { font-size: 1.6rem; font-weight: 900; letter-spacing: 0.05em; text-transform: uppercase; color: var(--c5); margin-bottom: 0.3em; }
        .page-subtitle { color: var(--c3); font-size: 0.88rem; margin-bottom: 2.5em; }

        .table-section { margin-bottom: 3rem; }
        .table-section-label {
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--c4);
            border-left: 3px solid var(--c4); padding-left: 0.65rem; margin-bottom: 0.75rem;
        }
        .table-wrap { overflow-x: auto; border: 1px solid var(--c2); border-radius: 6px; }
        .page-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; font-family: inherit; }
        .page-table thead tr { background: var(--c5); }
        .page-table thead th { padding: 0.65rem 0.9rem; text-align: left; color: var(--c1); font-size: 0.68rem; letter-spacing: 0.1em; text-transform: uppercase; white-space: nowrap; }
        .page-table tbody tr { border-bottom: 1px solid var(--c2); background: #fff; }
        .page-table tbody tr:nth-child(even) { background: var(--c1); }
        .page-table tbody tr:hover { background: rgba(126,132,107,0.12); }
        .page-table tbody td { padding: 0.5rem 0.9rem; color: var(--c5); vertical-align: top; white-space: nowrap; }
        .null-val { color: var(--c2); font-style: italic; }
        .empty-note { color: var(--c3); font-size: 0.85rem; padding: 0.5rem 0; }
    </style>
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
            <table class="page-table">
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
