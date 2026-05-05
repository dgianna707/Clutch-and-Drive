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
    $email    = trim($_POST['email'] ?? '');
    $password = ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        $stmt = $conn->prepare(
            "SELECT u.*, a.user_id AS admin_id
             FROM USER u
             LEFT JOIN ADMIN a ON u.user_id = a.user_id
             WHERE u.email = ?"
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && $password === hash_password($user['password'], $user['password_encrypted'])) {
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Clutch & Drive</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <main>
        <section class="login-section">
            <h1>Sign In</h1>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="/login.php">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Sign In</button>
            </form>

            <p>Don't have an account? <a href="/register.php">Register</a></p>
        </section>
    </main>
</body>
</html>