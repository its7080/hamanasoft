<?php
require "config/db.php";
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$id = intval($_GET['id']);
$conn->query("DELETE FROM customers WHERE id=$id");
header("Location: dashboard.php");
