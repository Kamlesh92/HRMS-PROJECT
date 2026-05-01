<?php
session_start();
include('config.php');

// Security Check: Agar admin nahi hai toh login page par bhejo
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

// Initial counts for Dashboard
$emp_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='employee'");
$total_emp = mysqli_fetch_assoc($emp_res)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS Visuals Pro | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        body { background: #f4f7f6; font-family: 'Poppins', sans-serif; }
        
        /* Modern Sapphire Sidebar */
        .sidebar { height: 100vh; width: 260px; position: fixed; background: #1e3c72; color: #fff; padding-top: 30px; box-shadow: 4px 0 10px rgba(0,0,0,0.1); z-index: 1000; }
        .sidebar-brand { font-size: 1.5rem; font-weight: 700; text-align: center; margin-bottom: 40px; }
        .sidebar a { padding: 15px 25px; display: block; color: rgba(255,255,255,0.7); text-decoration: none; transition: 0.3s; font-size: 0.95rem; }
        .sidebar a i { margin-right: 15px; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; border-left: 5px solid #6f42c1; }

        /* Main Content area */
        .main-content { margin-left: 260px; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Stats Cards - Glassmorphism */
        .stat-card { background: white; border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); padding: 25px; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        
        /* Table Style */
        .activity-table { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .avatar-img { width: 40px; height: 40px; border-radius: 50%; margin-right: 12px; border: 2px solid #eee; }
        
        /* Status Badges */
        .status-online { background: #e6fcf5; color: #0ca678; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-offline { background: #f1f3f5; color: #868e96; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">HRMS Visuals Pro</div>
    
    <a href="admin_dashboard.php" class="active"><i class="bi bi-grid-fill"></i> DASHBOARD</a>
    <a href="manage_employees.php"><i class="bi bi-people-fill"></i> EMPLOYEES</a>
    <a href="attendance.php"><i class="bi bi-clock-fill"></i> ATTENDANCE</a>
    <a href="payroll.php"><i class="bi bi-cash-stack"></i> PAYROLL</a>
    <a href="leaves.php"><i class="bi bi-send-fill"></i> LEAVES</a>
    <a href="reports.php"><i class="bi bi-file-earmark-bar-graph-fill"></i> REPORTS</a>
    
    <div style="margin-top: 60px;">
        <a href="logout.php" style="color: #ff6b6b;"><i class="bi bi-box-arrow-right"></i> LOGOUT</a>
    </div>
</div>

<div class="main-content">
    <div class="header">
        <div>
            <h2 class="fw-bold text-dark">Welcome back, <?php echo $_SESSION['user_name']; ?>!</h2>
            <p class="text-muted">Here is what's happening with your HRMS today.</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-primary px-3 py-2 me-3 shadow-sm">Live Monitoring ON</span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=6f42c1&color=fff" class="rounded-circle shadow-sm" width="45">
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary text-white"><i class="bi bi-people"></i></div>
                    <div class="ms-3">
                        <small class="text-muted fw-bold">TOTAL STAFF</small>
                        <h3 class="mb-0 fw-bold"><?php echo $total_emp; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success text-white"><i class="bi bi-check-circle"></i></div>
                    <div class="ms-3">
                        <small class="text-muted fw-bold">ONLINE NOW</small>
                        <h3 class="mb-0 fw-bold" id="online-count">0</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="activity-table">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold">REAL-TIME EMPLOYEE STATUS</h5>
            <button onclick="updateStatus()" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
        </div>
        
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>EMPLOYEE</th>
                    <th>DEPARTMENT</th>
                    <th>STATUS</th>
                    <th>LAST LOGIN</th>
                </tr>
            </thead>
            <tbody id="live-table-body">
                <tr><td colspan="4" class="text-center py-4 text-muted">Loading live data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    function updateStatus() {
        // fetch_live_status.php ko call karna
        fetch('fetch_live_status.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('live-table-body').innerHTML = data;
                
                // Online count nikalna (sirf UI ke liye)
                let onlineNodes = document.querySelectorAll('.status-online').length;
                document.getElementById('online-count').innerText = onlineNodes;
            })
            .catch(err => console.error("Error fetching status:", err));
    }

    // Har 3 second mein update karega bina page load kiye
    setInterval(updateStatus, 3000);
    
    // Pehli baar load hone par
    updateStatus();
</script>

</body>
</html>