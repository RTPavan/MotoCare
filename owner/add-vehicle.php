
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "owner") {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $owner_id = $_SESSION["user_id"];
    $vehicle_type = $_POST["vehicle_type"];
    $registration_number = strtoupper(trim($_POST["registration_number"]));
    $make = trim($_POST["make"]);
    $model = trim($_POST["model"]);
    $manufacture_year = (int) $_POST["manufacture_year"];
    $current_mileage = (int) $_POST["current_mileage"];

    $allowed_types = ["motorcycle", "car", "van", "suv"];

    if (
        !in_array($vehicle_type, $allowed_types) ||
        empty($registration_number) ||
        empty($make) ||
        empty($model) ||
        $manufacture_year < 1900 ||
        $manufacture_year > (int)date("Y") ||
        $current_mileage < 0
    ) {
        $message = "Please enter valid vehicle details.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO vehicles
            (owner_id, vehicle_type, registration_number, make, model, manufacture_year, current_mileage)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "issssii",
            $owner_id,
            $vehicle_type,
            $registration_number,
            $make,
            $model,
            $manufacture_year,
            $current_mileage
        );

        if ($stmt->execute()) {
            $message = "Vehicle added successfully!";
        } else {
            $message = $stmt->errno == 1062
                ? "This registration number is already registered."
                : "Unable to add vehicle. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoCare - Add Vehicle</title>
</head>
<body>

    <h2>Add New Vehicle</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Vehicle Type</label><br>
        <select name="vehicle_type" required>
            <option value="motorcycle">Motorcycle</option>
            <option value="car">Car</option>
            <option value="van">Van</option>
            <option value="suv">SUV</option>
        </select><br><br>

        <label>Registration Number</label><br>
        <input type="text" name="registration_number" required><br><br>

        <label>Make</label><br>
        <input type="text" name="make" placeholder="Honda" required><br><br>

        <label>Model</label><br>
        <input type="text" name="model" placeholder="CB125" required><br><br>

        <label>Manufacture Year</label><br>
        <input type="number" name="manufacture_year"
               min="1900" max="<?php echo date('Y'); ?>" required><br><br>

        <label>Current Mileage (km)</label><br>
        <input type="number" name="current_mileage" min="0" required><br><br>

        <button type="submit">Add Vehicle</button>

    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
