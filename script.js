console.log("Script chargé !");
function togglemenu(){
    const menu = document.querySelector('.menu');
    menu.classList.toggle('active');
}


function toggleMode() {
    document.body.classList.toggle('dark-mode');
    let button = document.querySelector('.toggle-button');
    if (document.body.classList.contains('dark-mode')) {
        button.textContent = 'Mode Jour';
    } else {
        button.textContent = 'Mode Nuit';
    }
}

/*Ma page secrete*/
function rotateImages(card) {
    let images = card.querySelectorAll("img");
    
    // Placer la première image à la fin de la liste
    card.appendChild(images[0]);

    // Mettre à jour les classes pour assurer la bonne visibilité
    images[0].classList.remove("main-image");
    images[0].classList.add("image");
    images[0].style.opacity = "0"; // Masquer l'image qui passe en arrière

    images[1].classList.remove("image");
    images[1].classList.add("main-image");
    images[1].style.opacity = "1"; // Rendre visible la nouvelle image principale
}

//Mode jour et nuit
   // Fonction pour basculer le mode
// Fonction toggle
function toggleMode() {
    document.body.classList.toggle('dark-mode');
    updateButtonText();
}

// Mettre à jour le texte du bouton pour indiquer l'action
function updateButtonText() {
    const button = document.querySelector('.toggle-button');
    if (document.body.classList.contains('dark-mode')) {
        button.textContent = 'Mode Jour'; // on est en nuit, clique pour passer au jour
    } else {
        button.textContent = 'Mode Nuit'; // on est en jour, clique pour passer à la nuit
    }
}

// Initialiser le texte du bouton au chargement
window.addEventListener('DOMContentLoaded', () => {
    updateButtonText();
});


