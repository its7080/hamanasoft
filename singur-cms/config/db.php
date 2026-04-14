<?php
$conn = new mysqli(
    "sql112.infinityfree.com",
    "if0_40072393",
    "SYgzkTc1nP",
    "if0_40072393_innvasoft"
);

if ($conn->connect_error) {
    die("Database connection failed");
}

session_start();
