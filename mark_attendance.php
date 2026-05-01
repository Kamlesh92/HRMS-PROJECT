<?php
include('config.php');
session_start();

// Security: Check karein ki employee logged in hai ya nahi
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['checkin'])) {
    $user_id = $_SESSION['user_id'];
    $today = date('Y-m-d');
    $current_time = date('H:i:s');

    // 1. Check karein ki kya employee ne aaj pehle se attendance mark ki hai?
    $check_query = "SELECT * FROM attendance WHERE user_id = '$user_id' AND date = '$today'";
    $check_result = mysqli_query($conn, $check_query);

    if(mysqli_num_rows($check_result) > 0) {
        // Agar pehle se entry hai
        echo "<script>alert('Aap aaj ki attendance pehle hi mark kar chuke hain!'); window.location='employee_dashboard.php';</script>";
    } else {
        // 2. Nayi attendance entry insert karein
        $insert_query = "INSERT INTO attendance (user_id, date, time_in, status) 
                         VALUES ('$user_id', '$today', '$current_time', 'Present')";
        
        if(mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Success: Attendance Marked at $current_time'); window.location='employee_dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    // Agar koi direct is page ko access kare bina button dabaye
    header("Location: employee_dashboard.php");
}
?>