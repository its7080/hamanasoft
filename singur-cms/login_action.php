<?php
require "config/db.php";

$mobile = $_POST['mobile'];
$password = hash('sha256', $_POST['password']);

$sql = "SELECT * FROM users WHERE mobile=? AND password=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $mobile, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header("Location: dashboard.php");
} else {
    header("Location: login.php?error=1");
}
