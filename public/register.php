<?php
require_once "../src/database.php";
require_once "../src/auth.php";
# go to http:localhost:800/login.php
if (logged_in()) {
	header("Location: /index.php");
	exit();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	$password = ($_POST['password'] ?? '');
	$firstname = trim($_POST['firstname'] ?? '');
	$lastname = trim($_POST['lastname'] ?? '');
	$address = trim($_POST['address'] ?? '');
	$city = trim($_POST['city'] ?? 'city');
	$state = trim($_POST['state'] ?? 'state');
	$zipcode = trim($_POST['zipcode'] ?? '');
	$phonenumber = trim($_POST['phonenumber'] ?? '');
	if ($email == '' || $password == '' || $firstname == '' || $lastname == '' || $address == '' || $city == '' || $state == '' || $zipcode == '' || $phonenumber == '') {
		$error = 'not all fields satisfied';
	}
	if ($error == null) {
		$stmt = $conn->prepare(file_get_contents("../scripts/register.sql"));
		$stmt->bind_param("s", $email);
	}
}
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sign In - Clutch & Drive</title>
	<link rel="stylesheet" href="index.css">
</head>

<body>
	<main>
		<section class="register-section">
			<h1>Register</h1>

			<?php if ($error): ?>
				<p class="error"><?= htmlspecialchars($error) ?></p>
			<?php endif; ?>

			<form method="POST" action="/register.php">
				<div class="form-group">
					<label for="email">Email</label>
					<input type="email" id="email" name="email" required
						value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
				</div>
				<div class="form-group">
					<label for="firstname">First Name</label>
					<input type="text" id="firstname" name="firstname" required>
				</div>
				<div class="form-group">
					<label for="lastname">Last Name</label>
					<input type="text" id="lastname" name="lastname" required>
				</div>
				<div class="form-group">
					<label for="street_number">Street Number</label>
					<input type="text" id="address" name="street_number" required="required">
				</div>
				<div class="form-group">
					<label for="street_name">Street Name</label>
					
				</div>
				<div class="form-group"><label for="phonenumber">Phone Number</label><input type="text" id="phonenumber"
						name="phonenumber" required="required"></div>
				<div class="form-group">
					<label for="state">State</label>
					<select name="state" id="state">
						<option value="ca">California</option>
					</select>
				</div>
				<div class="form-group"><label for="zipcode">Zip Code</label></div>
				<div class="form-group">
					<label for="password">Password</label>
					<input type="password" id="password" name="password" required>
				</div>
				<div class="form-group">
					label for="confirmpassword">Confirm Password</label>
					<input type="password" id="confirmpassword" name="confirmpassword" required>
				</div>
				<button type="submit">Submit</button>
			</form>

			<p>Already have an account? <a href="/login.php">Sign In</a></p>
		</section>
	</main>
</body>

</html>