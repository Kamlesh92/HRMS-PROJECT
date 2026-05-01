<?php
include('config.php');
session_start();

if(isset($_POST['update_btn'])) {
    $uid = $_POST['user_id'];
    $new_salary = $_POST['salary'];
    $new_dept = $_POST['department'];

    // SQL Query to Update Data
    $query = "UPDATE users SET salary = '$new_salary', department = '$new_dept' WHERE id = '$uid'";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Data Updated Manually!'); window.location='manage_employees.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>