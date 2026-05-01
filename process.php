<?php
// process.php
include('config.php');
session_start();

// --- SIGNUP LOGIC ---
if(isset($_POST['signup_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password']; // Security ke liye real project mein password_hash use karein

    // Pehle check karein ki email already exist toh nahi karta
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already registered!'); window.location='index.php';</script>";
    } else {
        // Naya user insert karein (Default role: employee, status: Active)
        $query = "INSERT INTO users (username, email, password, role, department, current_status, is_online) 
                  VALUES ('$name', '$email', '$pass', 'employee', 'IT', 'Active', 0)";
        
        if(mysqli_query($conn, $query)) {
            echo "<script>alert('Registration Successful! Please Login.'); window.location='index.php';</script>";
        } else {
            // Agar koi SQL error aaye toh blank page ki jagah error dikhayega
            die("Error in Saving Data: " . mysqli_error($conn));
        }
    }
}

// --- LOGIN LOGIC ---
if(isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
    
    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Status ko Online set karein login par
        mysqli_query($conn, "UPDATE users SET is_online = 1, last_login = NOW() WHERE id = " . $user['id']);
        
        // Role check karke dashboard par bhejna
        if($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: employee_dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password'); window.location='index.php';</script>";
    }
}
?>