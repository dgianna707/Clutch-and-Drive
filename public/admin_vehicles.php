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

// Fetches each vehicle along with its store name, MPG, and range.
// Vehicles missing MPG (EVs) or range (gas cars) still show up — those fields just appear blank.
$result = $conn->query("
    SELECT v.*, s.store_name, fv.mpg, ev.vehicle_range
    FROM VEHICLE v
    JOIN STORE s                  ON v.store_id   = s.store_id
    LEFT JOIN FUEL_VEHICLE fv     ON v.vehicle_id = fv.vehicle_id
    LEFT JOIN ELECTRIC_VEHICLE ev ON v.vehicle_id = ev.vehicle_id
");
?>

<!doctype html>
<html>

<head>
	<link rel="stylesheet" href="assets/css/main.css" />
	<link rel="stylesheet" href="assets/css/search.css" />

	<title>Admin Vehicles</title>
</head>

<body>

	<?php require "nav.php"; ?>

	<main>
		<section>
			<h1>ADMIN VEHICLE MANAGEMENT</h1>

			<button id="openAddVehicleBtn" class="open-modal-btn">+ Add Vehicle</button>

			<h2>Current Vehicles</h2>

			<table >
				<thead>
					<tr>
						<th>ID</th>
						<th>Store</th>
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
						<th>Drive</th>
						<th>Trans</th>
						<th>Available</th>
						<th>MPG</th>
						<th>Range (mi)</th>
						<th>Condition</th>
						<th>Features</th>
						<th>Action</th>
					</tr>
				</thead>

				<tbody>
					<?php while ($row = $result->fetch_assoc()): ?>
						<?php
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
							<td><?= $row['is_available'] ? 'Yes' : 'No' ?></td>
							<td><?= $row['mpg'] ?? '—' ?></td> <!-- null for EVs, shows '—' -->
							<td><?= $row['vehicle_range'] ?? '—' ?></td> <!-- null for non-EVs, shows '—' -->
							<td><?= implode(', ', $conditions) ?: '—' ?></td>
							<!-- joins list into one string, or '—' if none -->
							<td><?= implode(', ', $features) ?: '—' ?></td> <!-- same for features -->
							<td>
								<form method="post">
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="vehicle_id" value="<?= $row['vehicle_id'] ?>">
									<button type="submit">Delete</button>
								</form>
							</td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</section>
	</main>

	<div id="addVehicleModal" class="modal-overlay">
		<div class="modal-box">
			<button class="close-btn" onclick="closeAddVehicleModal()">&times;</button>
			<h2>Add Vehicle</h2>

			<form method="post">
				<input type="hidden" name="action" value="add">

				<select name="store_id" required>
					<option value="">Select Store</option>
					<?php
						$stores = $conn->query("SELECT store_id, store_name FROM STORE");
						while ($row = $stores->fetch_assoc()):
					?>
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
		</div>
	</div>

	<script>
		function openAddVehicleModal() {
			document.getElementById('addVehicleModal').classList.add('active');
		}

		function closeAddVehicleModal() {
			document.getElementById('addVehicleModal').classList.remove('active');
		}

		document.getElementById('openAddVehicleBtn').addEventListener('click', openAddVehicleModal);

		document.getElementById('addVehicleModal').addEventListener('click', function(event) {
			if (event.target === this) {
				closeAddVehicleModal();
			}
		});
	</script>

</body>

</html>