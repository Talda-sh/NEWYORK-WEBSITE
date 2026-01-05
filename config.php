<?php
$host = "localhost"; // Laisse "localhost" si tu es en local
$user = "root"; // Par défaut sous XAMPP et WAMP, l’utilisateur est "root"
$pass = ""; // Laisse vide si tu n'as pas mis de mot de passe
$dbname = "ma_belle_ville";

// Connexion à la base de données
$conn = new mysqli($host, $user, $pass, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}
?>