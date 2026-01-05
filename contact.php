<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>contact</title>
</head>
<body>
    <header class="header">
    <div class="logo">
        <img src="image/logo.jpg" alt="Logo du site">
    </div>

    <nav class="nav">
        <ul class="menu">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="lieux.php">Lieux</a></li>
            <li><a href="commerce.php">Commerce</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
   <button class="toggle-mode" onclick="toggleMode()">Mode jour</button>
</header>
    <section class="intro">
        <h2>Contactez-nous</h2>
        <p>Pour toute question ou demande d'information, n'hésitez pas à nous contacter en remplissant le formulaire ci-dessous.</p>
    </section>
    <h2 class="h">Formulaire </h2>
    <form action="contact_process.php" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" required><br>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" required><br>

        <label for="email">Email :</label>
        <input type="email" name="email" required><br>

        <label for="type_demande">Type de demande :</label>
        <select name="type_demande">
            <option value="Demande de renseignements">Demande de renseignements</option>
            <option value="Demande de rendez-vous">Demande de rendez-vous</option>
            <option value="Autres">Autres</option>
        </select><br>

        <label for="commentaire">Commentaire :</label>
        <textarea name="commentaire" required></textarea><br>

        <button type="submit">Envoyer</button>
    </form>
<script src="script.js"></script>
</body>
</html>