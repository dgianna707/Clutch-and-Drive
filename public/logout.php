<?php
session_start();
require_once "../src/auth.php";
logout_user();
header("Location: index.php");
?>