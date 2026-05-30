<?php

$conn = new mysqli("localhost","root","","damay dem");

if(isset($_GET['id']) && isset($_GET['statut'])){

$id = $_GET['id'];

$statut = $_GET['statut'];

$conn->query("UPDATE colis
SET statut='$statut'
WHERE id='$id'");

}

$sql = "SELECT * FROM colis ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Colis</title>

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

.btn{

padding:8px 15px;
border-radius:8px;
text-decoration:none;
color:white;
margin:2px;
display:inline-block;

}

.route{

background:#0d6efd;

}

.livre{

background:green;

}

</style>

</head>

<body>

<div class="container">

<h1>📦 Gestion des Colis</h1>

<table>

<tr>

<th>ID</th>

<th>Expéditeur</th>

<th>Téléphone</th>

<th>Destination</th>

<th>Type</th>

<th>Bus</th>

<th>Statut</th>

<th>Actions</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['nom_expediteur']."</td>

<td>".$row['telephone']."</td>

<td>".$row['destination']."</td>

<td>".$row['type_colis']."</td>

<td>".$row['bus']."</td>

<td>".$row['statut']."</td>

<td>

<a class='btn route'

href='admin_colis.php?id=".$row['id']."&statut=En route'>

En route

</a>

<a class='btn livre'

href='admin_colis.php?id=".$row['id']."&statut=Livré'>

Livré

</a>

</td>

</tr>

";

}

?>

</table>

</div>

</body>

</html>