<?php
$servername = "localhost:3307";
$username = "adtz";
$password = "4d1tya12";
$dbname = "adt";

// Create connection
$conn =mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>