 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style1.css">
    <title>Ma page secrete</title>
 </head>
 <body>
    <header>
    <div class="logo">
    <img src="image/logo.jpg" alt="logo">
    </div>
     <button class="toggle-mode" onclick="toggleMode()">Mode jour</button>
    </header> 
    <section class="section">
      <div class="left">
         <img class="left-image1" src="image/New.jpg"alt="">
         <img class="left-image2" src="image/cr.jpg"alt="">
      </div>
      <div class="right">
         <div>
            <span class="text">Ma belle ville</span>
            <h1>NEW YORK</h1>
            <p>Des endroit incontournable. </p>
         </div>
      </div>
    </section>
    
    <section class="sect">
      <div>
      <h2 class="h2">Cliquez sur les images</h2>
      <p class="h2">Pendant le jour et la nuit</p>
      </div>
    <div class="carte">
    <div class="card" onclick="rotateImages(this)">
        <img src="image/empire.jpg" class="main-image" alt="Image principale">
        <img src="image/empire.nuit.jpg" class="image img1" alt="Image arrière 1">
        
    </div>

    <div class="card" onclick="rotateImages(this)">
        <img src="image/memo.jour.jpg" class="main-image" alt="Image principale">
        <img src="image/memorial.jpg" class="image img1" alt="Image arrière 1">
        
    </div>
</div>
    </section>
    <script src="script.js"></script>
 </body>
 <script src="script.js"></script>
 </html>

 <?php
include 'config.php'; // Connexion à la base de données

// Vérifier si un email doit être supprimé
if (isset($_GET['delete'])) {
   $id = intval($_GET['delete']);
   
   echo "<p>DEBUG : Suppression de l'ID : $id</p>";

   // Vérifier la connexion MySQL
   if ($conn->connect_error) {
       die("Erreur de connexion : " . $conn->connect_error);
   }

   // Vérifier si l'ID existe avant suppression
   $check_sql = "SELECT * FROM contacts WHERE id = ?";
   $check_stmt = $conn->prepare($check_sql);
   $check_stmt->bind_param("i", $id);
   $check_stmt->execute();
   $check_result = $check_stmt->get_result();

   if ($check_result->num_rows === 0) {
       die("<p>Erreur : ID introuvable dans la base.</p>");
   }

   // Exécuter la suppression
   $sql = "DELETE FROM contacts WHERE id = ?";
   $stmt = $conn->prepare($sql);

   if (!$stmt) {
       die("<p>Erreur SQL : " . $conn->error . "</p>");
   }

   $stmt->bind_param("i", $id);

   if ($stmt->execute()) {
       echo "<script>alert('Email supprimé avec succès !');</script>";
       echo "<script>window.location.href='pagesecrete.php';</script>";
       exit();
   } else {
       echo "<p>Erreur lors de la suppression : " . $stmt->error . "</p>";
   }

   $stmt->close();
}


// Récupérer tous les emails de la base de données
$sql = "SELECT id, email FROM contacts";
$result = $conn->query($sql);
?>


<body>

<h2>Liste des Emails Enregistrés</h2>

    <table>
        <tr>
            <th>Email</th>
            <th>Suppression</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><a class="delete-btn" href="pagesecrete.php?delete=<?= $row['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimé cet email ?')">Supprimer</a></td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>

<?php
$conn->close();
?>