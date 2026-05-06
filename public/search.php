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
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Search by ZIP</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <?php require "nav.php"; ?>

    <main>
        <section class="section">
            <h1>Search Vehicles by ZIP Code</h1>

            <form class="search-form" action="search.php" method="get">
                <input type="text" name="zipcode" placeholder="Enter ZIP code" value="<?= htmlspecialchars($zipcode) ?>"
                    required>
                <button type="submit">Search</button>
            </form>
        </section>

        <?php if ($error !== ""): ?>
            <section class="section">
                <p><?= htmlspecialchars($error) ?></p>
            </section>
        <?php endif; ?>

        <?php if ($zipcode !== ""): ?>
            <section class="section">
                <h1>Results for ZIP Code <?= htmlspecialchars($zipcode) ?></h1>

                <?php if (empty($results)): ?>
                    <p>No vehicles found for this ZIP code.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Vehicle ID</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Year</th>
                                <th>Mileage</th>
                                <th>Exterior Color</th>
                                <th>Interior Color</th>
                                <th>Seats</th>
                                <th>Price</th>
                                <th>Body Style</th>
                                <th>Fuel</th>
                                <th>Drivetrain</th>
                                <th>Transmission</th>
                                <th>MPG</th>
                                <th>Range</th>
                                <th>Condition</th>
                                <th>Features</th>
                                <th>Store</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
                                <?php
                                $id = $row['vehicle_id'];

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
                                    <td><?= htmlspecialchars($row["mileage"]) ?></td>
                                    <td><?= htmlspecialchars($row["exterior_color"]) ?></td>
                                    <td><?= htmlspecialchars($row["interior_color"]) ?></td>
                                    <td><?= htmlspecialchars($row["seating_capacity"]) ?></td>
                                    <td>$<?= htmlspecialchars($row["price"]) ?></td>
                                    <td><?= htmlspecialchars($row["body_style"]) ?></td>
                                    <td><?= htmlspecialchars($row["fuel_type"]) ?></td>
                                    <td><?= htmlspecialchars($row["drivetrain"]) ?></td>
                                    <td><?= htmlspecialchars($row["transmission"]) ?></td>
                                    <td><?= $row['mpg'] ?? '—' ?></td>
                                    <td><?= $row['vehicle_range'] ?? '—' ?></td>
                                    <td><?= implode(', ', $conditions) ?: '—' ?></td>
                                    <td><?= implode(', ', $features)   ?: '—' ?></td>
                                    <td><?= htmlspecialchars($row["store_name"]) ?></td>
                                    <td>
                                        <?= htmlspecialchars($row["street_number"] . " " . $row["street_name"] . ", " . $row["city"] . ", " . $row["state"] . " " . $row["zip_code"]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>