<?php
require '../db/connection.php';
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['token']) || !isset($data['amount']) || !isset($data['bill_id'])) {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$token = $data['token'];
$billId = $data['bill_id'];
$secretKey = "f694cc42710a4389867c5040191a4f5a";
$headers = ["Authorization: Key $secretKey"];
$payload = json_encode(["token" => $token, "amount" => $data['amount']]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://khalti.com/api/v2/payment/verify/");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$responseData = json_decode($response, true);

if (isset($responseData['idx'])) {
    $stmt = $conn->prepare("UPDATE bills SET status = 'Paid' WHERE id = ?");
    $stmt->bind_param("i", $billId);
    $stmt->execute();
    $stmt->close();

    echo json_encode(["success" => true, "message" => "Payment verified!"]);
} else {
    echo json_encode(["success" => false, "message" => "Payment verification failed!"]);
}
?>