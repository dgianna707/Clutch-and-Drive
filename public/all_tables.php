<?php
require_once "../src/database.php";
require_once "../src/auth.php";
if (is_admin()):
?>
    header("HTTP/1.1 403 Forbidden");
    return
<?php endif;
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
<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="index.css">
</head>

<body>

	<?php require "nav.php"; ?>

	<main>
		<?php foreach ($tables as [$label, $data]): ?>
			<section id="<?= strtolower($label) ?>">
				<h1><?= htmlspecialchars($label) ?></h1>

				<?php if (empty($data)): ?>

				<?php else: ?>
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
												echo '<span class="null">NULL</span>';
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
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</main>

</body>

</html>
