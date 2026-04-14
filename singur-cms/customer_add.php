<?php
require "config/db.php";
if(!isset($_SESSION['user_id'])) header("Location: login.php");

if($_POST){
  $stmt = $conn->prepare("
    INSERT INTO customers
    (user_id,name,mobile,vehicle_no,insurance,puc,tax,fitness)
    VALUES (?,?,?,?,?,?,?,?)
  ");
  $stmt->bind_param(
    "isssssss",
    $_SESSION['user_id'],
    $_POST['name'],
    $_POST['mobile'],
    $_POST['vehicle'],
    $_POST['insurance'],
    $_POST['puc'],
    $_POST['tax'],
    $_POST['fitness']
  );
  $stmt->execute();
  header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Customer</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container small">
<h3>Add Customer</h3>

<form method="POST">
<input name="name" placeholder="Customer Name" required>
<input name="mobile" placeholder="Mobile Number" required>
<input name="vehicle" placeholder="Vehicle Number" required>

<label>Insurance</label>
<input type="date" name="insurance">
<label>PUC</label>
<input type="date" name="puc">
<label>Tax</label>
<input type="date" name="tax">
<label>Fitness</label>
<input type="date" name="fitness">

<button class="btn">Save</button>
</form>

</div>
</body>
</html>
