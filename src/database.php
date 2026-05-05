<?php
$server = "localhost";
$username = "root";
$password = "12705";

$conn = mysqli_connect($server, $username, $password);

if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
$check = $conn->query("SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'CarBusiness'");
if ($check->num_rows === 0) {
	$conn->multi_query(file_get_contents(__DIR__ . "/../scripts/clutchanddrive.sql"));
	do {
		if ($result = $conn->store_result()) {
			$result->free();
		}
	} while ($conn->next_result());
}
$conn->select_db("CarBusiness");
