<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "damay dem";

$conn = new mysqli($host, $user, $password, $dbname);

$sql = "SELECT * FROM gps_bus
ORDER BY id DESC LIMIT 1";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

echo json_encode($row);

?>