<?php
include('config.php');
session_start();
if(isset($_POST['leave_btn'])) {
    $uid = $_SESSION['user_id'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    mysqli_query($conn, "INSERT INTO leaves (user_id, reason, status) VALUES ('$uid', '$reason', 'Pending')");
    echo "<script>alert('Leave Applied!'); window.location='employee_dashboard.php';</script>";
}
?>