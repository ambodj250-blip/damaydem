<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "damay dem";

$conn = new mysqli($host, $user, $password, $dbname);

$lat = $_GET['lat'];
$lon = $_GET['lon'];
$bus = $_GET['bus'];

$statut = $_GET['statut'];
$sql = "INSERT INTO gps_bus(latitude, longitude, bus, statut)

VALUES('$lat','$lon')";

if($conn->query($sql) === TRUE){

echo "✅ Position envoyée";

}else{

echo "Erreur";

}

?>