<?php
session_start();
require '../db/connection.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['bill_id']) || !isset($_POST['total_amount'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing bill details.']);
        exit();
    }

    $_SESSION['bill_id'] = $_POST['bill_id'];
    $_SESSION['total_amount'] = $_POST['total_amount'];

    // Return JSON response for JavaScript to handle redirection
    echo json_encode(['status' => 'redirect', 'url' => 'khalti_payment.php']);
    exit();
}
?>
