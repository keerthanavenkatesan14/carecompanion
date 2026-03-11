<?php
$host = "localhost";  
$user = "root";       
$pass = "";           
$db   = "care_companion";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}
?>
