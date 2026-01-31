<?php

$server = 'localhost';
$username = 'root';
$pass = '2004';
$database = 'test2_db';

$conn = new mysqli($server, $username, $pass, $database);
if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
}


?>
