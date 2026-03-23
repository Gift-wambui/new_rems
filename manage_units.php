<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['add_bldg'])) {
    $b_name = $_POST['b_name'];
    $rooms_per_floor = $_POST['rooms_per_floor'];
    $rent = $_POST['rent'];
    $total_floors = 3; 

    $stmt = $db->prepare("INSERT INTO buildings (b_name, total_floors) VALUES (?, ?)");
    $stmt->execute([$b_name, $total_floors]);
    $b_id = $db->lastInsertId();

    for ($f = 1; $f <= $total_floors; $f++) {
        for ($r = 1; $r <= $rooms_per_floor; $r++) {
            $u_id = strtoupper(substr($b_name, 0, 3)) . "-F$f-" . sprintf("%02d", $r);
            $stmt = $db->prepare("INSERT INTO units (unit_id, building_id, floor_no, rent_amt, status) VALUES (?, ?, ?, ?, 'Vacant')");
            $stmt->execute([$u_id, $b_id, $f, $rent]);
        }
    }
    header("Location: manage_units.php");
}
$units = $db->query("SELECT u.*, b.b_name FROM units u JOIN buildings b ON u.building_id = b.id ORDER BY u.unit_id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>REMS | Units</title>
    <style>
        body { margin:0; font-family:'Segoe UI'; display:flex; background:#f4f7f6; }
        .sidebar { width:250px; background:#1a237e; color:white; height:100vh; position:fixed; padding:20px; }
        .sidebar a { display:block; color:white; text-decoration:none; padding:12px; margin-bottom:5px; border-radius:8px; }
        .sidebar a:hover { background:rgba(255,255,255,0.1); }
        .main { margin-left:270px; padding:30px; width:100%; }
        .card { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:12px; text-align:left; border-bottom:1px solid #eee; }
        .badge { padding:4px 8px; border-radius:4px; font-size:12px; font-weight:bold; }
        .vacant { background:#e8f5e9; color:#2e7d32; }
        .occupied { background:#ffebee; color:#c62828; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>REMS v2.0</h2><hr>
    <nav>
        <a href="index.php">📊 Overview</a>
        <a href="manage_units.php" style="background:rgba(255,255,255,0.2)">🏠 Units & Floors</a>
        <a href="manage_tenants.php">👥 Tenants</a>
        <a href="reports.php">📜 Reports</a>
        <a href="logout.php" style="color:#ffab91">🔴 Logout</a>
    </nav>
</div>
<div class="main">
    <h1>Property Management</h1>
    <div class="card">
        <h3>Add Building (3 Floors)</h3>
        <form method="POST" style="display:flex; gap:10px;">
            <input type="text" name="b_name" placeholder="Building Name" required style="padding:10px; flex:2;">
            <input type="number" name="rooms_per_floor" placeholder="Rooms/Floor" required style="padding:10px; flex:1;">
            <input type="number" name="rent" placeholder="Rent" required style="padding:10px; flex:1;">
            <button type="submit" name="add_bldg" style="background:#1a237e; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">Generate</button>
        </form>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Unit ID</th><th>Building</th><th>Floor</th><th>Rent</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach($units as $u): ?>
                <tr>
                    <td><b><?php echo $u['unit_id']; ?></b></td>
                    <td><?php echo $u['b_name']; ?></td>
                    <td>Floor <?php echo $u['floor_no']; ?></td>
                    <td><?php echo number_format($u['rent_amt']); ?></td>
                    <td><span class="badge <?php echo strtolower($u['status']); ?>"><?php echo $u['status']; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>