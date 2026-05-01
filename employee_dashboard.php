<?php
session_start();
include('config.php');
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') { header("Location: index.php"); exit(); }

$uid = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Dashboard | HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #2a5298 !important; }
        .user-card { border: none; border-radius: 15px; overflow: hidden; }
        .header-bg { background: #2a5298; height: 100px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">HRMS Employee</a>
        <div class="ms-auto">
            <a href="logout.php" class="btn btn-light btn-sm rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card user-card shadow-sm mb-4">
                <div class="header-bg"></div>
                <div class="text-center" style="margin-top: -50px;">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['user_name']; ?>&background=random" class="rounded-circle border border-4 border-white" width="100">
                    <h4 class="mt-2"><?php echo $user['username']; ?></h4>
                    <p class="text-muted"><?php echo $user['email']; ?></p>
                </div>
                <div class="card-body border-top">
                    <p><strong>Department:</strong> IT Support</p>
                    <p><strong>Role:</strong> Full-Stack Developer</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card p-3 border-0 shadow-sm">
                        <h5>Attendance Today</h5>
                        <p class="text-success"><i class="bi bi-check-circle"></i> Marked Present (09:00 AM)</p>
                        <button class="btn btn-primary btn-sm mt-2">Mark Attendance</button>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card p-3 border-0 shadow-sm">
                        <h5>Leave Management</h5>
                        <p class="text-muted">Total Leaves: 12 | Taken: 2</p>
                        <button class="btn btn-outline-primary btn-sm mt-2">Apply for Leave</button>
                    </div>
                </div>
            </div>
            
            <div class="card p-4 border-0 shadow-sm mt-3">
                <h5>My Recent Payroll</h5>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>March 2026 Salary</span>
                    <span class="badge bg-success">Paid</span>
                    <strong>₹45,000</strong>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>