<?php
require_once '../Includes/cnx.php';
require_once '../Includes/header.php';
$resultat = $cnx->query("SELECT nom_jeu, theme_jeu FROM jeux_roles ORDER BY theme_jeu, nom_jeu");
$jeux = $resultat->fetchAll();
$jeux_par_theme = [];
foreach ($jeux as $jeu) {
    $theme = $jeu['theme_jeu'];
    $jeux_par_theme[$theme][] = $jeu ;
}

?>

<div class="container my-5" data-bs-theme="dark">
    <h1>Liste et Thèmes des jeux de Ratdrien </h1>
   <!-- Partie 1 : la barre d'onglets -->
<ul class="nav nav-tabs" role="tablist">
<?php $i = 0; foreach ($jeux_par_theme as $theme => $liste_jeux) { ?>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?php if ($i == 0) { echo 'active'; } ?>"
        data-bs-toggle="tab" data-bs-target="#onglet<?php echo $i; ?>"
        type="button" role="tab">
    <?php echo htmlspecialchars($theme); ?>
        </button>
    </li>
<?php $i++; } ?>
</ul>

<!-- Partie 2 : le contenu de chaque onglet -->
<div class="tab-content">
<?php $i = 0; foreach ($jeux_par_theme as $theme => $liste_jeux) { ?>
    <div class="tab-pane fade <?php if ($i == 0) { echo 'show active'; } ?>"
        id="onglet<?php echo $i; ?>" role="tabpanel">
        <ul class="list-group">
        <?php foreach ($liste_jeux as $jeu) { ?>
            <li class="list-group-item"><?php echo htmlspecialchars($jeu['nom_jeu']); ?></li>
        <?php } ?>
        </ul>
    </div>
<?php $i++; } ?>
</div>
</div>
<?php
$requeteSelect = $cnx->query('SELECT id_jeu, nom_jeu FROM jeux_roles ORDER BY nom_jeu');
$listeJeux = $requeteSelect->fetchAll();
?>

<div class="container my-5">
    <h2>Qui joue à quoi ?</h2>
    <label for="select-jeu" class="form-label">Choisissez un jeu pour voir ses inscrits :</label>

    <select id="select-jeu" class="form-select mb-3">
        <option value="">-- Choisissez un jeu --</option>
        <?php foreach ($listeJeux as $jeu) { ?>
            <option value="<?php echo $jeu['id_jeu']; ?>">
                <?php echo htmlspecialchars($jeu['nom_jeu']); ?>
            </option>
        <?php } ?>
    </select>

    <div id="liste-inscrits"></div>
</div>

<?php require_once '../Includes/footer.php'; ?>

