<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HRMS Visuals Pro | Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); width: 100%; max-width: 400px; padding: 40px; }
        .nav-pills .nav-link.active { background: #1e3c72; }
        .btn-primary { background: #1e3c72; border: none; padding: 12px; width: 100%; border-radius: 10px; }
        h2 { color: #1e3c72; font-weight: 800; text-align: center; }
    </style>
</head>
<body>
<div class="auth-card shadow">
    <h2>HRMS PORTAL</h2>
    <ul class="nav nav-pills nav-justified mb-4" id="pills-tab">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">LOGIN</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#signup">SIGNUP</button></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="login">
            <form action="process.php" method="POST">
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" name="login_btn" class="btn btn-primary shadow-sm">Sign In</button>
            </form>
        </div>
        <div class="tab-pane fade" id="signup">
            <form action="process.php" method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Full Name" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Set Password" required>
                <button type="submit" name="signup_btn" class="btn btn-primary shadow-sm">Create Account</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>