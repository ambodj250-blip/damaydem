<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "damay dem";

$conn = new mysqli($host, $user, $password, $dbname);

$sql = "SELECT siege FROM reservations";

$result = $conn->query($sql);

$sieges = [];

while($row = $result->fetch_assoc()){

$sieges[] = $row['siege'];

}

echo json_encode($sieges);

?>