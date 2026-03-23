<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include 'db.php';

// Get the filter status from the URL, default to 'All'
$filter = isset($_GET['status']) ? $_GET['status'] : 'All';

// Build the SQL query based on the filter
$sql = "SELECT u.unit_id, b.b_name, u.floor_no, u.rent_amt, u.status, t.full_name, t.phone 
        FROM units u 
        JOIN buildings b ON u.building_id = b.id 
        LEFT JOIN tenants t ON u.unit_id = t.assigned_unit";

if ($filter !== 'All') {
    $sql .= " WHERE u.status = :status";
}

$sql .= " ORDER BY b.b_name, u.unit_id ASC";

$stmt = $db->prepare($sql);
if ($filter !== 'All') {
    $stmt->bindValue(':status', $filter);
}
$stmt->execute();
$report_data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>REMS | Reports</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 250px; background: #1a237e; color: white; height: 100vh; position: fixed; padding: 20px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 12px; margin-bottom: 5px; border-radius: 8px; }
        .main { margin-left: 270px; padding: 40px; width: 100%; }
        .report-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        
        /* Filter Bar Styling */
        .filter-bar { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
        .filter-btn { padding: 8px 15px; border-radius: 20px; text-decoration: none; font-size: 14px; background: #ddd; color: #333; }
        .filter-btn.active { background: #1a237e; color: white; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #dee2e6; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .vacant { background: #e8f5e9; color: #2e7d32; }
        .occupied { background: #ffebee; color: #c62828; }
        
        @media print {
            .sidebar, .filter-bar, .btn-print { display: none; }
            .main { margin-left: 0; padding: 0; }
        }
        
        .btn-print { background: #2ecc71; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; float: right; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>REMS v2.0</h2><hr>
    <nav>
        <a href="index.php">📊 Overview</a>
        <a href="manage_units.php">🏠 Units & Floors</a>
        <a href="manage_tenants.php">👥 Tenants</a>
        <a href="reports.php" style="background:rgba(255,255,255,0.2)">📜 Reports</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="logout.php" style="margin-top:50px; color:#ff8a80;">🔴 Logout</a>
    </nav>
</div>

<div class="main">
    <button class="btn-print" onclick="window.print()">🖨️ Print Report</button>
    <h1>Management Report</h1>

    <div class="filter-bar">
        <span>Filter by:</span>
        <a href="?status=All" class="filter-btn <?php echo $filter == 'All' ? 'active' : ''; ?>">All Units</a>
        <a href="?status=Vacant" class="filter-btn <?php echo $filter == 'Vacant' ? 'active' : ''; ?>">Vacant Only</a>
        <a href="?status=Occupied" class="filter-btn <?php echo $filter == 'Occupied' ? 'active' : ''; ?>">Occupied Only</a>
    </div>
    
    <div class="report-card">
        <h3><?php echo $filter; ?> Units List</h3>
        <p>Generated on: <?php echo date('D, d M Y'); ?></p>
        
        <table>
            <thead>
                <tr>
                    <th>Unit ID</th>
                    <th>Building</th>
                    <th>Status</th>
                    <th>Tenant</th>
                    <th>Rent</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($report_data as $row): ?>
                <tr>
                    <td><b><?php echo $row['unit_id']; ?></b></td>
                    <td><?php echo $row['b_name']; ?></td>
                    <td><span class="status-pill <?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['full_name'] ?? '---'; ?></td>
                    <td>KSh <?php echo number_format($row['rent_amt']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($report_data) == 0): ?>
                    <tr><td colspan="5" style="text-align:center;">No records found for this filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>