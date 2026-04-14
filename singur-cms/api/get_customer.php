<?php
require "../config/db.php";
$id=intval($_GET['id']);
echo json_encode($conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc());
