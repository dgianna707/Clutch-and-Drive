<?php
require "../src/database.php";
require_once "../src/auth.php";
require_login();

$zipcode = "";
$results = [];
$error   = "";

if (isset($_GET["zipcode"]) && $_GET["zipcode"] !== "") {
    $zipcode = trim($_GET["zipcode"]);
    $sql     = file_get_contents(__DIR__ . "/../scripts/search_by_zipcode.sql");
    $stmt    = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $zipcode);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        $stmt->close();
    } else {
        $error = "Search query failed: " . $conn->error;
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <title>Search &mdash; Clutch &amp; Drive</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <style>
        :root { --c1:#D0DDD7; --c2:#A5AE9E; --c3:#7E846B; --c4:#594E36; --c5:#2F2504; }

        body { background: url("images/abstract-luxury-light-cream-beige-brown-like-cotton-silk-texture-pattern-background.jpg") center/cover fixed; color: var(--c5); min-height: 100vh; }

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

        .page-wrap { max-width: 1300px; margin: 3rem auto; padding: 0 2rem; }

        .main-card {
            background: #fff; border: 1px solid var(--c2); border-radius: 10px;
            padding: 2.75rem 3rem; box-shadow: 0 2px 16px rgba(47,37,4,0.08);
            text-align: center;
        }
        .page-title { font-size: 1.8rem; font-weight: 900; letter-spacing: 0.05em; text-transform: uppercase; color: var(--c5); margin-bottom: 0.3em; }
        .page-subtitle { color: var(--c3); font-size: 1rem; margin-bottom: 1.75em; }

        .search-row { display: flex; gap: 0.75rem; align-items: center; justify-content: center; flex-wrap: wrap; }
        .search-row input[type="text"] {
            background: var(--c1); border: 1px solid var(--c2); border-radius: 4px;
            padding: 0.7rem 1rem; color: var(--c5); font-size: 1rem;
            font-family: inherit; outline: none; transition: border-color 0.2s;
            min-width: 260px; line-height: 1.4; box-sizing: border-box;
        }
        .search-row input[type="text"]:focus { border-color: var(--c4); }
        .search-row input::placeholder { color: var(--c2); }
        .search-btn {
            padding: 0.7rem 1.75rem; background: var(--c5); border: 1px solid var(--c4);
            border-radius: 4px; color: var(--c1); font-size: 0.9rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer;
            font-family: inherit; transition: background 0.2s;
            line-height: 1.4; box-sizing: border-box; align-self: stretch;
        }
        .search-btn:hover { background: var(--c4); }

        .results-heading { font-size: 1.05rem; font-weight: 700; color: var(--c5); letter-spacing: 0.04em; text-transform: uppercase; margin: 2rem 0 1em; text-align: left; }
        .no-results { color: var(--c4); font-size: 0.95rem; padding: 1rem 0; text-align: left; }
        .error-msg { color: #8b2c2c; background: rgba(160,50,50,0.08); border: 1px solid rgba(160,50,50,0.3); border-radius: 4px; padding: 0.7rem 1rem; font-size: 0.95rem; margin-bottom: 1.5rem; text-align: left; }

        .table-wrap { overflow-x: auto; border: 1px solid var(--c2); border-radius: 6px; text-align: left; }
        .page-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; font-family: inherit; }
        .page-table thead tr { background: var(--c5); }
        .page-table thead th { padding: 0.7rem 0.95rem; text-align: left; color: var(--c1); font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; white-space: nowrap; }
        .page-table tbody tr { border-bottom: 1px solid var(--c2); background: #fff; }
        .page-table tbody tr:nth-child(even) { background: var(--c1); }
        .page-table tbody tr:hover { background: rgba(126,132,107,0.12); }
        .page-table tbody td { padding: 0.55rem 0.95rem; color: var(--c5); vertical-align: top; white-space: nowrap; }

        .badge { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 3px; font-size: 0.8rem; font-weight: 700; }
        .badge-yes { background: #d6edd6; color: #2a6a2a; }
        .badge-no  { background: #edd6d6; color: #6a2a2a; }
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
    <div class="main-card">
        <h1 class="page-title">Search</h1>
        <p class="page-subtitle">Find vehicles by ZIP code.</p>

        <?php if ($error !== ""): ?>
        <p class="error-msg"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form class="search-row" action="search.php" method="get">
            <input type="text" name="zipcode" placeholder="Enter ZIP code"
                   value="<?= htmlspecialchars($zipcode) ?>" required>
            <button type="submit" class="search-btn">Search</button>
        </form>

        <?php if ($zipcode !== ""): ?>
        <p class="results-heading">
            Results for ZIP code <?= htmlspecialchars($zipcode) ?>
            &mdash; <?= count($results) ?> vehicle<?= count($results) !== 1 ? 's' : '' ?> found
        </p>

        <?php if (empty($results)): ?>
            <p class="no-results">No vehicles found for this ZIP code.</p>
        <?php else: ?>
        <div class="table-wrap">
            <table class="page-table">
                <thead>
                    <tr>
                        <th>ID</th><th>Brand</th><th>Model</th><th>Year</th>
                        <th>Mileage</th><th>Ext. Color</th><th>Int. Color</th>
                        <th>Seats</th><th>Price</th><th>Body</th><th>Fuel</th>
                        <th>Drivetrain</th><th>Trans.</th><th>Available</th>
                        <th>MPG</th><th>Range</th>
                        <th>Condition</th><th>Features</th><th>Store</th><th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row):
                        $id   = $row['vehicle_id'];
                        $cond = $conn->query("SELECT condition_type FROM VEHICLE_CONDITION WHERE vehicle_id = $id");
                        $conditions = [];
                        while ($c = $cond->fetch_assoc()) $conditions[] = $c['condition_type'];
                        $feat = $conn->query("SELECT feature_name FROM VEHICLE_FEATURE WHERE vehicle_id = $id");
                        $features = [];
                        while ($f = $feat->fetch_assoc()) $features[] = $f['feature_name'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row["vehicle_id"]) ?></td>
                        <td><?= htmlspecialchars($row["brand"]) ?></td>
                        <td><?= htmlspecialchars($row["model"]) ?></td>
                        <td><?= htmlspecialchars($row["vehicle_year"]) ?></td>
                        <td><?= number_format($row["mileage"]) ?></td>
                        <td><?= htmlspecialchars($row["exterior_color"]) ?></td>
                        <td><?= htmlspecialchars($row["interior_color"]) ?></td>
                        <td><?= htmlspecialchars($row["seating_capacity"]) ?></td>
                        <td>$<?= number_format($row["price"], 2) ?></td>
                        <td><?= htmlspecialchars($row["body_style"]) ?></td>
                        <td><?= htmlspecialchars($row["fuel_type"]) ?></td>
                        <td><?= htmlspecialchars($row["drivetrain"]) ?></td>
                        <td><?= htmlspecialchars($row["transmission"]) ?></td>
                        <td>
                            <span class="badge <?= $row['is_available'] ? 'badge-yes' : 'badge-no' ?>">
                                <?= $row['is_available'] ? 'Yes' : 'No' ?>
                            </span>
                        </td>
                        <td><?= $row['mpg'] ?? '—' ?></td>
                        <td><?= $row['vehicle_range'] ?? '—' ?></td>
                        <td><?= implode(', ', $conditions) ?: '—' ?></td>
                        <td><?= implode(', ', $features)   ?: '—' ?></td>
                        <td><?= htmlspecialchars($row["store_name"]) ?></td>
                        <td><?= htmlspecialchars($row["street_number"] . " " . $row["street_name"] . ", " . $row["city"] . ", " . $row["state"] . " " . $row["zip_code"]) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
