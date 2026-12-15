<?php

require_once '../Includes/cnx.php';

require_once '../Includes/header.php';

$requete = $cnx->query("SELECT id_jeu, nom_jeu FROM jeux_roles ORDER BY nom_jeu");

$jeux = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Conteneur Bootstrap : centre et limite la largeur du contenu -->
<div class="container mt-4">

    <h1 class="mb-4">Inscription au festival UnReal Games</h1>

    <!-- Zone où le JavaScript affichera les erreurs (elle reste vide au départ) -->
    <div id="erreurs-js"></div>

    <!-- method="post" : les données ne passent pas dans l'URL -->
    <!-- action : page qui reçoit le formulaire (celle de Lucas) -->
    <!-- novalidate : on désactive le contrôle du navigateur, c'est notre JS qui contrôle -->
    <form id="form-inscription" method="post" action="traitement_inscription.php" novalidate>

        <!-- Champ Nom -->
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom">
        </div>

        <!-- Champ Prénom -->
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom">
        </div>

        <!-- Champ Ville -->
        <div class="mb-3">
            <label for="ville" class="form-label">Ville</label>
            <input type="text" class="form-control" id="ville" name="ville">
        </div>

        <!-- Champ E-mail : type="email" affiche un clavier adapté sur mobile -->
        <div class="mb-3">
            <label for="mail" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="mail" name="mail">
        </div>

        <!-- Champ Téléphone : type="tel" affiche le clavier numérique sur mobile -->
        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="tel" class="form-control" id="telephone" name="telephone">
        </div>

        <!-- Champ Date de naissance : le navigateur propose un calendrier -->
        <!-- Format reçu : AAAA-MM-JJ -->
        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de naissance</label>
            <input type="date" class="form-control" id="date_naissance" name="date_naissance">
        </div>

        <!-- Sexe : 2 boutons radio qui ont le MÊME name, donc un seul choix possible -->
        <div class="mb-3">
            <p class="form-label mb-1">Sexe</p>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="sexe" id="sexe_m" value="M">
                <label class="form-check-label" for="sexe_m">Homme</label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="sexe" id="sexe_f" value="F">
                <label class="form-check-label" for="sexe_f">Femme</label>
            </div>
        </div>

                <!-- Choix des jeux : une case à cocher par jeu, générée depuis la base -->
        <div class="mb-3">
            <p class="form-label mb-1">Jeux auxquels vous souhaitez participer</p>

            <?php foreach ($jeux as $jeu) { ?>
                <div class="form-check">
                    <!-- name="jeux[]" : PHP reçoit un TABLEAU des cases cochées -->
                    <!-- value : l'id du jeu, c'est lui qui sera inséré dans la table jouer -->
                    <input class="form-check-input" type="checkbox" name="jeux[]"
                           id="jeu_<?php echo htmlspecialchars($jeu['id_jeu']); ?>"
                           value="<?php echo htmlspecialchars($jeu['id_jeu']); ?>">
                    <!-- Le nom du jeu vient de la base : on l'échappe avec htmlspecialchars -->
                    <label class="form-check-label" for="jeu_<?php echo htmlspecialchars($jeu['id_jeu']); ?>">
                        <?php echo htmlspecialchars($jeu['nom_jeu']); ?>
                    </label>
                </div>
            <?php } ?>
        </div>

        <!-- Bouton d'envoi : type="submit" déclenche l'événement "submit" du formulaire -->
        <button type="submit" class="btn btn-festival">Valider mon inscription</button>

    </form>
</div>

<?php
// Fin de la page : footer, scripts JS (Bootstrap + validation.js)
require_once '../Includes/footer.php';
?>