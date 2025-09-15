<?php
$secretKey = "Key ddbee9aa377941e9ae768eee74d58a3b"; // Include "Key " prefix

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://dev.khalti.com/api/v2/epayment/initiate/"); // Change to live API if needed
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "return_url" => "http://localhost/egovsatish/finalproject/nea_billing_system/user/success.php",
    "website_url" => "http://localhost/egovsatish/finalproject/nea_billing_system/",
    "amount" => 1000,
    "purchase_order_id" => "TestOrder123",
    "purchase_order_name" => "Electricity Bill",
    "customer_info" => [
        "name" => "Satish",
        "email" => "test@example.com",
        "phone" => "9800000000"
    ]
]));

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: $secretKey",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response Code: " . $httpCode . "\n";
echo "Response: " . $response;
?>

<!-- Response Code: 200 Response: {"pidx":"yc5PFX2JZvXRXBWJaKMp82","payment_url":"https://test-pay.khalti.com/?pidx=yc5PFX2JZvXRXBWJaKMp82","expires_at":"2025-02-10T23:58:27.237446+05:45","expires_in":1800}
 -->