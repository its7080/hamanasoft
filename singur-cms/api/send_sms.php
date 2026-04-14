<?php
require "../config/db.php";
require "sms_config.php";
require "sms_helper.php";

if(!isset($_SESSION['user_id'])){
    http_response_code(403);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if(!$data) exit;

$mobile = preg_replace('/\D/', '', $data['mobile']);
$message = reminderMessage(
    $data['type'],
    $data['name'],
    $data['vehicle'],
    $data['date']
);

$payload = [
    "route" => "q",
    "message" => $message,
    "language" => "english",
    "flash" => 0,
    "numbers" => $mobile
];

$ch = curl_init("https://www.fast2sms.com/dev/bulkV2");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        "authorization: ".SMS_API_KEY,
        "content-type: application/json"
    ]
]);

curl_exec($ch);
curl_close($ch);

echo json_encode(["status"=>"SMS_SENT"]);
