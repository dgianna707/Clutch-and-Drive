<?php
require "../src/database.php";
require_once "../src/auth.php";
require_login();

$zipcode = "";
$results = [];
$error = "";

if (isset($_GET["zipcode"]) && $_GET["zipcode"] !== "") {
    $zipcode = trim($_GET["zipcode"]);

    $sql = "
        SELECT
            v.vehicle_id,
            v.brand,
            v.model,
            v.vehicle_year,
            v.mileage,
            v.exterior_color,
            v.interior_color,
            v.seating_capacity,
            v.price,
            v.body_style,
            v.fuel_type,
            v.drivetrain,
            v.transmission,
            s.store_name,
            s.street_number,
            s.street_name,
            s.city,
            s.state,
            s.zip_code
        FROM VEHICLE v
        JOIN STORE s ON v.store_id = s.store_id
        WHERE s.zip_code = ?
        ORDER BY v.price ASC
    ";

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
                <input type="text" name="zipcode" placeholder="Enter ZIP code" value="<?= htmlspecialchars($zipcode) ?>" required>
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
                                <th>Store</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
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
