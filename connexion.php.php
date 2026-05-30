<?php

session_start();

$host = "sql123.infinityfree.com";

$user = "if0_XXXX";

$password = "motdepasse";

$dbname = "if0_XXXX_damaydem";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];

$sql = "SELECT * FROM utilisateurs WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($mot_de_passe, $user['mot_de_passe'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];

        header( "Location: dashboard.php.php")
		exit();

    } else {
        echo "Mot de passe incorrect ❌";
    }

} else {
    echo "Aucun compte trouvé ❌";
}

$conn->close();

?>