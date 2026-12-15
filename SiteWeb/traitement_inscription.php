<?php
// 1. Page ouverte sans passer par le formulaire : retour au formulaire
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inscription.php');
    exit;
}

// Connexion à la base (crée la variable $cnx)
require_once '../Includes/cnx.php';

// 2. Récupération des champs : name du formulaire => nom affiché dans les erreurs
$champs = [
    'nom' => 'Nom',
    'prenom' => 'Prénom',
    'sexe' => 'Sexe',
    'date_naissance' => 'Date de naissance',
    'telephone' => 'Téléphone',
    'ville' => 'Ville',
    'mail' => 'E-mail'
];
$saisie = [];    // contiendra les valeurs nettoyées
$erreurs = [];   // contiendra les messages d'erreur

foreach ($champs as $champ => $libelle) {
    if (isset($_POST[$champ])) {
        $saisie[$champ] = trim($_POST[$champ]);   // enlève les espaces au début et à la fin
    } else {
        $saisie[$champ] = '';                     // champ absent (ex. : aucun sexe coché)
    }

    // Règle : aucun champ vide
    if ($saisie[$champ] === '') {
        $erreurs[] = "Le champ $libelle est obligatoire.";
    }
}

// Téléphone : on enlève les espaces entre les chiffres
$saisie['telephone'] = str_replace(' ', '', $saisie['telephone']);

// Jeux cochés : un tableau d'id_jeu
$jeux = [];
if (isset($_POST['jeux']) && is_array($_POST['jeux'])) {
    $jeux = $_POST['jeux'];
}

// 3. Contrôle du format des champs remplis
if ($saisie['mail'] !== '' && !filter_var($saisie['mail'], FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'adresse e-mail n'est pas valide.";
}

if ($saisie['telephone'] !== '' && !preg_match('/^0[1-9][0-9]{8}$/', $saisie['telephone'])) {
    $erreurs[] = "Le téléphone doit contenir 10 chiffres et commencer par 0.";
}

if ($saisie['sexe'] !== '' && !in_array($saisie['sexe'], ['M', 'F'])) {
    $erreurs[] = "Le sexe doit être M ou F.";
}

if ($saisie['date_naissance'] !== '') {
    $date = $saisie['date_naissance'];
    $date_min = date('Y-m-d', strtotime('-120 years'));   // né au plus tôt il y a 120 ans
    $date_max = date('Y-m-d', strtotime('-5 years'));     // né au plus tard il y a 5 ans

    if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date)
        || !checkdate(substr($date, 5, 2), substr($date, 8, 2), substr($date, 0, 4))) {
        $erreurs[] = "La date de naissance n'existe pas.";
    } elseif ($date < $date_min || $date > $date_max) {
        $erreurs[] = "L'âge doit être compris entre 5 et 120 ans.";
    }
}

if (empty($jeux)) {
    $erreurs[] = "Choisissez au moins un jeu.";
}

// 4. Affichage
require_once '../Includes/header.php';
?>

<div class="container my-5">
<?php if (!empty($erreurs)) { ?>

  <!-- Il y a des erreurs : on les affiche et rien n'est inséré -->
  <div class="alert alert-danger">
    <h2>Inscription impossible</h2>
    <ul>
      <?php foreach ($erreurs as $erreur) { ?>
        <li><?php echo htmlspecialchars($erreur); ?></li>
      <?php } ?>
    </ul>
  </div>
  <a href="inscription.php" class="btn btn-festival">Revenir au formulaire</a>

<?php } else { ?>

  <!-- Étape 2 : l'insertion et le justificatif viendront ici -->
  <p>Tous les contrôles sont passés.</p>

<?php } ?>
</div>

<?php require_once '../Includes/footer.php'; ?>
