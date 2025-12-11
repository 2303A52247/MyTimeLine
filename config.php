<?php
// config.php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mytimeline_db"; // make sure this DB exists

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>