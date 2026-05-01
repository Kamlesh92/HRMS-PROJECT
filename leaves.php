<?php
session_start();
include('config.php');
if($_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Management | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Pending Leave Requests</h3>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary">Back</a>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="leave-requests">
                </tbody>
        </table>
    </div>
</div>

<script>
    function fetchLeaves() {
        fetch('fetch_leaves.php')
            .then(res => res.text())
            .then(data => { document.getElementById('leave-requests').innerHTML = data; });
    }
    setInterval(fetchLeaves, 3000); // Har 3 second mein nayi chutti ki request check hogi
    fetchLeaves();
</script>
</body>
</html>