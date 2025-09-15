<?php
// Start session and check for admin privileges
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Include database connection
require '../db/connection.php';

// Fetch the total number of customers
$totalCustomersQuery = $conn->query("SELECT COUNT(id) AS total_customers FROM customers");
$totalCustomers = $totalCustomersQuery->fetch_assoc()['total_customers'];

// Fetch the total number of pending bills
$pendingBillsQuery = $conn->query("SELECT COUNT(id) AS pending_bills FROM bills WHERE status = 'Pending'");
$pendingBills = $pendingBillsQuery->fetch_assoc()['pending_bills'];

// Fetch the total number of paid bills
$paidBillsQuery = $conn->query("SELECT COUNT(id) AS paid_bills FROM bills WHERE status = 'Paid'");
$paidBills = $paidBillsQuery->fetch_assoc()['paid_bills'];

// Fetch the total revenue from paid bills
$revenueQuery = $conn->query("SELECT SUM(total_bill_amount) AS total_revenue FROM bills WHERE status = 'Paid'");
$revenue = $revenueQuery->fetch_assoc()['total_revenue'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/report.css">
    <link rel="stylesheet" href="../css/generate_bill.css">
    <link rel="stylesheet" href="../css/add_branch.css">
    <link rel="stylesheet" href="../css/add_payment_option.css">
    <link rel="stylesheet" href="../css/add_demand_type.css">
    <link rel="stylesheet" href="../css/add_rate.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <div class="header-left">
                <img src="../assets/nealogo3.jpg" alt="Nepal Electricity Authority Logo" class="logo">
                <div class="header-text">
                    <h1>Nepal Electricity Authority</h1>
                    <p>Admin Panel</p>
                </div>
            </div>
            <div class="header-right">
                <img src="../assets/nealogo.jpg" alt="Nepal Electricity Authority Logo" id="header-right-logo">
            </div>
        </header>

        <div class="dashboard-body">
            <nav class="sidebar">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="#" data-section="admin/report">View Reports</a></li>
                    <li><a href="#" data-section="admin/generate_bill">Generate Bills</a></li>
                    <li><a href="#" data-section="admin/add_branch">Add Branch</a></li>
                    <li><a href="#" data-section="admin/add_payment_option">Add Payment Option</a></li>
                    <li><a href="#" data-section="admin/add_demand_type">Add Demand Type</a></li>
                    <li><a href="#" data-section="admin/add_rate">Add Rate</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>

            <main class="main-section">
                <h2>Dashboard Overview</h2>
                <div class="overview-cards">
                    <div class="card">
                        <h3>Total Customers</h3>
                        <p><?php echo number_format($totalCustomers); ?></p>
                    </div>
                    <div class="card">
                        <h3>Revenue (This Month)</h3>
                        <p><?php echo 'NPR ' . number_format($revenue, 2); ?></p>
                    </div>
                    <div class="card">
                        <h3>Pending Bills</h3>
                        <p><?php echo number_format($pendingBills); ?></p>
                    </div>
                    <div class="card">
                        <h3>Paid Bills</h3>
                        <p><?php echo number_format($paidBills); ?></p>
                    </div>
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
