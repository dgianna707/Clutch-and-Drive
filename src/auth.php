<?php
session_start();

function is_logged_in()
{
    return isset($_SESSION["user_id"]);
}

function is_admin()
{
    return isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === true;
}

function require_login()
{
    if (!is_logged_in()) {
        header("Location: /login.php");
        exit();
    }
}

function require_admin()
{
    require_login();
    if (!is_admin()) {
        header("Location: /login.php");
        exit();
    }
}

function authenticate($user_email, $password)
{
    global $conn;
    $stmt = $conn->prepare(
        "SELECT u.*, a.user_id AS admin_id
         FROM USER u
         LEFT JOIN ADMIN a ON u.user_id = a.user_id
         WHERE u.email = ?"
    );
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        return null;
    }
    if ($user["password_encrypted"]) {
        $valid = password_verify($password, $user["password"]);
    } else {
        $valid = $password === $user["password"];
    }
    if ($valid) {
        return $user;
    }
    return null;
}

function hash_password($password, $is_encrypted)
{
    if ($is_encrypted) {
        return password_hash($password, PASSWORD_DEFAULT);
    } else {
        return $password;
    }
}

function login_user($user, $is_admin = false)
{
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["first_name"] = $user["first_name"];
    $_SESSION["last_name"] = $user["last_name"];
    $_SESSION["is_admin"] = $is_admin;
}

function logout_user()
{
    session_unset();
    session_destroy();
    header("Location: /login.php");
    exit();
}
