
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "owner") {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$owner_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM vehicles WHERE owner_id = ?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$total_vehicles = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM service_records sr
    INNER JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
    WHERE v.owner_id = ? AND sr.approval_status = 'approved'
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$total_services = $stmt->get_result()->fetch_assoc()["total"];

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM maintenance_schedules ms
    INNER JOIN vehicles v ON ms.vehicle_id = v.vehicle_id
    WHERE v.owner_id = ? AND ms.reminder_status IN ('upcoming', 'due')
");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$upcoming_maintenance = $stmt->get_result()->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoCare - Owner Dashboard</title>
    <link rel="stylesheet" href="../assets/css/owner.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="logo">MotoCare</div>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="my-vehicles.php">My Vehicles</a>
        <a href="#">Service History</a>
        <a href="#">Maintenance</a>
        <a href="#">Notifications</a>
        <a href="../auth/logout.php" class="logout">Logout</a>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p class="welcome">
                    Welcome back, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
                </p>
            </div>
        </div>

        <div class="stats">

            <div class="stat-card">
                <h3>Total Vehicles</h3>
                <p><?php echo $total_vehicles; ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Services</h3>
                <p><?php echo $total_services; ?></p>
            </div>

            <div class="stat-card">
                <h3>Upcoming Maintenance</h3>
                <p><?php echo $upcoming_maintenance; ?></p>
            </div>

        </div>

        <div class="section">
            <h2>My Vehicles</h2>
            <a href="my-vehicles.php">View My Vehicles</a>
        </div>

        <div class="section">
            <h2>Recent Service History</h2>
            <p class="empty-message">
                Your service records will appear here.
            </p>
        </div>

    </main>

</div>

</body>
</html>
