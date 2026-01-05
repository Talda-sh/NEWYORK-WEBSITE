<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Accueil</title>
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
        <h2>Bienvenue à New York</h2>
        <p> New York est l’une des villes les plus emblématiques et dynamiques du monde. Située sur la côte Est des États-Unis, elle est un véritable carrefour de cultures, d’histoires et d’opportunités. Connue pour ses célèbres gratte-ciel, comme l’Empire State Building et le One World Trade Center, elle est également un centre mondial pour les affaires, l’art, la mode, et la musique.
        </p>
    </section>

<!-- bel endroit sur ney York -->
    <section class="container my-5">
    <h2 class="text-center mb-4">Androit emblématiques</h2>

    <div class="row">
        <!-- Carte 1 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="image/times.jpg" class="card-img-top" alt="Times Square">
                <div class="card-body">
                    <h5 class="card-title">Times Square</h5>
                    <p class="text-muted mb-1">New York – États-Unis</p>
                    <p class="card-text">
                        Le cœur battant de New York, célèbre pour ses écrans géants,
                        ses néons et son ambiance unique.
                    </p>
                </div>
            </div>
        </div>

        <!-- Carte 2 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="image/park.jpg" class="card-img-top" alt="Central Park">
                <div class="card-body">
                    <h5 class="card-title">Central Park</h5>
                    <p class="text-muted mb-1">Manhattan – New York</p>
                    <p class="card-text">
                        Un immense parc au cœur de Manhattan,
                        véritable poumon vert de la ville.
                    </p>
                </div>
            </div>
        </div>

        <!-- Carte 3 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="image/em.jpg" class="card-img-top" alt="Empire State Building">
                <div class="card-body">
                    <h5 class="card-title">Empire State Building</h5>
                    <p class="text-muted mb-1">Manhattan – New York</p>
                    <p class="card-text">
                        Gratte-ciel emblématique offrant une vue panoramique
                        exceptionnelle sur New York.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

    
    <!-- carrousel de la ville -->
  <div class="carousel">   
   <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="image/Skyline.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Le pont de Brooklyn</h5>
        <p>Un symbole historique reliant Manhattan et Brooklyn.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="image/status.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>La Statue de la Liberté</h5>
        <p>Monument emblématique de New York, représentant la liberté, l’accueil et l’histoire des États-Unis.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="image/cr.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Vue aérienne de New York</h5>
        <p>Une vue spectaculaire mettant en valeur la grandeur et la densité urbaine de New York.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div>
 <!-- carte google map  -->
   <div class="map-container">
    <h2>Localisation</h2>
    <iframe 
        src="https://www.google.com/maps?q=New+York+City&output=embed"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>


    <section class="historique">
        <h2>Historique de New York</h2>
        <p>
            New York a été fondée en 1624 par les Néerlandais sous le nom de New Amsterdam avant d’être prise par les Anglais en 1664 et rebaptisée New York. Grâce à son port stratégique et à l’ouverture du canal Érié en 1825, elle devient un centre économique majeur.
        </p>
        <p>
            Au XIXe siècle, elle accueille des millions d’immigrants via Ellis Island, ce qui façonne son multiculturalisme. Avec la construction de gratte-ciels comme l’Empire State Building et son rôle dans la finance mondiale, la ville s’impose comme une métropole influente.
        </p>
        <p>
            Marquée par les attentats du 11 septembre 2001, elle reste aujourd’hui un symbole de résilience et d’innovation.
        </p>
    </section>
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>