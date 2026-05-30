<?php

session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "damay dem";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$depart = $_POST['depart'];
$destination = $_POST['destination'];
$date_voyage = $_POST['date_voyage'];
$places = $_POST['places'];
$bus = $_POST['bus'];
$siege = $_POST['siege'];
$paiement = $_POST['paiement'];

$utilisateur_id = 1;
$verification = "SELECT * FROM reservations 
WHERE bus = ? AND date_voyage = ? AND siege = ?";

$stmt_check = $conn->prepare($verification);

$stmt_check->bind_param("sss", $bus, $date_voyage, $siege);

$stmt_check->execute();

$result_check = $stmt_check->get_result();

if($result_check->num_rows > 0){

die("❌ Ce siège est déjà réservé pour ce bus.");

}

$sql = "INSERT INTO reservations
(utilisateur_id, depart, destination, date_voyage, places, bus, siege, paiement)

VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "isssisss",
    $utilisateur_id,
    $depart,
    $destination,
    $date_voyage,
    $places,
    $bus,
    $siege,
    $paiement
);

if ($stmt->execute()) {

echo "

<h1 style='text-align:center;
margin-top:50px;
color:green;'>

✅ Paiement effectué avec succès

</h1>

";

sleep(2);

exit();

} else {

echo "Erreur : " . $stmt->error;

}