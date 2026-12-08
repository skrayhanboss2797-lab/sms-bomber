<?php
// এই ৩টি লাইন আপনার কানেকশন এরর সমাধান করবে
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// প্রাক-ফ্লাইট রিকোয়েস্ট হ্যান্ডলিং (ব্রাউজার সিকিউরিটি চেক)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

/* --- আপনার বাকি API কোড নিচে --- */

if (!isset($_GET['num']) || !isset($_GET['msg'])) {
    echo json_encode(["status" => "error", "message" => "Input missing"]);
    exit;
}

$num = $_GET['num'];
$msg = $_GET['msg'];

$url = 'https://api-merchant.carrybee.com/api/v2/merchant/register';
$data = [
    'name' => $msg,
    'phoneNumber' => '88' . $num,
    'businessName' => '@CYBER_X_OF_BANGLADESHH'
];

$payload = json_encode($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'user-agent: Dart/3.9 (dart:io)',
    'content-type: application/json; charset=UTF-8',
    'Content-Length: ' . strlen($payload)
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);  
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);  

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo json_encode([
    "status" => ($httpCode == 200 || $httpCode == 201) ? "success" : "failed",
    "api_output" => json_decode($response) ?: $response
]);
?>
