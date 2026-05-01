<?php
session_start();
include('config.php');
if($_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }

$payroll = mysqli_query($conn, "SELECT username, department, salary FROM users WHERE role='employee'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payroll Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
<div class="container bg-white p-4 rounded shadow">
    <h2 class="mb-4">Monthly Payroll Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Department</th>
                <th>Basic Salary</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($payroll)) { ?>
            <tr>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td>₹<?php echo number_format($row['salary'], 2); ?></td>
                <td><span class="badge bg-success">Paid</span></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php" class="btn btn-primary">Dashboard</a>
</div>
</body>
</html>