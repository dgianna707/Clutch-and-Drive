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

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {

        $user = authenticate($email, $password);

        if ($user) {
            login_user($user, $user['admin_id'] !== null);

            header('Location: /index.php');
            exit();
        }

        $error = 'Invalid email or password.';
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign In - Clutch & Drive</title>

    <link rel="stylesheet" href="index.css">
</head>

<body class="login-page">

    <main class="login-main">

        <section class="login-section">

            <div class="login-header">
                <h1>Clutch & Drive</h1>

                <p>
                    Sign in to browse, buy, and sell vehicles.
                </p>
            </div>

            <?php if ($error): ?>
                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="/login.php">

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    >

                </div>

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="login-btn"
                >
                    Sign In
                </button>

            </form>

            <p class="register-text">
                Don't have an account?
                <a href="/register.php">Register</a>
            </p>

        </section>

    </main>

</body>
</html>