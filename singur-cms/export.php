<?php
require "config/db.php";
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=customers.csv");

$out = fopen("php://output","w");
fputcsv($out,["Name","Mobile","Vehicle","Insurance","PUC","Tax","Fitness"]);

$q = $conn->query("SELECT * FROM customers");
while($r=$q->fetch_assoc()){
  fputcsv($out,[
    $r['name'],$r['mobile'],$r['vehicle_no'],
    $r['insurance'],$r['puc'],$r['tax'],$r['fitness']
  ]);
}
