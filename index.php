<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include 'db.php';

// 1. Get Totals for the Cards
$total_units = $db->query("SELECT COUNT(*) FROM units")->fetchColumn();
$vacant_units = $db->query("SELECT COUNT(*) FROM units WHERE status = 'Vacant'")->fetchColumn();
$occupied_units = $db->query("SELECT COUNT(*) FROM units WHERE status = 'Occupied'")->fetchColumn();

// 2. Calculate Revenue (Rent from occupied units only)
$revenue = $db->query("SELECT SUM(rent_amt) FROM units WHERE status = 'Occupied'")->fetchColumn();
$revenue = $revenue ? $revenue : 0; // Show 0 if no one has moved in yet
?>
<!DOCTYPE html>
<html>
<head>
    <title>REMS v2 | Dashboard</title>
    <style>
        body { margin:0; font-family:'Segoe UI', sans-serif; display:flex; background:#f0f2f5; }
        
        /* Sidebar Styling */
        .sidebar { width:260px; background:#1a237e; color:white; height:100vh; position:fixed; padding:25px; box-sizing: border-box; }
        .sidebar h2 { margin-bottom: 30px; }
        nav a { display: block; color: white; text-decoration: none; padding: 12px; margin-bottom: 10px; border-radius: 8px; transition: 0.3s; }
        nav a:hover { background: rgba(255,255,255,0.1); }
        .active { background: rgba(255,255,255,0.2); }

        /* Main Content */
        .main { margin-left:260px; padding:40px; width:100%; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        
        /* Stat Cards */
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-left: 5px solid #1a237e; }
        .card h3 { margin: 0; color: #666; font-size: 16px; text-transform: uppercase; }
        .card p { margin: 10px 0 0; font-size: 32px; font-weight: bold; color: #1a237e; }
        
        .vacant { border-color: #4caf50; }
        .occupied { border-color: #f44336; }
        .revenue { border-color: #ff9800; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>REMS v2.0</h2>
    <nav>
        <a href="index.php" class="active">📊 Overview</a>
        <a href="manage_units.php">🏠 Units & Floors</a>
        <a href="manage_tenants.php">👥 Tenants</a>
        <a href="reports.php">📜 Reports</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="logout.php" style="margin-top:50px; color:#ff8a80;">🔴 Logout</a>
    </nav>
</div>

<div class="main">
    <h1>System Overview</h1>
    <div class="stats-grid">
        <div class="card">
            <h3>Total Units</h3>
            <p><?php echo $total_units; ?></p>
        </div>
        <div class="card vacant">
            <h3>Available (Vacant)</h3>
            <p><?php echo $vacant_units; ?></p>
        </div>
        <div class="card occupied">
            <h3>Occupied</h3>
            <p><?php echo $occupied_units; ?></p>
        </div>
        <div class="card revenue">
            <h3>Monthly Revenue</h3>
            <p>KSh <?php echo number_format($revenue); ?></p>
        </div>
    </div>
</div>

</body>
</html>
