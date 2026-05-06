<?php
require "../src/database.php";
require_once "../src/auth.php";
require_login();

$zipcode = "";
$results = [];
$error = "";

if (isset($_GET["zipcode"]) && $_GET["zipcode"] !== "") {
    $zipcode = trim($_GET["zipcode"]);
    $sql = file_get_contents(__DIR__ . "/../scripts/search_by_zipcode.sql");
    $stmt = $conn->prepare($sql);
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
    <link rel="stylesheet" href="assets/css/search.css" />
</head>

<body>


    <?php require "nav.php"; ?>
    <div class="page-wrap">
        <div class="main-card">
            <h1 class="page-title">Search</h1>
            <p class="page-subtitle">Find vehicles by ZIP code.</p>

            <?php if ($error !== ""): ?>
                <p class="error-msg"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form class="search-row" action="search.php" method="get">
                <input type="text" name="zipcode" placeholder="Enter ZIP code" value="<?= htmlspecialchars($zipcode) ?>"
                    required>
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
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Year</th>
                                    <th>Mileage</th>
                                    <th>Ext. Color</th>
                                    <th>Int. Color</th>
                                    <th>Seats</th>
                                    <th>Price</th>
                                    <th>Body</th>
                                    <th>Fuel</th>
                                    <th>Drivetrain</th>
                                    <th>Trans.</th>
                                    <th>Available</th>
                                    <th>MPG</th>
                                    <th>Range</th>
                                    <th>Condition</th>
                                    <th>Features</th>
                                    <th>Store</th>
                                    <th>Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $row):
                                    $id = $row['vehicle_id'];
                                    $cond = $conn->query("SELECT condition_type FROM VEHICLE_CONDITION WHERE vehicle_id = $id");
                                    $conditions = [];
                                    while ($c = $cond->fetch_assoc())
                                        $conditions[] = $c['condition_type'];
                                    $feat = $conn->query("SELECT feature_name FROM VEHICLE_FEATURE WHERE vehicle_id = $id");
                                    $features = [];
                                    while ($f = $feat->fetch_assoc())
                                        $features[] = $f['feature_name'];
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
                                        <td><?= implode(', ', $features) ?: '—' ?></td>
                                        <td><?= htmlspecialchars($row["store_name"]) ?></td>
                                        <td><?= htmlspecialchars($row["street_number"] . " " . $row["street_name"] . ", " . $row["city"] . ", " . $row["state"] . " " . $row["zip_code"]) ?>
                                        </td>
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