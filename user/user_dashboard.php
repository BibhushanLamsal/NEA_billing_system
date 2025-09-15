<?php
session_start();
require '../db/connection.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}

// Get user information from the database using the session username
$username = $_SESSION['username'];
$query = "SELECT * FROM customers WHERE username = '$username'";
$result = $conn->query($query);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/user_components.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <div class="header-left">
                <img src="../assets/nealogo3.jpg" alt="Nepal Electricity Authority Logo" class="logo">
                <div class="header-text">
                    <h1>Welcome to Nepal Electricity Authority</h1>
                    <p class="dashboard-title">User Dashboard</p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-greeting">
                    <span class="greeting-text">Welcome,</span>
                    <span class="user-name"><?php echo $user['full_name']; ?></span>
                </div>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </header>

        <div class="dashboard-body">
            <nav class="sidebar">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="#" data-section="user/my_bill_and_payment">Billing & Payment Overview</a></li>
                    <li><a href="#" data-section="user/pending_bills">Pending Bills</a></li>
                    <li><a href="#" data-section="user/my_payment_history">My Payment History</a></li>
                    <li><a href="#" data-section="user/support_center">Support Center</a></li>
                </ul>
            </nav>
            <main class="main-section common-styles">
                <h2 class="section-heading">User Information</h2>
                <div class="data-display-card">
                    <p><strong>Full Name:</strong> <span class="data-value"><?php echo $user['full_name']; ?></span></p>
                    <p><strong>User Name:</strong> <span class="data-value"><?php echo $user['username']; ?></span></p>
                    <p><strong>SC NO:</strong> <span class="data-value"><?php echo $user['id']; ?></span></p>
                    <p><strong>Contact:</strong> <span class="data-value"><?php echo $user['contact']; ?></span></p>
                    <p><strong>Address:</strong> <span class="data-value"><?php echo $user['address']; ?></span></p>
                    <p><strong>Branch:</strong>
                        <?php
                        $branch_id = $user['branch_id'];
                        $branchQuery = "SELECT name FROM branches WHERE id = $branch_id";
                        $branchResult = $conn->query($branchQuery);
                        $branch = $branchResult->fetch_assoc();
                        ?>
                        <span class="data-value"><?php echo $branch['name']; ?></span>
                    </p>
                    <p><strong>Demand Type:</strong>
                        <?php
                        $demand_type_id = $user['demand_type_id'];
                        $demandQuery = "SELECT type FROM demand_types WHERE id = $demand_type_id";
                        $demandResult = $conn->query($demandQuery);
                        $demandType = $demandResult->fetch_assoc();
                        ?>
                        <span class="data-value"><?php echo $demandType['type']; ?></span>
                    </p>
                </div>
            </main>
        </div>
        <footer class="dashboard-footer">
            <p>&copy; 2025 Nepal Electricity Authority. All rights reserved.</p>
        </footer>
    </div>
        <script src="../js/script.js"></script>
</body>
</html>

