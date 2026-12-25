
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "owner") {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$owner_id = $_SESSION["user_id"];
$vehicle_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$vehicle_id) {
    die("Invalid vehicle ID.");
}

$stmt = $conn->prepare("
    SELECT vehicle_id, make, model, registration_number, qr_code
    FROM vehicles
    WHERE vehicle_id = ? AND owner_id = ?
");

$stmt->bind_param("ii", $vehicle_id, $owner_id);
$stmt->execute();

$vehicle = $stmt->get_result()->fetch_assoc();

if (!$vehicle) {
    die("Vehicle not found.");
}

if (empty($vehicle["qr_code"])) {

    $token = bin2hex(random_bytes(32));

    $update = $conn->prepare("
        UPDATE vehicles
        SET qr_code = ?
        WHERE vehicle_id = ? AND owner_id = ?
    ");

    $update->bind_param("sii", $token, $vehicle_id, $owner_id);
    $update->execute();
    $update->close();

} else {
    $token = $vehicle["qr_code"];
}

$baseUrl = (
    (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
    ? "https://" : "http://"
) . $_SERVER["HTTP_HOST"] . dirname(dirname($_SERVER["SCRIPT_NAME"]));

$scanUrl = rtrim($baseUrl, "/") . "/vehicle/scan.php?token=" . urlencode($token);

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoCare - Vehicle QR Code</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>

    <h2>Vehicle QR Code</h2>

    <h3>
        <?php echo htmlspecialchars($vehicle["make"] . " " . $vehicle["model"]); ?>
    </h3>

    <p>
        Registration:
        <?php echo htmlspecialchars($vehicle["registration_number"]); ?>
    </p>

    <div id="qrcode"></div>

    <br>

    <button onclick="window.print()">Print QR Code</button>

    <br><br>

    <a href="my-vehicles.php">Back to My Vehicles</a>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: <?php echo json_encode($scanUrl); ?>,
            width: 220,
            height: 220
        });
    </script>

</body>
</html>
