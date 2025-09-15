<?php
require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $branch_id = $_POST['branch'];
    $demand_type_id = $_POST['demand_type'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // Check if username is 'admin'
    if ($username == 'admin') {
        die("Error: Username 'admin' is reserved.");
    }

    // Insert customer
    $query = "INSERT INTO customers (full_name, contact, address, branch_id, demand_type_id, username, password)
              VALUES ('$full_name', '$contact', '$address', $branch_id, $demand_type_id, '$username', '$password')";

    if ($conn->query($query) === TRUE) {
        header("Location: login.php");
        exit;
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Nepal Electricity Authority</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <div class="register-container">
        <div class="register-form-wrapper">
            <h2>Create an Account</h2>
            <form action="" method="POST" class="register-form">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number:</label>
                    <input type="text" id="contact" name="contact" placeholder="Enter your contact number" required>
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" placeholder="Enter your address" required>
                </div>
                <div class="form-group">
                    <label for="branch">Branch:</label>
                    <select id="branch" name="branch" required>
                        <option value="">Select Branch</option>
                        <?php
                        $branches = $conn->query("SELECT * FROM branches");
                        while ($branch = $branches->fetch_assoc()) {
                            echo "<option value='{$branch['id']}'>{$branch['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="demand_type">Demand Type:</label>
                    <select id="demand_type" name="demand_type" required>
                        <option value="">Select Demand Type</option>
                        <?php
                        $demandTypes = $conn->query("SELECT * FROM demand_types");
                        while ($demandType = $demandTypes->fetch_assoc()) {
                            echo "<option value='{$demandType['id']}'>{$demandType['type']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter a password" required>
                </div>
                <button type="submit" class="register-button">Register</button>
            </form>
            <div class = "button-container">
            <a href="login.php" class="back-to-login-button">Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>
