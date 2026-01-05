<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
        <h2>Les commerce les plus importants de New York</h2>
        <p> New York est une destination de shopping de renommée mondiale, offrant une variété de commerces allant des grands magasins emblématiques aux boutiques de créateurs en passant par les marchés locaux. Voici quelques-uns des commerces les plus importants et populaires de la ville :</p>
    </section>

    <div class="row row-cols-1 row-cols-md-2 g-4">
  <div class="col">
    <div class="card">
      <img src="image/co.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Macy’s Herald Square</h5>
        <p class="card-text">Considéré comme l’un des plus grands magasins du monde, Macy’s offre une vaste gamme de produits sur 12 étages, allant de la mode aux articles pour la maison. Situé à Herald Square, c’est une destination shopping incontournable.</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card">
      <img src="image/centre.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Brookfield Place</h5>
        <p class="card-text">Situé dans le quartier de Battery Park City, Brookfield Place est un complexe commercial et gastronomique offrant une vue imprenable sur le fleuve Hudson. Vous y trouverez des boutiques de luxe, des restaurants raffinés et des espaces culturels.</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card">
      <img src="image/centry.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Century 21</h5>
        <p class="card-text">Pour les amateurs de bonnes affaires, Century 21 offre des articles de grandes marques à des prix dégriffés. Situé dans le Financial District, c’est l’endroit idéal pour dénicher des pièces de créateurs à moindre coût.</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card">
      <img src="image/chel.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Chelsea Market</h5>
        <p class="card-text">Chelsea Market est un marché couvert emblématique de New York, connu pour sa cuisine variée, ses produits artisanaux et son ambiance industrielle unique.</p>
      </div>
    </div>
  </div>
</div>

   
<script src="script.js"></script>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>