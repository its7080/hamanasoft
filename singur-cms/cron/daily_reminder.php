<?php
require "../config/db.php";
require "../api/sms_config.php";
require "../api/sms_helper.php";

$today = date("Y-m-d");
$leadDays = 7;

$sql = "
SELECT c.*
FROM customers c
WHERE
(
  DATEDIFF(c.insurance, CURDATE()) BETWEEN 0 AND $leadDays
  OR DATEDIFF(c.puc, CURDATE()) BETWEEN 0 AND $leadDays
  OR DATEDIFF(c.tax, CURDATE()) BETWEEN 0 AND $leadDays
  OR DATEDIFF(c.fitness, CURDATE()) BETWEEN 0 AND $leadDays
)
";

$result = $conn->query($sql);

while($c = $result->fetch_assoc()){

  foreach(["insurance","puc","tax","fitness"] as $type){

    if(!$c[$type]) continue;

    $days = (strtotime($c[$type]) - time()) / 86400;
    if($days < 0 || $days > $leadDays) continue;

    // Prevent duplicate SMS
    $chk = $conn->query("
      SELECT id FROM sms_logs
      WHERE customer_id={$c['id']}
      AND reminder_type='$type'
      AND DATE(sent_at)=CURDATE()
    ");

    if($chk->num_rows > 0) continue;

    // Build SMS
    $msg = reminderMessage(
      $type,
      $c['name'],
      $c['vehicle_no'],
      $c[$type]
    );

    // Send SMS
    $payload = [
        "route" => "q",
        "message" => $msg,
        "language" => "english",
        "flash" => 0,
        "numbers" => $c['mobile']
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

    // Log SMS
    $conn->query("
      INSERT INTO sms_logs (customer_id, reminder_type, mobile)
      VALUES ({$c['id']}, '$type', '{$c['mobile']}')
    ");
  }
}
