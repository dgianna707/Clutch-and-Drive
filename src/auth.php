<?php
session_start();

function logged_in()
{
    return isset($_SESSION["user_id"]);
}

function is_admin()
{
    return isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === true;
}

function require_login()
{
    if (!logged_in()) {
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
    # todo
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