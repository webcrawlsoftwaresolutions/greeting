<?php
// config.php
$host = "localhost";
$user = "u371837905_greeting_site";
$pass = "Nskracer1$"; // your MySQL password
$db   = "u371837905_greeting_site";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
