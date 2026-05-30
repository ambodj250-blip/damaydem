<?php
$conn = new mysqli("localhost","root","","damay dem");

$totalReservations = $conn->query("SELECT * FROM reservations")->num_rows;

$totalClients = $conn->query("SELECT DISTINCT utilisateur_id FROM reservations")->num_rows;

$revenus = $totalReservations * 4000;

session_start();

if(!isset($_SESSION['admin'])){

header("Location: admin.login.html.html");

exit();

}

$host = "localhost";
$user = "root";
$password = "";
$dbname = "damay dem";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$sql = "SELECT * FROM reservations ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin - Damay Dem</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#0d6efd;
    position:fixed;
    padding:20px;
    color:white;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin-bottom:10px;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

.main{
    margin-left:260px;
    padding:30px;
}

.card-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

th{
    background:#0d6efd !important;
    color:white !important;
}

.stat{
    font-size:30px;
    font-weight:bold;
    color:#0d6efd;

}
@media(max-width:768px){

.sidebar{
    width:100%;
    height:auto;
    position:relative;
}

.main{
    margin-left:0;
    padding:15px;
}

table{
    font-size:14px;
}
.stats-container{

display:flex;
gap:20px;
margin-bottom:30px;
flex-wrap:wrap;

}

.card{

background:#0d6efd;
color:white;
padding:20px;
border-radius:15px;
width:220px;
text-align:center;
box-shadow:0 5px 20px rgba(0,0,0,0.2);

}

.card h2{

font-size:35px;
margin-bottom:10px;

}

</style>

</head>

<body>

<div class="sidebar">

<div style="text-align:center; margin-bottom:25px;">

<img src="logo.jpeg"
width="90"
height="90"
style="
border-radius:50%;
object-fit:cover;
border:3px solid white;
padding:3px;
background:white;
">

<h3 style="margin-top:10px;">
Damay Dem
</h3>

<p style="font-size:14px;">
Votre destination à portée de main
</p>

</div>

<a href="admin.php.php">📊 Dashboard</a>

<a href="reservation.html.html_entity_decode">🎟️ Réservations</a>

<a href="index.html.html_entity_decode">🏠 Accueil</a>

<a href="admin_colis.php.php">📦 Gestion des Colis</a>

</div>

<div class="main">

<div class="card-box">

<h1>👨‍💼 Administration</h1>
<div class="stats-container">

<div class="card">

<h2><?php echo $totalReservations; ?></h2>

<p>Réservations</p>

</div>

<div class="card">

<h2><?php echo $totalClients; ?></h2>

<p>Clients</p>

</div>

<div class="card">

<h2><?php echo $revenus; ?> FCFA</h2>

<p>Revenus</p>

</div>

</div>

<p>Gestion complète des réservations</p>

</div>

<div class="row">

<div class="col-md-4">

<div class="card-box text-center">

<p>Total réservations</p>

<div class="stat">

<?php echo $result->num_rows; ?>

</div>

</div>

</div>

</div>

<div class="card-box">

<h3 class="mb-4">📋 Liste des réservations</h3>

<div class="table-responsive">

<table class="table table-bordered table-hover text-center">

<tr>

<th>ID</th>

<th>Utilisateur</th>

<th>Départ</th>

<th>Destination</th>

<th>Date</th>

<th>Places</th>

<th>Siège</th>

<th>Paiement</th>

</tr>

<?php

if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) {

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['utilisateur_id']."</td>

<td>".$row['depart']."</td>

<td>".$row['destination']."</td>

<td>".$row['date_voyage']."</td>

<td>".$row['places']."</td>

<td>".$row['paiement']."</td>

<td>".$row['siege']."</td>

</tr>

";

}

}

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>