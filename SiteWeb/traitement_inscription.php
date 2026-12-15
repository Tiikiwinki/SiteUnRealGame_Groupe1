<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inscription.php');
    exit;
}

require_once '../Includes/cnx.php';

$champs = [
    'nom' => 'Nom',
    'prenom' => 'Prénom',
    'sexe' => 'Sexe',
    'date_naissance' => 'Date de naissance',
    'telephone' => 'Téléphone',
    'ville' => 'Ville',
    'mail' => 'E-mail'
];
$saisie = [];
$erreurs = [];

foreach ($champs as $champ => $libelle) {
    if (isset($_POST[$champ])) {
        $saisie[$champ] = trim($_POST[$champ]);
    } else {
        $saisie[$champ] = '';
    }

    if ($saisie[$champ] === '') {
        $erreurs[] = "Le champ $libelle est obligatoire.";
    }
}

$saisie['telephone'] = str_replace(' ', '', $saisie['telephone']);

$jeux = [];
if (isset($_POST['jeux']) && is_array($_POST['jeux'])) {
    $jeux = $_POST['jeux'];
}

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
    $date_min = date('Y-m-d', strtotime('-120 years'));
    $date_max = date('Y-m-d', strtotime('-5 years'));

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

$noms_jeux = [];
$requete = $cnx->query('SELECT id_jeu, nom_jeu FROM jeux_roles ORDER BY nom_jeu');
foreach ($requete->fetchAll() as $jeu) {
    if (in_array($jeu['id_jeu'], $jeux)) {
        $noms_jeux[] = $jeu['nom_jeu'];
    }
}

if (count($noms_jeux) !== count($jeux)) {
    $erreurs[] = "Un des jeux choisis n'existe pas.";
}

if (empty($erreurs)) {
    try {
        $requete = $cnx->prepare('INSERT INTO participants (nom, prenom, sexe, date_naissance, telephone, ville, mail)
                                  VALUES (:nom, :prenom, :sexe, :date_naissance, :telephone, :ville, :mail)');
        $requete->execute([
            ':nom' => $saisie['nom'],
            ':prenom' => $saisie['prenom'],
            ':sexe' => $saisie['sexe'],
            ':date_naissance' => $saisie['date_naissance'],
            ':telephone' => $saisie['telephone'],
            ':ville' => $saisie['ville'],
            ':mail' => $saisie['mail']
        ]);

        $id = $cnx->lastInsertId();

        $requete = $cnx->prepare('INSERT INTO jouer (id_participant, id_jeu) VALUES (:id_participant, :id_jeu)');
        foreach ($jeux as $id_jeu) {
            $requete->execute([
                ':id_participant' => $id,
                ':id_jeu' => $id_jeu
            ]);
        }
    } catch (PDOException $e) {
        $erreurs[] = "L'enregistrement a échoué, veuillez réessayer plus tard.";
    }
}

require_once '../Includes/header.php';
?>

<div class="container my-5">
<?php if (!empty($erreurs)) { ?>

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

  <div class="alert alert-success">
    <h2>Inscription confirmée</h2>
    <p>Votre numéro de participant : <?php echo htmlspecialchars($id); ?></p>
  </div>

  <h3>Vos coordonnées</h3>
  <ul>
    <?php foreach ($champs as $champ => $libelle) { ?>
      <li><?php echo htmlspecialchars($libelle); ?> : <?php echo htmlspecialchars($saisie[$champ]); ?></li>
    <?php } ?>
  </ul>

  <h3>Vos jeux</h3>
  <ul>
    <?php foreach ($noms_jeux as $nom_jeu) { ?>
      <li><?php echo htmlspecialchars($nom_jeu); ?></li>
    <?php } ?>
  </ul>

<?php } ?>
</div>

<?php require_once '../Includes/footer.php'; ?>