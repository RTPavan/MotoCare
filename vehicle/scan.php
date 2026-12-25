
<?php
session_start();

require_once "../config/database.php";

$token = $_GET["token"] ?? "";

if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    die("Invalid QR Code.");
}

$stmt = $conn->prepare("
    SELECT vehicle_id, vehicle_type, registration_number,
           make, model, manufacture_year, current_mileage
    FROM vehicles
    WHERE qr_code = ?
");

$stmt->bind_param("s", $token);
$stmt->execute();

$vehicle = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$vehicle) {
    die("Vehicle not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoCare - Vehicle Details</title>
</head>
<body>

    <h1>MotoCare</h1>
    <h2>Vehicle Information</h2>

    <p>
        <strong>Vehicle:</strong>
        <?php echo htmlspecialchars($vehicle["make"] . " " . $vehicle["model"]); ?>
    </p>

    <p>
        <strong>Registration Number:</strong>
        <?php echo htmlspecialchars($vehicle["registration_number"]); ?>
    </p>

    <p>
        <strong>Vehicle Type:</strong>
        <?php echo htmlspecialchars($vehicle["vehicle_type"]); ?>
    </p>

    <p>
        <strong>Manufacture Year:</strong>
        <?php echo htmlspecialchars($vehicle["manufacture_year"]); ?>
    </p>

    <p>
        <strong>Current Mileage:</strong>
        <?php echo number_format($vehicle["current_mileage"]); ?> km
    </p>

    <p>Vehicle successfully identified by MotoCare QR Code.</p>

</body>
</html>
