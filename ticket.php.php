<?php

session_start();

$depart = $_GET['depart'];
$destination = $_GET['destination'];
$date = $_GET['date'];
$places = $_GET['places'];
$bus = $_GET['bus'];
$siege = $_GET['siege'];
$paiement = $_GET['paiement'];

$ticket = rand(100000,999999);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ticket - Damay Dem</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f7fa;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.ticket{
background:white;
padding:40px;
border-radius:20px;
width:500px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.logo{
text-align:center;
margin-bottom:20px;
}

.logo img{
width:90px;
height:90px;
border-radius:50%;
object-fit:cover;
}

h2{
text-align:center;
color:#0d6efd;
margin-bottom:25px;
}

.info{
margin-bottom:15px;
font-size:18px;
}

.qr{
text-align:center;
margin-top:30px;
}

.btn-print{
width:100%;
margin-top:20px;
}

</style>

</head>

<body>

<div class="ticket">

<div class="logo">

<img src="logo.jpeg">

</div>

<h2>🎟️ Ticket de voyage</h2>

<div class="info">
<strong>Numéro :</strong>
<?php echo $ticket; ?>
</div>

<div class="info">
<strong>Départ :</strong>
<?php echo $depart; ?>
</div>

<div class="info">
<strong>Destination :</strong>
<?php echo $destination; ?>
</div>

<div class="info">
<strong>Date :</strong>
<?php echo $date; ?>
</div>

<div class="info">
<strong>Places :</strong>
<?php echo $places; ?>
</div>

<div class="info">
<strong>Bus :</strong>
<?php echo $bus; ?>
</div>

<div class="info">
<strong>Siège :</strong>
<?php echo $siege; ?>
</div>

<div class="info">
<strong>Paiement :</strong>
<?php echo $paiement; ?>
</div>

<div class="qr">

<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo $ticket; ?>">

</div>
<a href="ticket_pdf.php?depart=<?php echo $depart; ?>&destination=<?php echo $destination; ?>&date=<?php echo $date; ?>&places=<?php echo $places; ?>&bus=<?php echo $bus; ?>&siege=<?php echo $siege; ?>">

<button>

Télécharger PDF

</button>

</a>
<button onclick="window.print()" class="btn btn-primary btn-print">
🖨️ Imprimer le ticket
</button>

</div>

</body>
</html>