<?php
$servername = "localhost";
$username = "uxp2tzs9hrqjd";
$password = "ddmb1bzrxjkd";
$dbname = "dbgydtxhi4dsgl";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>