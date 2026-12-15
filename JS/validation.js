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
                    li.textContent = inscrit.prenom + ' ' + inscrit.nom;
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

// On récupère le formulaire grâce à son id
const formInscription = document.getElementById('form-inscription');

// Si le formulaire n'existe pas sur la page, on ne fait rien (sinon le script plante)
if (formInscription) {

    // Ce code s'exécute à chaque tentative d'envoi du formulaire
    formInscription.addEventListener('submit', function (event) {

        // Tableau qui va contenir les messages d'erreur (vide au départ)
        const erreurs = [];

        // On lit les champs ; trim() enlève les espaces au début et à la fin
        const nom = document.getElementById('nom').value.trim();
        const prenom = document.getElementById('prenom').value.trim();
        const ville = document.getElementById('ville').value.trim();
        const mail = document.getElementById('mail').value.trim();
        const telephone = document.getElementById('telephone').value.trim();
        const dateNaissance = document.getElementById('date_naissance').value;

        // ----- Règles : champs texte (nom, prénom, ville) -----
        if (nom === '') {
            erreurs.push('Le nom est obligatoire.');
        }
        if (prenom === '') {
            erreurs.push('Le prénom est obligatoire.');
        }
        if (ville === '') {
            erreurs.push('La ville est obligatoire.');
        }

        // ----- Règle : e-mail non vide ET valide -----
        // Motif : des caractères, un @, des caractères, un point, des caractères (sans espace)
        const motifMail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (mail === '') {
            erreurs.push("L'e-mail est obligatoire.");
        } else if (!motifMail.test(mail)) {
            erreurs.push("L'e-mail n'est pas valide.");
        }

        // ----- Règle : téléphone français (10 chiffres, commence par 0) -----
        // On supprime tous les espaces avant de tester
        const telSansEspaces = telephone.replace(/\s/g, '');
        const motifTel = /^0[1-9][0-9]{8}$/;
        if (telephone === '') {
            erreurs.push('Le téléphone est obligatoire.');
        } else if (!motifTel.test(telSansEspaces)) {
            erreurs.push('Le téléphone doit contenir 10 chiffres et commencer par 0.');
        }

        // ----- Règle : date de naissance (passé, âge entre 5 et 120 ans) -----
        if (dateNaissance === '') {
            erreurs.push('La date de naissance est obligatoire.');
        } else {
            const naissance = new Date(dateNaissance);
            const aujourdhui = new Date();

            if (naissance > aujourdhui) {
                erreurs.push('La date de naissance doit être dans le passé.');
            } else {
                // Âge = différence des années, moins 1 si l'anniversaire n'est pas encore passé
                let age = aujourdhui.getFullYear() - naissance.getFullYear();
                const diffMois = aujourdhui.getMonth() - naissance.getMonth();
                if (diffMois < 0 || (diffMois === 0 && aujourdhui.getDate() < naissance.getDate())) {
                    age = age - 1;
                }
                if (age < 5 || age > 120) {
                    erreurs.push("L'âge doit être compris entre 5 et 120 ans.");
                }
            }
        }

        // ----- Règle : un sexe doit être choisi (M ou F) -----
        const sexeM = document.getElementById('sexe_m').checked;
        const sexeF = document.getElementById('sexe_f').checked;
        if (!sexeM && !sexeF) {
            erreurs.push('Veuillez choisir un sexe.');
        }

        // ----- Règle : au moins un jeu coché -----
        // getElementsByName renvoie toutes les cases dont le name est "jeux[]"
        const casesJeux = document.getElementsByName('jeux[]');
        let nbJeuxCoches = 0;
        for (let i = 0; i < casesJeux.length; i++) {
            if (casesJeux[i].checked) {
                nbJeuxCoches++;
            }
        }
        if (nbJeuxCoches === 0) {
            erreurs.push('Veuillez cocher au moins un jeu.');
        }

        // Zone d'affichage prévue dans inscription.php
        const zoneErreurs = document.getElementById('erreurs-js');

        if (erreurs.length > 0) {
            // Il y a des erreurs : on bloque l'envoi du formulaire
            event.preventDefault();

            // On construit une alerte Bootstrap avec une liste des erreurs
            let html = '<div class="alert alert-danger"><ul class="mb-0">';
            for (let i = 0; i < erreurs.length; i++) {
                html += '<li>' + erreurs[i] + '</li>';
            }
            html += '</ul></div>';

            zoneErreurs.innerHTML = html;
        } else {
            // Aucune erreur : on vide la zone et le formulaire part normalement
            zoneErreurs.innerHTML = '';
        }
    });
}