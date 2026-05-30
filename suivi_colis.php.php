<?php

$conn = new mysqli("localhost","root","","damay dem");

$sql = "SELECT * FROM colis ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Suivi Colis</title>

<link rel="stylesheet" href="css/style.css">

<style>

.container{

padding:40px;

}

table{

width:100%;
border-collapse:collapse;
background:white;
border-radius:20px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.1);

}

th,td{

padding:15px;
border-bottom:1px solid #ddd;
text-align:center;

}

th{

background:#0d6efd;
color:white;

}

.enattente{

color:orange;
font-weight:bold;

}

.enroute{

color:#0d6efd;
font-weight:bold;

}

.livre{

color:green;
font-weight:bold;

}

</style>

</head>

<body>

<div class="container">

<h1>📦 Suivi des Colis</h1>

<table>

<tr>

<th>ID</th>

<th>Expéditeur</th>

<th>Destination</th>

<th>Type</th>

<th>Bus</th>

<th>Statut</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

$statusClass = "";

if($row['statut'] == "En attente"){

$statusClass = "enattente";

}

elseif($row['statut'] == "En route"){

$statusClass = "enroute";

}

elseif($row['statut'] == "Livré"){

$statusClass = "livre";

}

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['nom_expediteur']."</td>

<td>".$row['destination']."</td>

<td>".$row['type_colis']."</td>

<td>".$row['bus']."</td>

<td class='$statusClass'>".$row['statut']."</td>

</tr>

";

}

?>

</table>

</div>

</body>

</html>