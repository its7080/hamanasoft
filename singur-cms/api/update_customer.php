<?php
require "../config/db.php";
$d=$_POST;
$stmt=$conn->prepare("
UPDATE customers SET name=?,mobile=?,vehicle_no=?,insurance=?,puc=?,tax=?,fitness=? WHERE id=?");
$stmt->bind_param("sssssssi",$d['name'],$d['mobile'],$d['vehicle_no'],$d['insurance'],$d['puc'],$d['tax'],$d['fitness'],$d['id']);
$stmt->execute();
