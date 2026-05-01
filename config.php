<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "hrms";
$port = 3307; // Aapka MySQL port

$conn = mysqli_connect($host, $user, $pass, $db, $port);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
?>