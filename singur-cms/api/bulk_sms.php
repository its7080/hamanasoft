<?php
require "../config/db.php";
require "sms_config.php";
require "sms_helper.php";

$q = $conn->query("
SELECT name,mobile,vehicle_no,'insurance' t,insurance d FROM customers WHERE insurance < CURDATE()
UNION ALL SELECT name,mobile,vehicle_no,'puc',puc FROM customers WHERE puc < CURDATE()
UNION ALL SELECT name,mobile,vehicle_no,'tax',tax FROM customers WHERE tax < CURDATE()
UNION ALL SELECT name,mobile,vehicle_no,'fitness',fitness FROM customers WHERE fitness < CURDATE()
");

while($r = $q->fetch_assoc()){
  $msg = reminderMessage($r['t'],$r['name'],$r['vehicle_no'],$r['d']);

  $payload = [
    "route"=>"q","message"=>$msg,"language"=>"english",
    "numbers"=>$r['mobile']
  ];

  $ch = curl_init("https://www.fast2sms.com/dev/bulkV2");
  curl_setopt_array($ch,[
    CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_POST=>true,
    CURLOPT_POSTFIELDS=>json_encode($payload),
    CURLOPT_HTTPHEADER=>[
      "authorization: ".SMS_API_KEY,
      "content-type: application/json"
    ]
  ]);
  curl_exec($ch);
  curl_close($ch);
}
echo "DONE";
