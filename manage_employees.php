<?php
session_start();
include('config.php');
if($_SESSION['role'] != 'admin') { header("Location: index.php"); exit(); }

// Database se employees ka data nikalna
$employees = mysqli_query($conn, "SELECT * FROM users WHERE role='employee'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Salary | Admin Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary">Admin Control: Salary & Dept</h3>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
        
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Current Salary</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($employees)) { ?>
                <tr>
                    <td><strong><?php echo $row['username']; ?></strong></td>
                    <td>₹<?php echo number_format($row['salary'], 2); ?></td>
                    <td><?php echo $row['department']; ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                            <i class="bi bi-pencil-square"></i> Update Manual
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="update_power.php" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Data for <?php echo $row['username']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                    <div class="mb-3">
                                        <label>Manual Salary Entry (₹):</label>
                                        <input type="number" name="salary" class="form-control" value="<?php echo $row['salary']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Assign Department:</label>
                                        <select name="department" class="form-select">
                                            <option value="IT" <?php if($row['department']=='IT') echo 'selected'; ?>>IT</option>
                                            <option value="HR" <?php if($row['department']=='HR') echo 'selected'; ?>>HR</option>
                                            <option value="Marketing" <?php if($row['department']=='Marketing') echo 'selected'; ?>>Marketing</option>
                                            <option value="Finance" <?php if($row['department']=='Finance') echo 'selected'; ?>>Finance</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="update_btn" class="btn btn-success">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>