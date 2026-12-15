// =====================================================================
// validation.js – JavaScript du site UnReal Games
// Chargé sur toutes les pages par footer.php
// =====================================================================


// ===== 1. FETCH : inscrits par jeu (Maxime) =====

// On récupère la liste déroulante et la zone d'affichage (présentes seulement sur list_jeux.php)
const selectJeu = document.getElementById('select-jeu');
const listeInscrits = document.getElementById('liste-inscrits');

// Si la liste déroulante n'existe pas sur la page, on ne fait rien (évite une erreur sur les autres pages)
if (selectJeu && listeInscrits) {

    // Quand l'utilisateur choisit un autre jeu dans la liste
    selectJeu.addEventListener('change', function () {
        const idJeu = selectJeu.value;

        // Option « Choisissez un jeu » sélectionnée : on vide la zone
        if (idJeu === '') {
            listeInscrits.textContent = '';
            return;
        }

        // Appel asynchrone au script PHP, sans recharger la page
        fetch('ajax_inscrits.php?id_jeu=' + idJeu)
            .then(function (reponse) {
                return reponse.json(); // on transforme la réponse JSON en tableau JavaScript
            })
            .then(function (inscrits) {
                listeInscrits.textContent = ''; // on efface l'ancienne liste

                // Aucun inscrit pour ce jeu
                if (inscrits.length === 0) {
                    const message = document.createElement('p');
                    message.textContent = 'Aucun inscrit pour ce jeu.';
                    listeInscrits.appendChild(message);
                    return;
                }

                // Sinon, on crée une liste Bootstrap avec un élément par inscrit
                const ul = document.createElement('ul');
                ul.className = 'list-group';
                inscrits.forEach(function (inscrit) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.textContent = inscrit.prenom + ' ' + inscrit.nom; // textContent = pas de faille XSS
                    ul.appendChild(li);
                });
                listeInscrits.appendChild(ul);
            })
            .catch(function () {
                listeInscrits.textContent = 'Erreur : impossible de charger les inscrits.';
            });
    });
}


// ===== 2. VALIDATION du formulaire d'inscription (Adrien) =====