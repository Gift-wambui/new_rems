<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['change_pass'])) {
    $new_p = $_POST['new_password'];
    $user = $_SESSION['admin'];
    
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$new_p, $user]);
    $msg = "Password updated successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>REMS | Settings</title>
    <style>
        body { margin:0; font-family:'Segoe UI'; display:flex; background:#f4f7f6; }
        .sidebar { width:250px; background:#1a237e; color:white; height:100vh; position:fixed; padding:20px; }
        .sidebar a { display:block; color:white; text-decoration:none; padding:12px; margin-bottom:5px; border-radius:8px; }
        .main { margin-left:270px; padding:30px; width:calc(100% - 300px); }
        .card { background:white; padding:30px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); max-width: 400px; }
        input { width:100%; padding:12px; margin:10px 0; border:1px solid #ddd; border-radius:8px; box-sizing:border-box; }
        button { background:#1a237e; color:white; border:none; padding:12px 20px; border-radius:8px; cursor:pointer; width:100%; font-weight:bold; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>REMS v2.0</h2><hr>
    <nav>
        <a href="index.php">📊 Overview</a>
        <a href="manage_units.php">🏠 Units & Floors</a>
        <a href="manage_tenants.php">👥 Tenants</a>
        <a href="reports.php">📜 Reports</a>
        <a href="settings.php" style="background:rgba(255,255,255,0.2)">⚙️ Settings</a>
        <a href="logout.php" style="color:#ffab91; margin-top:50px;">🔴 Logout</a>
        
    </nav>
</div>
<div class="main">
    <h1>Account Settings</h1>
    <div class="card">
        <h3>Change Admin Password</h3>
        <?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>
        <form method="POST">
            <label>New Password</label>
            <input type="password" name="new_password" placeholder="Enter new password" required>
            <button type="submit" name="change_pass">Update Password</button>
        </form>
    </div>
</div>
</body>
</html>