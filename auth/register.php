
<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if (!in_array($role, ["owner", "service_center"])) {
        $message = "Invalid account type.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password, phone, role)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $full_name,
            $email,
            $hashed_password,
            $phone,
            $role
        );

        if ($stmt->execute()) {
            $message = "Registration successful!";
        } else {
            $message = $stmt->errno == 1062
                ? "This email is already registered."
                : "Registration failed. Please try again.";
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
    <title>MotoCare - Register</title>
</head>
<body>

    <h2>Create MotoCare Account</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Full Name</label><br>
        <input type="text" name="full_name" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Phone Number</label><br>
        <input type="text" name="phone"><br><br>

        <label>Password</label><br>
        <input type="password" name="password" minlength="8" required><br><br>

        <label>Account Type</label><br>
        <select name="role" required>
            <option value="owner">Vehicle Owner</option>
            <option value="service_center">Service Center</option>
        </select><br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>
