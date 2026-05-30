<?php

$conn = new mysqli("localhost","root","","damay dem");

$nom = $_POST['nom'];

$telephone = $_POST['telephone'];

$destination = $_POST['destination'];

$type = $_POST['type_colis'];

$poids = $_POST['poids'];

$bus = $_POST['bus'];

$sql = "INSERT INTO colis
(nom_expediteur,telephone,destination,type_colis,poids,bus)

VALUES
('$nom','$telephone','$destination','$type','$poids','$bus')";

if($conn->query($sql) === TRUE){

echo "

<h1 style='text-align:center;
margin-top:50px;
color:green;'>

✅ Colis enregistré avec succès

</h1>

";

}else{

echo "Erreur";

}

?>