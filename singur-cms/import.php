<?php
require "config/db.php";

$f = fopen($_FILES['file']['tmp_name'],'r');
fgetcsv($f);

while($r=fgetcsv($f)){
  $stmt=$conn->prepare("
    INSERT INTO customers(name,mobile,vehicle_no,insurance,puc,tax,fitness)
    VALUES (?,?,?,?,?,?,?)
  ");
  $stmt->bind_param("sssssss",...$r);
  $stmt->execute();
}
header("Location: dashboard.php");
