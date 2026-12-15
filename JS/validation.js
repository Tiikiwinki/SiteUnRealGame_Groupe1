// =====================================================================
// validation.js – JavaScript du site UnReal Games
// Chargé sur toutes les pages par footer.php
// =====================================================================


// ===== 1. FETCH : inscrits par jeu (Maxime) =====

const selectJeu = document.getElementById('select-jeu');
const listeInscrits = document.getElementById('liste-inscrits');

if (selectJeu && listeInscrits) {

    selectJeu.addEventListener('change', function () {
        const idJeu = selectJeu.value;

        if (idJeu === '') {
            listeInscrits.textContent = '';
            return;
        }

        fetch('ajax_inscrits.php?id_jeu=' + idJeu)
            .then(function (reponse) {
                return reponse.json();
            })
            .then(function (inscrits) {
                listeInscrits.textContent = '';

                if (inscrits.length === 0) {
                    const message = document.createElement('p');
                    message.textContent = 'Aucun inscrit pour ce jeu.';
                    listeInscrits.appendChild(message);
                    return;
                }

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