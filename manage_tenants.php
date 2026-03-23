<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['add_tenant'])) {
    $t_id = "TEN-" . rand(100, 999);
    $db->beginTransaction();
    $db->prepare("INSERT INTO tenants (tenant_id, full_name, phone, assigned_unit) VALUES (?,?,?,?)")->execute([$t_id, $_POST['name'], $_POST['phone'], $_POST['unit']]);
    $db->prepare("UPDATE units SET status = 'Occupied' WHERE unit_id = ?")->execute([$_POST['unit']]);
    $db->commit();
    header("Location: manage_tenants.php");
}

if (isset($_GET['move_out'])) {
    $db->beginTransaction();
    $db->prepare("DELETE FROM tenants WHERE tenant_id = ?")->execute([$_GET['move_out']]);
    $db->prepare("UPDATE units SET status = 'Vacant' WHERE unit_id = ?")->execute([$_GET['unit']]);
    $db->commit();
    header("Location: manage_tenants.php");
}

$vacant = $db->query("SELECT unit_id FROM units WHERE status = 'Vacant'")->fetchAll();
$tenants = $db->query("SELECT t.*, u.rent_amt FROM tenants t JOIN units u ON t.assigned_unit = u.unit_id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>REMS | Tenants</title>
<style>
    body { margin:0; font-family:'Segoe UI'; display:flex; background:#f4f7f6; }
    .sidebar { width:250px; background:#1a237e; color:white; height:100vh; position:fixed; padding:20px; }
    .sidebar a { display:block; color:white; text-decoration:none; padding:12px; margin-bottom:5px; border-radius:8px; }
    .main { margin-left:270px; padding:30px; width:100%; }
    .card { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); margin-bottom:20px; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:12px; text-align:left; border-bottom:1px solid #eee; }
    .btn-del { color:#c62828; text-decoration:none; font-weight:bold; font-size:13px; border:1px solid #c62828; padding:5px; border-radius:4px; }
</style>
</head>
<body>
<div class="sidebar">
    <h2>REMS v2.0</h2><hr>
    <nav>
        <a href="index.php">📊 Overview</a>
        <a href="manage_units.php">🏠 Units & Floors</a>
        <a href="manage_tenants.php" style="background:rgba(255,255,255,0.2)">👥 Tenants</a>
        <a href="reports.php">📜 Reports</a>
        <a href="logout.php" style="color:#ffab91">🔴 Logout</a>
    </nav>
</div>
<div class="main">
    <h1>Tenant Management</h1>
    <div class="card">
        <h3>Assign Tenant</h3>
        <form method="POST" style="display:flex; gap:10px;">
            <input type="text" name="name" placeholder="Name" required style="padding:10px; flex:2;">
            <input type="text" name="phone" placeholder="Phone" required style="padding:10px; flex:1;">
            <select name="unit" required style="padding:10px; flex:1;">
                <option value="">-- Select House --</option>
                <?php foreach($vacant as $v): ?><option value="<?php echo $v['unit_id']; ?>"><?php echo $v['unit_id']; ?></option><?php endforeach; ?>
            </select>
            <button type="submit" name="add_tenant" style="background:#1a237e; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">Assign</button>
        </form>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Unit</th><th>Rent</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach($tenants as $t): ?>
                <tr>
                    <td><?php echo $t['tenant_id']; ?></td>
                    <td><b><?php echo $t['full_name']; ?></b></td>
                    <td><?php echo $t['phone']; ?></td>
                    <td><?php echo $t['assigned_unit']; ?></td>
                    <td><?php echo number_format($t['rent_amt']); ?></td>
                    <td><a href="?move_out=<?php echo $t['tenant_id']; ?>&unit=<?php echo $t['assigned_unit']; ?>" class="btn-del" onclick="return confirm('Move out?')">🚪 Move Out</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>