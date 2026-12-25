
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "owner") {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$owner_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT vehicle_id, vehicle_type, registration_number,
           make, model, manufacture_year, current_mileage
    FROM vehicles
    WHERE owner_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $owner_id);
$stmt->execute();

$vehicles = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoCare - My Vehicles</title>
    <link rel="stylesheet" href="../assets/css/owner.css">
</head>
<body>

<div class="main-content">

    <div class="topbar">
        <div>
            <h1>My Vehicles</h1>
            <p class="welcome">Manage your registered vehicles.</p>
        </div>

        <a href="add-vehicle.php">+ Add Vehicle</a>
    </div>

    <div class="section">

        <?php if ($vehicles->num_rows > 0): ?>

            <table width="100%" cellpadding="12" cellspacing="0">

                <tr>
                    <th>Vehicle</th>
                    <th>Registration</th>
                    <th>Year</th>
                    <th>Mileage</th>
                    <th>QR Code</th>
                </tr>

                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($vehicle["make"] . " " . $vehicle["model"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($vehicle["registration_number"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($vehicle["manufacture_year"]); ?>
                        </td>

                        <td>
                            <?php echo number_format($vehicle["current_mileage"]); ?> km
                        </td>

                        <td>
                            <a href="vehicle-qr.php?id=<?php echo (int)$vehicle['vehicle_id']; ?>">
                                View QR
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </table>

        <?php else: ?>

            <p class="empty-message">No vehicles registered yet.</p>

        <?php endif; ?>

    </div>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
