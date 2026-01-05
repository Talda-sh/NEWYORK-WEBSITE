# Ville de rêve – New York

Site web dédié à une ville de rêve, conçu pour être attractif, moderne et responsive, afin d’attirer des visiteurs et de présenter les lieux, commerces et services de la ville.

Ce projet respecte un cahier des charges précis, incluant un mode jour/nuit, une base de données et une page secrète de gestion des messages.


Objectif du projet

L’objectif est de concevoir un site web esthétique et attractif, accessible sur tous les supports (ordinateur, tablette, smartphone), permettant :

- De présenter une ville de rêve
- D’informer les visiteurs
- De collecter des demandes via un formulaire
- De gérer les messages grâce à une page secrète

Une attention particulière a été portée à l’ergonomie, au design et à l’expérience utilisateur.


 Fonctionnalités demandées (énoncé respecté)

 Page d’accueil
- Texte d’introduction présentant la ville  
- Au moins 3 images de la ville avec texte explicatif  
- Carte interactive permettant de localiser la ville  
- Carrousel d’images de vues aériennes  
- Historique de la ville avec une classe CSS nommée dinorouge

Page « Lieux »
- Présentation d’au moins 4 lieux incontournables
- Affichage sous forme de cartes
- Chaque carte contient :
  - Une image
  - Un texte descriptif

 Page « Commerce »
- Présentation des commerces les plus importants
- Affichage sous forme de cartes
- Chaque carte contient :
  - Une image
  - Un texte descriptif

### 📬 Page « Contact »
Formulaire contenant :
- Nom (obligatoire)
- Prénom (obligatoire)
- Adresse mail (obligatoire)
- Type de demande (liste déroulante) :
  - Demande de renseignements
  - Demande de rendez-vous
  - Autres
- Commentaire

Les informations du formulaire sont **enregistrées dans une base de données.

---

Mode Jour / Nuit

Le site intègre un **mode Jour / Nuit** permettant d’adapter l’affichage selon les préférences de l’utilisateur.

---

Page secrète (gestion des messages)

Une page secrète non visible dans les menus mais accessible via une URL directe  
(exemple : `/pagesecrete.php`) permet :

- D’afficher la **liste des emails stockés en base de données**
- De consulter les messages envoyés via le formulaire
- De **supprimer un message par simple clic**

Cette page permet la gestion des demandes utilisateurs de manière sécurisée.

---

Technologies utilisées

- **HTML**
- **CSS**
- **Bootstrap**
- **JavaScript**
- **PHP**
- **MySQL**
- **Git & GitHub**

---

## Lancer le projet en local

1. Installer **Laragon** (ou XAMPP)
2. Placer le projet dans le dossier `www`
3. Démarrer Apache et MySQL
4. Importer le fichier `ma_belle_ville.sql` dans phpMyAdmin
5. Accéder au site via :
