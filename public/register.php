<?php
require_once "../src/database.php";
require_once "../src/auth.php";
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
	$phone = trim($_POST['phonenumber'] ?? '');
	$street_number = trim($_POST['street_number'] ?? '');
	$street_name = trim($_POST['street_name'] ?? '');
	$apt_number = trim($_POST['apt_number'] ?? '') ?: null;
	$city = trim($_POST['city'] ?? '');
	$state = trim($_POST['state'] ?? '');
	$zipcode = trim($_POST['zipcode'] ?? '');
	$phonenumber = trim($_POST['phonenumber'] ?? '');
	if ($email == '' || $password == '' || $firstname == '' || $lastname == '' || $street_number == '' || $street_name == '' || $city == '' || $state == '' || $zipcode == '' || $phonenumber == '') {
		$error = 'All fields except apartment number are required.';
	} else if ($password !== ($_POST['confirmpassword'] ?? '')) {
		$error = 'Passwords do not match.';
	} elseif (strlen($password) < 8) {
		$error = 'Password must be at least 8 characters.';
	} elseif (!preg_match('/[a-z]/', $password)) {
		$error = 'Password must contain at least one lowercase letter.';
	} elseif (!preg_match('/[A-Z]/', $password)) {
		$error = 'Password must contain at least one uppercase letter.';
	} elseif (!preg_match('/[0-9]/', $password)) {
		$error = 'Password must contain at least one number.';
	} elseif (!preg_match('/[-@$!%*?&]/', $password)) {
		$error = 'Password must contain at least one special character. (@$!%*?&)';
	} else {
		$check = $conn->prepare("SELECT user_id FROM USER WHERE email = ?");
		$check->bind_param("s", $email);
		$check->execute();
		$check->store_result();

		if ($check->num_rows > 0) {
			$error = 'Email is already registered.';
		} else {
			$hashed = password_hash($password, PASSWORD_DEFAULT);
			$encrypted = 1;

			$stmt = $conn->prepare("INSERT INTO USER (email, password_encrypted, password, first_name, last_name, phone_number, street_number, street_name, apt_number, city, state, zip_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
			$stmt->bind_param('sissssssssss',
				$email, $encrypted, $hashed,
				$firstname, $lastname, $phone,
				$street_number, $street_name, $apt_number,
				$city, $state, $zipcode
			);

			if ($stmt->execute()) {
				header('Location: /login.php');
				exit();
			} else {
				$error = 'Registration failed. Please try again.';
			}
		}
	}
}
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title> Sign In- Clutch & Drive</title>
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
					<input type="text" id="street_number" name="street_number" required>
				</div>
				<div class="form-group">
					<label for="street_name">Street Name</label>
					<input type="text" id="street_name" name="street_name" required>
				</div>
				<div class="form-group">
					<label for="apt_number">Apartment Number <span>(optional)</span></label>
					<input type="text" id="apt_number" name="apt_number">
				</div>
				<div class="form-group">
					<label for="city">City</label>
					<input type="text" id="city" name="city" required>
				</div>
				<div class="form-group">
					<label for="state">State</label>
					<select name="state" id="state">
						<option value="CA">California</option>
					</select>
				</div>
				<div class="form-group">
					<label for="zipcode">Zip Code</label>
					<input type="text" id="zipcode" name="zipcode" required>
				</div>
				<div class="form-group">
					<label for="phonenumber">Phone Number</label>
					<input type="text" id="phonenumber" name="phonenumber" required>
				</div>
				<div class="form-group">
					<label for="password">Password</label>
					<input type="password" id="password" name="password" required>
				</div>
				<div class="form-group">
					<label for="confirmpassword">Confirm Password</label>
					<input type="password" id="confirmpassword" name="confirmpassword" required>
				</div>
				<button type="submit">Submit</button>
			</form>

			<p>Already have an account? <a href="/login.php">Sign In</a></p>
		</section>
	</main>
</body>

</html>
