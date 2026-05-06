<?php
require_once "../src/database.php";
require_once "../src/auth.php";
if (is_logged_in()) {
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
	} elseif (!preg_match('/[-@$!%*?&<>_\^]/', $password)) {
		$error = 'Password must contain at least one special character. (@$!%*?&^_<>)';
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

			$stmt = $conn->prepare(file_get_contents(__DIR__ . "/../scripts/register.sql"));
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
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <title>Register &mdash; Clutch &amp; Drive</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <style>
        :root {
            --c1: #D0DDD7;
            --c2: #A5AE9E;
            --c3: #7E846B;
            --c4: #594E36;
            --c5: #2F2504;
        }

        body { background: url("images/abstract-luxury-light-cream-beige-brown-like-cotton-silk-texture-pattern-background.jpg") center/cover fixed; color: var(--c5); min-height: 100vh; }

        /* ── Nav ── */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 10000;
            background: var(--c4);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 2.5rem;
            border-bottom: 2px solid var(--c3);
        }
        .site-nav .brand {
            font-size: 1.55rem;
            font-weight: 900;
            color: var(--c1);
            text-decoration: none;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .site-nav .brand:hover { color: var(--c2); }
        .site-nav .nav-links {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }
        .site-nav .nav-links a {
            color: var(--c2);
            text-decoration: none;
            font-size: 0.82rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .site-nav .nav-links a:hover { color: var(--c1); }

        /* ── Page layout ── */
        .register-wrapper {
            min-height: calc(100vh - 58px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
        }

        /* ── Card ── */
        .register-card {
            background: #fff;
            border: 1px solid var(--c2);
            border-radius: 8px;
            padding: 2.5rem 3rem;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 4px 24px rgba(47,37,4,0.08);
        }
        .register-card h1 {
            color: var(--c5);
            font-size: 1.8rem;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 0.3em;
        }
        .register-card .subtitle {
            color: var(--c3);
            font-size: 0.88rem;
            margin-bottom: 2em;
            line-height: 1.5;
        }

        /* ── Form grid ── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem 1.25rem;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .form-group.full { grid-column: 1 / -1; }

        .form-group label {
            color: var(--c4);
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        .form-group label span {
            color: var(--c3);
            text-transform: none;
            letter-spacing: 0;
            font-size: 0.9em;
        }

        .form-group input,
        .form-group select {
            background: var(--c1);
            border: 1px solid var(--c2);
            border-radius: 4px;
            padding: 0.6rem 0.85rem;
            color: var(--c5);
            font-size: 0.9rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
            width: 100%;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--c4);
            background: #fff;
        }
        .form-group input::placeholder { color: var(--c2); }
        .form-group select option { background: #fff; color: var(--c5); }

        /* ── Error ── */
        .error-msg {
            grid-column: 1 / -1;
            background: rgba(160,50,50,0.08);
            border: 1px solid rgba(160,50,50,0.35);
            border-radius: 4px;
            color: #8b2c2c;
            padding: 0.65rem 0.9rem;
            font-size: 0.85rem;
            line-height: 1.5;
        }

        /* ── Submit ── */
        .submit-btn {
            grid-column: 1 / -1;
            margin-top: 0.25rem;
            padding: 0;
            height: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--c5);
            border: 1px solid var(--c4);
            border-radius: 4px;
            color: var(--c1);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s, border-color 0.2s;
            width: 100%;
        }
        .submit-btn:hover {
            background: var(--c4);
            border-color: var(--c3);
        }

        /* ── Sign in link ── */
        .signin-link {
            grid-column: 1 / -1;
            text-align: center;
            color: var(--c3);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        .signin-link a {
            color: var(--c4);
            text-decoration: none;
            transition: color 0.2s;
        }
        .signin-link a:hover { color: var(--c5); }

        @media screen and (max-width: 540px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: 1; }
            .submit-btn { grid-column: 1; }
            .signin-link { grid-column: 1; }
            .error-msg { grid-column: 1; }
            .register-card { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<nav class="site-nav">
    <a href="index.php" class="brand">Clutch &amp; Drive</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="search.php">Search by ZIP</a>
        <a href="login.php">Sign In</a>
    </div>
</nav>

<div class="register-wrapper">
    <div class="register-card">
        <h1>Register</h1>
        <p class="subtitle">Create your account to browse and purchase vehicles.</p>

        <form method="POST" action="/register.php">
            <div class="form-grid">

                <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" id="firstname" name="firstname" required placeholder="Jane"
                        value="<?= htmlspecialchars($_POST['firstname'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" id="lastname" name="lastname" required placeholder="Doe"
                        value="<?= htmlspecialchars($_POST['lastname'] ?? '') ?>">
                </div>

                <div class="form-group full">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="jane@example.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="street_number">Street Number</label>
                    <input type="text" id="street_number" name="street_number" required placeholder="123"
                        value="<?= htmlspecialchars($_POST['street_number'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="street_name">Street Name</label>
                    <input type="text" id="street_name" name="street_name" required placeholder="Main St"
                        value="<?= htmlspecialchars($_POST['street_name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="apt_number">Apt / Unit <span>(optional)</span></label>
                    <input type="text" id="apt_number" name="apt_number" placeholder="4B"
                        value="<?= htmlspecialchars($_POST['apt_number'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required placeholder="Anaheim"
                        value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="state">State</label>
                    <select name="state" id="state">
                        <option value="CA">California</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="zipcode">Zip Code</label>
                    <input type="text" id="zipcode" name="zipcode" required placeholder="92801"
                        value="<?= htmlspecialchars($_POST['zipcode'] ?? '') ?>">
                </div>

                <div class="form-group full">
                    <label for="phonenumber">Phone Number</label>
                    <input type="text" id="phonenumber" name="phonenumber" required placeholder="(714) 555-0100"
                        value="<?= htmlspecialchars($_POST['phonenumber'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirmpassword">Confirm Password</label>
                    <input type="password" id="confirmpassword" name="confirmpassword" required>
                </div>

                <button type="submit" class="submit-btn">Create Account</button>

                <p class="signin-link">Already have an account? <a href="/login.php">Sign In</a></p>

            </div>
        </form>
    </div>
</div>

</body>
</html>
