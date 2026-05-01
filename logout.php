<?php
include('config.php');
session_start();

if(isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    mysqli_query($conn, "UPDATE users SET is_online = 0 WHERE id = $uid");
}

session_destroy();
header("Location: index.php");
exit();
?>