<?php
require "config/db.php";
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$id = intval($_GET['id']);
$c = $conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();

if($_POST){
  $stmt = $conn->prepare("
    UPDATE customers SET
    name=?, mobile=?, vehicle_no=?,
    insurance=?, puc=?, tax=?, fitness=?
    WHERE id=?
  ");
  $stmt->bind_param(
    "sssssssi",
    $_POST['name'],
    $_POST['mobile'],
    $_POST['vehicle'],
    $_POST['insurance'],
    $_POST['puc'],
    $_POST['tax'],
    $_POST['fitness'],
    $id
  );
  $stmt->execute();
  header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Customer</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container small">
<h3>Edit Customer</h3>

<form method="POST">
<input name="name" value="<?=$c['name']?>" required>
<input name="mobile" value="<?=$c['mobile']?>" required>
<input name="vehicle" value="<?=$c['vehicle_no']?>" required>

<label>Insurance</label>
<input type="date" name="insurance" value="<?=$c['insurance']?>">
<label>PUC</label>
<input type="date" name="puc" value="<?=$c['puc']?>">
<label>Tax</label>
<input type="date" name="tax" value="<?=$c['tax']?>">
<label>Fitness</label>
<input type="date" name="fitness" value="<?=$c['fitness']?>">

<button class="btn">Update</button>
</form>
</div>

</body>
</html>
