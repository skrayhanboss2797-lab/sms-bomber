<?php

header('Content-Type: application/json');

$api_key = "pzvPbCJpE6ci2HxHzYhvZER3Jhqhb8";
$sender_id = "8809617611027";
$api_url = "https://bulksmspro.net/api/sms-send";

$phone = isset($_GET['phone']) ? trim($_GET['phone']) : '';
$text = isset($_GET['text']) ? trim($_GET['text']) : '';

if (empty($phone) || empty($text)) {
    echo json_encode([
        "status" => false,
        "message" => "phone and text parameters are required"
    ]);
    exit;
}

$postData = [
    'api_key' => $api_key,
    'sender_id' => $sender_id,
    'phone_numbers' => $phone,
    'type' => 'text',
    'message' => $text
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode([
        "status" => false,
        "error" => $error
    ]);
    exit;
}

echo $response;

?>