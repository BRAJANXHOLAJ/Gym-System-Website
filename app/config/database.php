<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "gym_system";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
