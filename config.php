<?php

$host = "localhost";   // Hostinger me mostly localhost hi hota hai
$user = "u128474296_cyber_security";
$pass = "Cybersecurity_123";
$db   = "u128474296_cyber_security";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>