<?php

$conn = new mysqli("localhost","root","","damay dem");

$sql = "SELECT * FROM reservations ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Mes Réservations</title>

<style>

body{

font-family:Arial;
background:#f5f5f5;
padding:30px;

}

table{

width:100%;
background:white;
border-collapse:collapse;

}

th,td{

padding:15px;
border:1px solid #ddd;
text-align:center;

}

th{

background:#0d6efd;
color:white;

}

h1{

text-align:center;
color:#0d6efd;

}

</style>

</head>

<body>

<h1>🚌 Mes Réservations</h1>

<table>

<tr>

<th>ID</th>

<th>Départ</th>

<th>Destination</th>

<th>Date</th>

<th>Places</th>

<th>Siège</th>

<th>Paiement</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['depart']."</td>

<td>".$row['destination']."</td>

<td>".$row['date_voyage']."</td>

<td>".$row['places']."</td>

<td>".$row['siege']."</td>

<td>".$row['paiement']."</td>

</tr>

";

}

?>

</table>

</body>

</html>