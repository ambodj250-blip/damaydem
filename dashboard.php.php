<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html.html");
    exit();
}

$host = "localhost";
$user = "root";
$password = "";
$dbname = "damay_dem";

$conn = new mysqli($host, $user, $password, $dbname);

$user_id = $_SESSION['user_id'];
$nom = $_SESSION['nom'];

$sql = "SELECT * FROM reservations
WHERE utilisateur_id = '$user_id'
ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Damay Dem</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
}

.sidebar{
    height:100vh;
    background:#0d6efd;
    color:white;
    padding:20px;
    position:fixed;
    width:250px;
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
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table{
    background:white;
}

th{
    background:#0d6efd !important;
    color:white !important;
}

.welcome{
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);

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

h1{
    font-size:24px;
}

}

</style>

</head>

<body id="body">

<div class="sidebar">

<h2>🚍 Damay Dem</h2>

<a href="dashboard.php.php">🏠 Dashboard</a>

<a href="reservation.html.html">🎟️ Réserver</a>

<a href="logout.php.php">🚪 Déconnexion</a>

</div>

<div class="main">

<div class="welcome">

<h1>Bienvenue <?php echo $nom; ?> 👋</h1>

<p>Votre destination à portée de main</p>

</div>

<div class="card card-box p-4">

<h3 class="mb-4">📊 Mes réservations</h3>

<div class="table-responsive">

<table class="table table-bordered table-hover text-center">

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

if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) {

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['depart']."</td>

<td>".$row['destination']."</td>

<td>".$row['date_voyage']."</td>

<td>".$row['places']."</td>

<td>".$row['paiement']."</td>

<td>".$row['siege']."</td>
</tr>

";

}

} else {

echo "

<tr>

<td colspan='6'>
Aucune réservation
</td>

</tr>

";

}

?>

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<button onclick="darkMode()" 
style="
position:fixed;
bottom:20px;
right:20px;
border:none;
padding:15px;
border-radius:50%;
background:#0d6efd;
color:white;
font-size:20px;
cursor:pointer;
">
🌙
</button>

<script>

function darkMode(){

document.body.classList.toggle("dark");

}

</script>

<style>

.dark{
background:#121212 !important;
color:white !important;
}

.dark .card,
.dark .card-box,
.dark .welcome,
.dark table{
background:#1e1e1e !important;
color:white !important;
}

.dark td,
.dark th{
color:white !important;
}

</style>
</body>
</html>