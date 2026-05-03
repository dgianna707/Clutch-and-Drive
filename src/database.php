<?php
$server = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($server, $username, $password);

if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}

$conn->multi_query(file_get_contents("../scripts/clutchanddrive.sql"));

do {
	if ($result = $conn->store_result()) {
		$result->free();
	}
} while ($conn->next_result());