 <?php
try {
    $db = new PDO('sqlite:rems_v2.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Buildings Table
    $db->exec("CREATE TABLE IF NOT EXISTS buildings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        b_name TEXT,
        total_floors INTEGER
    )");

    // 2. Units Table (Linked to Buildings)
    $db->exec("CREATE TABLE IF NOT EXISTS units (
        unit_id TEXT PRIMARY KEY,
        building_id INTEGER,
        floor_no INTEGER,
        rent_amt REAL,
        status TEXT DEFAULT 'Vacant',
        FOREIGN KEY (building_id) REFERENCES buildings(id)
    )");

    // 3. Tenants Table (Linked to Units)
    $db->exec("CREATE TABLE IF NOT EXISTS tenants (
        tenant_id TEXT PRIMARY KEY,
        full_name TEXT,
        phone TEXT,
        assigned_unit TEXT,
        FOREIGN KEY (assigned_unit) REFERENCES units(unit_id)
    )");

    // 4. Admin User
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT
    )");

    $db->exec("INSERT OR IGNORE INTO users (username, password) VALUES ('admin', '1234')");

} catch (PDOException $e) {
    die("Critical Error: " . $e->getMessage());
}
?>