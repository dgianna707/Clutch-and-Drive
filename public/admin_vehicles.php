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
$result = $conn->query("SELECT * FROM VEHICLE");
?>

<!doctype html>
<html>
<head>
	<link rel="stylesheet" href="index.css">
	<title>Admin Vehicles</title>
</head>

<body>

<?php require "nav.php"; ?>

<main>
	<section>
		<h1>ADMIN VEHICLE MANAGEMENT</h1>

		<h2>Add Vehicle</h2>

		<form method="post">
			<input type="hidden" name="action" value="add">

    
            <select name="store_id" required>
                <option value="">Select Store</option>
                <?php while ($row = $stores->fetch_assoc()): ?>
                    <option value="<?= $row['store_id'] ?>">
                        <?= htmlspecialchars($row['store_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
			<input name="brand" placeholder="Brand" required>
			<input name="model" placeholder="Model" required>
			<input name="vehicle_year" placeholder="Year" required>
			<input name="mileage" placeholder="Mileage" required>
			<input name="seating_capacity" placeholder="Seating Capacity" required>
			<input name="price" placeholder="Price" required>
			<input name="body_style" placeholder="Body Style" required>
			<input name="fuel_type" placeholder="Fuel Type" required>
			<input name="drivetrain" placeholder="Drivetrain" required>
			<input name="transmission" placeholder="Transmission" required>

			<button type="submit">Add Car</button>
		</form>

		<h2>Current Vehicles</h2>

		<table>
			<thead>
				<tr>
					<?php while ($field = $result->fetch_field()): ?>
						<th><?= htmlspecialchars($field->name) ?></th>
					<?php endwhile; ?>
					<th>Action</th>
				</tr>
			</thead>

			<tbody>
				<?php
				$result = $conn->query("SELECT * FROM VEHICLE");
				while ($row = $result->fetch_assoc()):
				?>
					<tr>
						<?php foreach ($row as $val): ?>
							<td><?= htmlspecialchars($val ?? "NULL") ?></td>
						<?php endforeach; ?>

						<td>
							<form method="post">
								<input type="hidden" name="action" value="delete">
								<input type="hidden" name="vehicle_id" value="<?= htmlspecialchars($row["vehicle_id"]) ?>">
								<button type="submit">Delete</button>
							</form>
						</td>
					</tr>
				<?php endwhile; ?>
			</tbody>
		</table>
	</section>
</main>

</body>
</html>