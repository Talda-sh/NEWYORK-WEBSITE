<?php
include 'config.php'; // Inclure la connexion à la base de données

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des valeurs du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $type_demande = $_POST['type_demande'];
    $commentaire = $_POST['commentaire'];

    // Préparation de la requête SQL pour insérer les données
    $stmt = $conn->prepare("INSERT INTO contacts (nom, prenom, email, type_demande, commentaire) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nom, $prenom, $email, $type_demande, $commentaire);

    if ($stmt->execute()) {
        echo "Votre formulaire à été envoyer avec succès !";
    } else {
        echo "Erreur : " . $stmt->error;
    }

    // Fermeture de la connexion
    $stmt->close();
    $conn->close();
}
?>