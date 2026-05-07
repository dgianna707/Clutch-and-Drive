<?php
require_once "../src/database.php";
require_once "../src/auth.php";

require_login();

if (!is_admin()) {
	header("Location: index.php");
	exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

	if ($_POST["action"] === "add") {
		$stmt = $conn->prepare(
			"INSERT INTO VEHICLE
			(store_id, brand, model, vehicle_year, mileage, seating_capacity, price, body_style, fuel_type, drivetrain, transmission)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
		);

		$stmt->bind_param(
			"iissiiidssss",
			$_POST["store_id"],
			$_POST["brand"],
			$_POST["model"],
			$_POST["vehicle_year"],
			$_POST["mileage"],
			$_POST["seating_capacity"],
			$_POST["price"],
			$_POST["body_style"],
			$_POST["fuel_type"],
			$_POST["drivetrain"],
			$_POST["transmission"]
		);

		$stmt->execute();
	}

	if ($_POST["action"] === "delete") {
		$stmt = $conn->prepare("DELETE FROM VEHICLE WHERE vehicle_id = ?");
		$stmt->bind_param("i", $_POST["vehicle_id"]);
		$stmt->execute();
	}
}

$stores = $conn->query("SELECT store_id, store_name FROM STORE");

$result = $conn->query("
    SELECT v.*, s.store_name, fv.mpg, ev.vehicle_range
    FROM VEHICLE v
    JOIN STORE s                  ON v.store_id   = s.store_id
    LEFT JOIN FUEL_VEHICLE fv     ON v.vehicle_id = fv.vehicle_id
    LEFT JOIN ELECTRIC_VEHICLE ev ON v.vehicle_id = ev.vehicle_id
");
?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <title>Admin Panel &mdash; Clutch &amp; Drive</title>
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
        .page-subtitle { color: var(--c3); font-size: 0.88rem; margin-bottom: 2em; }

        .form-card {
            background: #fff; border: 1px solid var(--c2); border-radius: 8px;
            padding: 2rem 2.5rem; margin-bottom: 3rem;
            box-shadow: 0 2px 12px rgba(47,37,4,0.06);
        }
        .form-card-title {
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.12em;
            text-transform: uppercase; color: var(--c4);
            border-left: 3px solid var(--c4); padding-left: 0.65rem; margin-bottom: 1.25rem;
        }
        .admin-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
            gap: 0.75rem;
        }
        .admin-form-grid input,
        .admin-form-grid select {
            background: var(--c1); border: 1px solid var(--c2); border-radius: 4px;
            padding: 0.6rem 0.85rem; color: var(--c5); font-size: 0.88rem;
            font-family: inherit; outline: none; transition: border-color 0.2s; width: 100%;
        }
        .admin-form-grid input:focus,
        .admin-form-grid select:focus { border-color: var(--c4); }
        .admin-form-grid input::placeholder { color: var(--c2); }
        .admin-form-grid select option { background: #fff; }
        .add-btn {
            margin-top: 1rem;
            padding: 0.65rem 1.75rem; background: var(--c5); border: 1px solid var(--c4);
            border-radius: 4px; color: var(--c1); font-size: 0.82rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer;
            font-family: inherit; transition: background 0.2s;
        }
        .add-btn:hover { background: var(--c4); }

        .section-label {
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
        .page-table tbody td { padding: 0.5rem 0.9rem; color: var(--c5); vertical-align: middle; white-space: nowrap; }

        .badge { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 3px; font-size: 0.75rem; font-weight: 700; }
        .badge-yes { background: #d6edd6; color: #2a6a2a; }
        .badge-no  { background: #edd6d6; color: #6a2a2a; }

        .delete-btn {
            padding: 0.3rem 0.75rem; background: rgba(120,30,30,0.08);
            border: 1px solid rgba(120,30,30,0.3); border-radius: 3px;
            color: #7a1e1e; font-size: 0.75rem; font-weight: 700;
            letter-spacing: 0.05em; text-transform: uppercase;
            cursor: pointer; font-family: inherit; transition: background 0.2s;
        }
        .delete-btn:hover { background: rgba(120,30,30,0.18); }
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
    <h1 class="page-title">Admin Vehicle Management</h1>
    <p class="page-subtitle">Add or remove vehicles from inventory.</p>

    <div class="form-card">
        <div class="form-card-title">Add Vehicle</div>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <div class="admin-form-grid">
                <select name="store_id" required>
                    <option value="">Select Store</option>
                    <?php while ($row = $stores->fetch_assoc()): ?>
                    <option value="<?= $row['store_id'] ?>">
                        <?= htmlspecialchars($row['store_name']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
                <input name="brand"            placeholder="Brand"            required>
                <input name="model"            placeholder="Model"            required>
                <input name="vehicle_year"     placeholder="Year"             required>
                <input name="mileage"          placeholder="Mileage"          required>
                <input name="seating_capacity" placeholder="Seating Capacity" required>
                <input name="price"            placeholder="Price"            required>
                <input name="body_style"       placeholder="Body Style"       required>
                <input name="fuel_type"        placeholder="Fuel Type"        required>
                <input name="drivetrain"       placeholder="Drivetrain"       required>
                <input name="transmission"     placeholder="Transmission"     required>
            </div>
            <button type="submit" class="add-btn">Add Vehicle</button>
        </form>
    </div>

    <div class="section-label">Current Vehicles</div>
    <div class="table-wrap">
        <table class="page-table">
            <thead>
                <tr>
                    <th>ID</th><th>Store</th><th>Brand</th><th>Model</th><th>Year</th>
                    <th>Mileage</th><th>Ext. Color</th><th>Int. Color</th><th>Seats</th>
                    <th>Price</th><th>Body</th><th>Fuel</th><th>Drive</th><th>Trans.</th>
                    <th>Available</th><th>MPG</th><th>Range (mi)</th>
                    <th>Condition</th><th>Features</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()):
                    $id   = $row['vehicle_id'];
                    $cond = $conn->query("SELECT condition_type FROM VEHICLE_CONDITION WHERE vehicle_id = $id");
                    $conditions = [];
                    while ($c = $cond->fetch_assoc()) $conditions[] = $c['condition_type'];
                    $feat = $conn->query("SELECT feature_name FROM VEHICLE_FEATURE WHERE vehicle_id = $id");
                    $features = [];
                    while ($f = $feat->fetch_assoc()) $features[] = $f['feature_name'];
                ?>
                <tr>
                    <td><?= $row['vehicle_id'] ?></td>
                    <td><?= htmlspecialchars($row['store_name']) ?></td>
                    <td><?= htmlspecialchars($row['brand']) ?></td>
                    <td><?= htmlspecialchars($row['model']) ?></td>
                    <td><?= $row['vehicle_year'] ?></td>
                    <td><?= number_format($row['mileage']) ?></td>
                    <td><?= htmlspecialchars($row['exterior_color']) ?></td>
                    <td><?= htmlspecialchars($row['interior_color']) ?></td>
                    <td><?= $row['seating_capacity'] ?></td>
                    <td>$<?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['body_style'] ?></td>
                    <td><?= $row['fuel_type'] ?></td>
                    <td><?= $row['drivetrain'] ?></td>
                    <td><?= $row['transmission'] ?></td>
                    <td>
                        <span class="badge <?= $row['is_available'] ? 'badge-yes' : 'badge-no' ?>">
                            <?= $row['is_available'] ? 'Yes' : 'No' ?>
                        </span>
                    </td>
                    <td><?= $row['mpg'] ?? '—' ?></td>
                    <td><?= $row['vehicle_range'] ?? '—' ?></td>
                    <td><?= implode(', ', $conditions) ?: '—' ?></td>
                    <td><?= implode(', ', $features)   ?: '—' ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="action"     value="delete">
                            <input type="hidden" name="vehicle_id" value="<?= $row['vehicle_id'] ?>">
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>