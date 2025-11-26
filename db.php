<?php
    error_reporting(E_ALL);
ini_set('display_errors', 1);
$host = "sql212.infinityfree.com";
$user = "if0_40521416";
$pass = "aB1Qrnanh9sqc64";
$db   = "if0_40521416_bincomdb";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>
