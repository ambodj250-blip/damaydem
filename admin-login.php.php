<?php

session_start();

$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];

if($email == "admin@damaydem.com" && $mot_de_passe == "admin123"){

$_SESSION['admin'] = true;

header("Location: admin.php.php");

exit();

}else{

echo "

<h2 style='color:red;text-align:center;margin-top:50px;'>

❌ Identifiants incorrects

</h2>

";

}

?>